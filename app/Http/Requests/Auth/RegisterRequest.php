<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form đăng ký tài khoản khách hàng. · [TV1]
 */
class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Chỉ các trường có trong rules() mới xuất hiện trong $request->validated(),
     * nên dù form bị sửa để gửi thêm role=admin thì giá trị đó cũng bị loại bỏ.
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:100',
            'email' => 'required|string|email|max:255|unique:users,email',
            // Số điện thoại Việt Nam: 10 chữ số, bắt đầu bằng 0
            'phone' => 'nullable|regex:/^0[2-9]\d{8}$/',
            // confirmed: phải khớp với ô password_confirmation
            'password' => 'required|string|min:8|confirmed',
        ];
    }
}
