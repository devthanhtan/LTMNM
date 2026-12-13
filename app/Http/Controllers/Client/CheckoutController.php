<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\Client\CheckoutRequest;
use App\Models\Order;
use App\Services\CartService;
use App\Services\OrderService;
use Exception;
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
}
