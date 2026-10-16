<?php

namespace App\Http\Requests\Client;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Áp mã giảm giá. Ở đây chỉ kiểm tra đã nhập mã; mã có tồn tại, còn hạn, còn lượt hay không
 * do CartService::applyCoupon() và Coupon::checkUsable() kiểm tra. · [TV3]
 */
class ApplyCouponRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'coupon_code' => 'required|string|max:30',
        ];
    }

    public function messages(): array
    {
        return [
            'coupon_code.required' => 'Bạn nhập mã giảm giá trước khi bấm Áp dụng nhé.',
        ];
    }
}
