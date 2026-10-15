<?php

namespace App\Http\Requests\Client;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Đổi mật khẩu, bắt buộc nhập đúng mật khẩu cũ. · [TV1]
 */
class UpdatePasswordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // current_password: rule có sẵn của Laravel, so mật khẩu nhập vào với mật khẩu của người đang đăng nhập
            'current_password' => 'required|string|current_password',
            'password' => 'required|string|min:8|confirmed|different:current_password',
        ];
    }
}
