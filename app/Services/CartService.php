<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\ProductVariant;
use Exception;

/**
 * Giỏ hàng lưu trong session. · [TV3]
 *
 * Session CHỈ lưu [product_variant_id => số lượng] và mã giảm giá đang áp dụng.
 * VÌ SAO không lưu giá, tên, ảnh vào session: giá có thể đã đổi (admin sửa giá, hết đợt sale) và không bao giờ
 * được tin dữ liệu phía khách gửi lên, nên mỗi lần hiển thị đều đọc lại giá, tồn kho từ CSDL; tiền luôn do server tính.
 *
 * VÌ SAO dùng session thay vì bảng carts: khách chưa đăng nhập vẫn mua được, khách bỏ giỏ thì không để lại
 * dữ liệu rác trong CSDL. Lúc đăng nhập Laravel chỉ đổi ID session (regenerate), dữ liệu giỏ được giữ nguyên.
 *
 * Lỗi nghiệp vụ (hết hàng, vượt tồn kho, mã giảm giá không dùng được) báo bằng throw new Exception('câu tiếng Việt');
 * CartController bắt bằng try/catch rồi hiện câu đó dưới ô tương ứng của form.
 */
class CartService
{
    private const ITEMS_KEY = 'cart';

    private const COUPON_KEY = 'cart_coupon';

    /**
     * Nội dung thô của giỏ: [product_variant_id => số lượng].
     */
    public function items(): array
    {
        $items = [];

        foreach ((array) session(self::ITEMS_KEY, []) as $variantId => $quantity) {
            if ((int) $variantId > 0 && (int) $quantity > 0) {
                $items[(int) $variantId] = (int) $quantity;
            }
        }

        return $items;
    }

    /**
     * Tổng số sản phẩm (cộng dồn số lượng) cho con số trên biểu tượng giỏ.
     */
    public function count(): int
    {
        return array_sum($this->items());
    }

    public function couponCode(): ?string
    {
        return session(self::COUPON_KEY);
    }

    /**
     * Thêm biến thể vào giỏ, cộng dồn nếu biến thể đã có trong giỏ.
     *
     * @throws Exception sản phẩm ngừng bán, hết hàng hoặc vượt tồn kho
     */
    public function add(ProductVariant $variant, int $quantity): void
    {
        $items = $this->items();
        $inCart = $items[$variant->id] ?? 0;

        $this->ensureCanBuy($variant, $inCart + $quantity, $inCart);

        $items[$variant->id] = $inCart + $quantity;
        $this->saveItems($items);
    }

    /**
     * Đặt lại số lượng của một dòng trong giỏ.
     *
     * @throws Exception
     */
    public function update(ProductVariant $variant, int $quantity): void
    {
        $items = $this->items();

        if (! isset($items[$variant->id])) {
            throw new Exception('Sản phẩm này không còn trong giỏ, bạn tải lại trang giúp Bloomie nhé.');
        }

        $this->ensureCanBuy($variant, $quantity);

        $items[$variant->id] = $quantity;
        $this->saveItems($items);
    }

    /**
     * Nhận id (không nhận model) để xóa được cả biến thể đã bị admin xóa khỏi CSDL.
     */
    public function remove(int $variantId): void
    {
        $items = $this->items();
        unset($items[$variantId]);

        $this->saveItems($items);
    }

    /**
     * Xóa sạch giỏ và mã giảm giá, gọi sau khi đặt hàng thành công.
     */
    public function clear(): void
    {
        session()->forget([self::ITEMS_KEY, self::COUPON_KEY]);
    }

    /**
     * Áp mã giảm giá cho giỏ hiện tại.
     *
     * @throws Exception giỏ trống, mã không tồn tại hoặc không dùng được
     */
    public function applyCoupon(string $code): Coupon
    {
        $cart = $this->summary();

        if ($cart['lines']->isEmpty()) {
            throw new Exception('Giỏ hàng đang trống, bạn chọn sản phẩm trước rồi áp mã nhé.');
        }

        // Mã trong CSDL viết hoa: khách gõ "bloomie10" vẫn tìm được
        $coupon = Coupon::where('code', strtoupper($code))->first();

        if ($coupon === null) {
            throw new Exception('Mã giảm giá không tồn tại.');
        }

        $problem = $coupon->checkUsable($cart['subtotal']);

        if ($problem !== null) {
            throw new Exception($problem);
        }

        // Lưu MÃ chứ không lưu số tiền giảm: tiền giảm được tính lại mỗi lần theo tạm tính mới nhất
        session([self::COUPON_KEY => $coupon->code]);

        return $coupon;
    }

    public function removeCoupon(): void
    {
        session()->forget(self::COUPON_KEY);
    }

    /**
     * Phí giao hàng tính trên tiền hàng SAU khi trừ giảm giá: từ ngưỡng 499.000₫ trở lên thì miễn phí.
     */
    public function shippingFeeFor(int $amountAfterDiscount): int
    {
        if ($amountAfterDiscount >= config('shop.free_ship_threshold')) {
            return 0;
        }

        return config('shop.shipping_fee');
    }

    /**
     * Số lượng tối đa khách được đặt cho một biến thể: không vượt tồn kho, không vượt giới hạn mỗi đơn.
     */
    public function maxQuantityFor(ProductVariant $variant): int
    {
        return max(0, min($variant->stock, config('shop.max_quantity_per_item')));
    }

    /**
     * Toàn bộ giỏ tính từ dữ liệu mới nhất trong CSDL: từng dòng, tạm tính, giảm giá, phí giao hàng, tổng tiền.
     *
     * Đồng thời "dọn" giỏ: bỏ sản phẩm đã ngừng bán hoặc hết hàng, giảm số lượng vượt tồn kho, bỏ mã giảm giá
     * không còn hợp lệ. Mỗi thay đổi có một câu trong notices để khách biết vì sao giỏ khác đi.
     *
     * Mảng trả về gồm: lines (các dòng hàng), count, subtotal, coupon, coupon_label, discount, shipping_fee, total,
     * free_shipping_remaining, free_shipping_progress, notices.
     */
    public function summary(): array
    {
        $items = $this->items();
        $hasChanged = false;
        $notices = [];
        $lines = collect();
        $subtotal = 0;
        $count = 0;

        // with('product'): cả giỏ chỉ tốn 2 truy vấn (biến thể + sản phẩm), dù giỏ có bao nhiêu dòng
        $variants = ProductVariant::with('product')
            ->whereIn('id', array_keys($items))
            ->get()
            ->keyBy('id');

        foreach ($items as $variantId => $quantity) {
            $variant = $variants->get($variantId);

            if ($variant === null) {
                $notices[] = 'Một sản phẩm trong giỏ đã ngừng bán nên Bloomie đã bỏ ra khỏi giỏ.';
                unset($items[$variantId]);
                $hasChanged = true;

                continue;
            }

            $name = $variant->product->name.' ('.$variant->label().')';

            if (! $variant->product->is_active) {
                $notices[] = $variant->product->name.' đã ngừng bán nên Bloomie đã bỏ ra khỏi giỏ.';
                unset($items[$variantId]);
                $hasChanged = true;

                continue;
            }

            if ($variant->isOutOfStock()) {
                $notices[] = $name.' vừa hết hàng nên Bloomie đã bỏ ra khỏi giỏ.';
                unset($items[$variantId]);
                $hasChanged = true;

                continue;
            }

            $maxQuantity = $this->maxQuantityFor($variant);

            if ($quantity > $maxQuantity) {
                $notices[] = $name.' chỉ còn đặt được '.$maxQuantity.' chiếc nên số lượng trong giỏ đã được giảm về '.$maxQuantity.'.';
                $quantity = $maxQuantity;
                $items[$variantId] = $quantity;
                $hasChanged = true;
            }

            $unitPrice = $variant->product->finalPrice();
            $subtotal += $unitPrice * $quantity;
            $count += $quantity;

            $lines->push([
                'variant' => $variant,
                'product' => $variant->product,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'line_total' => $unitPrice * $quantity,
                'max_quantity' => $maxQuantity,
            ]);
        }

        if ($hasChanged) {
            $this->saveItems($items);
        }

        // Mã giảm giá đang áp dụng: kiểm tra lại theo tạm tính mới nhất, không còn dùng được thì bỏ khỏi giỏ
        $coupon = null;
        $discount = 0;
        $code = $this->couponCode();

        if ($code !== null && $lines->isEmpty()) {
            $this->removeCoupon();
        } elseif ($code !== null) {
            $coupon = Coupon::where('code', $code)->first();

            if ($coupon === null) {
                $problem = 'Mã không còn tồn tại.';
            } else {
                $problem = $coupon->checkUsable($subtotal);
            }

            if ($problem !== null) {
                $notices[] = 'Mã '.$code.' không còn áp dụng được. '.$problem;
                $this->removeCoupon();
                $coupon = null;
            } else {
                $discount = $coupon->calculateDiscount($subtotal);
            }
        }

        $amountAfterDiscount = $subtotal - $discount;
        $shippingFee = $lines->isEmpty() ? 0 : $this->shippingFeeFor($amountAfterDiscount);
        $threshold = config('shop.free_ship_threshold');

        return [
            'lines' => $lines,
            'count' => $count,
            'subtotal' => $subtotal,
            'coupon' => $coupon,
            'coupon_label' => $coupon !== null ? $coupon->label() : null,
            'discount' => $discount,
            'shipping_fee' => $shippingFee,
            'total' => $amountAfterDiscount + $shippingFee,
            'free_shipping_remaining' => max(0, $threshold - $amountAfterDiscount),
            'free_shipping_progress' => min(1, $amountAfterDiscount / $threshold),
            'notices' => $notices,
        ];
    }

    /**
     * Kiểm tra trước khi đổi số lượng trong giỏ. Đây mới là kiểm tra "mềm" để báo lỗi sớm cho khách;
     * kiểm tra quyết định nằm ở OrderService::place() (khóa dòng tồn kho trong transaction).
     *
     * @throws Exception gặp điều kiện sai đầu tiên thì dừng và báo cho khách
     */
    private function ensureCanBuy(ProductVariant $variant, int $quantity, int $inCart = 0): void
    {
        $name = $variant->product->name.' ('.$variant->label().')';
        $limit = config('shop.max_quantity_per_item');
        $alreadyInCart = $inCart > 0 ? ', giỏ của bạn đã có '.$inCart : '';

        if (! $variant->product->is_active) {
            throw new Exception('Sản phẩm này đã ngừng bán.');
        }

        if ($variant->isOutOfStock()) {
            throw new Exception($name.' vừa hết hàng.');
        }

        if ($quantity > $variant->stock) {
            throw new Exception($name.' chỉ còn '.$variant->stock.' sản phẩm'.$alreadyInCart.'.');
        }

        if ($quantity > $limit) {
            throw new Exception('Mỗi sản phẩm chỉ mua tối đa '.$limit.' chiếc trong một đơn'.$alreadyInCart.'.');
        }
    }

    private function saveItems(array $items): void
    {
        // Giỏ trống thì bỏ luôn mã giảm giá, lần sau thêm hàng khách áp mã lại từ đầu
        if ($items === []) {
            $this->clear();

            return;
        }

        session([self::ITEMS_KEY => $items]);
    }
}
