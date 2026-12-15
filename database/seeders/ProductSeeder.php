<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Nạp 58 sản phẩm mặc định kèm 3 ảnh Cloudinary/sản phẩm và đầy đủ biến thể (gồm size giày 36–39)
     * từ database/seeders/data/catalog.php.
     */
    public function run(): void
    {
        $catalog = require __DIR__.'/data/catalog.php';
        $categoriesBySlug = Category::pluck('id', 'slug');

        foreach ($catalog['products'] as $index => $item) {
            $categoryId = $categoriesBySlug[$item['category']] ?? Category::value('id');
            $images = $item['images'] ?? [];

            $firstImagePath = null;

            if (isset($images[0])) {
                $firstImagePath = is_array($images[0]) ? $images[0]['path'] : $images[0];
            }

            $product = Product::create([
                'category_id' => $categoryId,
                'name' => $item['name'],
                'slug' => $item['slug'],
                'description' => $item['description'],
                'material' => $item['material'],
                'price' => $item['price'],
                'sale_price' => $item['sale_price'],
                'thumbnail' => $firstImagePath,
                'is_featured' => $item['is_featured'],
                'is_active' => true,
                'created_at' => now()->subDays(max(1, 75 - $index)),
                'updated_at' => now()->subDays(max(1, 75 - $index)),
            ]);

            foreach ($images as $order => $img) {
                $path = is_array($img) ? $img['path'] : $img;
                $imgColor = is_array($img) ? ($img['color'] ?? null) : null;

                ProductImage::create([
                    'product_id' => $product->id,
                    'path' => $path,
                    'color' => $imgColor,
                    'sort_order' => $order + 1,
                ]);
            }

            foreach ($item['variants'] as $variant) {
                ProductVariant::create([
                    'product_id' => $product->id,
                    'size' => $variant['size'],
                    'color' => $variant['color'],
                    'color_hex' => $variant['color_hex'],
                    'sku' => $variant['sku'],
                    'stock' => $variant['stock'],
                ]);
            }
        }
    }
}
