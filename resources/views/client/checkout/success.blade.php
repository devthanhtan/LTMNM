{{--
    Trang đặt hàng thành công /dat-hang-thanh-cong/{mã đơn} · [TV3]
    Chỉ chủ đơn xem được (CheckoutController::success kiểm tra bằng OrderPolicy::view).
    Chọn chuyển khoản thì hiện mã VietQR điền sẵn số tiền và mã đơn.
--}}
@extends('layouts.app')

@section('title', 'Đặt hàng thành công')
@section('meta_description', 'Bloomie đã nhận đơn hàng của bạn.')

@push('meta')
    <meta name="robots" content="noindex">
@endpush

@section('content')
    <section class="page-section container-bloom order-success">
        @include('client.checkout._steps', ['current' => 3])

        <header class="order-success__hero">
            <span class="order-success__icon" aria-hidden="true"><i class="bi bi-bag-check"></i></span>
            <p class="eyebrow">Đặt hàng thành công</p>
            <h1 class="page-title">Cảm ơn <em>bạn</em> đã chọn Bloomie!</h1>
            <p class="order-success__lead">
                Mã đơn hàng của bạn là
                <strong class="order-code">{{ $order->code }}</strong>
            </p>
            <p class="order-success__lead">
                @if ($order->needsTransfer())
                    Bạn chuyển khoản theo mã QR bên dưới. Bloomie xác nhận thanh toán xong sẽ đóng gói và giao hàng ngay.
                @else
                    Bloomie sẽ gọi số {{ $order->phone }} để xác nhận đơn trong vòng 24 giờ. Bạn thanh toán khi nhận hàng nhé.
                @endif
            </p>
        </header>

        @if ($order->needsTransfer())
            @include('client.checkout._vietqr', ['order' => $order])
        @endif

        <div class="order-success__grid">
            <section class="bloom-card" aria-labelledby="successItemsTitle">
                <h2 class="card-title" id="successItemsTitle">Sản phẩm đã đặt</h2>
                @include('client.account.orders._items', ['order' => $order])
                @include('client.account.orders._totals', ['order' => $order])
            </section>

            <section class="bloom-card" aria-labelledby="successShippingTitle">
                <h2 class="card-title" id="successShippingTitle">Giao tới</h2>
                <dl class="order-info">
                    <div>
                        <dt>Người nhận</dt>
                        <dd>{{ $order->receiver_name }} · {{ $order->phone }}</dd>
                    </div>
                    <div>
                        <dt>Địa chỉ</dt>
                        <dd>{{ $order->address }}</dd>
                    </div>
                    @if ($order->note)
                        <div>
                            <dt>Ghi chú</dt>
                            <dd>{{ $order->note }}</dd>
                        </div>
                    @endif
                    <div>
                        <dt>Thanh toán</dt>
                        <dd>{{ $order->paymentLabel() }}</dd>
                    </div>
                </dl>

                <div class="order-success__actions">
                    <a href="{{ route('account.orders.show', $order) }}" class="btn-bloom btn-bloom--block">Theo dõi đơn hàng</a>
                    <a href="{{ route('products.index') }}" class="btn-bloom btn-bloom--outline btn-bloom--block">Tiếp tục mua sắm</a>
                </div>
            </section>
        </div>
    </section>
@endsection
