<?php

namespace App\Models;

use Database\Factories\ProductImageFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductImage extends Model
{
    /** @use HasFactory<ProductImageFactory> */
    use HasFactory;

    /**
     * Bảng product_images không có created_at, updated_at (đúng thiết kế CSDL),
     * nên phải báo để Eloquent không cố ghi 2 cột này.
     */
    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'product_id',
        'path',
        'color',
        'sort_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Đường dẫn đầy đủ của ảnh: link http giữ nguyên, file tải lên thì thêm địa chỉ website phía trước.
     */
    public function url(): string
    {
        return image_url($this->path);
    }
}
