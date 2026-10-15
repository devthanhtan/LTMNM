<?php

namespace App\Http\Requests\Client;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Sửa hồ sơ cá nhân. · [TV1]
 */
class UpdateProfileRequest extends FormRequest
{
    /**
     * Route đã có middleware auth nên ai tới được đây cũng đang sửa hồ sơ của chính mình.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:100',
            // unique:users,email,{id}: email trùng với CHÍNH tài khoản này thì vẫn hợp lệ
            'email' => 'required|string|email|max:255|unique:users,email,'.$this->user()->id,
            'phone' => 'nullable|regex:/^0[2-9]\d{8}$/',
            'address' => 'nullable|string|max:255',
        ];
    }
}
