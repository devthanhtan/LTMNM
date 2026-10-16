{{--
    Sản phẩm yêu thích /yeu-thich · [TV3]
    Dùng lại <x-product-card> của TV2; dưới mỗi thẻ là form "Bỏ yêu thích" gửi tới route wishlist.toggle.
--}}
@extends('layouts.app')

@section('title', 'Sản phẩm yêu thích')
@section('meta_description', 'Những món đồ bạn đã thả tim tại Bloomie.')

@push('meta')
    <meta name="robots" content="noindex">
@endpush

@section('content')
    <section class="page-section container-bloom">
        <header class="page-header">
            <p class="eyebrow">Tài khoản</p>
            <h1 class="page-title">Sản phẩm <em>yêu thích</em></h1>
        </header>

        <div class="account-layout">
            @include('partials.account-nav')

            <div class="account-content">
                @if ($products->isEmpty())
                    <x-empty-state icon="bi-heart" title="Chưa có sản phẩm yêu thích" :action-url="route('products.index')" action-label="Khám phá ngay">
                        Bấm nút "Thêm vào yêu thích" ở trang chi tiết sản phẩm để lưu lại những món bạn thích nhé.
                    </x-empty-state>
                @else
                    <p class="wishlist__count">Bạn đang lưu <strong>{{ $products->total() }}</strong> sản phẩm.</p>

                    <div class="product-grid wishlist__grid">
                        @foreach ($products as $product)
                            <div class="wishlist__item">
                                <x-product-card :product="$product" />
                                <form method="POST" action="{{ route('wishlist.toggle', $product) }}" class="wishlist__remove">
                                    @csrf
                                    <button type="submit" class="btn-bloom btn-bloom--outline btn-bloom--sm btn-bloom--block">
                                        <i class="bi bi-heartbreak" aria-hidden="true"></i> Bỏ yêu thích
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>

                    {{ $products->links() }}
                @endif
            </div>
        </div>
    </section>
@endsection
