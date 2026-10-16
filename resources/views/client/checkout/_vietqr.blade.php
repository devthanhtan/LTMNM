{{--
    Khối chuyển khoản VietQR, dùng ở trang đặt hàng thành công và trang chi tiết đơn · [TV3]
    Cần: $order. Link ảnh QR do Order::qrUrl() ghép sẵn; ngân hàng, số tài khoản lấy từ config/shop.php.
--}}
<section class="vietqr bloom-card" aria-labelledby="vietqrTitle-{{ $order->id }}">
    <figure class="vietqr__qr">
        {{-- width/height đúng kích thước ảnh thật (540 × 640) để giữ chỗ, ảnh tải xong không làm giật bố cục --}}
        <img src="{{ $order->qrUrl() }}" alt="Mã VietQR chuyển {{ format_vnd($order->total) }} cho đơn {{ $order->code }}" width="540" height="640" loading="lazy">
    </figure>

    <div class="vietqr__info">
        <p class="eyebrow">Thanh toán chuyển khoản</p>
        <h2 class="vietqr__title" id="vietqrTitle-{{ $order->id }}">Quét mã để <em>thanh toán</em></h2>
        <p class="vietqr__lead">Mở app ngân hàng bất kỳ, chọn quét mã QR. Số tiền và nội dung chuyển khoản đã được điền sẵn.</p>

        <dl class="vietqr__details">
            <div>
                <dt>Ngân hàng</dt>
                <dd>{{ config('shop.bank.id') }}</dd>
            </div>
            <div>
                <dt>Số tài khoản</dt>
                <dd>{{ config('shop.bank.account') }}</dd>
            </div>
            <div>
                <dt>Chủ tài khoản</dt>
                <dd>{{ config('shop.bank.name') }}</dd>
            </div>
            <div>
                <dt>Số tiền</dt>
                <dd><strong>{{ format_vnd($order->total) }}</strong></dd>
            </div>
            <div>
                <dt>Nội dung</dt>
                <dd><strong>{{ $order->code }}</strong></dd>
            </div>
        </dl>

        <p class="vietqr__note">
            <i class="bi bi-info-circle" aria-hidden="true"></i>
            Bloomie đối chiếu và xác nhận thanh toán thủ công trong giờ làm việc. Bạn giữ đúng nội dung chuyển khoản là mã đơn để được xác nhận nhanh nhé.
        </p>
    </div>
</section>
