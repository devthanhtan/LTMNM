<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Đăng ký tài khoản khách hàng. · [TV1]
 */
class RegisterController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(RegisterRequest $request): RedirectResponse
    {
        // validated() chỉ chứa name, email, phone, password. Mật khẩu tự băm bcrypt nhờ cast 'hashed',
        // role và is_active lấy giá trị mặc định trong CSDL (customer, true).
        $user = User::create($request->validated());

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home')->with(
            'success',
            'Chào mừng bạn đến với Bloomie! Nhập mã BLOOMIE10 khi thanh toán để được giảm 10%.'
        );
    }
}
