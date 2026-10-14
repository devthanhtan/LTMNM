<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProductVariant>
 */
class ProductVariantFactory extends Factory
{
    private const COLOR_HEX = [
        'Trắng' => '#FFFFFF',
        'Hồng phấn' => '#F6CFDD',
        'Đen' => '#1F1A1C',
        'Be' => '#E3D3BC',
    ];

    public function definition(): array
    {
        // unique(): Faker không trả lại cặp size và màu đã lấy, vì bảng có ràng buộc unique(product_id, size, color)
        $sizeAndColor = fake()->unique()->randomElement([
            'S|Trắng', 'S|Hồng phấn', 'S|Đen', 'S|Be',
            'M|Trắng', 'M|Hồng phấn', 'M|Đen', 'M|Be',
            'L|Trắng', 'L|Hồng phấn', 'L|Đen', 'L|Be',
            'XL|Trắng', 'XL|Hồng phấn', 'XL|Đen', 'XL|Be',
        ]);
        [$size, $color] = explode('|', $sizeAndColor);

        return [
            'product_id' => Product::factory(),
            'size' => $size,
            'color' => $color,
            'color_hex' => self::COLOR_HEX[$color],
            'sku' => 'SKU-'.fake()->unique()->numberBetween(100000, 999999),
            'stock' => fake()->numberBetween(5, 30),
        ];
    }
}
