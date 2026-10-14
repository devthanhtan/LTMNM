<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    public function definition(): array
    {
        $name = 'Danh mục '.fake()->unique()->numberBetween(1, 99999);

        return [
            'name' => $name,
            // Slug là đoạn URL không dấu, VD "Danh mục 12" thành "danh-muc-12"
            'slug' => Str::slug($name),
            'parent_id' => null,
            'image' => null,
            'sort_order' => 0,
        ];
    }
}
