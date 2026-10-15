<?php

namespace Tests\Feature\Http\Controllers\Client;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Trang chủ. · [TV2]
 */
class HomeControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Đề bài: trang chủ mở được với mã 200 và hiện sản phẩm mới.
     */
    public function test_home_page_returns_200_and_lists_new_arrivals(): void
    {
        $product = Product::factory()->create(['name' => 'Đầm lụa hai dây dáng suông']);
        ProductVariant::factory()->create(['product_id' => $product->id]);

        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('Đầm lụa hai dây dáng suông');
        $response->assertSee(route('products.show', $product));
    }
}
