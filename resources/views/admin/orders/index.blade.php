{{--
    Danh sách đơn hàng: tab theo trạng thái (kèm số đơn), lọc theo mã đơn, khoảng ngày, phương thức thanh toán. · [TV4]
--}}
@extends('layouts.admin')

@section('title', 'Đơn hàng')
@section('page_title', 'Đơn hàng')

@section('content')
    @php
        // Link của các tab giữ nguyên bộ lọc khác (mã đơn, ngày, thanh toán), chỉ đổi trạng thái
        $tabQuery = $filters;
        unset($tabQuery['status']);
    @endphp

    <nav class="admin-tabs" aria-label="Lọc theo trạng thái">
        <a href="{{ route('admin.orders.index', $tabQuery) }}" @class(['admin-tabs__link', 'is-active' => ! isset($filters['status'])])>
            Tất cả <span class="admin-tabs__count">{{ $counts->sum() }}</span>
        </a>
        @foreach (\App\Models\Order::STATUSES as $status => $statusInfo)
            <a href="{{ route('admin.orders.index', array_merge($tabQuery, ['status' => $status])) }}" @class(['admin-tabs__link', 'is-active' => ($filters['status'] ?? null) === $status])>
                {{ $statusInfo['label'] }} <span class="admin-tabs__count">{{ $counts[$status] ?? 0 }}</span>
            </a>
        @endforeach
    </nav>

    <form method="GET" action="{{ route('admin.orders.index') }}" class="admin-toolbar" role="search">
        @isset($filters['status'])
            <input type="hidden" name="status" value="{{ $filters['status'] }}">
        @endisset
        <div class="admin-toolbar__field admin-toolbar__field--grow">
            <label for="filter-code" class="visually-hidden">Mã đơn</label>
            <input type="search" id="filter-code" name="code" value="{{ $filters['code'] ?? '' }}" class="form-control" placeholder="Tìm mã đơn, VD BL2610">
        </div>
        <div class="admin-toolbar__field">
            <label for="filter-from" class="admin-toolbar__label">Từ ngày</label>
            <input type="date" id="filter-from" name="from" value="{{ $filters['from'] ?? '' }}" class="form-control">
        </div>
        <div class="admin-toolbar__field">
            <label for="filter-to" class="admin-toolbar__label">Đến ngày</label>
            <input type="date" id="filter-to" name="to" value="{{ $filters['to'] ?? '' }}" class="form-control">
        </div>
        <div class="admin-toolbar__field">
            <label for="filter-payment" class="visually-hidden">Thanh toán</label>
            <select id="filter-payment" name="payment" class="form-select" onchange="this.form.submit()">
                <option value="">Mọi cách thanh toán</option>
                @foreach (\App\Models\Order::PAYMENT_METHODS as $value => $method)
                    <option value="{{ $value }}" @selected(($filters['payment'] ?? '') === $value)>{{ $method['short'] }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn-bloom btn-bloom--sm">Lọc</button>
        @if ($filters !== [])
            <a href="{{ route('admin.orders.index') }}" class="link-underline">Xóa bộ lọc</a>
        @endif
    </form>

    <div class="admin-card admin-card--flush">
        <div class="table-responsive">
            <table class="table admin-table table-hover">
                <thead>
                    <tr>
                        <th scope="col">Mã đơn</th>
                        <th scope="col">Khách hàng</th>
                        <th scope="col">Đặt lúc</th>
                        <th scope="col" class="text-end">Tổng tiền</th>
                        <th scope="col">Thanh toán</th>
                        <th scope="col">Trạng thái</th>
                        <th scope="col" class="text-end"><span class="visually-hidden">Thao tác</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td>
                                <a href="{{ route('admin.orders.show', $order) }}" class="admin-code">{{ $order->code }}</a>
                                <small class="admin-muted d-block">{{ $order->items->count() }} sản phẩm</small>
                            </td>
                            <td>
                                {{ $order->receiver_name }}
                                <small class="admin-muted d-block">{{ $order->user->email }}</small>
                            </td>
                            <td>{{ $order->created_at->format('H:i d/m/Y') }}</td>
                            <td class="text-end"><strong>{{ format_vnd($order->total) }}</strong></td>
                            <td>
                                {{ \App\Models\Order::PAYMENT_METHODS[$order->payment_method]['short'] }}
                                <span @class(['admin-badge', 'd-block', 'mt-1', 'admin-badge--success' => $order->is_paid, 'admin-badge--muted' => ! $order->is_paid])>
                                    {{ $order->is_paid ? 'Đã thanh toán' : 'Chưa thanh toán' }}
                                </span>
                            </td>
                            <td><x-status-badge :status="$order->status" /></td>
                            <td class="text-end">
                                <a href="{{ route('admin.orders.show', $order) }}" class="btn-bloom btn-bloom--outline btn-bloom--sm">Xem</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="admin-muted">Không có đơn hàng nào khớp bộ lọc.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="admin-pagination">
        {{ $orders->links() }}
    </div>
@endsection
