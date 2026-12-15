{{--
    Trang chờ thanh toán QR / đặt hàng thành công /dat-hang-thanh-cong/{mã đơn} · [TV3]
    Chỉ chủ đơn xem được (CheckoutController::success kiểm tra bằng OrderPolicy::view).
    - Nếu chọn chuyển khoản và chưa xác nhận nhận tiền ($order->needsTransfer()): hiện bước quét mã VietQR,
      tự kiểm tra trạng thái thanh toán mỗi 4 giây; chỉ khi xác nhận đã nhận tiền mới chuyển sang thông báo đặt hàng thành công.
    - Nếu là COD hoặc chuyển khoản đã xác nhận thanh toán: hiện thông báo đặt hàng thành công và lời cảm ơn.
--}}
@extends('layouts.app')

@php
    $waitingQr = $order->needsTransfer();
@endphp

@section('title', $waitingQr ? 'Quét mã QR thanh toán' : 'Đặt hàng thành công')
@section('meta_description', $waitingQr ? 'Quét mã VietQR để hoàn tất thanh toán đơn hàng tại Bloomie.' : 'Bloomie đã nhận đơn hàng của bạn.')

@push('meta')
    <meta name="robots" content="noindex">
@endpush

@section('content')
    <section class="page-section container-bloom order-success">
        @include('client.checkout._steps', ['current' => $waitingQr ? 2 : 3])

        @if ($waitingQr)
            <header class="order-success__hero">
                <span class="order-success__icon" aria-hidden="true"><i class="bi bi-qr-code-scan"></i></span>
                <p class="eyebrow">Chờ thanh toán chuyển khoản</p>
                <h1 class="page-title">Quét mã QR để <em>hoàn tất đơn hàng</em></h1>
                <p class="order-success__lead">
                    Mã đơn hàng tạm giữ của bạn là
                    <strong class="order-code">{{ $order->code }}</strong>
                </p>
                <p class="order-success__lead">
                    Vui lòng chuyển khoản đúng số tiền và nội dung bên dưới. Ngay khi thanh toán được xác nhận, trang sẽ tự động chuyển sang thông báo đặt hàng thành công.
                </p>
            </header>

            @include('client.checkout._vietqr', ['order' => $order])

            <div class="bloom-card text-center mb-4">
                <p id="qrCheckStatus" class="mb-3" role="status">
                    <i class="bi bi-hourglass-split" aria-hidden="true"></i>
                    Đang chờ xác nhận chuyển khoản cho đơn <strong>{{ $order->code }}</strong>...
                </p>
                <button type="button" id="checkTransferBtn" class="btn-bloom btn-bloom--sm" data-status-url="{{ route('checkout.payment-status', $order) }}">
                    <i class="bi bi-check2-circle" aria-hidden="true"></i> Tôi đã chuyển khoản · Kiểm tra ngay
                </button>
            </div>
        @else
            <header class="order-success__hero">
                <span class="order-success__icon" aria-hidden="true"><i class="bi bi-bag-check"></i></span>
                <p class="eyebrow">Đặt hàng thành công</p>
                <h1 class="page-title">Cảm ơn <em>bạn</em> đã chọn Bloomie!</h1>
                <p class="order-success__lead">
                    Mã đơn hàng của bạn là
                    <strong class="order-code">{{ $order->code }}</strong>
                </p>
                <p class="order-success__lead">
                    @if ($order->payment_method === 'bank_transfer')
                        Bloomie đã xác nhận nhận đủ thanh toán chuyển khoản của bạn và sẽ sớm đóng gói, giao hàng.
                    @else
                        Bloomie sẽ gọi số {{ $order->phone }} để xác nhận đơn trong vòng 24 giờ. Bạn thanh toán khi nhận hàng nhé.
                    @endif
                </p>
            </header>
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
                        <dd>
                            {{ $order->paymentLabel() }}
                            @if ($order->payment_method === 'bank_transfer')
                                · <strong>{{ $order->is_paid ? 'Đã thanh toán' : 'Chờ xác nhận' }}</strong>
                            @endif
                        </dd>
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

@if ($waitingQr)
    @push('scripts')
    <script>
        (function () {
            const btn = document.getElementById('checkTransferBtn');
            const statusEl = document.getElementById('qrCheckStatus');

            if (!btn || !statusEl) {
                return;
            }

            const url = btn.dataset.statusUrl;

            function checkPayment(manual) {
                if (manual) {
                    statusEl.textContent = 'Đang kiểm tra trạng thái thanh toán...';
                }

                fetch(url, { headers: { 'Accept': 'application/json' } })
                    .then(function (res) { return res.json(); })
                    .then(function (data) {
                        if (data.is_paid) {
                            statusEl.textContent = 'Đã xác nhận chuyển khoản thành công! Đang chuyển sang trang cảm ơn...';
                            window.location.reload();
                            return;
                        }

                        if (manual) {
                            statusEl.textContent = 'Chưa thấy xác nhận thanh toán từ Bloomie. Nếu bạn vừa chuyển khoản, vui lòng chờ nhân viên đối chiếu sao kê — trang sẽ tự cập nhật.';
                        }
                    })
                    .catch(function () {
                        if (manual) {
                            statusEl.textContent = 'Không kiểm tra được lúc này, bạn thử lại sau ít giây nhé.';
                        }
                    });
            }

            btn.addEventListener('click', function () {
                checkPayment(true);
            });

            // Tự động kiểm tra mỗi 4 giây: ngay khi admin bấm "Đánh dấu đã thanh toán", trang tự chuyển sang màn hình cảm ơn
            setInterval(function () {
                checkPayment(false);
            }, 4000);
        })();
    </script>
    @endpush
@endif
