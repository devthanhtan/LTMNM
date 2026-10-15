<?php

namespace App\Http\Requests\Client;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form liên hệ. Chống gửi spam bằng middleware throttle trên route: mỗi IP gửi tối đa 5 lần mỗi phút. · [TV2]
 */
class ContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:100',
            'email' => 'required|string|email|max:255',
            'phone' => 'nullable|regex:/^0[2-9]\d{8}$/',
            'message' => 'required|string|min:10|max:2000',
        ];
    }
}
