<?php

namespace Database\Seeders;

use App\Models\Contact;
use Illuminate\Database\Seeder;

class ContactSeeder extends Seeder
{
    /**
     * Tin nhắn liên hệ mẫu, xếp từ cũ đến mới.
     */
    private const MESSAGES = [
        'Shop có xuất hóa đơn VAT cho công ty không ạ?',
        'Mình là nhiếp ảnh gia, muốn hợp tác chụp lookbook cùng Bloomie. Shop liên hệ lại qua email giúp mình nhé.',
        'Bloomie có cửa hàng offline ở Hà Nội không ạ? Mình muốn qua thử đồ trực tiếp.',
        'Cho mình hỏi chính sách đổi size nếu mặc không vừa như thế nào ạ?',
        'Đơn hàng của mình đặt 3 ngày rồi chưa thấy cập nhật, nhờ shop kiểm tra giúp.',
        'Shop ơi, chân váy xếp ly màu hồng phấn bao giờ có lại size S ạ?',
    ];

    /**
     * 3 tin cũ nhất đã đọc, 3 tin mới nhất chưa đọc (để badge "tin mới" của admin có số liệu).
     */
    public function run(): void
    {
        $messageCount = count(self::MESSAGES);

        foreach (self::MESSAGES as $index => $message) {
            $sentAt = now()->subDays(($messageCount - $index) * 4)->subHours(fake()->numberBetween(0, 12));

            Contact::factory()->create([
                'message' => $message,
                'is_read' => $index < 3,
                'created_at' => $sentAt,
                'updated_at' => $sentAt,
            ]);
        }
    }
}
