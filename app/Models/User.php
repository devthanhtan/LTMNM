<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Các cột được phép gán hàng loạt bằng create(), fill(), update().
     *
     * VÌ SAO không có role và is_active: nếu có, kẻ xấu chỉ cần thêm <input name="role" value="admin">
     * vào form đăng ký là thành admin (lỗ hổng mass assignment). Hai cột này chỉ được đổi bằng
     * cách gán trực tiếp ($user->is_active = false) trong code của admin.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'password',
    ];

    /**
     * Không bao giờ xuất ra khi chuyển model thành JSON/mảng.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            // Gán $user->password = '12345678' thì Laravel tự băm bằng bcrypt trước khi lưu
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Cột users.role chỉ có 2 giá trị: 'customer' (mặc định khi đăng ký) và 'admin'.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
