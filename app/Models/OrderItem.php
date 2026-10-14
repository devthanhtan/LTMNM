<?php

namespace App\Models;

use Database\Factories\OrderItemFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    /** @use HasFactory<OrderItemFactory> */
    use HasFactory;

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'order_id',
        'product_variant_id',
        'product_name',
        'size',
        'color',
        'thumbnail',
        'price',
        'quantity',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'quantity' => 'integer',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Có thể trả về null nếu biến thể đã bị xóa; khi đó vẫn hiển thị bằng dữ liệu snapshot.
     */
    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }

    /**
     * Thành tiền của dòng hàng = đơn giá lúc đặt nhân số lượng.
     */
    public function lineTotal(): int
    {
        return $this->price * $this->quantity;
    }

    public function thumbnailUrl(): string
    {
        return image_url($this->thumbnail);
    }
}
