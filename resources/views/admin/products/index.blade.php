{{--
    Danh sách sản phẩm: tìm theo tên hoặc SKU, lọc danh mục, trạng thái, sắp hết hàng; 15 sản phẩm mỗi trang. · [TV4]
    Nút "Đang bán" và "Nổi bật" là form PATCH nhỏ: bấm là đổi ngay, không cần vào trang sửa.
--}}
@extends('layouts.admin')

@section('title', 'Sản phẩm')
@section('page_title', 'Sản phẩm')

@section('page_actions')
    <a href="{{ route('admin.products.create') }}" class="btn-bloom btn-bloom--sm">
        <i class="bi bi-plus-lg" aria-hidden="true"></i> Thêm sản phẩm
    </a>
@endsection

@section('content')
    <form method="GET" action="{{ route('admin.products.index') }}" class="admin-toolbar" role="search">
        <div class="admin-toolbar__field admin-toolbar__field--grow">
            <label for="filter-q" class="visually-hidden">Tìm sản phẩm</label>
            <input type="search" id="filter-q" name="q" value="{{ $filters['q'] ?? '' }}" class="form-control" placeholder="Tìm theo tên hoặc mã SKU">
        </div>
        <div class="admin-toolbar__field">
            <label for="filter-category" class="visually-hidden">Danh mục</label>
            <select id="filter-category" name="category" class="form-select" onchange="this.form.submit()">
                <option value="">Tất cả danh mục</option>
                @foreach ($categories as $root)
                    <option value="{{ $root->id }}" @selected((string) ($filters['category'] ?? '') === (string) $root->id)>{{ $root->name }}</option>
                    @foreach ($root->children as $child)
                        <option value="{{ $child->id }}" @selected((string) ($filters['category'] ?? '') === (string) $child->id)>&nbsp;&nbsp;{{ $child->name }}</option>
                    @endforeach
                @endforeach
            </select>
        </div>
        <div class="admin-toolbar__field">
            <label for="filter-status" class="visually-hidden">Trạng thái</label>
            <select id="filter-status" name="status" class="form-select" onchange="this.form.submit()">
                <option value="">Mọi trạng thái</option>
                <option value="active" @selected(($filters['status'] ?? '') === 'active')>Đang bán</option>
                <option value="hidden" @selected(($filters['status'] ?? '') === 'hidden')>Đã ẩn</option>
                <option value="featured" @selected(($filters['status'] ?? '') === 'featured')>Nổi bật</option>
            </select>
        </div>
        <label class="form-check admin-toolbar__check">
            <input type="checkbox" name="stock" value="low" class="form-check-input" @checked(isset($filters['stock'])) onchange="this.form.submit()">
            <span class="form-check-label">Sắp hết hàng</span>
        </label>
        <button type="submit" class="btn-bloom btn-bloom--sm">Lọc</button>
        @if ($filters !== [])
            <a href="{{ route('admin.products.index') }}" class="link-underline">Xóa bộ lọc</a>
        @endif
    </form>

    <div class="admin-card admin-card--flush">
        <div class="table-responsive">
            <table class="table admin-table table-hover">
                <thead>
                    <tr>
                        <th scope="col">Sản phẩm</th>
                        <th scope="col">Giá</th>
                        <th scope="col" class="text-center">Tồn kho</th>
                        <th scope="col">Hiển thị</th>
                        <th scope="col" class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        @php
                            // Tính từ biến thể đã nạp sẵn: tổng tồn kho và số biến thể dưới ngưỡng sắp hết
                            $totalStock = $product->variants->sum('stock');
                            $lowStockCount = $product->variants->where('stock', '<', \App\Models\ProductVariant::LOW_STOCK_THRESHOLD)->count();
                        @endphp
                        <tr>
                            <td>
                                <span class="admin-entity">
                                    <img src="{{ $product->thumbnailUrl() }}" alt="" class="admin-thumb" width="40" height="53" loading="lazy">
                                    <span>
                                        <a href="{{ route('admin.products.edit', $product) }}" class="admin-entity__name">{{ $product->name }}</a>
                                        <small class="admin-muted d-block">
                                            {{ $product->category->parent ? $product->category->parent->name.' · ' : '' }}{{ $product->category->name }}
                                        </small>
                                    </span>
                                </span>
                            </td>
                            <td><x-price :price="$product->price" :sale-price="$product->sale_price" /></td>
                            <td class="text-center">
                                {{ $totalStock }}
                                @if ($lowStockCount > 0)
                                    <span class="admin-badge admin-badge--warning d-block mt-1">{{ $lowStockCount }} biến thể sắp hết</span>
                                @endif
                            </td>
                            <td>
                                {{-- Mỗi nút là một form PATCH nhỏ, ô ẩn field cho controller biết đổi cột nào --}}
                                <div class="admin-toggles">
                                    <form method="POST" action="{{ route('admin.products.toggle', $product) }}" class="admin-inline-form">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="field" value="is_active">
                                        <button type="submit" @class(['admin-pill', 'is-on' => $product->is_active]) aria-pressed="{{ $product->is_active ? 'true' : 'false' }}" title="Bấm để đổi">
                                            Đang bán
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.products.toggle', $product) }}" class="admin-inline-form">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="field" value="is_featured">
                                        <button type="submit" @class(['admin-pill', 'is-on' => $product->is_featured]) aria-pressed="{{ $product->is_featured ? 'true' : 'false' }}" title="Bấm để đổi">
                                            Nổi bật
                                        </button>
                                    </form>
                                </div>
                            </td>
                            <td class="text-end">
                                <div class="admin-actions">
                                    @if ($product->is_active)
                                        <a href="{{ route('products.show', $product) }}" class="admin-icon-btn" target="_blank" rel="noopener" aria-label="Xem {{ $product->name }} trên cửa hàng" title="Xem trên cửa hàng">
                                            <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
                                        </a>
                                    @endif
                                    <a href="{{ route('admin.products.edit', $product) }}" class="admin-icon-btn" aria-label="Sửa {{ $product->name }}" title="Sửa">
                                        <i class="bi bi-pencil" aria-hidden="true"></i>
                                    </a>
                                    @include('admin.partials.delete-button', [
                                        'action' => route('admin.products.destroy', $product),
                                        'confirm' => "Xóa “{$product->name}” cùng toàn bộ ảnh và biến thể? Đơn hàng cũ vẫn giữ thông tin sản phẩm.",
                                        'label' => "Xóa {$product->name}",
                                    ])
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="admin-muted">Không có sản phẩm nào khớp bộ lọc.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="admin-pagination">
        {{ $products->links() }}
    </div>
@endsection
