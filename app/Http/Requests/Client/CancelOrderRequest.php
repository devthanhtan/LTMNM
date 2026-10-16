<?php

namespace App\Http\Requests\Client;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Khách tự hủy đơn: ghi lý do hủy vào một ô. · [TV3]
 * Quyền hủy (đúng chủ đơn, đơn còn "Chờ xác nhận") do OrderController::cancel kiểm tra bằng OrderPolicy.
 */
class CancelOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'cancelled_reason' => 'required|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'cancelled_reason.required' => 'Bạn ghi lý do hủy đơn giúp Bloomie nhé.',
        ];
    }
}
