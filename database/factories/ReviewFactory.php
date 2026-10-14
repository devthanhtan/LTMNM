<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Review>
 */
class ReviewFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'product_id' => Product::factory(),
            'rating' => fake()->numberBetween(4, 5),
            'comment' => fake()->randomElement([
                'Vải mềm, form chuẩn như hình, mặc rất thích.',
                'Giao hàng nhanh, đóng gói cẩn thận, sẽ ủng hộ tiếp.',
                'Màu ngoài đời xinh hơn ảnh, đáng tiền.',
            ]),
            'is_visible' => true,
        ];
    }
}
