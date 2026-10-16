<?php

namespace Tests\Feature\Http\Controllers\Admin;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Quản trị đổi trạng thái đơn theo đúng luồng. · [TV4]
 */
class OrderControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Đề bài: không cho nhảy cóc trạng thái, đơn "Chờ xác nhận" không chuyển thẳng sang "Đang giao".
     */
    public function test_rejects_skipping_a_step_in_the_flow(): void
    {
        $admin = User::factory()->admin()->create();
        $order = Order::factory()->create();

        $response = $this->actingAs($admin)->patch(route('admin.orders.status', $order), ['status' => 'shipping']);

        $response->assertSessionHasErrors(['status' => 'Không thể chuyển đơn từ “Chờ xác nhận” sang “Đang giao”.']);
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'pending']);
    }

    /**
     * Đề bài: đơn đã "Hoàn thành" không được quay lùi về trạng thái trước.
     */
    public function test_rejects_moving_completed_order_backwards(): void
    {
        $admin = User::factory()->admin()->create();
        $order = Order::factory()->completed()->create();

        $response = $this->actingAs($admin)->patch(route('admin.orders.status', $order), ['status' => 'pending']);

        $response->assertSessionHasErrors(['status' => 'Không thể chuyển đơn từ “Hoàn thành” sang “Chờ xác nhận”.']);
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'completed']);
    }
}
