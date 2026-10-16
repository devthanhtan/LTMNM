<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Thêm / sửa danh mục. Dùng chung cho store và update. · [TV4]
 * Quy tắc 2 cấp (danh mục cha phải là danh mục gốc...) kiểm tra bằng if-else trong CategoryController.
 */
class CategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Trang sửa: route có {category} nên tên trùng với CHÍNH danh mục đang sửa vẫn hợp lệ
        $uniqueName = 'unique:categories,name';
        $category = $this->route('category');

        if ($category !== null) {
            $uniqueName = 'unique:categories,name,'.$category->id;
        }

        return [
            'name' => 'required|string|max:100|'.$uniqueName,
            'parent_id' => 'nullable|integer|exists:categories,id',
            'sort_order' => 'nullable|integer|min:0|max:9999',
            // image: file phải là ảnh thật; mimes kiểm tra NỘI DUNG file chứ không tin phần đuôi trong tên
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'name.unique' => 'Đã có danh mục tên này.',
            'image.mimes' => 'Ảnh chỉ nhận định dạng JPG, PNG hoặc WEBP.',
            'image.max' => 'Ảnh tối đa 2MB.',
        ];
    }
}
