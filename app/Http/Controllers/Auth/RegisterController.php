<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Throwable;

/**
 * Đăng ký tài khoản khách hàng kèm xác minh mã OTP qua email. · [TV1]
 *
 * Nguyên tắc: bước gửi form /dang-ky CHƯA lưu user vào CSDL, chỉ lưu tạm dữ liệu đã băm mật khẩu
 * cùng mã OTP (hết hạn sau 5 phút) trong session. Chỉ khi khách nhập đúng OTP ở /dang-ky/xac-minh-otp
 * thì tài khoản mới được tạo trong bảng users.
 */
class RegisterController extends Controller
{
    private const SESSION_KEY = 'pending_registration';

    private const OTP_TTL_SECONDS = 300;

    private const RESEND_COOLDOWN_SECONDS = 30;

    private const MAX_ATTEMPTS = 5;

    public function create(): View
    {
        return view('auth.register');
    }

    public function store(RegisterRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $otp = $this->generateOtp();

        // Gửi email OTP thật trước; gửi lỗi thì báo ngay và không tạo phiên chờ xác minh
        try {
            $this->sendOtpEmail($validated['email'], $validated['name'], $otp);
        } catch (Throwable $e) {
            Log::error('Gửi email OTP đăng ký thất bại: '.$e->getMessage());

            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->withErrors(['email' => 'Không gửi được email mã OTP. Vui lòng kiểm tra cấu hình Gmail SMTP trong file .env hoặc thử lại sau.']);
        }

        // Lưu tạm thông tin đăng ký vào session (mật khẩu và OTP đều đã băm bằng bcrypt), chưa ghi vào bảng users
        $request->session()->put(self::SESSION_KEY, [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'password' => Hash::make($validated['password']),
            'otp_hash' => Hash::make($otp),
            'expires_at' => time() + self::OTP_TTL_SECONDS,
            'resend_at' => time() + self::RESEND_COOLDOWN_SECONDS,
            'attempts' => 0,
        ]);

        return redirect()->route('register.otp')->with(
            'success',
            'Bloomie đã gửi mã OTP gồm 6 chữ số tới '.$validated['email'].'.'
        );
    }

    public function showOtp(Request $request): View|RedirectResponse
    {
        $pending = $request->session()->get(self::SESSION_KEY);

        if (! is_array($pending)) {
            return redirect()->route('register')->withErrors([
                'email' => 'Phiên đăng ký đã hết hạn. Vui lòng nhập lại thông tin để nhận mã OTP mới.',
            ]);
        }

        return view('auth.register-otp', [
            'email' => $pending['email'],
            'name' => $pending['name'],
            'otpExpiresIn' => max(0, (int) $pending['expires_at'] - time()),
            'resendCooldown' => max(0, (int) ($pending['resend_at'] ?? 0) - time()),
        ]);
    }

    public function verifyOtp(Request $request): JsonResponse|RedirectResponse
    {
        $pending = $request->session()->get(self::SESSION_KEY);

        if (! is_array($pending)) {
            return $this->otpError($request, 'Phiên đăng ký đã hết hạn. Vui lòng đăng ký lại để nhận mã OTP mới.', route('register'));
        }

        $otp = (string) $request->input('otp', '');

        if (! preg_match('/^\d{6}$/', $otp)) {
            return $this->otpError($request, 'Mã OTP phải gồm đúng 6 chữ số.');
        }

        if (time() > (int) $pending['expires_at']) {
            return $this->otpError($request, 'Mã OTP đã hết hạn (quá 5 phút). Vui lòng bấm “Gửi lại mã OTP” để nhận mã mới.');
        }

        if ((int) $pending['attempts'] >= self::MAX_ATTEMPTS) {
            return $this->otpError($request, 'Bạn đã nhập sai quá 5 lần. Vui lòng bấm “Gửi lại mã OTP” để nhận mã mới.');
        }

        if (! Hash::check($otp, $pending['otp_hash'])) {
            $pending['attempts'] = (int) $pending['attempts'] + 1;
            $request->session()->put(self::SESSION_KEY, $pending);

            $remaining = self::MAX_ATTEMPTS - $pending['attempts'];

            $msg = $remaining > 0
                ? "Mã OTP chưa chính xác (còn {$remaining} lần thử). Tài khoản chưa được tạo."
                : 'Bạn đã nhập sai quá 5 lần. Vui lòng bấm “Gửi lại mã OTP” để nhận mã mới.';

            return $this->otpError($request, $msg);
        }

        // Phòng trường hợp email vừa được đăng ký ở nơi khác trong lúc chờ nhập OTP
        if (User::where('email', $pending['email'])->exists()) {
            $request->session()->forget(self::SESSION_KEY);

            return $this->otpError($request, 'Email này đã có tài khoản. Bạn hãy đăng nhập nhé.', route('login'));
        }

        // Xác minh OTP thành công: lúc này mới lưu tài khoản mới vào CSDL
        try {
            $user = User::create([
                'name' => $pending['name'],
                'email' => $pending['email'],
                'phone' => $pending['phone'],
                'password' => $pending['password'],
            ]);
        } catch (UniqueConstraintViolationException) {
            $request->session()->forget(self::SESSION_KEY);

            return $this->otpError($request, 'Email này đã có tài khoản. Bạn hãy đăng nhập nhé.', route('login'));
        }

        $request->session()->forget(self::SESSION_KEY);

        Auth::login($user);
        $request->session()->regenerate();

        $request->session()->flash(
            'success',
            'Xác minh email thành công! Chào mừng bạn đến với Bloomie. Nhập mã BLOOMIE10 khi thanh toán để được giảm 10%.'
        );

        if ($request->expectsJson()) {
            return response()->json([
                'valid' => true,
                'message' => 'Xác minh thành công! Đang hoàn tất tạo tài khoản...',
                'redirect' => route('home'),
            ]);
        }

        return redirect()->route('home');
    }

    public function resendOtp(Request $request): RedirectResponse
    {
        $pending = $request->session()->get(self::SESSION_KEY);

        if (! is_array($pending)) {
            return redirect()->route('register')->withErrors([
                'email' => 'Phiên đăng ký đã hết hạn. Vui lòng điền lại thông tin đăng ký.',
            ]);
        }

        $waitSeconds = (int) ($pending['resend_at'] ?? 0) - time();

        if ($waitSeconds > 0) {
            return back()->withErrors([
                'otp' => "Vui lòng chờ {$waitSeconds} giây nữa trước khi gửi lại mã OTP.",
            ]);
        }

        $otp = $this->generateOtp();

        try {
            $this->sendOtpEmail($pending['email'], $pending['name'], $otp);
        } catch (Throwable $e) {
            Log::error('Gửi lại email OTP đăng ký thất bại: '.$e->getMessage());

            return back()->withErrors([
                'otp' => 'Không gửi lại được email mã OTP. Vui lòng thử lại sau ít phút.',
            ]);
        }

        $pending['otp_hash'] = Hash::make($otp);
        $pending['expires_at'] = time() + self::OTP_TTL_SECONDS;
        $pending['resend_at'] = time() + self::RESEND_COOLDOWN_SECONDS;
        $pending['attempts'] = 0;
        $request->session()->put(self::SESSION_KEY, $pending);

        return back()->with('success', 'Đã gửi lại mã OTP mới tới '.$pending['email'].'.');
    }

    private function otpError(Request $request, string $message, ?string $redirect = null): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json([
                'valid' => false,
                'message' => $message,
                'redirect' => $redirect,
            ], 422);
        }

        if ($redirect !== null) {
            return redirect($redirect)->withErrors(['email' => $message]);
        }

        return back()->withErrors(['otp' => $message]);
    }

    private function generateOtp(): string
    {
        return str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    }

    private function sendOtpEmail(string $email, string $name, string $otp): void
    {
        Mail::send('emails.otp', [
            'heading' => 'Xác minh email đăng ký',
            'recipientName' => $name,
            'intro' => 'Cảm ơn bạn đã đăng ký tài khoản tại Bloomie. Vui lòng nhập mã OTP bên dưới để xác nhận địa chỉ email và hoàn tất tạo tài khoản:',
            'otp' => $otp,
        ], function ($message) use ($email, $name) {
            $message->to($email, $name)->subject('[Bloomie] Mã OTP xác minh đăng ký tài khoản');
        });
    }
}
