<!DOCTYPE html>
{{--
    Trang in hóa đơn /admin/orders/{id}/in, mở ở tab riêng, KHÔNG dùng layout quản trị (không menu, không nút thừa). · [TV4]
    Khi in (Ctrl + P hoặc nút "In hóa đơn"), CSS @media print trong admin.css ẩn các nút và bỏ màu nền
    để tiết kiệm mực; hóa đơn vừa khổ A4.
--}}
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Hóa đơn {{ $order->code }} · {{ config('shop.name') }}</title>
    @include('partials.vendor-styles')
    <link rel="stylesheet" href="{{ versioned_asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ versioned_asset('css/admin.css') }}">
</head>
<body class="invoice-body">
    <div class="invoice-toolbar no-print">
        <button type="button" class="btn-bloom btn-bloom--sm" onclick="window.print()">
            <i class="bi bi-printer" aria-hidden="true"></i> In hóa đơn
        </button>
        <a href="{{ route('admin.orders.show', $order) }}" class="btn-bloom btn-bloom--outline btn-bloom--sm">Quay lại đơn hàng</a>
    </div>

    <main class="invoice">
        <header class="invoice__head">
            <div>
                <p class="invoice__brand">{{ config('shop.name') }}</p>
                <p class="invoice__shop">{{ config('shop.address') }}<br>Hotline {{ config('shop.hotline') }} · {{ config('shop.email') }}</p>
            </div>
            <div class="invoice__title">
                <h1>Hóa đơn bán hàng</h1>
                <p>Mã đơn <strong>{{ $order->code }}</strong></p>
                <p>Ngày đặt {{ $order->created_at->format('H:i d/m/Y') }}</p>
            </div>
        </header>

        <section class="invoice__parties">
            <div>
                <h2>Người nhận</h2>
                <p><strong>{{ $order->receiver_name }}</strong><br>{{ $order->phone }}<br>{{ $order->address }}</p>
                @if ($order->note)
                    <p class="invoice__note">Ghi chú: {{ $order->note }}</p>
                @endif
            </div>
            <div>
                <h2>Thanh toán</h2>
                <p>{{ $order->paymentLabel() }}<br>{{ $order->is_paid ? 'Đã thanh toán' : 'Chưa thanh toán' }}</p>
                <p>Trạng thái đơn: {{ $order->statusLabel() }}</p>
            </div>
        </section>

        <table class="invoice__table">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Sản phẩm</th>
                    <th scope="col">Phân loại</th>
                    <th scope="col" class="text-end">Đơn giá</th>
                    <th scope="col" class="text-center">SL</th>
                    <th scope="col" class="text-end">Thành tiền</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->items as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->product_name }}</td>
                        <td>{{ $item->color }} · {{ $item->size }}</td>
                        <td class="text-end">{{ format_vnd($item->price) }}</td>
                        <td class="text-center">{{ $item->quantity }}</td>
                        <td class="text-end">{{ format_vnd($item->lineTotal()) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <dl class="invoice__totals">
            <div><dt>Tạm tính</dt><dd>{{ format_vnd($order->subtotal) }}</dd></div>
            @if ($order->discount > 0)
                <div><dt>Giảm giá{{ $order->coupon ? " ({$order->coupon->code})" : '' }}</dt><dd>−{{ format_vnd($order->discount) }}</dd></div>
            @endif
            <div><dt>Phí giao hàng</dt><dd>{{ $order->shipping_fee > 0 ? format_vnd($order->shipping_fee) : 'Miễn phí' }}</dd></div>
            <div class="invoice__grand"><dt>Tổng cộng</dt><dd>{{ format_vnd($order->total) }}</dd></div>
        </dl>

        <footer class="invoice__foot">
            <div class="invoice__sign">
                <p>Người mua hàng</p>
                <span>(Ký, ghi rõ họ tên)</span>
            </div>
            <div class="invoice__sign">
                <p>Người bán hàng</p>
                <span>(Ký, ghi rõ họ tên)</span>
            </div>
        </footer>

        <p class="invoice__thanks">Cảm ơn bạn đã mua sắm tại {{ config('shop.name') }}. Đổi trả trong 7 ngày nếu sản phẩm lỗi hoặc không vừa size.</p>
    </main>
</body>
</html>
