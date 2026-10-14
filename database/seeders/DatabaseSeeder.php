<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Chạy bằng lệnh: php artisan migrate:fresh --seed · [TV1]
     *
     * Lệnh này xóa sạch mọi bảng rồi tạo lại, nên chỉ dùng trên CSDL thử.
     * Dữ liệu mẫu chính thức của nhóm là file database/bloomie.sql (Import bằng HeidiSQL hoặc phpMyAdmin).
     */
    public function run(): void
    {
        // Thứ tự quan trọng: bảng được tham chiếu (users, categories, products) phải có dữ liệu trước
        $this->call([
            UserSeeder::class,
            CategorySeeder::class,
            ProductSeeder::class,
            CouponSeeder::class,
            OrderSeeder::class,
            ReviewSeeder::class,
            WishlistSeeder::class,
            ContactSeeder::class,
        ]);
    }
}
