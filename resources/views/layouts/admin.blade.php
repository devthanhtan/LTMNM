<!DOCTYPE html>
{{--
    Layout trang quản trị · [TV4]
    Trang con: @extends('layouts.admin') + @section('title'), @section('page_title'), @section('page_actions') (nút bên phải tiêu đề), @section('content').
    Số đơn chờ xác nhận và tin chưa đọc cạnh menu do admin/partials/sidebar tự đếm.
    Script đặt ở cuối body. Trang Tổng quan đẩy Chart.js và đoạn vẽ biểu đồ vào stack scripts.
--}}
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Tổng quan') · Quản trị {{ config('shop.name') }}</title>

    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">

    @include('partials.vendor-styles')
    <link rel="stylesheet" href="{{ versioned_asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ versioned_asset('css/admin.css') }}">
    @stack('styles')
</head>
<body class="admin-body">
    <a href="#main-content" class="skip-link">Bỏ qua menu, tới nội dung chính</a>

    <div class="admin-shell">
        @include('admin.partials.sidebar')

        <div class="admin-main">
            @include('admin.partials.topbar')

            <main id="main-content" class="admin-content" tabindex="-1">
                @include('partials.flash')
                @yield('content')
            </main>
        </div>
    </div>

    @include('partials.confirm-modal')
    @include('partials.vendor-scripts')
    @stack('scripts')
</body>
</html>
