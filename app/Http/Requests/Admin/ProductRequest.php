<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Thêm / sửa thông tin sản phẩm và tải ảnh. Dùng chung cho store và update. · [TV4]
 * Biến thể (size, màu, tồn kho) quản lý riêng ở trang sửa, xem ProductVariantController.
 */
class ProductRequest extends FormRequest
{
    public const MAX_IMAGES = 8;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Trang sửa: route có {product} nên tên trùng với CHÍNH sản phẩm đang sửa vẫn hợp lệ
        $uniqueName = 'unique:products,name';
        $product = $this->route('product');

        if ($product !== null) {
            $uniqueName = 'unique:products,name,'.$product->id;
        }

        return [
            'name' => 'required|string|max:150|'.$uniqueName,
            'category_id' => 'required|integer|exists:categories,id',
            'description' => 'nullable|string|max:5000',
            'material' => 'nullable|string|max:2000',
            'price' => 'required|integer|min:1000|max:100000000',
            // lt:price = giá khuyến mãi phải nhỏ hơn giá gốc
            'sale_price' => 'nullable|integer|min:1000|lt:price',
            'images' => 'nullable|array|max:'.self::MAX_IMAGES,
            // mimes kiểm tra NỘI DUNG file (MIME thật), không tin phần đuôi trong tên file
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'name.unique' => 'Đã có sản phẩm tên này, bạn đặt tên khác để đường dẫn sản phẩm không bị trùng.',
            'sale_price.lt' => 'Giá khuyến mãi phải nhỏ hơn giá gốc.',
            'images.max' => 'Mỗi lần chỉ tải lên tối đa :max ảnh.',
            'images.*.image' => 'File tải lên phải là ảnh.',
            'images.*.mimes' => 'Ảnh chỉ nhận định dạng JPG, PNG hoặc WEBP.',
            'images.*.max' => 'Mỗi ảnh tối đa 2MB.',
        ];
    }
}
