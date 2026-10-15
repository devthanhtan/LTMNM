{{--
    Danh sách sản phẩm: /san-pham và /danh-muc/{slug} dùng chung view này · [TV2]
    Bộ lọc là form GET: mỗi lần đổi lựa chọn là gửi form, trang tải lại với tham số trên URL
    (VD /san-pham?sizes[]=M&sort=price_asc), nên copy link hay F5 vẫn giữ nguyên bộ lọc.
--}}
@extends('layouts.app')

@section('title', $title)
@section('meta_description', $category
    ? "Bộ sưu tập {$category->name} của Bloomie: thiết kế nữ tính, thanh lịch, nhiều size và màu. Miễn phí giao hàng từ 499K."
    : 'Khám phá thời trang nữ Bloomie: đầm, áo, chân váy, set đồ, áo khoác, phụ kiện. Lọc theo size, màu, giá. Miễn phí giao hàng từ 499K.')

@php
    $breadcrumb = ['Sản phẩm' => $category ? route('products.index') : null];

    // Chip điều hướng: danh mục gốc thì hiện các danh mục con, danh mục con thì hiện các danh mục cùng cấp
    $navParent = null;
    $navChildren = collect();
    $currentCategoryId = null;

    if ($category !== null) {
        if ($category->parent !== null) {
            $breadcrumb[$category->parent->name] = route('categories.show', $category->parent->slug);
            $navParent = $category->parent;
        } else {
            $navParent = $category;
        }

        $breadcrumb[$category->name] = null;
        $navChildren = $navParent->children;
        $currentCategoryId = $category->id;
    }
@endphp

@section('content')
    <section class="page-section listing container-bloom">
        <header class="listing__header">
            <x-breadcrumb :items="$breadcrumb" />
            <h1 class="page-title">{{ $title }}</h1>
            <p class="listing__count">{{ $products->total() }} sản phẩm</p>

            @if ($navChildren->isNotEmpty())
                <nav class="chip-nav" aria-label="Danh mục trong {{ $navParent->name }}">
                    <a href="{{ route('categories.show', $navParent->slug) }}" class="chip {{ $currentCategoryId === $navParent->id ? 'is-active' : '' }}">Tất cả</a>
                    @foreach ($navChildren as $child)
                        <a href="{{ route('categories.show', $child->slug) }}" class="chip {{ $currentCategoryId === $child->id ? 'is-active' : '' }}">{{ $child->name }}</a>
                    @endforeach
                </nav>
            @endif
        </header>

        <div class="listing__layout">
            {{-- offcanvas-lg: màn hình lớn là cột cố định bên trái, điện thoại thành bảng trượt từ trái --}}
            <aside class="listing__filters offcanvas-lg offcanvas-start" tabindex="-1" id="filterPanel" aria-labelledby="filterPanelTitle">
                <div class="offcanvas-header d-lg-none">
                    <h2 class="offcanvas-title" id="filterPanelTitle">Bộ lọc</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#filterPanel" aria-label="Đóng bộ lọc"></button>
                </div>
                <div class="offcanvas-body">
                    @include('client.products._filters')
                </div>
            </aside>

            <div class="listing__main">
                <div class="listing__toolbar">
                    <button class="btn-bloom btn-bloom--outline btn-bloom--sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#filterPanel" aria-controls="filterPanel">
                        <i class="bi bi-sliders" aria-hidden="true"></i> Bộ lọc
                    </button>

                    <label class="listing__sort">
                        <span>Sắp xếp</span>
                        {{-- form="filterForm": select nằm ngoài thẻ <form> nhưng vẫn thuộc form bộ lọc.
                             onchange="this.form.submit()": chọn cách sắp xếp là gửi form ngay, giống bài lọc của Lab 6 --}}
                        <select name="sort" form="filterForm" class="form-select" onchange="this.form.submit()">
                            @foreach ($sorts as $value => $label)
                                <option value="{{ $value }}" @selected($filters['sort'] === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>
                </div>

                <div class="listing__results">
                    @if ($products->isEmpty())
                        <x-empty-state icon="bi-search-heart" title="Không tìm thấy sản phẩm phù hợp" :action-url="$pageUrl" action-label="Xóa bộ lọc">
                            Bạn thử bỏ bớt điều kiện lọc hoặc tìm với từ khóa khác nhé.
                        </x-empty-state>
                    @else
                        <div class="product-grid">
                            @foreach ($products as $product)
                                <x-product-card :product="$product" />
                            @endforeach
                        </div>

                        {{-- Controller gọi withQueryString() nên link phân trang giữ nguyên bộ lọc đang chọn --}}
                        <div class="listing__pagination">
                            {{ $products->onEachSide(1)->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
