<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\Client\UpdatePasswordRequest;
use App\Http\Requests\Client\UpdateProfileRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Hồ sơ cá nhân và đổi mật khẩu. · [TV1]
 * Lịch sử đơn hàng thuộc Client\OrderController (Giai đoạn 4, TV3).
 */
class AccountController extends Controller
{
    public function edit(Request $request): View
    {
        return view('client.account.edit', [
            'user' => $request->user(),
        ]);
    }

    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $request->user()->update($request->validated());

        return back()->with('success', 'Đã lưu thông tin hồ sơ.');
    }

    public function updatePassword(UpdatePasswordRequest $request): RedirectResponse
    {
        // Gán mật khẩu thường, cast 'hashed' của model User tự băm trước khi lưu
        $request->user()->update([
            'password' => $request->validated('password'),
        ]);

        return back()->with('success', 'Đã đổi mật khẩu. Lần đăng nhập sau hãy dùng mật khẩu mới nhé.');
    }
}
