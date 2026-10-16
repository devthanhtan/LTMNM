<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\Order;
use App\Models\ProductVariant;
use App\Models\User;
use Exception;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Đặt hàng và hủy đơn. · [TV3]
 *
 * Hai thao tác này đổi CÙNG LÚC nhiều bảng (orders, order_items, product_variants.stock, coupons.used_count),
 * nên mỗi thao tác chạy trong một DB::transaction(): hoặc mọi thay đổi cùng được lưu, hoặc không thay đổi nào
 * được lưu. Không bao giờ có đơn hàng được tạo mà tồn kho chưa bị trừ, hay tồn kho bị trừ mà không có đơn.
 *
 * Lỗi nghiệp vụ báo bằng throw new Exception('câu tiếng Việt'). Lỗi ném ra bên trong DB::transaction() thì
 * Laravel tự ROLLBACK (hủy mọi thay đổi đã làm) rồi ném tiếp ra ngoài để controller bắt bằng try/catch.
 */
class OrderService
{
    public function __construct(private CartService $cart) {}

    /**
     * Tạo đơn từ giỏ hàng hiện tại, trừ tồn kho, tăng lượt dùng mã giảm giá, rồi xóa giỏ.
     * $shipping là dữ liệu đã qua CheckoutRequest: receiver_name, phone, address, note, payment_method.
     *
     * @throws Exception giỏ trống, sản phẩm hết hàng, mã giảm giá không còn dùng được
     */
    public function place(User $user, array $shipping): Order
    {
        $items = $this->cart->items();

        if ($items === []) {
            throw new Exception('Giỏ hàng của bạn đang trống.');
        }

        $couponCode = $this->cart->couponCode();

        $order = DB::transaction(function () use ($user, $shipping, $items, $couponCode) {
            // SELECT ... FOR UPDATE: khóa các dòng biến thể tới khi transaction kết thúc.
            // VÌ SAO: 2 khách cùng bấm đặt món cuối cùng thì khách sau phải CHỜ ở câu lệnh này tới khi khách trước
            // xong, rồi mới đọc được tồn kho đã bị trừ, nên không thể cùng mua 1 chiếc (race condition) làm tồn kho âm.
            // orderBy('id'): mọi giao dịch khóa các dòng theo cùng một thứ tự, tránh 2 giỏ chéo nhau khóa chờ nhau (deadlock).
            $variants = ProductVariant::with('product')
                ->whereIn('id', array_keys($items))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $lines = $this->buildLines($items, $variants);

            $subtotal = 0;

            foreach ($lines as $line) {
                $subtotal += $line['price'] * $line['quantity'];
            }

            $coupon = $this->lockCoupon($couponCode, $subtotal);
            $discount = 0;
            $couponId = null;

            if ($coupon !== null) {
                $discount = $coupon->calculateDiscount($subtotal);
                $couponId = $coupon->id;
            }

            $shippingFee = $this->cart->shippingFeeFor($subtotal - $discount);

            // Tiền do server tự tính lại từ giá trong CSDL, không lấy con số nào trình duyệt gửi lên
            $order = $user->orders()->create([
                'code' => Order::generateCode(),
                'receiver_name' => $shipping['receiver_name'],
                'phone' => $shipping['phone'],
                'address' => $shipping['address'],
                'note' => $shipping['note'] ?? null,
                'payment_method' => $shipping['payment_method'],
                'subtotal' => $subtotal,
                'discount' => $discount,
                'shipping_fee' => $shippingFee,
                'total' => $subtotal - $discount + $shippingFee,
                'coupon_id' => $couponId,
            ]);

            foreach ($lines as $line) {
                $order->items()->create($line);

                // UPDATE product_variants SET stock = stock - ? WHERE id = ?
                $variants[$line['product_variant_id']]->decrement('stock', $line['quantity']);
            }

            if ($coupon !== null) {
                $coupon->increment('used_count');
            }

            return $order;
        });

        $this->cart->clear();

        return $order;
    }

    /**
     * Hủy đơn, hoàn lại tồn kho và lượt dùng mã giảm giá.
     *
     * $byCustomer = true: khách tự hủy, chỉ được khi đơn còn "Chờ xác nhận".
     * $byCustomer = false: quản trị viên hủy, theo luồng Order::canChangeTo().
     *
     * @throws Exception đơn đã qua bước được phép hủy
     */
    public function cancel(Order $order, string $reason, bool $byCustomer = false): Order
    {
        return DB::transaction(function () use ($order, $reason, $byCustomer) {
            // Đọc lại đơn và khóa dòng đơn: bấm "Hủy" 2 lần liên tiếp, hoặc khách hủy đúng lúc admin xác nhận,
            // thì request sau phải chờ rồi thấy trạng thái mới, không hoàn kho 2 lần
            $order = Order::with('items')->lockForUpdate()->findOrFail($order->id);

            if ($byCustomer && $order->status !== 'pending') {
                throw new Exception('Đơn hàng đã được xác nhận nên không tự hủy được nữa. Bạn gọi hotline '.config('shop.hotline').' để Bloomie hỗ trợ nhé.');
            }

            if (! $byCustomer && ! $order->canChangeTo('cancelled')) {
                throw new Exception('Không thể hủy đơn đang ở trạng thái “'.$order->statusLabel().'”.');
            }

            $order->status = 'cancelled';
            $order->cancelled_reason = $reason;
            $order->save();

            foreach ($order->items as $item) {
                // Biến thể đã bị xóa (product_variant_id = null) thì không còn chỗ để hoàn kho
                if ($item->product_variant_id !== null) {
                    ProductVariant::where('id', $item->product_variant_id)->increment('stock', $item->quantity);
                }
            }

            if ($order->coupon_id !== null) {
                // Trả lại lượt dùng: đơn đã hủy thì không tính là đã dùng mã
                Coupon::where('id', $order->coupon_id)->where('used_count', '>', 0)->decrement('used_count');
            }

            return $order;
        });
    }

    /**
     * Quản trị viên đổi trạng thái đơn. · [TV4 bổ sung, Giai đoạn 5]
     *
     * Luồng kiểm tra ở SERVER bằng Order::canChangeTo(): dù ai sửa HTML để gửi trạng thái sai luồng
     * (VD từ "Đang giao" quay về "Chờ xác nhận") cũng bị chặn, không chỉ dựa vào việc ẩn nút trên giao diện.
     * Chuyển sang "Đã hủy" thì đi qua cancel() để hoàn kho và trả lượt mã giảm giá.
     *
     * @throws Exception chuyển sai luồng
     */
    public function changeStatus(Order $order, string $next, ?string $reason = null): Order
    {
        if ($next === 'cancelled') {
            return $this->cancel($order, $reason ?? 'Quản trị viên hủy đơn.');
        }

        if (! $order->canChangeTo($next)) {
            throw new Exception('Không thể chuyển đơn từ “'.$order->statusLabel().'” sang “'.Order::STATUSES[$next]['label'].'”.');
        }

        $order->status = $next;

        // Đơn COD hoàn thành nghĩa là shipper đã thu tiền khi giao, nên coi như đã thanh toán
        if ($next === 'completed') {
            $order->is_paid = true;
        }

        $order->save();

        return $order;
    }

    /**
     * Quản trị viên xác nhận đã nhận tiền (đối chiếu sao kê chuyển khoản với nội dung là mã đơn). · [TV4 bổ sung]
     *
     * @throws Exception đơn đã hủy hoặc đã thanh toán
     */
    public function markPaid(Order $order): Order
    {
        if ($order->status === 'cancelled') {
            throw new Exception('Đơn đã hủy nên không đánh dấu thanh toán được.');
        }

        if ($order->is_paid) {
            throw new Exception('Đơn này đã được đánh dấu thanh toán từ trước.');
        }

        $order->is_paid = true;
        $order->save();

        return $order;
    }

    /**
     * Kiểm tra từng dòng giỏ với tồn kho ĐANG BỊ KHÓA và chụp lại thông tin sản phẩm (snapshot) cho order_items.
     * Gặp dòng có vấn đề đầu tiên thì báo lỗi ngay; khách sửa giỏ xong bấm "Đặt hàng" lại.
     *
     * VÌ SAO lưu snapshot tên, size, màu, ảnh, giá: sau này admin đổi giá hoặc xóa sản phẩm thì hóa đơn cũ vẫn đúng.
     *
     * @throws Exception sản phẩm ngừng bán hoặc không đủ hàng
     */
    private function buildLines(array $items, Collection $variants): array
    {
        $lines = [];

        foreach ($items as $variantId => $quantity) {
            $variant = $variants->get($variantId);

            if ($variant === null || ! $variant->product->is_active) {
                throw new Exception('Một sản phẩm trong giỏ đã ngừng bán.');
            }

            $name = $variant->product->name.' ('.$variant->label().')';

            if ($variant->isOutOfStock()) {
                throw new Exception($name.' vừa hết hàng.');
            }

            if ($quantity > $variant->stock) {
                throw new Exception($name.' chỉ còn '.$variant->stock.' sản phẩm.');
            }

            $lines[] = [
                'product_variant_id' => $variant->id,
                'product_name' => $variant->product->name,
                'size' => $variant->size,
                'color' => $variant->color,
                'thumbnail' => $variant->product->thumbnail,
                'price' => $variant->product->finalPrice(),
                'quantity' => $quantity,
            ];
        }

        return $lines;
    }

    /**
     * Khóa dòng mã giảm giá rồi kiểm tra lại: 2 đơn cùng dùng lượt cuối cùng của mã thì đơn sau phải chờ,
     * sau đó thấy mã đã hết lượt. Không có mã thì trả về null.
     *
     * @throws Exception mã không còn tồn tại hoặc không còn dùng được
     */
    private function lockCoupon(?string $code, int $subtotal): ?Coupon
    {
        if ($code === null) {
            return null;
        }

        $coupon = Coupon::where('code', $code)->lockForUpdate()->first();

        if ($coupon === null) {
            throw new Exception('Mã giảm giá '.$code.' không còn tồn tại.');
        }

        $problem = $coupon->checkUsable($subtotal);

        if ($problem !== null) {
            throw new Exception($problem);
        }

        return $coupon;
    }
}
