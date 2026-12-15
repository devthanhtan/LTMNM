{{--
    Trang chi tiết sản phẩm · [TV2]
    Cột trái: ảnh lớn và dãy ảnh nhỏ. Cột phải: tên, giá, form chọn phân loại và thêm vào giỏ, thông tin thêm.
--}}
@extends('layouts.app')

@php
    $metaDescription = \Illuminate\Support\Str::limit(strip_tags((string) $product->description), 155);
    $breadcrumb = ['Sản phẩm' => route('products.index')];

    if ($product->category->parent) {
        $breadcrumb[$product->category->parent->name] = route('categories.show', $product->category->parent->slug);
    }

    $breadcrumb[$product->category->name] = route('categories.show', $product->category->slug);
    $breadcrumb[$product->name] = null;

    // Ảnh lớn ban đầu là ảnh đầu tiên; sản phẩm chưa có ảnh nào thì dùng ảnh đại diện
    if ($product->images->isNotEmpty()) {
        $mainImageUrl = $product->images->first()->url();
    } else {
        $mainImageUrl = $product->thumbnailUrl();
    }
@endphp

@section('title', $product->name)
@section('meta_description', $metaDescription)

@push('scripts')
    <script src="{{ versioned_asset('js/cart.js') }}"></script>
@endpush

@section('content')
    <section class="product-detail container-bloom">
        <x-breadcrumb :items="$breadcrumb" />

        <div class="product-detail__layout">
            {{-- Ảnh lớn kèm 2 nút chuyển ảnh trái/phải và dãy ảnh nhỏ bên dưới --}}
            <div class="product-gallery">
                <div class="product-gallery__stage">
                    <img src="{{ $mainImageUrl }}" alt="{{ $product->name }}" id="mainImage" class="product-gallery__main" width="600" height="800" fetchpriority="high">

                    @if ($product->images->count() > 1)
                        <button type="button" class="product-gallery__nav product-gallery__nav--prev" id="galleryPrevBtn" aria-label="Xem ảnh trước">
                            <i class="bi bi-chevron-left" aria-hidden="true"></i>
                        </button>
                        <button type="button" class="product-gallery__nav product-gallery__nav--next" id="galleryNextBtn" aria-label="Xem ảnh tiếp theo">
                            <i class="bi bi-chevron-right" aria-hidden="true"></i>
                        </button>
                        <span class="product-gallery__counter" id="galleryCounter" aria-live="polite">1 / {{ $product->images->count() }}</span>
                    @endif
                </div>

                @if ($product->images->count() > 1)
                    <div class="product-gallery__thumbs">
                        @foreach ($product->images as $image)
                            <button type="button"
                                @class(['product-gallery__thumb', 'is-active' => $loop->first])
                                data-image-url="{{ $image->url() }}"
                                data-image-color="{{ $image->color ?? '' }}"
                                data-image-index="{{ $loop->index }}"
                                aria-label="Xem ảnh {{ $loop->iteration }}">
                                <img src="{{ $image->url() }}" alt="" width="120" height="160" loading="lazy">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="product-info">
                <div class="product-info__sticky">
                    <p class="eyebrow"><a href="{{ route('categories.show', $product->category->slug) }}">{{ $product->category->name }}</a></p>
                    <h1 class="product-info__name">{{ $product->name }}</h1>

                    @if ($reviewSummary['total'] > 0)
                        <a href="#reviews" class="product-info__rating">
                            <x-rating-stars :value="$reviewSummary['average']" size="sm" />
                            <span>{{ number_format($reviewSummary['average'], 1, ',', '.') }} · {{ $reviewSummary['total'] }} đánh giá</span>
                        </a>
                    @else
                        <p class="product-info__rating">Chưa có đánh giá</p>
                    @endif

                    <x-price :price="$product->price" :sale-price="$product->sale_price" show-percent class="product-info__price" />

                    @include('client.products._variant-picker', ['product' => $product])

                    @php
                        $distinctSizes = $product->variants->pluck('size')->unique()->values()->all();
                        $isAccessoryNoSize = count($distinctSizes) === 1 && $distinctSizes[0] === 'Free';
                    @endphp

                    <ul class="product-info__perks">
                        <li><i class="bi bi-truck" aria-hidden="true"></i> Miễn phí giao hàng cho đơn từ {{ format_vnd(config('shop.free_ship_threshold')) }}</li>
                        <li><i class="bi bi-arrow-repeat" aria-hidden="true"></i> {{ $isAccessoryNoSize ? 'Đổi trả miễn phí trong 7 ngày' : 'Đổi size miễn phí trong 7 ngày' }}</li>
                        <li><i class="bi bi-shield-check" aria-hidden="true"></i> Thanh toán khi nhận hàng hoặc chuyển khoản VietQR</li>
                    </ul>

                    <div class="accordion product-accordion" id="productAccordion">
                        @php
                            $sections = [
                                'description' => ['title' => 'Mô tả', 'open' => true],
                                'material' => ['title' => 'Chất liệu & bảo quản', 'open' => false],
                            ];
                            if (! $isAccessoryNoSize) {
                                $sections['size'] = ['title' => 'Bảng size', 'open' => false];
                            }
                            $sections['return'] = ['title' => 'Giao hàng & đổi trả', 'open' => false];
                        @endphp
                        @foreach ($sections as $key => $section)
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="heading-{{ $key }}">
                                    <button class="accordion-button {{ $section['open'] ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#panel-{{ $key }}" aria-expanded="{{ $section['open'] ? 'true' : 'false' }}" aria-controls="panel-{{ $key }}">
                                        {{ $section['title'] }}
                                    </button>
                                </h2>
                                <div id="panel-{{ $key }}" class="accordion-collapse collapse {{ $section['open'] ? 'show' : '' }}" aria-labelledby="heading-{{ $key }}">
                                    <div class="accordion-body">
                                        @switch($key)
                                            @case('description')
                                                <p>{{ $product->description }}</p>
                                                @break
                                            @case('material')
                                                <p>{{ $product->material }}</p>
                                                @break
                                            @case('size')
                                                @include('partials.size-table')
                                                <a href="{{ route('pages.size-guide') }}" class="link-underline">Cách đo và gợi ý size</a>
                                                @break
                                            @default
                                                <p>Giao hàng toàn quốc trong 2 đến 4 ngày làm việc. Đơn từ {{ format_vnd(config('shop.free_ship_threshold')) }} được miễn phí giao hàng, dưới mức này phí {{ format_vnd(config('shop.shipping_fee')) }}.</p>
                                                <p>Đổi size hoặc đổi mẫu trong 7 ngày kể từ khi nhận hàng, sản phẩm còn nguyên tem mác và chưa qua giặt.</p>
                                        @endswitch
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Đánh giá: điểm trung bình, phân bố số sao, 6 đánh giá mới nhất --}}
    <section id="reviews" class="section container-bloom product-reviews" aria-labelledby="reviewsTitle">
        <div class="section-head">
            <h2 id="reviewsTitle" class="section-head__title">Đánh giá <em>từ khách hàng</em></h2>
        </div>

        @if ($reviewSummary['total'] > 0)
            <div class="product-reviews__layout">
                <div class="review-summary">
                    <p class="review-summary__score">{{ number_format($reviewSummary['average'], 1, ',', '.') }}</p>
                    <x-rating-stars :value="$reviewSummary['average']" size="lg" />
                    <p class="review-summary__total">{{ $reviewSummary['total'] }} đánh giá</p>
                    <ul class="review-summary__bars">
                        @foreach ($reviewSummary['distribution'] as $stars => $count)
                            <li>
                                <span>{{ $stars }} <i class="bi bi-star-fill" aria-hidden="true"></i></span>
                                <span class="review-bar" aria-hidden="true"><span style="--value: {{ $count / $reviewSummary['total'] }}"></span></span>
                                <span>{{ $count }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <ul class="review-list">
                    @foreach ($reviews as $review)
                        <li class="review">
                            <div class="review__head">
                                <strong>{{ $review->user->name }}</strong>
                                <span class="review__badge"><i class="bi bi-patch-check" aria-hidden="true"></i> Đã mua hàng</span>
                            </div>
                            <x-rating-stars :value="$review->rating" size="sm" />
                            @if ($review->comment)
                                <p>{{ $review->comment }}</p>
                            @endif
                            <time class="review__date" datetime="{{ $review->created_at->toDateString() }}">{{ $review->created_at->format('d/m/Y') }}</time>
                        </li>
                    @endforeach
                </ul>
            </div>
        @else
            <x-empty-state icon="bi-chat-heart" title="Chưa có đánh giá nào">
                Hãy là người đầu tiên chia sẻ cảm nhận sau khi nhận hàng nhé.
            </x-empty-state>
        @endif

        {{-- TV3: form viết hoặc sửa đánh giá ($userReview, $canReview do ProductController::show gửi sang) --}}
        @include('client.products._review-form', ['product' => $product])
    </section>

    @if ($related->isNotEmpty())
        <section class="section section--tint" aria-labelledby="relatedTitle">
            <div class="container-bloom">
                <div class="section-head">
                    <h2 id="relatedTitle" class="section-head__title">Có thể bạn <em>cũng thích</em></h2>
                    <a href="{{ route('categories.show', $product->category->slug) }}" class="link-underline">Xem thêm {{ mb_strtolower($product->category->name) }}</a>
                </div>
                <div class="product-grid product-grid--4">
                    @foreach ($related as $relatedProduct)
                        <x-product-card :product="$relatedProduct" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($recentlyViewed->isNotEmpty())
        <section class="section container-bloom" aria-labelledby="recentTitle">
            <div class="section-head">
                <h2 id="recentTitle" class="section-head__title">Bạn đã xem <em>gần đây</em></h2>
            </div>
            <div class="product-grid product-grid--4">
                @foreach ($recentlyViewed as $viewedProduct)
                    <x-product-card :product="$viewedProduct" />
                @endforeach
            </div>
        </section>
    @endif
@endsection
