<!DOCTYPE html>
{{--
    Khung chung cho các trang lỗi 403, 404, 419, 429, 500 · [TV1]
    KHÔNG kế thừa layouts.app vì layout đó truy vấn CSDL (menu danh mục, giỏ hàng):
    trang lỗi 500 phải hiện được ngay cả khi chính CSDL đang gặp sự cố.
--}}
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('code') · @yield('title') | {{ config('shop.name') }}</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    @include('partials.vendor-styles')
    <link rel="stylesheet" href="{{ versioned_asset('css/app.css') }}">
</head>
<body class="error-page">
    <main class="error-shell">
        <div class="error-shell__content">
            <a href="{{ route('home') }}" class="site-logo">Bloomie</a>

            <p class="error-shell__code" aria-hidden="true">@yield('code')</p>
            <h1 class="error-shell__title">@yield('title')</h1>
            <p class="error-shell__message">@yield('message')</p>

            <div class="error-shell__actions">
                @section('actions')
                    <a href="{{ route('home') }}" class="btn-bloom">Về trang chủ</a>
                    <a href="{{ route('products.index') }}" class="btn-bloom btn-bloom--outline">Xem sản phẩm</a>
                @show
            </div>

            <p class="error-shell__help">Cần hỗ trợ? Gọi <a href="tel:{{ config('shop.hotline') }}">{{ config('shop.hotline') }}</a> hoặc email <a href="mailto:{{ config('shop.email') }}">{{ config('shop.email') }}</a>.</p>
        </div>

        <figure class="error-shell__media">
            <img src="{{ brand_image('images/errors/error.jpg', 'bloomie-error', 900, 1200) }}" alt="" width="900" height="1200">
        </figure>
    </main>
</body>
</html>
