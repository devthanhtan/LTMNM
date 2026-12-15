<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

/**
 * Quên mật khẩu và đặt lại mật khẩu qua 3 bước với mã OTP gửi tới Gmail. · [TV1]
 *
 * Bước 1 (/quen-mat-khau): nhập Gmail -> gửi mã OTP 6 số, lưu mã băm vào bảng password_reset_tokens.
 * Bước 2 (/quen-mat-khau/xac-minh-otp): nhập đủ 6 số OTP -> xác minh đúng mới bật cờ password_reset_verified trong session.
 * Bước 3 (/quen-mat-khau/dat-lai): chỉ vào được khi đã xác minh OTP -> đặt mật khẩu mới và xóa token.
 */
class PasswordResetController extends Controller
{
    private const SESSION_EMAIL_KEY = 'password_reset_email';

    private const SESSION_VERIFIED_KEY = 'password_reset_verified';

    private const SESSION_ATTEMPTS_KEY = 'password_reset_attempts';

    private const SESSION_RESEND_KEY = 'password_reset_resend_at';

    private const OTP_TTL_SECONDS = 300;

    private const RESEND_COOLDOWN_SECONDS = 30;

    private const MAX_ATTEMPTS = 5;

    public function create(): View
    {
        return view('auth.forgot-password');
    }

    public function sendOtp(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => 'required|string|email',
        ], [
            'email.required' => 'Vui lòng nhập địa chỉ email đã đăng ký.',
            'email.email' => 'Địa chỉ email không đúng định dạng.',
        ]);

        $user = User::where('email', $validated['email'])->first();

        if ($user === null) {
            return back()->withInput()->withErrors([
                'email' => 'Email này chưa được đăng ký tài khoản tại Bloomie.',
            ]);
        }

        if (! $user->is_active) {
            return back()->withInput()->withErrors([
                'email' => 'Tài khoản này đang bị khóa nên không thể đặt lại mật khẩu.',
            ]);
        }

        $otp = $this->generateOtp();

        try {
            $this->sendOtpEmail($user->email, $user->name, $otp);
        } catch (Throwable $e) {
            Log::error('Gửi email OTP quên mật khẩu thất bại: '.$e->getMessage());

            return back()->withInput()->withErrors([
                'email' => 'Không gửi được email mã OTP. Vui lòng kiểm tra cấu hình Gmail SMTP trong file .env hoặc thử lại sau.',
            ]);
        }

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            [
                'token' => Hash::make($otp),
                'created_at' => now(),
            ]
        );

        $request->session()->put(self::SESSION_EMAIL_KEY, $user->email);
        $request->session()->put(self::SESSION_VERIFIED_KEY, false);
        $request->session()->put(self::SESSION_ATTEMPTS_KEY, 0);
        $request->session()->put(self::SESSION_RESEND_KEY, time() + self::RESEND_COOLDOWN_SECONDS);

        return redirect()->route('password.otp')->with(
            'success',
            'Bloomie đã gửi mã OTP gồm 6 chữ số tới '.$user->email.'.'
        );
    }

    public function showOtp(Request $request): View|RedirectResponse
    {
        $email = $request->session()->get(self::SESSION_EMAIL_KEY);

        if (! is_string($email) || $email === '') {
            return redirect()->route('password.request')->withErrors([
                'email' => 'Vui lòng nhập email để nhận mã OTP đặt lại mật khẩu.',
            ]);
        }

        $record = DB::table('password_reset_tokens')->where('email', $email)->first();
        $otpExpiresIn = 0;

        if ($record !== null && $record->created_at !== null) {
            $expiresAt = Carbon::parse((string) $record->created_at)->addSeconds(self::OTP_TTL_SECONDS);
            $otpExpiresIn = max(0, (int) now()->diffInSeconds($expiresAt, false));
        }

        $resendAt = (int) $request->session()->get(self::SESSION_RESEND_KEY, 0);
        $resendCooldown = max(0, $resendAt - time());

        return view('auth.forgot-password-otp', [
            'email' => $email,
            'otpExpiresIn' => $otpExpiresIn,
            'resendCooldown' => $resendCooldown,
        ]);
    }

    public function verifyOtp(Request $request): JsonResponse|RedirectResponse
    {
        $email = $request->session()->get(self::SESSION_EMAIL_KEY);

        if (! is_string($email) || $email === '') {
            return $this->otpError($request, 'Phiên xác minh đã hết hạn. Vui lòng nhập lại email.', route('password.request'));
        }

        $otp = (string) $request->input('otp', '');

        if (! preg_match('/^\d{6}$/', $otp)) {
            return $this->otpError($request, 'Mã OTP phải gồm đúng 6 chữ số.');
        }

        $record = DB::table('password_reset_tokens')->where('email', $email)->first();

        if ($record === null) {
            return $this->otpError($request, 'Không tìm thấy mã OTP. Vui lòng bấm “Gửi lại mã OTP”.');
        }

        if ($this->isTokenExpired($record->created_at)) {
            return $this->otpError($request, 'Mã OTP đã hết hạn (quá 5 phút). Vui lòng bấm “Gửi lại mã OTP”.');
        }

        $attempts = (int) $request->session()->get(self::SESSION_ATTEMPTS_KEY, 0);

        if ($attempts >= self::MAX_ATTEMPTS) {
            return $this->otpError($request, 'Bạn đã nhập sai quá 5 lần. Vui lòng bấm “Gửi lại mã OTP” để nhận mã mới.');
        }

        if (! Hash::check($otp, (string) $record->token)) {
            $attempts++;
            $request->session()->put(self::SESSION_ATTEMPTS_KEY, $attempts);
            $remaining = self::MAX_ATTEMPTS - $attempts;

            $msg = $remaining > 0
                ? "Mã OTP chưa chính xác (còn {$remaining} lần thử)."
                : 'Bạn đã nhập sai quá 5 lần. Vui lòng bấm “Gửi lại mã OTP” để nhận mã mới.';

            return $this->otpError($request, $msg);
        }

        // Xác minh OTP thành công: bật cờ cho phép sang trang đặt lại mật khẩu
        $request->session()->put(self::SESSION_VERIFIED_KEY, true);

        if ($request->expectsJson()) {
            return response()->json([
                'valid' => true,
                'message' => 'Xác minh thành công! Đang chuyển sang trang đổi mật khẩu...',
                'redirect' => route('password.reset'),
            ]);
        }

        return redirect()->route('password.reset');
    }

    public function showReset(Request $request): View|RedirectResponse
    {
        $email = $request->session()->get(self::SESSION_EMAIL_KEY);

        if (! is_string($email) || $email === '') {
            return redirect()->route('password.request')->withErrors([
                'email' => 'Vui lòng nhập email để nhận mã OTP đặt lại mật khẩu.',
            ]);
        }

        // Chưa xác nhận OTP ở bước 2 hoặc token đã hết hạn thì quay lại bước xác minh OTP
        if ($request->session()->get(self::SESSION_VERIFIED_KEY) !== true) {
            return redirect()->route('password.otp')->withErrors([
                'otp' => 'Vui lòng xác minh mã OTP trước khi đặt lại mật khẩu.',
            ]);
        }

        $record = DB::table('password_reset_tokens')->where('email', $email)->first();

        if ($record === null || $this->isTokenExpired($record->created_at)) {
            $request->session()->put(self::SESSION_VERIFIED_KEY, false);

            return redirect()->route('password.otp')->withErrors([
                'otp' => 'Phiên xác minh OTP đã hết hạn. Vui lòng bấm “Gửi lại mã OTP” để nhận mã mới.',
            ]);
        }

        return view('auth.reset-password', [
            'email' => $email,
        ]);
    }

    public function reset(Request $request): RedirectResponse
    {
        $email = $request->session()->get(self::SESSION_EMAIL_KEY);

        if (! is_string($email) || $email === '' || $request->session()->get(self::SESSION_VERIFIED_KEY) !== true) {
            return redirect()->route('password.request')->withErrors([
                'email' => 'Phiên đặt lại mật khẩu chưa được xác minh OTP hoặc đã hết hạn.',
            ]);
        }

        $record = DB::table('password_reset_tokens')->where('email', $email)->first();

        if ($record === null || $this->isTokenExpired($record->created_at)) {
            $request->session()->put(self::SESSION_VERIFIED_KEY, false);

            return redirect()->route('password.otp')->withErrors([
                'otp' => 'Phiên xác minh OTP đã hết hạn (quá 5 phút). Vui lòng bấm “Gửi lại mã OTP”.',
            ]);
        }

        $validated = $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ], [
            'password.required' => 'Vui lòng nhập mật khẩu mới.',
            'password.min' => 'Mật khẩu mới phải có ít nhất 8 ký tự.',
            'password.confirmed' => 'Mật khẩu nhập lại không khớp.',
        ]);

        $user = User::where('email', $email)->first();

        if ($user === null || ! $user->is_active) {
            return redirect()->route('password.request')->withErrors([
                'email' => 'Tài khoản không tồn tại hoặc đang bị khóa.',
            ]);
        }

        // Cập nhật mật khẩu mới và xoay remember_token để vô hiệu hóa cookie "Ghi nhớ đăng nhập" cũ
        $user->password = $validated['password'];
        $user->setRememberToken(Str::random(60));
        $user->save();

        DB::table('password_reset_tokens')->where('email', $email)->delete();
        $request->session()->forget([
            self::SESSION_EMAIL_KEY,
            self::SESSION_VERIFIED_KEY,
            self::SESSION_ATTEMPTS_KEY,
            self::SESSION_RESEND_KEY,
        ]);

        return redirect()->route('login')->with(
            'success',
            'Đặt lại mật khẩu thành công! Bạn có thể đăng nhập bằng mật khẩu mới ngay bây giờ.'
        );
    }

    public function resendOtp(Request $request): RedirectResponse
    {
        $email = $request->session()->get(self::SESSION_EMAIL_KEY);

        if (! is_string($email) || $email === '') {
            return redirect()->route('password.request')->withErrors([
                'email' => 'Phiên đặt lại mật khẩu đã hết hạn. Vui lòng nhập lại email.',
            ]);
        }

        $resendAt = (int) $request->session()->get(self::SESSION_RESEND_KEY, 0);
        $waitSeconds = $resendAt - time();

        if ($waitSeconds > 0) {
            return back()->withErrors([
                'otp' => "Vui lòng chờ {$waitSeconds} giây nữa trước khi gửi lại mã OTP.",
            ]);
        }

        $user = User::where('email', $email)->first();

        if ($user === null || ! $user->is_active) {
            return redirect()->route('password.request')->withErrors([
                'email' => 'Tài khoản không tồn tại hoặc đang bị khóa.',
            ]);
        }

        $otp = $this->generateOtp();

        try {
            $this->sendOtpEmail($user->email, $user->name, $otp);
        } catch (Throwable $e) {
            Log::error('Gửi lại email OTP quên mật khẩu thất bại: '.$e->getMessage());

            return back()->withErrors([
                'otp' => 'Không gửi lại được email mã OTP. Vui lòng thử lại sau ít phút.',
            ]);
        }

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            [
                'token' => Hash::make($otp),
                'created_at' => now(),
            ]
        );

        $request->session()->put(self::SESSION_VERIFIED_KEY, false);
        $request->session()->put(self::SESSION_ATTEMPTS_KEY, 0);
        $request->session()->put(self::SESSION_RESEND_KEY, time() + self::RESEND_COOLDOWN_SECONDS);

        return back()->with('success', 'Đã gửi lại mã OTP mới tới '.$user->email.'.');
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

    private function isTokenExpired(?string $createdAt): bool
    {
        if ($createdAt === null || $createdAt === '') {
            return true;
        }

        return Carbon::parse($createdAt)->addSeconds(self::OTP_TTL_SECONDS)->isPast();
    }

    private function generateOtp(): string
    {
        return str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    }

    private function sendOtpEmail(string $email, string $name, string $otp): void
    {
        Mail::send('emails.otp', [
            'heading' => 'Đặt lại mật khẩu tài khoản',
            'recipientName' => $name,
            'intro' => 'Bloomie nhận được yêu cầu đặt lại mật khẩu cho tài khoản của bạn. Vui lòng nhập mã OTP bên dưới để xác nhận và tạo mật khẩu mới:',
            'otp' => $otp,
        ], function ($message) use ($email, $name) {
            $message->to($email, $name)->subject('[Bloomie] Mã OTP đặt lại mật khẩu');
        });
    }
}
