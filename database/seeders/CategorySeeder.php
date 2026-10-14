<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Nạp 9 danh mục gốc và các danh mục con mặc định (ảnh Cloudinary) từ database/seeders/data/catalog.php.
     */
    public function run(): void
    {
        $catalog = require __DIR__.'/data/catalog.php';

        foreach ($catalog['categories'] as $root) {
            $parent = Category::create([
                'name' => $root['name'],
                'slug' => $root['slug'],
                'image' => $root['image'],
                'sort_order' => $root['sort_order'],
            ]);

            foreach ($root['children'] as $child) {
                Category::create([
                    'name' => $child['name'],
                    'slug' => $child['slug'],
                    'parent_id' => $parent->id,
                    'image' => $child['image'],
                    'sort_order' => $child['sort_order'],
                ]);
            }
        }
    }
}
