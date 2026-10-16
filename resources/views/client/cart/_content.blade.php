{{--
    Nội dung giỏ hàng, dùng chung cho 2 nơi · [TV3]
      $view = 'page'      trang /gio-hang: sửa số lượng, xóa, áp mã giảm giá, nút "Thanh toán"
      $view = 'checkout'  cột tóm tắt ở trang thanh toán: không sửa số lượng, có ô mã giảm giá và nút "Đặt hàng"
    $cart lấy từ CartService::summary(). Mỗi nút là một form thường gửi lên CartController rồi quay lại trang này.
--}}
@php
    $isEditable = $view === 'page';
@endphp

<div class="cart cart--{{ $view }}">
    @foreach ($cart['notices'] as $notice)
        <x-alert type="warning" class="cart__notice">{{ $notice }}</x-alert>
    @endforeach

    @if ($cart['lines']->isEmpty())
        <x-empty-state icon="bi-bag-heart" title="Giỏ hàng đang trống" :action-url="route('products.index')" action-label="Khám phá sản phẩm" class="cart__empty">
            Những món đồ xinh xắn đang chờ bạn đó. Thêm vài món vào giỏ nhé!
        </x-empty-state>
    @else
        <div class="cart__main">
            @if ($isEditable)
                <div class="free-ship {{ $cart['free_shipping_remaining'] === 0 ? 'is-unlocked' : '' }}">
                    <p class="free-ship__text">
                        @if ($cart['free_shipping_remaining'] > 0)
                            <i class="bi bi-truck" aria-hidden="true"></i>
                            Mua thêm <strong>{{ format_vnd($cart['free_shipping_remaining']) }}</strong> để được miễn phí giao hàng
                        @else
                            <i class="bi bi-gift" aria-hidden="true"></i>
                            Đơn của bạn được <strong>miễn phí giao hàng</strong>
                        @endif
                    </p>
                    {{-- Thanh tiến trình: --progress từ 0 đến 1, CSS vẽ phần đã tô bằng transform: scaleX --}}
                    <span class="free-ship__bar" aria-hidden="true">
                        <span class="free-ship__fill" style="--progress: {{ round($cart['free_shipping_progress'], 3) }}"></span>
                    </span>
                </div>
            @endif

            <ul class="cart-lines" aria-label="Sản phẩm trong giỏ">
                @foreach ($cart['lines'] as $line)
                    @php
                        $variant = $line['variant'];
                        $product = $line['product'];
                        $productUrl = route('products.show', $product);
                    @endphp

                    <li class="cart-line">
                        <a href="{{ $productUrl }}" class="cart-line__media" tabindex="-1" aria-hidden="true">
                            <img src="{{ $product->thumbnailUrl() }}" alt="" width="96" height="128" loading="lazy">
                        </a>

                        <div class="cart-line__body">
                            <div class="cart-line__top">
                                <h3 class="cart-line__name"><a href="{{ $productUrl }}">{{ $product->name }}</a></h3>
                                @if ($isEditable)
                                    {{-- Form DELETE: trình duyệt chỉ gửi được GET, POST nên @method('DELETE') thêm ô ẩn _method --}}
                                    <form method="POST" action="{{ route('cart.destroy', $variant->id) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="cart-line__remove" aria-label="Xóa {{ $product->name }}, {{ $variant->label() }} khỏi giỏ">
                                            <i class="bi bi-x-lg" aria-hidden="true"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>

                            <p class="cart-line__variant">
                                <span class="color-dot" style="--dot: {{ $variant->color_hex }}" aria-hidden="true"></span>
                                {{ $variant->color }} · Size {{ $variant->size }}
                            </p>
                            <x-price :price="$product->price" :sale-price="$product->sale_price" class="cart-line__unit" />

                            <div class="cart-line__bottom">
                                @if ($isEditable)
                                    <form method="POST" action="{{ route('cart.update', $variant->id) }}" class="cart-line__qty-form">
                                        @csrf
                                        @method('PATCH')
                                        <label for="quantity-{{ $variant->id }}" class="visually-hidden">Số lượng {{ $product->name }}</label>
                                        <input type="number" id="quantity-{{ $variant->id }}" name="quantity" value="{{ $line['quantity'] }}" min="1" max="{{ $line['max_quantity'] }}" class="form-control">
                                        <button type="submit" class="btn-bloom btn-bloom--outline btn-bloom--sm">Cập nhật</button>
                                    </form>
                                @else
                                    <span class="cart-line__qty">Số lượng: {{ $line['quantity'] }}</span>
                                @endif

                                <strong class="cart-line__total">{{ format_vnd($line['line_total']) }}</strong>
                            </div>

                            @if ($variant->isRunningLow())
                                <p class="stock-note stock-note--low cart-line__stock">Chỉ còn {{ $variant->stock }} sản phẩm</p>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="cart__aside">
            <div class="cart-summary">
                <h2 class="cart-summary__title">{{ $view === 'checkout' ? 'Đơn hàng của bạn' : 'Tóm tắt đơn hàng' }}</h2>

                <div class="coupon-box">
                    @if ($cart['coupon'])
                        <div class="coupon-applied">
                            <i class="bi bi-ticket-perforated" aria-hidden="true"></i>
                            <p class="coupon-applied__text">
                                <strong>{{ $cart['coupon']->code }}</strong>
                                <span>{{ $cart['coupon_label'] }}</span>
                            </p>
                            <form method="POST" action="{{ route('coupon.remove') }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="coupon-applied__remove">Bỏ mã</button>
                            </form>
                        </div>
                    @else
                        {{-- Form riêng, KHÔNG lồng trong form thanh toán (HTML không cho form lồng nhau) --}}
                        <form method="POST" action="{{ route('coupon.apply') }}" class="coupon-form">
                            @csrf
                            <label for="couponCode" class="form-label">Mã giảm giá</label>
                            <div class="coupon-form__row">
                                <input type="text" id="couponCode" name="coupon_code" value="{{ old('coupon_code') }}" class="form-control" placeholder="VD: BLOOMIE10" maxlength="30" autocomplete="off">
                                <button type="submit" class="btn-bloom btn-bloom--outline btn-bloom--sm">Áp dụng</button>
                            </div>
                            @error('coupon_code')
                                <p class="field__error">{{ $message }}</p>
                            @enderror
                        </form>
                    @endif
                </div>

                <dl class="cart-summary__rows">
                    <div class="cart-summary__row">
                        <dt>Tạm tính <span>({{ $cart['count'] }} sản phẩm)</span></dt>
                        <dd>{{ format_vnd($cart['subtotal']) }}</dd>
                    </div>
                    @if ($cart['coupon'])
                        <div class="cart-summary__row cart-summary__row--discount">
                            <dt>Giảm giá <span class="coupon-tag">{{ $cart['coupon']->code }}</span></dt>
                            <dd>−{{ format_vnd($cart['discount']) }}</dd>
                        </div>
                    @endif
                    <div class="cart-summary__row">
                        <dt>Phí giao hàng</dt>
                        <dd>{{ $cart['shipping_fee'] > 0 ? format_vnd($cart['shipping_fee']) : 'Miễn phí' }}</dd>
                    </div>
                    <div class="cart-summary__row cart-summary__row--total">
                        <dt>Tổng cộng</dt>
                        <dd>{{ format_vnd($cart['total']) }}</dd>
                    </div>
                </dl>

                @if ($view === 'checkout')
                    {{-- form="checkoutForm": nút nằm ngoài thẻ <form> nhưng vẫn gửi form thanh toán.
                         id="placeOrderButton": form thanh toán khóa nút này ngay khi gửi để khách không bấm 2 lần --}}
                    <button type="submit" form="checkoutForm" id="placeOrderButton" class="btn-bloom btn-bloom--block cart-summary__cta">Đặt hàng</button>
                    <p class="cart-summary__note">
                        <i class="bi bi-shield-check" aria-hidden="true"></i>
                        Đổi trả trong 7 ngày nếu sản phẩm lỗi hoặc không vừa size.
                    </p>
                @else
                    <a href="{{ route('checkout.index') }}" class="btn-bloom btn-bloom--block cart-summary__cta">Thanh toán</a>
                    @guest
                        <p class="cart-summary__note">Bạn sẽ đăng nhập ở bước thanh toán, giỏ hàng vẫn được giữ nguyên.</p>
                    @endguest
                    <a href="{{ route('products.index') }}" class="link-underline cart-summary__link">Tiếp tục mua sắm</a>
                @endif
            </div>
        </div>
    @endif
</div>
