<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Đăng nhập, đăng xuất. · [TV1]
 * Route POST /dang-nhap có middleware throttle:5,1,dang-nhap: mỗi máy chỉ gửi form đăng nhập 5 lần mỗi phút,
 * quá số lần thì nhận trang lỗi 429. Nhờ vậy kẻ xấu không thể thử mật khẩu liên tục.
 */
class LoginController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        // Auth::attempt tự băm mật khẩu vừa nhập rồi so với chuỗi bcrypt trong CSDL.
        // Tham số thứ 2 là ô "Ghi nhớ đăng nhập": true thì đóng trình duyệt mở lại vẫn còn đăng nhập
        if (! Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            return back()->withErrors(['email' => __('auth.failed')])->onlyInput('email', 'remember');
        }

        // Tài khoản bị quản trị viên khóa: đăng xuất ngay và báo lý do
        if (! $request->user()->is_active) {
            Auth::logout();

            return back()->withErrors(['email' => __('auth.inactive')])->onlyInput('email', 'remember');
        }

        // Cấp session ID mới ngay sau khi đăng nhập. Nếu kẻ xấu đã cài sẵn một session ID cho nạn nhân
        // (tấn công session fixation) thì ID đó trở nên vô dụng.
        $request->session()->regenerate();

        $user = $request->user();

        if ($user->isAdmin()) {
            $defaultPage = route('admin.dashboard');
        } else {
            $defaultPage = route('home');
        }

        // intended(): quay lại trang khách định vào trước khi bị bắt đăng nhập (VD /thanh-toan)
        return redirect()->intended($defaultPage)
            ->with('success', "Chào mừng {$user->name} quay lại Bloomie!");
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        // Xóa sạch dữ liệu session cũ và tạo CSRF token mới cho phiên khách vãng lai
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Bạn đã đăng xuất. Hẹn gặp lại!');
    }
}
