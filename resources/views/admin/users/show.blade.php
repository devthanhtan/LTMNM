{{--
    Hồ sơ khách và lịch sử mua · [TV4]
--}}
@extends('layouts.admin')

@section('title', $user->name)
@section('page_title', $user->name)

@section('content')
    <div class="order-admin">
        <div class="order-admin__main">
            <section class="admin-card" aria-labelledby="userOrdersTitle">
                <div class="admin-card__head">
                    <h2 class="admin-card__title" id="userOrdersTitle">Lịch sử mua hàng</h2>
                    <span class="admin-card__hint">{{ $orders->total() }} đơn</span>
                </div>
                <div class="table-responsive">
                    <table class="table admin-table table-hover">
                        <thead>
                            <tr>
                                <th scope="col">Mã đơn</th>
                                <th scope="col">Đặt lúc</th>
                                <th scope="col" class="text-center">Sản phẩm</th>
                                <th scope="col" class="text-end">Tổng tiền</th>
                                <th scope="col">Trạng thái</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($orders as $order)
                                <tr>
                                    <td><a href="{{ route('admin.orders.show', $order) }}" class="admin-code">{{ $order->code }}</a></td>
                                    <td>{{ $order->created_at->format('H:i d/m/Y') }}</td>
                                    <td class="text-center">{{ $order->items->count() }}</td>
                                    <td class="text-end">{{ format_vnd($order->total) }}</td>
                                    <td><x-status-badge :status="$order->status" /></td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="admin-muted">Khách chưa đặt đơn nào.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="admin-pagination">
                    {{ $orders->links() }}
                </div>
            </section>
        </div>

        <aside class="order-admin__side">
            <section class="admin-card" aria-labelledby="userProfileTitle">
                <div class="admin-card__head">
                    <h2 class="admin-card__title" id="userProfileTitle">Thông tin</h2>
                    <span @class(['admin-badge', 'admin-badge--success' => $user->is_active, 'admin-badge--danger' => ! $user->is_active])>
                        {{ $user->is_active ? 'Đang hoạt động' : 'Đã khóa' }}
                    </span>
                </div>
                <dl class="order-info">
                    <div><dt>Email</dt><dd>{{ $user->email }}</dd></div>
                    <div><dt>Số điện thoại</dt><dd>{{ $user->phone ?? 'Chưa có' }}</dd></div>
                    <div><dt>Địa chỉ</dt><dd>{{ $user->address ?? 'Chưa có' }}</dd></div>
                    <div><dt>Ngày đăng ký</dt><dd>{{ $user->created_at->format('d/m/Y') }}</dd></div>
                </dl>
                @unless ($user->isAdmin())
                    <div class="mt-3">
                        @include('admin.users._toggle', ['user' => $user])
                    </div>
                @endunless
            </section>

            <section class="admin-card" aria-labelledby="userStatsTitle">
                <h2 class="admin-card__title" id="userStatsTitle">Thống kê</h2>
                <p class="stat-card__value">{{ format_vnd($totalSpent) }}</p>
                <p class="admin-muted">Tổng chi tiêu (chỉ tính đơn hoàn thành)</p>
                <ul class="admin-status-counts">
                    @foreach (array_keys(\App\Models\Order::STATUSES) as $status)
                        <li>
                            <x-status-badge :status="$status" />
                            <strong>{{ $countsByStatus[$status] ?? 0 }}</strong>
                        </li>
                    @endforeach
                </ul>
            </section>
        </aside>
    </div>
@endsection
