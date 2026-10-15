{{--
    Trang chủ · [TV2] · đúng thứ tự mục 5.4 của đề:
    hero slideshow, danh mục nổi bật, 01 Hàng mới về, 02 Shop the look, Flash sale, 03 Bán chạy nhất, #BloomieGirls
    (thanh thông báo, header, footer nằm trong layout).
    Slideshow dùng carousel của Bootstrap; JavaScript tự viết duy nhất là đồng hồ đếm ngược flash sale ở cuối trang.
--}}
@extends('layouts.app')

@section('title', 'Thời trang nữ dịu dàng')
@section('meta_description', 'Bloomie – thời trang nữ thanh lịch, nữ tính. Bộ sưu tập Thu Đông 2026 với váy lụa, blazer tweed, len mềm. Miễn phí giao hàng từ 499K.')

@section('content')
    {{-- 1. HERO: carousel của Bootstrap, ảnh tự chuyển mờ dần (carousel-fade) sau mỗi 5 giây --}}
    <section class="hero" aria-label="Bộ sưu tập Thu Đông 2026">
        <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000">
            <div class="carousel-indicators">
                @foreach ($heroSlides as $slide)
                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="{{ $loop->index }}" @class(['active' => $loop->first]) @if ($loop->first) aria-current="true" @endif aria-label="Ảnh {{ $loop->iteration }}: {{ $slide['caption'] }}"></button>
                @endforeach
            </div>
            <div class="carousel-inner">
                @foreach ($heroSlides as $slide)
                    <div @class(['carousel-item', 'active' => $loop->first])>
                        <img src="{{ brand_image($slide['image'], $slide['seed'], 1920, 1200) }}" alt="{{ $slide['caption'] }}" width="1920" height="1200" class="hero__image">
                    </div>
                @endforeach
            </div>
        </div>

        <div class="hero__content container-bloom">
            <p class="eyebrow">Bộ sưu tập Thu Đông 2026</p>
            <h1 class="display-hero">Mùa thu<br><em>dịu dàng</em></h1>
            <p class="hero__lead">{{ config('shop.slogan') }}. Lụa mềm, len mỏng và những đường cắt thanh lịch cho nhịp sống thành phố.</p>
            <a href="{{ route('products.index', ['sort' => 'newest']) }}" class="btn-bloom btn-bloom--light">Khám phá bộ sưu tập</a>
        </div>
    </section>

    {{-- 2. DANH MỤC NỔI BẬT: lưới bất đối xứng 1 ô lớn + 4 ô nhỏ --}}
    <section id="featured-categories" class="section container-bloom" aria-labelledby="featuredCategoriesTitle">
        <div class="section-head">
            <div>
                <p class="eyebrow">Mua sắm theo danh mục</p>
                <h2 id="featuredCategoriesTitle" class="section-head__title">Danh mục <em>nổi bật</em></h2>
            </div>
            <a href="{{ route('products.index') }}" class="link-underline">Tất cả sản phẩm</a>
        </div>

        <div class="category-mosaic">
            @foreach ($featuredCategories as $category)
                <a href="{{ route('categories.show', $category->slug) }}" class="category-tile {{ $loop->first ? 'category-tile--large' : '' }}">
                    <img src="{{ $category->imageUrl() }}" alt="Danh mục {{ $category->name }}" width="800" height="1000" loading="lazy">
                    <span class="category-tile__label">
                        <span class="category-tile__count">{{ $categoryProductCounts[$category->id] }} sản phẩm</span>
                        <span class="category-tile__name">{{ $category->name }}</span>
                        <span class="category-tile__cta">Khám phá <i class="bi bi-arrow-right" aria-hidden="true"></i></span>
                    </span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- 3. 01 HÀNG MỚI VỀ: lưới các sản phẩm mới nhất --}}
    <section class="section section--tint" aria-labelledby="newArrivalsTitle">
        <div class="container-bloom">
            <div class="section-head">
                <span class="section-head__index">01</span>
                <h2 id="newArrivalsTitle" class="section-head__title">Hàng mới <em>về</em></h2>
                <a href="{{ route('products.index', ['sort' => 'newest']) }}" class="link-underline">Xem tất cả</a>
            </div>

            <div class="product-grid product-grid--4">
                @foreach ($newArrivals as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- 4. 02 SHOP THE LOOK: mỗi bộ phối đồ là một ảnh, bên dưới là link tới từng món trong bộ --}}
    <section class="section lookbook" aria-labelledby="lookbookTitle">
        <div class="container-bloom">
            <div class="section-head">
                <span class="section-head__index">02</span>
                <h2 id="lookbookTitle" class="section-head__title">Shop <em>the look</em></h2>
                <p class="lookbook__lead">Gợi ý phối đồ từ các món đang bán, bấm tên sản phẩm để xem chi tiết.</p>
            </div>

            <div class="lookbook-grid">
                @foreach ($looks as $look)
                    <figure class="look-card">
                        <img src="{{ brand_image($look['image'], $look['seed'], 1000, 1250) }}" alt="Bộ phối đồ {{ $look['title'] }}" width="1000" height="1250" loading="lazy">
                        <figcaption>
                            <span class="look-card__index">Look {{ sprintf('%02d', $loop->iteration) }}</span>
                            <strong class="look-card__title">{{ $look['title'] }}</strong>
                            <span>{{ $look['caption'] }}</span>
                            <ul class="look-card__products">
                                @foreach ($look['products'] as $product)
                                    <li>
                                        <a href="{{ route('products.show', $product) }}">{{ $product->name }}</a>
                                        <x-price :price="$product->price" :sale-price="$product->sale_price" />
                                    </li>
                                @endforeach
                            </ul>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 5. FLASH SALE: đếm ngược tới 23:59:59 hôm nay. Số giờ, phút, giây in sẵn từ server,
         sau đó đoạn script ở cuối khối này cập nhật mỗi giây --}}
    @if ($flashSaleProducts->isNotEmpty())
        <section class="section section--tint flash-sale" aria-labelledby="flashSaleTitle">
            <div class="container-bloom">
                <div class="flash-sale__head">
                    <div>
                        <p class="eyebrow">Ưu đãi chỉ trong hôm nay</p>
                        <h2 id="flashSaleTitle" class="flash-sale__title">Flash <em>sale</em></h2>
                    </div>

                    <div class="countdown" id="flashCountdown" data-seconds="{{ $flashSaleSecondsLeft }}" role="timer" aria-label="Thời gian còn lại của flash sale">
                        <div class="countdown__unit">
                            <span class="countdown__value" id="countdownHours">{{ sprintf('%02d', intdiv($flashSaleSecondsLeft, 3600)) }}</span>
                            <span class="countdown__label">Giờ</span>
                        </div>
                        <span class="countdown__sep" aria-hidden="true">:</span>
                        <div class="countdown__unit">
                            <span class="countdown__value" id="countdownMinutes">{{ sprintf('%02d', intdiv($flashSaleSecondsLeft % 3600, 60)) }}</span>
                            <span class="countdown__label">Phút</span>
                        </div>
                        <span class="countdown__sep" aria-hidden="true">:</span>
                        <div class="countdown__unit">
                            <span class="countdown__value" id="countdownSeconds">{{ sprintf('%02d', $flashSaleSecondsLeft % 60) }}</span>
                            <span class="countdown__label">Giây</span>
                        </div>
                    </div>
                    <p class="countdown__ended" id="countdownEnded" hidden>Flash sale hôm nay đã kết thúc, hẹn bạn ngày mai nhé!</p>

                    <a href="{{ route('products.index', ['sale' => 1]) }}" class="link-underline">Xem tất cả ưu đãi</a>
                </div>

                <div class="product-grid product-grid--4">
                    @foreach ($flashSaleProducts as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>
            </div>
        </section>

        @push('scripts')
            <script>
                let secondsLeft = Number(document.getElementById('flashCountdown').getAttribute('data-seconds'));

                // Số nhỏ hơn 10 thì thêm số 0 phía trước: 7 thành "07"
                function twoDigits(number) {
                    return number < 10 ? '0' + number : String(number);
                }

                // Mỗi giây bớt 1 giây rồi in lại giờ, phút, giây (cùng cách làm với bài đồng hồ setInterval)
                function updateCountdown() {
                    secondsLeft = secondsLeft - 1;

                    if (secondsLeft <= 0) {
                        clearInterval(countdownTimer);
                        document.getElementById('flashCountdown').hidden = true;
                        document.getElementById('countdownEnded').hidden = false;
                        return;
                    }

                    document.getElementById('countdownHours').innerText = twoDigits(Math.floor(secondsLeft / 3600));
                    document.getElementById('countdownMinutes').innerText = twoDigits(Math.floor(secondsLeft % 3600 / 60));
                    document.getElementById('countdownSeconds').innerText = twoDigits(secondsLeft % 60);
                }

                let countdownTimer = setInterval(updateCountdown, 1000);
            </script>
        @endpush
    @endif

    {{-- 6. 03 BÁN CHẠY NHẤT: tính từ số lượng đã bán trong các đơn hoàn thành --}}
    <section class="section container-bloom" aria-labelledby="bestSellersTitle">
        <div class="section-head">
            <span class="section-head__index">03</span>
            <h2 id="bestSellersTitle" class="section-head__title">Bán chạy <em>nhất</em></h2>
            <a href="{{ route('products.index', ['sort' => 'best_selling']) }}" class="link-underline">Xem tất cả</a>
        </div>

        <div class="product-grid product-grid--4">
            @foreach ($bestSellers as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    </section>

    {{-- 7. #BLOOMIEGIRLS: lưới ảnh kiểu Instagram, rê chuột hiện lớp phủ hồng (CSS) --}}
    <section class="section instagram" aria-labelledby="instagramTitle">
        <div class="container-bloom">
            <div class="instagram__head">
                <p class="eyebrow">Cộng đồng Bloomie</p>
                <h2 id="instagramTitle" class="section-head__title">#Bloomie<em>Girls</em></h2>
                <p>Gắn thẻ <strong>@bloomie.vn</strong> khi diện đồ Bloomie để xuất hiện tại đây.</p>
            </div>

            <div class="instagram__grid">
                @foreach ($instagramPosts as $post)
                    <a href="{{ config('shop.socials.instagram') }}" class="instagram__item" target="_blank" rel="noopener">
                        <img src="{{ brand_image($post['image'], $post['seed'], 600, 600) }}" alt="Khách hàng {{ $post['handle'] }} diện đồ Bloomie" width="600" height="600" loading="lazy">
                        <span class="instagram__overlay">
                            <i class="bi bi-instagram" aria-hidden="true"></i>
                            <span>{{ $post['handle'] }}</span>
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endsection
