{{--
    Trang Tổng quan của quản trị /admin · [TV4]
    Số liệu do DashboardController tính (chỉ đơn hoàn thành mới tính doanh thu).
    Biểu đồ vẽ bằng Chart.js, chỉ nạp ở trang này; đoạn script vẽ biểu đồ viết ngay cuối trang.
--}}
@extends('layouts.admin')

@section('title', 'Tổng quan')
@section('page_title', 'Tổng quan')

@section('content')
    <div class="stat-grid">
        <article class="stat-card">
            <span class="stat-card__label">Doanh thu tháng này</span>
            <span class="stat-card__value">{{ format_vnd($revenueThisMonth) }}</span>
            @if ($revenueChange === null)
                <span class="stat-card__note">Tháng trước chưa có doanh thu để so sánh</span>
            @else
                <span class="stat-card__note {{ $revenueChange >= 0 ? 'stat-card__trend--up' : 'stat-card__trend--down' }}">
                    <i class="bi {{ $revenueChange >= 0 ? 'bi-arrow-up-right' : 'bi-arrow-down-right' }}" aria-hidden="true"></i>
                    {{ $revenueChange >= 0 ? '+' : '' }}{{ number_format($revenueChange, 1, ',', '.') }}% so với tháng trước
                </span>
            @endif
        </article>

        <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="stat-card stat-card--link">
            <span class="stat-card__label">Đơn chờ xác nhận</span>
            <span class="stat-card__value">{{ $pendingOrders }}</span>
            <span class="stat-card__note">Xử lý ngay <i class="bi bi-arrow-right" aria-hidden="true"></i></span>
        </a>

        <a href="{{ route('admin.users.index') }}" class="stat-card stat-card--link">
            <span class="stat-card__label">Khách hàng</span>
            <span class="stat-card__value">{{ $customers }}</span>
            <span class="stat-card__note">Tài khoản khách đã đăng ký</span>
        </a>

        <a href="{{ route('admin.products.index', ['stock' => 'low']) }}" class="stat-card stat-card--link">
            <span class="stat-card__label">Biến thể sắp hết hàng</span>
            <span class="stat-card__value {{ $lowStockVariants > 0 ? 'stat-card__value--alert' : '' }}">{{ $lowStockVariants }}</span>
            <span class="stat-card__note">Tồn kho dưới {{ \App\Models\ProductVariant::LOW_STOCK_THRESHOLD }} chiếc</span>
        </a>
    </div>

    <div class="dashboard-charts">
        <section class="admin-card chart-card" aria-labelledby="revenueChartTitle">
            <div class="admin-card__head">
                <h2 class="admin-card__title" id="revenueChartTitle">Doanh thu 6 tháng gần nhất</h2>
                <span class="admin-card__hint">Chỉ tính đơn hoàn thành</span>
            </div>
            <div class="chart-card__canvas">
                <canvas id="revenueChart" role="img" aria-label="Biểu đồ đường doanh thu 6 tháng gần nhất"></canvas>
            </div>
            {{-- Bảng ẩn cho trình đọc màn hình: biểu đồ canvas không đọc được số liệu --}}
            <table class="visually-hidden">
                <caption>Doanh thu theo tháng</caption>
                @foreach ($monthLabels as $index => $label)
                    <tr><th scope="row">{{ $label }}</th><td>{{ format_vnd($monthRevenues[$index]) }}</td></tr>
                @endforeach
            </table>
        </section>

        <section class="admin-card chart-card" aria-labelledby="categoryChartTitle">
            <div class="admin-card__head">
                <h2 class="admin-card__title" id="categoryChartTitle">Doanh thu theo danh mục</h2>
            </div>
            @if (count($categoryRevenues) === 0)
                <p class="admin-muted">Chưa có đơn hoàn thành nào.</p>
            @else
                <div class="chart-card__canvas chart-card__canvas--round">
                    <canvas id="categoryChart" role="img" aria-label="Biểu đồ tròn doanh thu theo danh mục"></canvas>
                </div>
                <table class="visually-hidden">
                    <caption>Doanh thu theo danh mục</caption>
                    @foreach ($categoryLabels as $index => $label)
                        <tr><th scope="row">{{ $label }}</th><td>{{ format_vnd($categoryRevenues[$index]) }}</td></tr>
                    @endforeach
                </table>
            @endif
        </section>
    </div>

    <div class="dashboard-tables">
        <section class="admin-card" aria-labelledby="topProductsTitle">
            <div class="admin-card__head">
                <h2 class="admin-card__title" id="topProductsTitle">Top 5 sản phẩm bán chạy</h2>
            </div>
            @if ($topProducts->isEmpty())
                <p class="admin-muted">Chưa có đơn hoàn thành nào.</p>
            @else
                <ol class="rank-list">
                    @foreach ($topProducts as $product)
                        <li class="rank-list__item">
                            <span class="rank-list__index">{{ $loop->iteration }}</span>
                            <img src="{{ image_url($product->thumbnail) }}" alt="" class="admin-thumb" width="40" height="53" loading="lazy">
                            <span class="rank-list__main">
                                <a href="{{ route('admin.products.edit', $product->id) }}">{{ $product->name }}</a>
                                <small>Đã bán {{ $product->sold_quantity }} chiếc</small>
                            </span>
                            <strong class="rank-list__value">{{ format_vnd($product->revenue) }}</strong>
                        </li>
                    @endforeach
                </ol>
            @endif
        </section>

        <section class="admin-card" aria-labelledby="topCustomersTitle">
            <div class="admin-card__head">
                <h2 class="admin-card__title" id="topCustomersTitle">Top 5 khách thân thiết</h2>
                <span class="admin-card__hint">Từ {{ $loyalMinOrders }} đơn hoàn thành trở lên</span>
            </div>
            @if ($topCustomers->isEmpty())
                <p class="admin-muted">Chưa có khách nào đủ {{ $loyalMinOrders }} đơn hoàn thành.</p>
            @else
                <ol class="rank-list">
                    @foreach ($topCustomers as $customer)
                        <li class="rank-list__item">
                            <span class="rank-list__index">{{ $loop->iteration }}</span>
                            <span class="rank-list__main">
                                <a href="{{ route('admin.users.show', $customer->id) }}">{{ $customer->name }}</a>
                                <small>{{ $customer->orders_count }} đơn · {{ $customer->email }}</small>
                            </span>
                            <strong class="rank-list__value">{{ format_vnd($customer->total_spent) }}</strong>
                        </li>
                    @endforeach
                </ol>
            @endif
        </section>

        <section class="admin-card dashboard-tables__wide" aria-labelledby="latestOrdersTitle">
            <div class="admin-card__head">
                <h2 class="admin-card__title" id="latestOrdersTitle">5 đơn mới nhất</h2>
                <a href="{{ route('admin.orders.index') }}" class="link-underline">Xem tất cả</a>
            </div>
            <div class="table-responsive">
                <table class="table admin-table">
                    <thead>
                        <tr>
                            <th scope="col">Mã đơn</th>
                            <th scope="col">Khách hàng</th>
                            <th scope="col">Thời gian</th>
                            <th scope="col" class="text-end">Tổng tiền</th>
                            <th scope="col">Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($latestOrders as $order)
                            <tr>
                                <td><a href="{{ route('admin.orders.show', $order) }}" class="admin-code">{{ $order->code }}</a></td>
                                <td>{{ $order->receiver_name }}<br><small class="admin-muted">{{ $order->user->email }}</small></td>
                                <td>{{ $order->created_at->format('H:i d/m/Y') }}</td>
                                <td class="text-end">{{ format_vnd($order->total) }}</td>
                                <td><x-status-badge :status="$order->status" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="admin-muted">Chưa có đơn hàng nào.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.5.1/dist/chart.umd.min.js"></script>
    <script>
        // Số liệu do DashboardController tính; lệnh json của Blade dùng json_encode() đổi mảng PHP thành mảng JavaScript
        let monthLabels = @json($monthLabels);
        let monthRevenues = @json($monthRevenues);
        let categoryLabels = @json($categoryLabels);
        let categoryRevenues = @json($categoryRevenues);

        // 350000 thành "350.000₫" giống hàm format_vnd() của PHP
        function formatVnd(value) {
            return value.toLocaleString('vi-VN') + '₫';
        }

        // Biểu đồ đường: doanh thu 6 tháng
        new Chart(document.getElementById('revenueChart'), {
            type: 'line',
            data: {
                labels: monthLabels,
                datasets: [{
                    label: 'Doanh thu',
                    data: monthRevenues,
                    borderColor: '#B85C80',
                    backgroundColor: 'rgba(184, 92, 128, 0.12)',
                    fill: true,
                    tension: 0.35,
                }],
            },
            options: {
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                return formatVnd(context.parsed.y);
                            },
                        },
                    },
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function (value) {
                                return formatVnd(value);
                            },
                        },
                    },
                },
            },
        });

        // Biểu đồ tròn: doanh thu theo danh mục (khi chưa có đơn hoàn thành thì trang không có thẻ canvas này)
        let categoryCanvas = document.getElementById('categoryChart');

        if (categoryCanvas) {
            new Chart(categoryCanvas, {
                type: 'doughnut',
                data: {
                    labels: categoryLabels,
                    datasets: [{
                        data: categoryRevenues,
                        // Bảng màu của Bloomie (các biến màu trong app.css): hồng đậm, ca cao, xanh sage, hồng nhạt...
                        backgroundColor: ['#B85C80', '#2B1E24', '#A9C2AB', '#E39BB6', '#9E4A6C', '#7A6670', '#F6CFDD', '#4E7353'],
                    }],
                },
                options: {
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom' },
                        tooltip: {
                            callbacks: {
                                label: function (context) {
                                    return context.label + ': ' + formatVnd(context.parsed);
                                },
                            },
                        },
                    },
                },
            });
        }
    </script>
@endpush
