{{--
    Trang giỏ hàng /gio-hang · [TV3]
    Nội dung là client.cart._content (view 'page'); sửa số lượng, xóa, áp mã đều là form thường,
    xử lý xong quay lại trang này kèm thông báo.
--}}
@extends('layouts.app')

@section('title', 'Giỏ hàng')
@section('meta_description', 'Xem lại sản phẩm đã chọn, áp mã giảm giá và thanh toán đơn hàng tại Bloomie.')

@push('meta')
    {{-- Trang riêng của từng khách, không cho Google lập chỉ mục --}}
    <meta name="robots" content="noindex">
@endpush

@section('content')
    <section class="page-section container-bloom">
        <x-breadcrumb :items="['Giỏ hàng' => null]" />
        @include('client.checkout._steps', ['current' => 1])

        <header class="page-header">
            <h1 class="page-title">Giỏ <em>hàng</em></h1>
        </header>

        {{-- Lỗi khi đổi số lượng (VD vượt tồn kho) quay về trang này dưới khóa quantity --}}
        @error('quantity')
            <x-alert type="error" class="mb-3">{{ $message }}</x-alert>
        @enderror

        @include('client.cart._content', ['cart' => $cart, 'view' => 'page'])
    </section>
@endsection
