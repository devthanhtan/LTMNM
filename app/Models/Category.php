<?php

namespace App\Models;

use Database\Factories\CategoryFactory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    /** @use HasFactory<CategoryFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'slug',
        'parent_id',
        'image',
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

    /**
     * Danh mục cha (quan hệ tự tham chiếu: bảng categories trỏ về chính nó).
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id')->orderBy('sort_order')->orderBy('name');
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Danh mục gốc kèm danh mục con, dùng cho menu header, footer, menu điện thoại và cột bộ lọc.
     * with('children'): chỉ 2 câu truy vấn (1 lấy danh mục gốc, 1 lấy mọi danh mục con) dù có bao nhiêu danh mục.
     */
    public static function menu(): Collection
    {
        return self::whereNull('parent_id')
            ->with('children')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }

    /**
     * Id của chính danh mục này cộng id các danh mục con, để lọc "Áo" thì thấy cả "Áo sơ mi", "Áo thun".
     * Hệ thống chỉ có 2 cấp (cha > con) nên chỉ cần lấy 1 tầng con.
     */
    public function selfAndChildrenIds(): array
    {
        $ids = [$this->id];

        foreach ($this->children as $child) {
            $ids[] = $child->id;
        }

        return $ids;
    }

    /**
     * Đường dẫn đầy đủ của ảnh danh mục, chưa có ảnh thì dùng ảnh mặc định.
     */
    public function imageUrl(): string
    {
        return image_url($this->image);
    }
}
