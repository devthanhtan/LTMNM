<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Quản trị viên chuyển trạng thái đơn. Ở đây chỉ kiểm tra giá trị hợp lệ; ĐÚNG LUỒNG hay không
 * do OrderService::changeStatus() kiểm tra bằng Order::canChangeTo(). · [TV4]
 */
class UpdateOrderStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => 'required|in:pending,confirmed,shipping,completed,cancelled',
            'cancelled_reason' => 'nullable|string|max:255|required_if:status,cancelled',
        ];
    }

    public function messages(): array
    {
        return [
            'cancelled_reason.required_if' => 'Hủy đơn cần ghi lý do để khách nắm được.',
        ];
    }
}
