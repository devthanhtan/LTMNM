{{--
    Footer nền ca cao, chữ kem; chữ BLOOMIE cỡ lớn nằm cuối trang. · [TV2]
--}}
<footer class="site-footer">
    <div class="container-bloom">
        <div class="footer-grid">
            <div class="footer-brand">
                <a href="{{ route('home') }}" class="site-logo">Bloomie</a>
                <p>{{ config('shop.slogan') }}.</p>
                <ul class="footer-socials">
                    <li><a href="{{ config('shop.socials.instagram') }}" target="_blank" rel="noopener" aria-label="Instagram của Bloomie"><i class="bi bi-instagram" aria-hidden="true"></i></a></li>
                    <li><a href="{{ config('shop.socials.facebook') }}" target="_blank" rel="noopener" aria-label="Facebook của Bloomie"><i class="bi bi-facebook" aria-hidden="true"></i></a></li>
                    <li><a href="{{ config('shop.socials.tiktok') }}" target="_blank" rel="noopener" aria-label="TikTok của Bloomie"><i class="bi bi-tiktok" aria-hidden="true"></i></a></li>
                </ul>
            </div>

            <nav aria-labelledby="footerShop">
                <h3 id="footerShop" class="footer-title">Mua sắm</h3>
                <ul class="footer-links">
                    <li><a href="{{ route('products.index', ['sort' => 'newest']) }}">Hàng mới về</a></li>
                    <li><a href="{{ route('products.index', ['sale' => 1]) }}">Đang giảm giá</a></li>
                    @foreach ($menuCategories->take(4) as $rootCategory)
                        <li><a href="{{ route('categories.show', $rootCategory->slug) }}">{{ $rootCategory->name }}</a></li>
                    @endforeach
                </ul>
            </nav>

            <nav aria-labelledby="footerHelp">
                <h3 id="footerHelp" class="footer-title">Hỗ trợ</h3>
                <ul class="footer-links">
                    <li><a href="{{ route('pages.size-guide') }}">Hướng dẫn chọn size</a></li>
                    <li><a href="{{ route('pages.about') }}">Về Bloomie</a></li>
                    <li><a href="{{ route('contact.create') }}">Liên hệ</a></li>
                    <li><a href="{{ route('account.orders.index') }}">Tra cứu đơn hàng</a></li>
                </ul>
            </nav>

            <div>
                <h3 class="footer-title">Cửa hàng</h3>
                <address class="footer-contact">
                    <span><i class="bi bi-geo-alt" aria-hidden="true"></i> {{ config('shop.address') }}</span>
                    <a href="tel:{{ config('shop.hotline') }}"><i class="bi bi-telephone" aria-hidden="true"></i> {{ config('shop.hotline') }}</a>
                    <a href="mailto:{{ config('shop.email') }}"><i class="bi bi-envelope" aria-hidden="true"></i> {{ config('shop.email') }}</a>
                </address>
            </div>
        </div>
    </div>

    <p class="footer-wordmark" aria-hidden="true">Bloomie</p>

    <div class="footer-bottom container-bloom">
        <p>© {{ now()->year }} Bloomie. Đồ án Lập trình mã nguồn mở, Khoa Công nghệ thông tin, HUIT.</p>
        <p>Thanh toán khi nhận hàng · Chuyển khoản VietQR</p>
    </div>
</footer>
