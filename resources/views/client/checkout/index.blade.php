{{--
    Trang thanh toán /thanh-toan (cần đăng nhập) · [TV3]
    Cột trái: form người nhận (điền sẵn từ hồ sơ) + phương thức thanh toán. Cột phải: tóm tắt giỏ (client.cart._content,
    view 'checkout') có ô mã giảm giá và nút "Đặt hàng". Form KHÔNG gửi giá: OrderService tính lại toàn bộ tiền.
--}}
@extends('layouts.app')

@section('title', 'Thanh toán')
@section('meta_description', 'Điền thông tin nhận hàng và chọn phương thức thanh toán cho đơn hàng Bloomie.')

@push('meta')
    <meta name="robots" content="noindex">
@endpush

@section('content')
    <section class="page-section container-bloom checkout">
        @include('client.checkout._steps', ['current' => 2])

        <header class="page-header">
            <h1 class="page-title">Thanh <em>toán</em></h1>
        </header>

        {{-- Lỗi từ OrderService lúc bấm "Đặt hàng" (VD một món vừa hết hàng): CheckoutController đưa câu lỗi về khóa cart --}}
        @error('cart')
            <x-alert type="error" class="checkout__alert">
                <strong>Chưa đặt được hàng:</strong> {{ $message }}
                Bloomie đã cập nhật lại giỏ hàng, bạn xem lại rồi bấm "Đặt hàng" lần nữa nhé.
            </x-alert>
        @enderror

        <div class="checkout__layout">
            {{-- onsubmit: khóa nút "Đặt hàng" ngay khi gửi form để khách không bấm 2 lần tạo 2 đơn.
                 Nút nằm ở cột bên phải (ngoài thẻ form) nên phải tìm bằng id.
                 Khóa nút chỉ là lớp ngoài: khách bấm F5 hay đặt ở tab khác thì ô ẩn checkout_token chặn ở server --}}
            <form id="checkoutForm" method="POST" action="{{ route('checkout.store') }}" class="checkout__form" novalidate onsubmit="document.getElementById('placeOrderButton').disabled = true">
                @csrf
                {{-- old(): form bị trả về vì lỗi (hết hàng, sai số điện thoại...) thì giữ mã cũ, vì đơn chưa được tạo --}}
                <input type="hidden" name="checkout_token" value="{{ old('checkout_token', $checkoutToken) }}">

                <div class="bloom-card">
                    <h2 class="card-title">Thông tin nhận hàng</h2>
                    <p class="card-subtitle">Điền sẵn từ hồ sơ của bạn. Giao tới địa chỉ khác thì sửa trực tiếp ở đây.</p>

                    <div class="form-grid">
                        <x-input name="receiver_name" label="Họ tên người nhận" :value="$user->name" required autocomplete="name" />
                        <x-input name="phone" type="tel" label="Số điện thoại" :value="$user->phone" required autocomplete="tel" inputmode="tel" placeholder="0912345678" />
                        <div class="form-grid__full">
                            <x-input name="address" label="Địa chỉ nhận hàng" :value="$user->address" required autocomplete="street-address" placeholder="Số nhà, đường, phường/xã, tỉnh/thành" />
                        </div>
                        <div class="form-grid__full">
                            <x-input name="note" type="textarea" label="Ghi chú cho đơn hàng" rows="3" maxlength="500" placeholder="VD: Giao giờ hành chính, gọi trước khi giao" />
                        </div>
                    </div>
                </div>

                <div class="bloom-card">
                    <h2 class="card-title">Phương thức thanh toán</h2>
                    <p class="card-subtitle">Bloomie chưa thu thêm phí nào cho cả hai cách thanh toán.</p>

                    <fieldset class="payment-options">
                        <legend class="visually-hidden">Chọn phương thức thanh toán</legend>
                        {{-- $paymentMethods là mảng Order::PAYMENT_METHODS: khóa 'cod' hoặc 'bank_transfer' là giá trị gửi lên --}}
                        @foreach ($paymentMethods as $value => $method)
                            <label class="payment-option">
                                <input type="radio" name="payment_method" value="{{ $value }}" @checked(old('payment_method', 'cod') === $value)>
                                <span class="payment-option__box">
                                    <i class="bi {{ $method['icon'] }} payment-option__icon" aria-hidden="true"></i>
                                    <span class="payment-option__text">
                                        <strong>{{ $method['label'] }}</strong>
                                        <small>{{ $method['description'] }}</small>
                                    </span>
                                </span>
                            </label>
                        @endforeach
                    </fieldset>
                    @error('payment_method')
                        <p class="field__error">{{ $message }}</p>
                    @enderror
                </div>
            </form>

            <aside class="checkout__summary" aria-label="Tóm tắt đơn hàng">
                <div class="bloom-card">
                    @include('client.cart._content', ['cart' => $cart, 'view' => 'checkout'])
                </div>
            </aside>
        </div>
    </section>
@endsection
