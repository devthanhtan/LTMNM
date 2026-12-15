<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\Client\CheckoutRequest;
use App\Models\Order;
use App\Services\CartService;
use App\Services\OrderService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Thanh toán và trang đặt hàng thành công. Cần đăng nhập (middleware auth ở route). · [TV3]
 */
class CheckoutController extends Controller
{
    public function index(Request $request, CartService $cart): View|RedirectResponse
    {
        $summary = $cart->summary();

        if ($summary['lines']->isEmpty()) {
            // Giữ lại thông báo lỗi cụ thể nếu vừa bị đẩy về từ store() do món cuối hết hàng/bị ẩn
            if ($request->session()->has('errors')) {
                $firstError = $request->session()->get('errors')->first();

                return redirect()->route('cart.index')->with('error', $firstError);
            }

            if ($summary['notices'] !== []) {
                return redirect()->route('cart.index')->with('info', $summary['notices'][0]);
            }

            return redirect()->route('cart.index')
                ->with('info', 'Giỏ hàng đang trống, bạn chọn vài món xinh rồi quay lại thanh toán nhé.');
        }

        return view('client.checkout.index', [
            'cart' => $summary,
            'user' => $request->user(),
            'paymentMethods' => Order::PAYMENT_METHODS,
            // Mã chống đặt trùng: mỗi lần mở trang một mã mới, khách gửi lại form nhiều lần thì cùng một mã (xem OrderService::place)
            'checkoutToken' => Str::random(40),
        ]);
    }

    public function store(CheckoutRequest $request, OrderService $orders): RedirectResponse
    {
        try {
            $order = $orders->place($request->user(), $request->validated());
        } catch (Exception $e) {
            // Hết hàng, mã hết lượt... ngay lúc đặt: quay lại trang thanh toán, giữ nguyên thông tin khách đã nhập
            return back()->withErrors(['cart' => $e->getMessage()])->withInput();
        }

        if ($order->payment_method === 'bank_transfer') {
            return redirect()->route('checkout.success', $order)
                ->with('info', "Đơn {$order->code} đã được giữ chỗ. Vui lòng quét mã VietQR bên dưới để hoàn tất thanh toán.");
        }

        return redirect()->route('checkout.success', $order)
            ->with('success', "Đặt hàng thành công! Bloomie đã nhận đơn {$order->code}.");
    }

    public function success(Request $request, Order $order): View
    {
        // Chỉ chủ đơn được xem: OrderPolicy::view trả về false thì báo lỗi 403
        abort_unless($request->user()->can('view', $order), 403);

        $order->load(['items', 'coupon']);

        return view('client.checkout.success', ['order' => $order]);
    }

    /**
     * API nhỏ để trang chờ quét mã QR tự kiểm tra xem Bloomie đã xác nhận nhận tiền chưa.
     */
    public function paymentStatus(Request $request, Order $order): JsonResponse
    {
        abort_unless($request->user()->can('view', $order), 403);

        return response()->json([
            'is_paid' => (bool) $order->is_paid,
            'status' => $order->status,
        ]);
    }
}
