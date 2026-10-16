<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\Client\CancelOrderRequest;
use App\Models\Order;
use App\Models\Review;
use App\Services\OrderService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Đơn hàng của tôi: lịch sử (lọc theo trạng thái), chi tiết + timeline, tự hủy đơn. · [TV3]
 * Quyền xem và hủy (đúng chủ đơn, đơn còn "Chờ xác nhận") kiểm tra bằng OrderPolicy ở đầu mỗi hàm.
 */
class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        // Tab đang chọn: giá trị lạ (?status=abc) không có trong Order::STATUSES thì coi như xem tất cả
        $status = $request->query('status');

        if (! is_string($status) || ! isset(Order::STATUSES[$status])) {
            $status = null;
        }

        $query = Order::where('user_id', $user->id)->with('items');

        if ($status !== null) {
            $query->where('status', $status);
        }

        $orders = $query->latest()->orderByDesc('id')->paginate(8)->withQueryString();

        // Số đơn theo từng trạng thái cho các tab: SELECT status, COUNT(*) ... GROUP BY status (như Lab 5)
        $counts = DB::table('orders')
            ->where('user_id', $user->id)
            ->select('status', DB::raw('COUNT(*) AS total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('client.account.orders.index', [
            'orders' => $orders,
            'counts' => $counts,
            'currentStatus' => $status,
        ]);
    }

    public function show(Request $request, Order $order): View
    {
        // Chỉ chủ đơn được xem: đổi mã đơn trên URL thành đơn của người khác thì nhận lỗi 403
        abort_unless($request->user()->can('view', $order), 403);

        // variant có thể null nếu biến thể đã bị xóa; khi đó dòng hàng hiển thị bằng dữ liệu snapshot
        $order->load(['items.variant.product', 'coupon']);

        // Đơn hoàn thành: sản phẩm nào khách đã đánh giá thì hiện "Đã đánh giá" thay cho nút "Viết đánh giá"
        $reviewedProductIds = [];

        if ($order->status === 'completed') {
            $productIds = [];

            foreach ($order->items as $item) {
                if ($item->variant !== null) {
                    $productIds[] = $item->variant->product_id;
                }
            }

            $reviewedProductIds = Review::where('user_id', $request->user()->id)
                ->whereIn('product_id', $productIds)
                ->pluck('product_id')
                ->all();
        }

        return view('client.account.orders.show', [
            'order' => $order,
            'reviewedProductIds' => $reviewedProductIds,
        ]);
    }

    public function cancel(CancelOrderRequest $request, Order $order, OrderService $orders): RedirectResponse
    {
        // Chỉ chủ đơn hủy được, và chỉ khi đơn còn "Chờ xác nhận"
        abort_unless($request->user()->can('cancel', $order), 403);

        try {
            // Tham số thứ 3 là true: khách tự hủy
            $orders->cancel($order, $request->input('cancelled_reason'), true);
        } catch (Exception $e) {
            return back()->withErrors(['cancelled_reason' => $e->getMessage()]);
        }

        return redirect()->route('account.orders.show', $order)
            ->with('success', "Đã hủy đơn {$order->code}. Sản phẩm trong đơn đã được hoàn lại kho.");
    }
}
