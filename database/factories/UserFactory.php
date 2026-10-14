<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * Tạo khách hàng nữ người Việt với tên, số điện thoại, địa chỉ ngẫu nhiên. Mật khẩu luôn là 12345678. · [TV1]
 *
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    private const LAST_NAMES = ['Nguyễn', 'Trần', 'Lê', 'Phạm', 'Hoàng', 'Huỳnh', 'Phan', 'Vũ', 'Võ', 'Đặng', 'Bùi', 'Đỗ'];

    private const GIVEN_NAMES = [
        'Ngọc Hân', 'Thu Trang', 'Minh Thư', 'Bảo Ngọc', 'Khánh Linh', 'Hà My',
        'Phương Thảo', 'Quỳnh Anh', 'Gia Hân', 'Yến Nhi', 'Tường Vy', 'Thảo Vy',
    ];

    private const STREETS = [
        'Lê Lợi, Phường Sài Gòn',
        'Hai Bà Trưng, Phường Tân Định',
        'Phan Xích Long, Phường Cầu Kiệu',
        'Xô Viết Nghệ Tĩnh, Phường Bình Thạnh',
        'Quang Trung, Phường Gò Vấp',
        'Võ Văn Ngân, Phường Thủ Đức',
    ];

    public function definition(): array
    {
        $name = fake()->randomElement(self::LAST_NAMES).' '.fake()->randomElement(self::GIVEN_NAMES);

        return [
            'name' => $name,
            // VD tran.khanh.linh.27@example.com; example.com là tên miền dành cho ví dụ nên không trùng email thật
            'email' => Str::slug($name, '.').'.'.fake()->unique()->numberBetween(10, 999).'@example.com',
            'phone' => '09'.fake()->numerify('########'),
            'address' => fake()->numberBetween(1, 299).' '.fake()->randomElement(self::STREETS).', TP. Hồ Chí Minh',
            // Cột password có cast 'hashed' trong model User nên Laravel tự băm trước khi lưu
            'password' => '12345678',
            'role' => 'customer',
            'is_active' => true,
        ];
    }

    /**
     * Tài khoản quản trị: User::factory()->admin()->create().
     */
    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'admin',
        ]);
    }
}
