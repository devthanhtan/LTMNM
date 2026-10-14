<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Ghép tên sản phẩm kiểu "Đầm lụa cổ nơ" từ 3 danh sách từ.
     */
    public function definition(): array
    {
        $name = fake()->randomElement(['Áo sơ mi', 'Áo kiểu', 'Đầm', 'Chân váy', 'Quần', 'Áo len'])
            .' '.fake()->randomElement(['lụa', 'linen', 'tweed', 'voan', 'cotton'])
            .' '.fake()->randomElement(['cổ nơ', 'tay phồng', 'xếp ly', 'dáng suông', 'thắt eo']);

        return [
            'category_id' => Category::factory(),
            'name' => $name,
            // Thêm số ngẫu nhiên phía sau vì sản phẩm thử có thể trùng tên, mà cột slug không được trùng
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(1000, 99999),
            'description' => 'Thiết kế nữ tính, phom dáng dễ mặc, hợp cả đi làm lẫn dạo phố.',
            'material' => 'Cotton pha (95% cotton, 5% spandex). Giặt máy chế độ nhẹ, ủi ở nhiệt độ thấp.',
            'price' => fake()->numberBetween(20, 120) * 10000,
            'sale_price' => null,
            'thumbnail' => 'https://picsum.photos/seed/bloomie-'.fake()->numberBetween(1, 9999).'/600/800',
            'is_featured' => false,
            'is_active' => true,
        ];
    }
}
