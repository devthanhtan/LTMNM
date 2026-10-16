{{-- Sửa danh mục · [TV4] --}}
@extends('layouts.admin')

@section('title', "Sửa danh mục {$category->name}")
@section('page_title', "Sửa: {$category->name}")

@section('content')
    @include('admin.categories._form')
@endsection
