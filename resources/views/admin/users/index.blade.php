{{--
    Danh sách khách hàng: tìm theo tên, email, số điện thoại; lọc đang hoạt động / đã khóa. · [TV4]
--}}
@extends('layouts.admin')

@section('title', 'Khách hàng')
@section('page_title', 'Khách hàng')

@section('content')
    <form method="GET" action="{{ route('admin.users.index') }}" class="admin-toolbar" role="search">
        <div class="admin-toolbar__field admin-toolbar__field--grow">
            <label for="filter-q" class="visually-hidden">Tìm khách hàng</label>
            <input type="search" id="filter-q" name="q" value="{{ $filters['q'] ?? '' }}" class="form-control" placeholder="Tìm theo tên, email hoặc số điện thoại">
        </div>
        <div class="admin-toolbar__field">
            <label for="filter-status" class="visually-hidden">Trạng thái tài khoản</label>
            <select id="filter-status" name="status" class="form-select" onchange="this.form.submit()">
                <option value="">Mọi trạng thái</option>
                <option value="active" @selected(($filters['status'] ?? '') === 'active')>Đang hoạt động</option>
                <option value="locked" @selected(($filters['status'] ?? '') === 'locked')>Đã khóa</option>
            </select>
        </div>
        <button type="submit" class="btn-bloom btn-bloom--sm">Lọc</button>
        @if ($filters !== [])
            <a href="{{ route('admin.users.index') }}" class="link-underline">Xóa bộ lọc</a>
        @endif
    </form>

    <div class="admin-card admin-card--flush">
        <div class="table-responsive">
            <table class="table admin-table table-hover">
                <thead>
                    <tr>
                        <th scope="col">Khách hàng</th>
                        <th scope="col">Số điện thoại</th>
                        <th scope="col" class="text-center">Số đơn</th>
                        <th scope="col" class="text-end">Đã chi tiêu</th>
                        <th scope="col">Ngày đăng ký</th>
                        <th scope="col">Tài khoản</th>
                        <th scope="col" class="text-end"><span class="visually-hidden">Thao tác</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>
                                <a href="{{ route('admin.users.show', $user) }}" class="admin-entity__name">{{ $user->name }}</a>
                                <small class="admin-muted d-block">{{ $user->email }}</small>
                            </td>
                            <td>{{ $user->phone ?? 'Chưa có' }}</td>
                            <td class="text-center">{{ $orderCounts[$user->id] ?? 0 }}</td>
                            <td class="text-end">{{ format_vnd($totalSpent[$user->id] ?? 0) }}</td>
                            <td>{{ $user->created_at->format('d/m/Y') }}</td>
                            <td>
                                <span @class(['admin-badge', 'admin-badge--success' => $user->is_active, 'admin-badge--danger' => ! $user->is_active])>
                                    {{ $user->is_active ? 'Đang hoạt động' : 'Đã khóa' }}
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="admin-actions">
                                    <a href="{{ route('admin.users.show', $user) }}" class="admin-icon-btn" aria-label="Xem {{ $user->name }}" title="Xem lịch sử mua">
                                        <i class="bi bi-eye" aria-hidden="true"></i>
                                    </a>
                                    @include('admin.users._toggle', ['user' => $user, 'compact' => true])
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="admin-muted">Không có khách hàng nào khớp bộ lọc.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="admin-pagination">
        {{ $users->links() }}
    </div>
@endsection
