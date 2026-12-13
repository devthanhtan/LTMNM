<?php

namespace App\Http\Requests\Client;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form thanh toán: thông tin người nhận và phương thức thanh toán. · [TV3]
 *
 * Form KHÔNG gửi giá, tổng tiền hay danh sách sản phẩm: mọi con số do OrderService tính lại từ giỏ hàng
 * trong session và giá trong CSDL, nên sửa HTML để đổi giá cũng vô ích.
 */
class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'receiver_name' => 'required|string|max:100',
            // 10 chữ số, bắt đầu bằng 0, viết liền không cách, VD 0938111222
            'phone' => 'required|regex:/^0[2-9]\d{8}$/',
            'address' => 'required|string|min:10|max:255',
            'note' => 'nullable|string|max:500',
            'payment_method' => 'required|in:cod,bank_transfer',
            // Mã chống đặt trùng do CheckoutController::index sinh ra, nằm trong ô ẩn của form
            'checkout_token' => 'nullable|alpha_num|size:40',
        ];
    }

    public function messages(): array
    {
        return [
            'address.min' => 'Địa chỉ cần ghi rõ số nhà, đường, phường/xã và tỉnh/thành để shipper giao đúng chỗ.',
            'payment_method.required' => 'Bạn chọn phương thức thanh toán giúp Bloomie nhé.',
        ];
    }
}
