<?php

namespace App\Models;

use Database\Factories\ContactFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    /** @use HasFactory<ContactFactory> */
    use HasFactory;

    /**
     * Không có is_read: chỉ admin đánh dấu đã đọc, khách gửi form không tự đặt được.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'message',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
        ];
    }

    /**
     * Số tin nhắn chưa đọc, hiện cạnh mục "Liên hệ" ở menu quản trị.
     */
    public static function unreadCount(): int
    {
        return self::where('is_read', false)->count();
    }
}
