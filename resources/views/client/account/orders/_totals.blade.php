{{--
    Bảng tiền của một đơn ĐÃ ĐẶT: đọc đúng các con số đã chốt trong bảng orders lúc đặt hàng,
    không tính lại theo giá hiện tại của sản phẩm. · [TV3]
    Cần $order đã nạp quan hệ coupon (mã có thể đã bị xóa, khi đó vẫn hiện số tiền đã giảm).
--}}
<dl class="cart-summary__rows order-totals">
    <div class="cart-summary__row">
        <dt>Tạm tính</dt>
        <dd>{{ format_vnd($order->subtotal) }}</dd>
    </div>
    @if ($order->discount > 0)
        <div class="cart-summary__row cart-summary__row--discount">
            <dt>
                Giảm giá
                @if ($order->coupon)
                    <span class="coupon-tag">{{ $order->coupon->code }}</span>
                @endif
            </dt>
            <dd>−{{ format_vnd($order->discount) }}</dd>
        </div>
    @endif
    <div class="cart-summary__row">
        <dt>Phí giao hàng</dt>
        <dd>{{ $order->shipping_fee > 0 ? format_vnd($order->shipping_fee) : 'Miễn phí' }}</dd>
    </div>
    <div class="cart-summary__row cart-summary__row--total">
        <dt>Tổng cộng</dt>
        <dd>{{ format_vnd($order->total) }}</dd>
    </div>
</dl>
