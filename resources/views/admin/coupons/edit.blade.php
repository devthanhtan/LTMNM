{{-- Sửa mã giảm giá · [TV4] --}}
@extends('layouts.admin')

@section('title', "Sửa mã {$coupon->code}")
@section('page_title', "Sửa mã {$coupon->code}")

@section('content')
    @include('admin.coupons._form')
@endsection
