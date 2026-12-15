<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Thêm / sửa mã giảm giá. Dùng chung cho store và update. · [TV4]
 * Ràng buộc theo loại mã (phần trăm tối đa 100, số tiền từ 1.000₫) kiểm tra bằng if-else trong CouponController.
 * Không có used_count: số lượt đã dùng chỉ OrderService được tăng/giảm.
 */
class CouponRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $uniqueCode = 'unique:coupons,code';
        $minUses = 1;
        $coupon = $this->route('coupon');

        if ($coupon !== null) {
            $uniqueCode = 'unique:coupons,code,'.$coupon->id;
            // Mã đã dùng 12 lượt thì không thể giảm số lượt tối đa xuống dưới 12
            $minUses = max(1, $coupon->used_count);
        }

        return [
            // alpha_dash: chỉ chữ không dấu, số, dấu gạch ngang, gạch dưới
            'code' => 'required|string|max:30|alpha_dash|'.$uniqueCode,
            'type' => 'required|in:percent,fixed',
            'value' => 'required|integer|min:1|max:100000000',
            'max_discount' => 'nullable|integer|min:1000|max:100000000',
            'min_order' => 'required|integer|min:0|max:100000000',
            'max_uses' => 'nullable|integer|min:'.$minUses.'|max:1000000',
            'starts_at' => 'nullable|date_format:Y-m-d',
            'expires_at' => 'nullable|date_format:Y-m-d|after_or_equal:starts_at',
        ];
    }

    public function messages(): array
    {
        return [
            'code.alpha_dash' => 'Mã chỉ gồm chữ không dấu, số, dấu gạch ngang hoặc gạch dưới, không có khoảng trắng.',
            'code.unique' => 'Mã này đã tồn tại.',
            'max_uses.min' => 'Số lượt tối đa không được nhỏ hơn :min (số lượt đã dùng).',
            'starts_at.date_format' => 'Ngày bắt đầu phải đúng định dạng YYYY-MM-DD.',
            'expires_at.date_format' => 'Ngày hết hạn phải đúng định dạng YYYY-MM-DD.',
            'expires_at.after_or_equal' => 'Ngày hết hạn phải sau hoặc bằng ngày bắt đầu.',
        ];
    }
}
