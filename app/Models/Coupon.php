<?php

namespace App\Models;

use Database\Factories\CouponFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Coupon extends Model
{
    /** @use HasFactory<CouponFactory> */
    use HasFactory;

    public $timestamps = false;

    /**
     * Loại mã giảm giá, khóa là chuỗi lưu trong cột coupons.type.
     */
    public const TYPES = [
        'percent' => 'Giảm theo phần trăm',
        'fixed' => 'Giảm số tiền cố định',
    ];

    /**
     * Không có used_count: số lượt đã dùng chỉ được tăng bởi OrderService khi đặt hàng
     * (bằng increment() trong transaction), không cho admin hay form nào gán thẳng.
     *
     * @var list<string>
     */
    protected $fillable = [
        'code',
        'type',
        'value',
        'max_discount',
        'min_order',
        'max_uses',
        'starts_at',
        'expires_at',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'value' => 'integer',
            'max_discount' => 'integer',
            'min_order' => 'integer',
            'max_uses' => 'integer',
            'used_count' => 'integer',
            'starts_at' => 'datetime',
            'expires_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Kiểm tra mã có dùng được cho đơn có tạm tính $subtotal không. · [TV3]
     * Trả về null nếu dùng được, ngược lại trả về câu giải thích tiếng Việt để báo cho khách.
     * Thứ tự kiểm tra: còn bật, đã tới ngày bắt đầu, chưa hết hạn, còn lượt, đủ giá trị đơn tối thiểu.
     * Điều kiện "mã có tồn tại" do nơi gọi kiểm tra trước, vì mã không tồn tại thì chưa có đối tượng Coupon.
     *
     * Dùng ở 2 thời điểm: lúc khách bấm "Áp dụng" (CartService) và lúc bấm "Đặt hàng" (OrderService kiểm tra
     * lại lần cuối), vì từ lúc áp mã tới lúc đặt hàng mã có thể đã hết lượt hoặc hết hạn.
     */
    public function checkUsable(int $subtotal): ?string
    {
        if (! $this->is_active) {
            return 'Mã giảm giá này đã ngừng áp dụng.';
        }

        if ($this->starts_at !== null && $this->starts_at->isFuture()) {
            return 'Mã giảm giá chưa tới ngày áp dụng, bắt đầu từ '.$this->starts_at->format('d/m/Y').'.';
        }

        if ($this->expires_at !== null && $this->expires_at->isPast()) {
            return 'Mã giảm giá đã hết hạn từ ngày '.$this->expires_at->format('d/m/Y').'.';
        }

        if (! $this->hasUsesLeft()) {
            return 'Mã giảm giá đã hết lượt sử dụng.';
        }

        if ($subtotal < $this->min_order) {
            return 'Đơn hàng cần tối thiểu '.format_vnd($this->min_order).' để dùng mã này, bạn mua thêm '
                .format_vnd($this->min_order - $subtotal).' nhé.';
        }

        return null;
    }

    /**
     * Mô tả ngắn hiện cạnh mã đã áp dụng, VD "Giảm 10%, tối đa 100.000₫, đơn từ 300.000₫".
     */
    public function label(): string
    {
        if ($this->type === 'percent') {
            $text = 'Giảm '.$this->value.'%';

            if ($this->max_discount !== null) {
                $text .= ', tối đa '.format_vnd($this->max_discount);
            }
        } else {
            $text = 'Giảm '.format_vnd($this->value);
        }

        if ($this->min_order > 0) {
            $text .= ', đơn từ '.format_vnd($this->min_order);
        }

        return $text;
    }

    /**
     * Số tiền được giảm cho một tạm tính. Hàm này chỉ TÍNH TOÁN, gọi sau khi checkUsable() đã trả về null.
     */
    public function calculateDiscount(int $subtotal): int
    {
        if ($this->type === 'percent') {
            $discount = intdiv($subtotal * $this->value, 100);

            // Mã phần trăm có thể giới hạn số tiền giảm tối đa
            if ($this->max_discount !== null) {
                $discount = min($discount, $this->max_discount);
            }
        } else {
            $discount = $this->value;
        }

        // Không bao giờ giảm nhiều hơn tiền hàng, tránh tổng tiền bị âm
        return max(0, min($discount, $subtotal));
    }

    public function hasUsesLeft(): bool
    {
        return $this->max_uses === null || $this->used_count < $this->max_uses;
    }
}
