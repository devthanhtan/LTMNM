<?php

namespace App\Models;

use Database\Factories\ProductVariantFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductVariant extends Model
{
    /** @use HasFactory<ProductVariantFactory> */
    use HasFactory;

    /**
     * Thứ tự size chuẩn, khớp với ENUM của cột size.
     */
    public const SIZES = ['S', 'M', 'L', 'XL', 'Free', '36', '37', '38', '39'];

    /**
     * Tồn kho dưới ngưỡng này bị coi là sắp hết hàng (thẻ thống kê dashboard: stock < 5).
     */
    public const LOW_STOCK_THRESHOLD = 5;

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'product_id',
        'size',
        'color',
        'color_hex',
        'sku',
        'stock',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'stock' => 'integer',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Còn hàng nhưng ít (1 đến 4 sản phẩm): hiện dòng "Chỉ còn 3 sản phẩm" ở trang chi tiết.
     */
    public function isRunningLow(): bool
    {
        return $this->stock > 0 && $this->stock < self::LOW_STOCK_THRESHOLD;
    }

    public function isOutOfStock(): bool
    {
        return $this->stock <= 0;
    }

    /**
     * Nhãn ngắn gọn, VD "M / Hồng phấn".
     */
    public function label(): string
    {
        return $this->size.' / '.$this->color;
    }
}
