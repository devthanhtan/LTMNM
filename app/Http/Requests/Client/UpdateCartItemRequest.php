<?php

namespace App\Http\Requests\Client;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Đổi số lượng một dòng trong giỏ. Muốn bỏ hẳn dòng thì bấm nút xóa, không gửi số lượng 0. · [TV3]
 */
class UpdateCartItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'quantity' => 'required|integer|min:1|max:'.config('shop.max_quantity_per_item'),
        ];
    }

    public function messages(): array
    {
        return [
            'quantity.min' => 'Số lượng tối thiểu là 1. Muốn bỏ sản phẩm thì bạn bấm biểu tượng xóa nhé.',
            'quantity.max' => 'Mỗi sản phẩm chỉ mua tối đa :max chiếc trong một đơn.',
        ];
    }
}
