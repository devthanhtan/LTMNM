<?php

namespace Database\Factories;

use App\Models\Coupon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Coupon>
 */
class CouponFactory extends Factory
{
    /**
     * Mã giảm 10%, tối đa 100.000₫, đang trong hạn, còn lượt dùng.
     */
    public function definition(): array
    {
        return [
            'code' => 'BL'.fake()->unique()->numberBetween(1000, 9999),
            'type' => 'percent',
            'value' => 10,
            'max_discount' => 100000,
            'min_order' => 0,
            'max_uses' => 100,
            'used_count' => 0,
            'starts_at' => now()->subDay(),
            'expires_at' => now()->addMonth(),
            'is_active' => true,
        ];
    }
}
