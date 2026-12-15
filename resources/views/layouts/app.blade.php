<!DOCTYPE html>
{{--
    Layout gốc của mọi trang khách hàng · [TV1 dựng khung, TV2 phụ trách giao diện]
    Trang con dùng: @extends('layouts.app') rồi khai báo các @section:
      title, meta_description (mô tả riêng từng trang), content; @push('meta'), @push('styles'), @push('scripts').
    Các thẻ script đặt ở cuối body như bài thực hành JavaScript: lúc script chạy, HTML phía trên đã dựng xong
    nên getElementById, querySelector tìm được mọi phần tử.
--}}
@php
    // Dữ liệu dùng chung cho header, footer và menu điện thoại: tính 1 lần ở đây, các file @include tự nhận biến
    $menuCategories = \App\Models\Category::menu();
    // Số trên biểu tượng giỏ: cộng số lượng trong session('cart') dạng [id biến thể => số lượng], không truy vấn CSDL
    $cartCount = array_sum(session('cart', []));
@endphp
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>
        @hasSection('title')
            @yield('title') | {{ config('shop.name') }}
        @else
            {{ config('shop.name') }} – {{ config('shop.slogan') }}
        @endif
    </title>
    <meta name="description" content="@yield('meta_description', 'Bloomie – thời trang nữ thanh lịch, nữ tính cho cô gái 18–30 tuổi. Miễn phí giao hàng từ 499K, đổi trả trong 7 ngày.')">
    @stack('meta')

    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">

    @include('partials.vendor-styles')
    <link rel="stylesheet" href="{{ versioned_asset('css/app.css') }}">
    @stack('styles')
</head>
<body>
    <a href="#main-content" class="skip-link">Bỏ qua menu, tới nội dung chính</a>

    @include('partials.announcement-bar')
    @include('partials.header')
    @include('partials.mobile-menu')

    <div class="container-bloom">
        @include('partials.flash')
    </div>

    <main id="main-content" tabindex="-1">
        @yield('content')
    </main>

    @include('partials.footer')
    @include('partials.confirm-modal')

    @include('partials.vendor-scripts')
    {{-- Gợi ý tìm kiếm dùng ở ô tìm kiếm trên header nên nạp ở mọi trang --}}
    <script src="{{ versioned_asset('js/search.js') }}"></script>
    {{-- Script riêng của từng trang (VD cart.js ở trang chi tiết) chạy sau cùng --}}
    @stack('scripts')
</body>
</html>
