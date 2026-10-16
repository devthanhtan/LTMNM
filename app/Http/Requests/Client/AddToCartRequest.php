<?php

namespace App\Http\Requests\Client;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Thêm một biến thể (màu + size) vào giỏ từ trang chi tiết. · [TV3]
 * Giá KHÔNG có trong dữ liệu gửi lên: server tự lấy giá trong CSDL.
 */
class AddToCartRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'product_variant_id' => 'required|integer|exists:product_variants,id',
            'quantity' => 'required|integer|min:1|max:'.config('shop.max_quantity_per_item'),
        ];
    }

    public function messages(): array
    {
        return [
            'product_variant_id.required' => 'Bạn chọn màu và size giúp Bloomie nhé.',
            'product_variant_id.exists' => 'Phân loại sản phẩm này không còn tồn tại.',
            'quantity.max' => 'Mỗi sản phẩm chỉ mua tối đa :max chiếc trong một đơn.',
        ];
    }
}
