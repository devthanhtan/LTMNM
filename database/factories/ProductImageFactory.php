<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProductImage>
 */
class ProductImageFactory extends Factory
{
    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'path' => 'https://picsum.photos/seed/bloomie-'.fake()->unique()->numberBetween(1, 99999).'/600/800',
            'sort_order' => 0,
        ];
    }
}
