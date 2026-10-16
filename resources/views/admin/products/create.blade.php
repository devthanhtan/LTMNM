{{-- Thêm sản phẩm · [TV4] --}}
@extends('layouts.admin')

@section('title', 'Thêm sản phẩm')
@section('page_title', 'Thêm sản phẩm')

@section('content')
    @include('admin.products._form')
@endsection
