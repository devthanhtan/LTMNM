<?php

namespace Tests\Feature\Http\Controllers\Client;

use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Khách tự hủy đơn hàng. · [TV3]
 */
class OrderControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Đề bài: khách hủy đơn đang chờ xác nhận thì đơn chuyển sang "Đã hủy",
     * số lượng trong đơn được cộng trả lại kho và mã giảm giá được trả lại một lượt dùng.
     */
    public function test_cancelling_pending_order_restores_stock_and_coupon_usage(): void
    {
        $customer = User::factory()->create();
        $variant = ProductVariant::factory()->create(['stock' => 3]);
        $coupon = Coupon::factory()->create(['used_count' => 1]);
        $order = Order::factory()->create(['user_id' => $customer->id, 'coupon_id' => $coupon->id]);
        // Đơn có một dòng hàng: 2 cái của biến thể trên
        OrderItem::factory()->forVariant($variant, 2)->create(['order_id' => $order->id]);

        $response = $this->actingAs($customer)->post(route('account.orders.cancel', $order), [
            'cancelled_reason' => 'Đặt nhầm sản phẩm, muốn lấy size L',
        ]);

        $response->assertRedirect(route('account.orders.show', $order));
        $response->assertSessionHas('success', "Đã hủy đơn {$order->code}. Sản phẩm trong đơn đã được hoàn lại kho.");
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'cancelled',
            'cancelled_reason' => 'Đặt nhầm sản phẩm, muốn lấy size L',
        ]);
        // Tồn kho 3 cộng 2 cái hoàn lại thành 5; lượt dùng mã giảm từ 1 về 0
        $this->assertSame(5, $variant->fresh()->stock);
        $this->assertSame(0, $coupon->fresh()->used_count);
    }
}
