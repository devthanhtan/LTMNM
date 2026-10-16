<?php

namespace Tests\Feature\Http\Controllers\Client;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Thanh toán và đặt hàng. · [TV3]
 */
class CheckoutControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Đề bài: khách chưa đăng nhập mở trang thanh toán thì bị chuyển sang trang đăng nhập.
     */
    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get(route('checkout.index'));

        $response->assertRedirect(route('login'));
    }

    /**
     * Đề bài: đặt hàng thành công thì tạo đơn, lưu chi tiết đơn, trừ tồn kho và xóa giỏ hàng.
     */
    public function test_places_order_decrements_stock_and_clears_cart(): void
    {
        $customer = User::factory()->create();
        $variant = $this->createVariant(300000, 5);

        // Giỏ hàng lưu trong session dạng [id biến thể => số lượng]: mua 2 cái
        $response = $this->actingAs($customer)
            ->withSession(['cart' => [$variant->id => 2]])
            ->post(route('checkout.store'), $this->shippingData());

        $this->assertDatabaseCount('orders', 1);
        $order = Order::first();
        $response->assertRedirect(route('checkout.success', $order));
        $response->assertSessionMissing('cart');
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'user_id' => $customer->id,
            'receiver_name' => 'Trần Thu Hà',
            'phone' => '0938111222',
            'subtotal' => 600000,
            'discount' => 0,
            'shipping_fee' => 0,
            'total' => 600000,
            'payment_method' => 'cod',
            'status' => 'pending',
        ]);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_variant_id' => $variant->id,
            'product_name' => 'Đầm thử nghiệm',
            'size' => 'M',
            'color' => 'Hồng phấn',
            'price' => 300000,
            'quantity' => 2,
        ]);
        // fresh() đọc lại biến thể từ CSDL: tồn kho 5 trừ 2 còn 3
        $this->assertSame(3, $variant->fresh()->stock);
    }

    /**
     * Đề bài: đặt nhiều hơn số còn trong kho thì báo lỗi, không tạo đơn và không trừ kho.
     */
    public function test_rejects_quantity_above_stock_without_creating_order(): void
    {
        $variant = $this->createVariant(300000, 1);

        // from() giả lập khách đang đứng ở trang thanh toán, để back() quay về đúng trang này
        $response = $this->actingAs(User::factory()->create())
            ->withSession(['cart' => [$variant->id => 2]])
            ->from(route('checkout.index'))
            ->post(route('checkout.store'), $this->shippingData());

        $response->assertRedirect(route('checkout.index'));
        $response->assertSessionHasErrors(['cart' => 'Đầm thử nghiệm (M / Hồng phấn) chỉ còn 1 sản phẩm.']);
        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(1, $variant->fresh()->stock);
    }

    /**
     * Thông tin giao hàng hợp lệ, dùng chung cho các test đặt hàng.
     */
    private function shippingData(): array
    {
        return [
            'receiver_name' => 'Trần Thu Hà',
            'phone' => '0938111222',
            'address' => '12 Nguyễn Huệ, Phường Sài Gòn, TP. Hồ Chí Minh',
            'note' => 'Gọi trước khi giao',
            'payment_method' => 'cod',
        ];
    }

    /**
     * Tạo sản phẩm "Đầm thử nghiệm" có một biến thể size M, màu Hồng phấn.
     */
    private function createVariant(int $price, int $stock): ProductVariant
    {
        $product = Product::factory()->create(['name' => 'Đầm thử nghiệm', 'price' => $price]);

        return ProductVariant::factory()->create([
            'product_id' => $product->id,
            'size' => 'M',
            'color' => 'Hồng phấn',
            'stock' => $stock,
        ]);
    }
}
