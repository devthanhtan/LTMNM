<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\Client\AddToCartRequest;
use App\Http\Requests\Client\ApplyCouponRequest;
use App\Http\Requests\Client\UpdateCartItemRequest;
use App\Models\ProductVariant;
use App\Services\CartService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Giỏ hàng: trang /gio-hang và các form thêm, đổi số lượng, xóa, áp mã giảm giá. · [TV3]
 *
 * Mọi form xử lý xong thì quay lại trang trước kèm thông báo flash. Lỗi nghiệp vụ (hết hàng, mã sai...)
 * do CartService ném Exception; controller bắt bằng try/catch rồi đưa câu lỗi về dưới ô tương ứng của form.
 * Riêng nút "Thêm vào giỏ" ở trang chi tiết có thể được cart.js gửi bằng fetch: khi đó trả JSON để trang không tải lại.
 */
class CartController extends Controller
{
    public function __construct(private CartService $cart) {}

    public function index(): View
    {
        return view('client.cart.index', ['cart' => $this->cart->summary()]);
    }

    public function store(AddToCartRequest $request): JsonResponse|RedirectResponse
    {
        $variant = ProductVariant::with('product')->findOrFail($request->input('product_variant_id'));

        try {
            $this->cart->add($variant, (int) $request->input('quantity'));
        } catch (Exception $e) {
            // fetch của cart.js gửi kèm header Accept: application/json nên expectsJson() là true:
            // trả mã 422 kèm câu lỗi để cart.js hiện ngay dưới nút
            if ($request->expectsJson()) {
                return response()->json(['message' => $e->getMessage()], 422);
            }

            return back()->withErrors(['quantity' => $e->getMessage()])->withInput();
        }

        $message = "Đã thêm {$variant->product->name} ({$variant->label()}) vào giỏ.";

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message,
                'count' => $this->cart->count(),
            ]);
        }

        return back()->with('success', $message);
    }

    public function update(UpdateCartItemRequest $request, int $variant): RedirectResponse
    {
        $productVariant = ProductVariant::with('product')->find($variant);

        // Biến thể vừa bị quản trị viên xóa: bỏ khỏi giỏ thay vì báo lỗi 404 khó hiểu
        if ($productVariant === null) {
            $this->cart->remove($variant);

            return back()->with('warning', 'Sản phẩm đã ngừng bán nên Bloomie đã bỏ ra khỏi giỏ.');
        }

        try {
            $this->cart->update($productVariant, (int) $request->input('quantity'));
        } catch (Exception $e) {
            return back()->withErrors(['quantity' => $e->getMessage()]);
        }

        return back()->with('success', 'Đã cập nhật số lượng.');
    }

    public function destroy(int $variant): RedirectResponse
    {
        $this->cart->remove($variant);

        return back()->with('success', 'Đã xóa sản phẩm khỏi giỏ.');
    }

    public function applyCoupon(ApplyCouponRequest $request): RedirectResponse
    {
        try {
            $coupon = $this->cart->applyCoupon($request->input('coupon_code'));
        } catch (Exception $e) {
            // Khóa lỗi coupon_code trùng tên ô nhập mã nên câu lỗi hiện ngay dưới ô đó
            return back()->withErrors(['coupon_code' => $e->getMessage()])->withInput();
        }

        return back()->with('success', "Đã áp dụng mã {$coupon->code}.");
    }

    public function removeCoupon(): RedirectResponse
    {
        $this->cart->removeCoupon();

        return back()->with('success', 'Đã bỏ mã giảm giá.');
    }
}
