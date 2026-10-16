<?php

namespace App\Http\Requests\Client;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Viết hoặc sửa đánh giá sản phẩm. · [TV3]
 * Quyền đánh giá (đã nhận hàng, chưa đánh giá, đúng chủ đánh giá) do ReviewController kiểm tra bằng ReviewPolicy.
 */
class ReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'rating' => 'required|integer|between:1,5',
            'comment' => 'nullable|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'rating.required' => 'Bạn chọn số sao giúp Bloomie nhé.',
            'rating.between' => 'Số sao phải từ 1 đến 5.',
        ];
    }
}
