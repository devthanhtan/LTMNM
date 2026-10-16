<?php

namespace Tests\Feature\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Quyền vào khu vực quản trị. · [TV4]
 */
class DashboardControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Đề bài: tài khoản khách hàng đã đăng nhập vẫn bị middleware admin chặn với mã 403.
     */
    public function test_customer_gets_403_on_admin_dashboard(): void
    {
        $customer = User::factory()->create();

        $response = $this->actingAs($customer)->get(route('admin.dashboard'));

        $response->assertStatus(403);
    }
}
