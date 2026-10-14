<?php

namespace Database\Seeders;

use App\Models\Coupon;
use Illuminate\Database\Seeder;

class CouponSeeder extends Seeder
{
    /**
     * 3 mã giảm giá mẫu, dùng được từ 7 tháng trước tới 3 tháng sau ngày chạy lệnh.
     */
    public function run(): void
    {
        // Giảm 10%, tối đa 100.000₫, cho đơn từ 300.000₫
        Coupon::create([
            'code' => 'BLOOMIE10',
            'type' => 'percent',
            'value' => 10,
            'max_discount' => 100000,
            'min_order' => 300000,
            'max_uses' => 200,
            'starts_at' => now()->subMonths(7),
            'expires_at' => now()->addMonths(3),
            'is_active' => true,
        ]);

        // Giảm đúng bằng phí giao hàng, cho đơn từ 199.000₫
        Coupon::create([
            'code' => 'FREESHIP',
            'type' => 'fixed',
            'value' => config('shop.shipping_fee'),
            'max_discount' => null,
            'min_order' => 199000,
            'max_uses' => 300,
            'starts_at' => now()->subMonths(7),
            'expires_at' => now()->addMonths(3),
            'is_active' => true,
        ]);

        // Giảm 50.000₫ cho đơn từ 599.000₫, chỉ 50 lượt
        Coupon::create([
            'code' => 'SUMMER50K',
            'type' => 'fixed',
            'value' => 50000,
            'max_discount' => null,
            'min_order' => 599000,
            'max_uses' => 50,
            'starts_at' => now()->subMonths(7),
            'expires_at' => now()->addMonths(3),
            'is_active' => true,
        ]);
    }
}
