<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    /**
     * Đơn COD đang chờ xác nhận, phí giao hàng tính đúng quy tắc của cửa hàng.
     */
    public function definition(): array
    {
        $subtotal = fake()->numberBetween(2, 20) * 50000;

        // Tiền hàng từ ngưỡng miễn phí giao hàng trở lên thì không tính phí (config/shop.php)
        if ($subtotal >= config('shop.free_ship_threshold')) {
            $shippingFee = 0;
        } else {
            $shippingFee = config('shop.shipping_fee');
        }

        return [
            'user_id' => User::factory(),
            'code' => Order::generateCode(),
            'receiver_name' => fake()->name(),
            'phone' => '09'.fake()->numerify('########'),
            'address' => fake()->numberBetween(1, 299).' Lê Lợi, Phường Sài Gòn, TP. Hồ Chí Minh',
            'note' => null,
            'subtotal' => $subtotal,
            'discount' => 0,
            'shipping_fee' => $shippingFee,
            'total' => $subtotal + $shippingFee,
            'coupon_id' => null,
            'payment_method' => 'cod',
            'is_paid' => false,
            'status' => 'pending',
            'cancelled_reason' => null,
        ];
    }

    /**
     * Đơn đã hoàn thành và đã thanh toán: Order::factory()->completed()->create().
     */
    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'completed',
            'is_paid' => true,
        ]);
    }
}
