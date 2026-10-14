<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * 1 quản trị viên, 1 khách hàng demo cố định và 9 khách hàng ngẫu nhiên. Mọi tài khoản có mật khẩu 12345678.
     */
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Quản trị Bloomie',
            'email' => 'admin@bloomie.test',
            'phone' => '0909000000',
            'address' => '140 Lê Trọng Tấn, Phường Tây Thạnh, TP. Hồ Chí Minh',
            'password' => '12345678',
        ]);

        // role không nằm trong $fillable của User (chống mass assignment) nên gán trực tiếp rồi save()
        $admin->role = 'admin';
        $admin->save();

        // Tài khoản khách dùng khi demo: OrderSeeder tạo sẵn đơn đủ trạng thái cho tài khoản này
        User::create([
            'name' => 'Nguyễn Ngọc Lan Anh',
            'email' => 'khach@bloomie.test',
            'phone' => '0912345678',
            'address' => '25 Phan Xích Long, Phường Cầu Kiệu, TP. Hồ Chí Minh',
            'password' => '12345678',
        ]);

        User::factory()->count(9)->create();
    }
}
