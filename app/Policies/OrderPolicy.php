<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

/**
 * Quyền của KHÁCH HÀNG với đơn hàng. · [TV1]
 *
 * Laravel tự tìm policy này cho model Order theo quy ước tên (App\Models\Order và App\Policies\OrderPolicy),
 * nên không cần đăng ký thủ công. Mỗi hàm trả về true (được phép) hoặc false (không được phép).
 * Dùng trong controller: abort_unless($request->user()->can('view', $order), 403);
 * trong Blade: @can('cancel', $order) ... @endcan.
 *
 * Quản trị viên xem đơn qua khu vực /admin (đã có middleware admin), không đi qua policy này.
 */
class OrderPolicy
{
    /**
     * Khách chỉ xem được đơn của chính mình: cột user_id của đơn phải là id người đang đăng nhập.
     * Đổi mã đơn trên URL thành mã của người khác thì nhận lỗi 403.
     */
    public function view(User $user, Order $order): bool
    {
        return $order->user_id === $user->id;
    }

    /**
     * Khách chỉ tự hủy được đơn của mình khi đơn còn "Chờ xác nhận" và CHƯA thanh toán.
     * Đơn đã chuyển khoản mà hủy thì phải hoàn tiền, việc này do nhân viên làm nên khách gọi hotline.
     */
    public function cancel(User $user, Order $order): bool
    {
        return $order->user_id === $user->id && $order->status === 'pending' && ! $order->is_paid;
    }
}
