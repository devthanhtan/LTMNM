<?php

namespace App\Models;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    /**
     * Sản phẩm tạo trong số ngày này được gắn nhãn "NEW".
     */
    public const NEW_ARRIVAL_DAYS = 30;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'material',
        'price',
        'sale_price',
        'thumbnail',
        'is_featured',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            // Cột là DECIMAL(12,0); tiền Việt không có phần lẻ nên ép về số nguyên để PHP cộng trừ chính xác
            'price' => 'integer',
            'sale_price' => 'integer',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Ảnh theo thứ tự hiển thị; ảnh đứng đầu là ảnh đại diện.
     */
    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order')->orderBy('id');
    }

    /**
     * Biến thể sắp theo size rồi tới màu. Cột size kiểu ENUM('S', 'M', 'L', 'XL', 'Free') nên MySQL sắp
     * theo đúng thứ tự khai báo S, M, L, XL, Free chứ không sắp theo chữ cái.
     */
    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class)->orderBy('size')->orderBy('color');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Chỉ các đánh giá đang hiển thị (admin chưa ẩn), dùng ở trang chi tiết.
     */
    public function visibleReviews(): HasMany
    {
        return $this->reviews()->where('is_visible', true);
    }

    /**
     * Lấy các sản phẩm đang bán theo đúng thứ tự của mảng id, dùng cho "Bán chạy nhất" và "Bạn đã xem gần đây".
     * whereIn trả về theo thứ tự trong bảng nên phải xếp lại bằng vòng lặp theo mảng id.
     */
    public static function findInOrder(array $ids): Collection
    {
        // keyBy('id'): kết quả có khóa là id, tra $products[$id] không cần vòng lặp lồng nhau
        $products = self::where('is_active', true)
            ->whereIn('id', $ids)
            ->with('variants')
            ->get()
            ->keyBy('id');

        $result = [];

        foreach ($ids as $id) {
            if (isset($products[$id])) {
                $result[] = $products[$id];
            }
        }

        return collect($result);
    }

    /**
     * Còn ít nhất 1 biến thể có hàng. Cần nạp sẵn quan hệ variants.
     */
    public function isInStock(): bool
    {
        foreach ($this->variants as $variant) {
            if ($variant->stock > 0) {
                return true;
            }
        }

        return false;
    }

    /**
     * Đang giảm giá khi có giá sale và giá sale thấp hơn giá gốc.
     */
    public function isOnSale(): bool
    {
        return $this->sale_price !== null && $this->sale_price < $this->price;
    }

    /**
     * Giá khách thực trả: giá sale nếu đang giảm, ngược lại là giá gốc. Gọi: $product->finalPrice().
     */
    public function finalPrice(): int
    {
        if ($this->isOnSale()) {
            return $this->sale_price;
        }

        return $this->price;
    }

    /**
     * Phần trăm giảm, VD giá 500.000₫ còn 400.000₫ thì trả về 20.
     */
    public function discountPercent(): int
    {
        return discount_percent($this->price, $this->sale_price);
    }

    /**
     * Hàng mới: tạo trong NEW_ARRIVAL_DAYS ngày gần đây.
     */
    public function isNew(): bool
    {
        return $this->created_at !== null && $this->created_at->gte(now()->subDays(self::NEW_ARRIVAL_DAYS));
    }

    /**
     * Đường dẫn đầy đủ của ảnh đại diện, chưa có ảnh thì dùng ảnh mặc định.
     */
    public function thumbnailUrl(): string
    {
        return image_url($this->thumbnail);
    }
}
