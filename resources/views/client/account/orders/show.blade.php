{{--
    Chi tiết đơn /tai-khoan/don-hang/{mã đơn} · [TV3]
    Timeline trạng thái, mã VietQR (đơn chuyển khoản chưa thanh toán), sản phẩm, tiền, người nhận,
    form hủy đơn có 1 ô lý do (chỉ hiện khi OrderPolicy::cancel cho phép: đúng chủ đơn và đơn còn "Chờ xác nhận").
--}}
@extends('layouts.app')

@section('title', "Đơn hàng {$order->code}")
@section('meta_description', 'Chi tiết và tiến trình giao đơn hàng của bạn tại Bloomie.')

@push('meta')
    <meta name="robots" content="noindex">
@endpush

@section('content')
    <section class="page-section container-bloom">
        <header class="page-header">
            <p class="eyebrow">
                <a href="{{ route('account.orders.index') }}" class="order-back"><i class="bi bi-arrow-left" aria-hidden="true"></i> Đơn hàng của tôi</a>
            </p>
            <h1 class="page-title">Đơn <em>{{ $order->code }}</em></h1>
        </header>

        <div class="account-layout">
            @include('partials.account-nav')

            <div class="account-content order-detail">
                <section class="bloom-card" aria-labelledby="orderStatusTitle">
                    <div class="order-detail__head">
                        <div>
                            <h2 class="card-title" id="orderStatusTitle">Trạng thái đơn hàng</h2>
                            <p class="card-subtitle">Đặt lúc {{ $order->created_at->format('H:i d/m/Y') }}</p>
                        </div>
                        <x-status-badge :status="$order->status" />
                    </div>

                    @include('client.account.orders._timeline', ['order' => $order])

                    @if ($order->status === 'confirmed')
                        <p class="order-detail__hint">
                            <i class="bi bi-telephone" aria-hidden="true"></i>
                            Đơn đã được xác nhận nên không tự hủy được nữa. Cần đổi thông tin, bạn gọi hotline {{ config('shop.hotline') }} nhé.
                        </p>
                    @elseif ($order->status === 'pending' && $order->is_paid)
                        <p class="order-detail__hint">
                            <i class="bi bi-telephone" aria-hidden="true"></i>
                            Bloomie đã nhận được tiền nên đơn không tự hủy được. Cần hủy đơn và hoàn tiền, bạn gọi hotline {{ config('shop.hotline') }} nhé.
                        </p>
                    @elseif ($order->needsRefund())
                        <p class="order-detail__hint">
                            <i class="bi bi-cash-coin" aria-hidden="true"></i>
                            Bạn đã thanh toán {{ format_vnd($order->total) }} cho đơn này. Bloomie sẽ hoàn lại tiền vào tài khoản đã chuyển, cần hỗ trợ bạn gọi hotline {{ config('shop.hotline') }} nhé.
                        </p>
                    @endif
                </section>

                @if ($order->needsTransfer())
                    @include('client.checkout._vietqr', ['order' => $order])
                @endif

                <section class="bloom-card" aria-labelledby="orderItemsTitle">
                    <h2 class="card-title" id="orderItemsTitle">Sản phẩm</h2>
                    @include('client.account.orders._items', ['order' => $order, 'reviewedProductIds' => $reviewedProductIds])
                    @include('client.account.orders._totals', ['order' => $order])
                </section>

                <section class="bloom-card" aria-labelledby="orderShippingTitle">
                    <h2 class="card-title" id="orderShippingTitle">Thông tin nhận hàng</h2>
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
                            <dd>
                                {{ $order->paymentLabel() }}
                                @if ($order->payment_method === 'bank_transfer')
                                    · <strong class="{{ $order->is_paid ? 'text-paid' : 'text-unpaid' }}">{{ $order->is_paid ? 'Đã thanh toán' : 'Chưa thanh toán' }}</strong>
                                @endif
                            </dd>
                        </div>
                    </dl>
                </section>

                @can('cancel', $order)
                    <section class="bloom-card order-cancel" id="cancel-order" aria-labelledby="orderCancelTitle">
                        <h2 class="card-title" id="orderCancelTitle">Hủy đơn hàng</h2>
                        <p class="card-subtitle">Đơn đang chờ xác nhận nên bạn tự hủy được. Sản phẩm trong đơn sẽ được hoàn lại kho ngay.</p>

                        {{-- data-confirm: mở hộp thoại xác nhận Bloomie trước khi gửi form hủy đơn --}}
                        <form method="POST" action="{{ route('account.orders.cancel', $order) }}" class="cancel-form"
                            data-confirm="Bạn có chắc muốn hủy đơn {{ $order->code }}?"
                            data-confirm-title="Hủy đơn hàng"
                            data-confirm-note="Thao tác này không thể hoàn tác. Sản phẩm trong đơn sẽ được hoàn lại kho."
                            data-confirm-ok="Hủy đơn hàng"
                            data-confirm-danger="1"
                            novalidate>
                            @csrf

                            <x-input name="cancelled_reason" type="textarea" label="Lý do hủy" rows="2" maxlength="255" required placeholder="VD Muốn đổi sang size khác, đặt nhầm sản phẩm..." />

                            <button type="submit" class="btn-bloom btn-bloom--outline">Hủy đơn hàng</button>
                        </form>
                    </section>
                @endcan
            </div>
        </div>
    </section>
@endsection
