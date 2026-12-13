<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateOrderStatusRequest;
use App\Models\Order;
use App\Services\OrderService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Quản lý đơn hàng: lọc, xem chi tiết, chuyển trạng thái đúng luồng, xác nhận thanh toán, in hóa đơn. · [TV4]
 */
class OrderController extends Controller
{
    public function __construct(private OrderService $orders) {}

    public function index(Request $request): View
    {
        // Đọc bộ lọc trên URL. Giá trị lạ (VD ?status=abc) bị bỏ qua; $filters chỉ giữ bộ lọc hợp lệ để view chọn sẵn
        $filters = [];
        // with('items'): nạp sẵn dòng hàng để đếm số sản phẩm của từng đơn mà không truy vấn thêm
        $query = Order::with(['user', 'items']);

        $status = $request->query('status');

        if (is_string($status) && isset(Order::STATUSES[$status])) {
            $filters['status'] = $status;
            $query->where('status', $status);
        }

        $payment = $request->query('payment');

        if (is_string($payment) && isset(Order::PAYMENT_METHODS[$payment])) {
            $filters['payment'] = $payment;
            $query->where('payment_method', $payment);
        }

        $code = $request->query('code');

        if (is_string($code)) {
            $filters['code'] = $code;
            $query->where('code', 'like', '%'.$code.'%');
        }

        // Ô ngày gửi dạng 2026-10-16. So sánh với 00:00:00 của ngày bắt đầu và 23:59:59 của ngày kết thúc
        $from = $request->query('from');

        if (is_string($from) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $from)) {
            $filters['from'] = $from;
            $query->where('created_at', '>=', $from.' 00:00:00');
        }

        $to = $request->query('to');

        if (is_string($to) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $to)) {
            $filters['to'] = $to;
            $query->where('created_at', '<=', $to.' 23:59:59');
        }

        // Số đơn từng trạng thái cho các tab: SELECT status, COUNT(*) AS total FROM orders GROUP BY status
        $counts = DB::table('orders')
            ->select('status', DB::raw('COUNT(*) AS total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.orders.index', [
            'orders' => $query->latest()->orderByDesc('id')->paginate(15)->withQueryString(),
            'counts' => $counts,
            'filters' => $filters,
        ]);
    }

    public function show(Order $order): View
    {
        $order->load(['items.variant.product', 'user', 'coupon']);

        return view('admin.orders.show', ['order' => $order]);
    }

    public function updateStatus(UpdateOrderStatusRequest $request, Order $order): RedirectResponse
    {
        try {
            $order = $this->orders->changeStatus($order, $request->input('status'), $request->input('cancelled_reason'));
        } catch (Exception $e) {
            // Chuyển sai luồng (VD từ "Hoàn thành" quay về "Chờ xác nhận"): báo lỗi, trạng thái đơn giữ nguyên
            return back()->withErrors(['status' => $e->getMessage()]);
        }

        $message = "Đơn {$order->code} đã chuyển sang “{$order->statusLabel()}”.";

        // Hủy đơn khách đã trả tiền: nhắc nhân viên hoàn tiền
        if ($order->needsRefund()) {
            $message .= ' Khách đã thanh toán '.format_vnd($order->total).', nhớ hoàn tiền cho khách.';
        }

        return back()->with('success', $message);
    }

    public function markPaid(Order $order): RedirectResponse
    {
        try {
            $this->orders->markPaid($order);
        } catch (Exception $e) {
            return back()->withErrors(['is_paid' => $e->getMessage()]);
        }

        return back()->with('success', "Đã xác nhận đơn {$order->code} đã thanh toán.");
    }

    /**
     * Trang in hóa đơn riêng (không có menu quản trị), định dạng in bằng CSS @media print.
     */
    public function print(Order $order): View
    {
        $order->load(['items', 'user', 'coupon']);

        return view('admin.orders.print', ['order' => $order]);
    }
}
