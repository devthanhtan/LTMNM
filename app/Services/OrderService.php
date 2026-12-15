<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\Order;
use App\Models\ProductVariant;
use App\Models\User;
use Exception;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\UniqueConstraintViolationException;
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
     * $shipping là dữ liệu đã qua CheckoutRequest: receiver_name, phone, address, note, payment_method, checkout_token.
     *
     * Chống đặt trùng: khách bấm "Đặt hàng", mạng lag nên bấm F5 hoặc đặt lại ở tab khác thì các request đều mang
     * CÙNG một checkout_token (mã sinh ra khi mở trang thanh toán). Chỉ request đầu tạo đơn; request sau nhận lại
     * chính đơn đó, không tạo đơn thứ 2 và không trừ kho lần nữa.
     *
     * @throws Exception giỏ trống, sản phẩm hết hàng, mã giảm giá không còn dùng được
     */
    public function place(User $user, array $shipping): Order
    {
        $token = $shipping['checkout_token'] ?? null;

        // Request trước đã đặt xong (giỏ đã bị xóa) rồi khách mới gửi lại form: trả lại đơn đã tạo
        $placedOrder = $this->findPlacedOrder($user, $token);

        if ($placedOrder !== null) {
            $this->cart->clear();

            return $placedOrder;
        }

        $items = $this->cart->items();

        if ($items === []) {
            throw new Exception('Giỏ hàng của bạn đang trống.');
        }

        $couponCode = $this->cart->couponCode();

        try {
            $order = DB::transaction(function () use ($user, $shipping, $items, $couponCode, $token) {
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

                // 2 request trùng chạy CÙNG LÚC: request sau chờ ở câu khóa trên tới khi request trước tạo đơn xong.
                // Đọc lại thấy mã đã có đơn thì trả đơn đó luôn, trước khi kiểm tra kho (kho đã bị chính đơn đó trừ,
                // kiểm tra nữa sẽ báo nhầm "hết hàng" cho khách dù đơn đã đặt thành công)
                $placedOrder = $this->findPlacedOrder($user, $token);

                if ($placedOrder !== null) {
                    return $placedOrder;
                }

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
                    'checkout_token' => $token,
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
        } catch (UniqueConstraintViolationException $e) {
            // Lớp chặn cuối cùng: cột checkout_token là UNIQUE nên CSDL không cho lưu đơn thứ 2 cùng mã.
            // Transaction đã tự ROLLBACK (không trừ kho), chỉ cần trả lại đơn đã có
            $order = $this->findPlacedOrder($user, $token);

            if ($order === null) {
                throw $e;
            }
        }

        $this->cart->clear();

        return $order;
    }

    /**
     * Đơn của khách đã được tạo bằng mã chống đặt trùng này chưa. Không có mã thì coi như chưa.
     */
    private function findPlacedOrder(User $user, ?string $token): ?Order
    {
        if ($token === null) {
            return null;
        }

        return Order::where('user_id', $user->id)->where('checkout_token', $token)->first();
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

            // Khách đã chuyển khoản thì hủy đơn kéo theo việc hoàn tiền: phải qua nhân viên, khách không tự hủy
            if ($byCustomer && $order->is_paid) {
                throw new Exception('Đơn đã được thanh toán nên không tự hủy được. Bạn gọi hotline '.config('shop.hotline').' để Bloomie hủy đơn và hoàn tiền nhé.');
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
     * @throws Exception chuyển sai luồng, hoặc đơn chuyển khoản chưa nhận được tiền
     */
    public function changeStatus(Order $order, string $next, ?string $reason = null): Order
    {
        if ($next === 'cancelled') {
            return $this->cancel($order, $reason ?? 'Quản trị viên hủy đơn.');
        }

        return DB::transaction(function () use ($order, $next) {
            // Đọc lại đơn và khóa dòng giống cancel(): khách hủy đúng lúc admin bấm xác nhận thì bên đến sau phải chờ,
            // rồi kiểm tra trên trạng thái MỚI NHẤT. Đơn vừa bị hủy (kho đã hoàn) thì không xác nhận được nữa
            $order = Order::lockForUpdate()->findOrFail($order->id);

            if (! $order->canChangeTo($next)) {
                throw new Exception('Không thể chuyển đơn từ “'.$order->statusLabel().'” sang “'.Order::STATUSES[$next]['label'].'”.');
            }

            // Chuyển khoản: phải nhận được tiền rồi mới xác nhận, giao hàng
            if ($order->waitingForTransfer()) {
                throw new Exception('Đơn '.$order->code.' chọn chuyển khoản nhưng Bloomie chưa nhận được tiền. Đối chiếu sao kê rồi bấm “Đánh dấu đã thanh toán” trước khi chuyển sang “'.Order::STATUSES[$next]['label'].'”.');
            }

            $order->status = $next;

            // Đơn COD hoàn thành nghĩa là shipper đã thu tiền khi giao, nên coi như đã thanh toán.
            // Đơn chuyển khoản không cần: tới được bước này thì đã được đánh dấu thanh toán từ trước
            if ($next === 'completed' && $order->payment_method === 'cod') {
                $order->is_paid = true;
            }

            $order->save();

            return $order;
        });
    }

    /**
     * Quản trị viên xác nhận đã nhận tiền (đối chiếu sao kê chuyển khoản với nội dung là mã đơn). · [TV4 bổ sung]
     *
     * @throws Exception đơn đã hủy hoặc đã thanh toán
     */
    public function markPaid(Order $order): Order
    {
        return DB::transaction(function () use ($order) {
            // Khóa dòng đơn: khách hủy đúng lúc admin bấm "Đánh dấu đã thanh toán" thì kiểm tra trên trạng thái mới nhất
            $order = Order::lockForUpdate()->findOrFail($order->id);

            if ($order->payment_method !== 'bank_transfer') {
                throw new Exception('Chỉ đánh dấu thanh toán thủ công cho đơn chuyển khoản. Đơn COD sẽ tự đánh dấu khi hoàn thành.');
            }

            if ($order->status === 'cancelled') {
                throw new Exception('Đơn đã hủy nên không đánh dấu thanh toán được.');
            }

            if ($order->is_paid) {
                throw new Exception('Đơn này đã được đánh dấu thanh toán từ trước.');
            }

            $order->is_paid = true;
            $order->save();

            return $order;
        });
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
