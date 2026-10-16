{{-- Sửa sản phẩm: form thông tin và ảnh, bên dưới là khung biến thể · [TV4] --}}
@extends('layouts.admin')

@section('title', "Sửa {$product->name}")
@section('page_title', "Sửa: {$product->name}")

@section('page_actions')
    @include('admin.partials.delete-button', [
        'action' => route('admin.products.destroy', $product),
        'confirm' => "Xóa “{$product->name}” cùng toàn bộ ảnh và biến thể? Đơn hàng cũ vẫn giữ thông tin sản phẩm.",
        'label' => "Xóa {$product->name}",
    ])
@endsection

@section('content')
    @include('admin.products._form')
    @include('admin.products._variants')
@endsection
