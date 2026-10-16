{{--
    Kiểm duyệt đánh giá: lọc theo trạng thái hiển thị, số sao, từ khóa; ẩn/hiện; xóa. · [TV4]
--}}
@extends('layouts.admin')

@section('title', 'Đánh giá')
@section('page_title', 'Đánh giá')

@section('content')
    <form method="GET" action="{{ route('admin.reviews.index') }}" class="admin-toolbar" role="search">
        <div class="admin-toolbar__field admin-toolbar__field--grow">
            <label for="filter-q" class="visually-hidden">Tìm đánh giá</label>
            <input type="search" id="filter-q" name="q" value="{{ $filters['q'] ?? '' }}" class="form-control" placeholder="Tìm theo sản phẩm, khách hoặc nội dung">
        </div>
        <div class="admin-toolbar__field">
            <label for="filter-visibility" class="visually-hidden">Trạng thái</label>
            <select id="filter-visibility" name="visibility" class="form-select" onchange="this.form.submit()">
                <option value="">Đang hiện và đã ẩn</option>
                <option value="visible" @selected(($filters['visibility'] ?? '') === 'visible')>Đang hiện</option>
                <option value="hidden" @selected(($filters['visibility'] ?? '') === 'hidden')>Đã ẩn</option>
            </select>
        </div>
        <div class="admin-toolbar__field">
            <label for="filter-rating" class="visually-hidden">Số sao</label>
            <select id="filter-rating" name="rating" class="form-select" onchange="this.form.submit()">
                <option value="">Mọi số sao</option>
                @for ($star = 5; $star >= 1; $star--)
                    <option value="{{ $star }}" @selected((string) ($filters['rating'] ?? '') === (string) $star)>{{ $star }} sao</option>
                @endfor
            </select>
        </div>
        <button type="submit" class="btn-bloom btn-bloom--sm">Lọc</button>
        @if ($filters !== [])
            <a href="{{ route('admin.reviews.index') }}" class="link-underline">Xóa bộ lọc</a>
        @endif
    </form>

    <div class="admin-card admin-card--flush">
        <div class="table-responsive">
            <table class="table admin-table table-hover">
                <thead>
                    <tr>
                        <th scope="col">Sản phẩm</th>
                        <th scope="col">Khách hàng</th>
                        <th scope="col">Đánh giá</th>
                        <th scope="col">Ngày</th>
                        <th scope="col">Hiển thị</th>
                        <th scope="col" class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reviews as $review)
                        <tr @class(['is-muted-row' => ! $review->is_visible])>
                            <td><a href="{{ route('admin.products.edit', $review->product) }}">{{ $review->product->name }}</a></td>
                            <td>{{ $review->user->name }}</td>
                            <td class="admin-review">
                                <x-rating-stars :value="$review->rating" size="sm" />
                                @if ($review->comment)
                                    <p>{{ $review->comment }}</p>
                                @endif
                            </td>
                            <td>{{ $review->created_at->format('d/m/Y') }}</td>
                            <td>
                                <span @class(['admin-badge', 'admin-badge--success' => $review->is_visible, 'admin-badge--muted' => ! $review->is_visible])>
                                    {{ $review->is_visible ? 'Đang hiện' : 'Đã ẩn' }}
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="admin-actions">
                                    <form method="POST" action="{{ route('admin.reviews.toggle', $review) }}" class="admin-inline-form">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="admin-icon-btn" aria-label="{{ $review->is_visible ? 'Ẩn' : 'Hiện' }} đánh giá của {{ $review->user->name }}" title="{{ $review->is_visible ? 'Ẩn khỏi trang sản phẩm' : 'Hiện lại' }}">
                                            <i class="bi {{ $review->is_visible ? 'bi-eye-slash' : 'bi-eye' }}" aria-hidden="true"></i>
                                        </button>
                                    </form>
                                    @include('admin.partials.delete-button', [
                                        'action' => route('admin.reviews.destroy', $review),
                                        'confirm' => "Xóa hẳn đánh giá của {$review->user->name}? Nếu chỉ muốn tạm giấu, hãy bấm Ẩn.",
                                        'label' => "Xóa đánh giá của {$review->user->name}",
                                    ])
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="admin-muted">Không có đánh giá nào khớp bộ lọc.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="admin-pagination">
        {{ $reviews->links() }}
    </div>
@endsection
