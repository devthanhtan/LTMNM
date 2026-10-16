{{--
    Đơn hàng của tôi /tai-khoan/don-hang · [TV3]
    Tab lọc theo trạng thái (?status=pending...), mỗi tab kèm số đơn; 8 đơn mỗi trang, link phân trang giữ bộ lọc.
--}}
@extends('layouts.app')

@section('title', 'Đơn hàng của tôi')
@section('meta_description', 'Theo dõi trạng thái, xem chi tiết và hủy đơn hàng của bạn tại Bloomie.')

@push('meta')
    <meta name="robots" content="noindex">
@endpush

@section('content')
    <section class="page-section container-bloom">
        <header class="page-header">
            <p class="eyebrow">Tài khoản</p>
            <h1 class="page-title">Đơn hàng <em>của tôi</em></h1>
        </header>

        <div class="account-layout">
            @include('partials.account-nav')

            <div class="account-content">
                <nav class="order-tabs" aria-label="Lọc đơn theo trạng thái">
                    <a href="{{ route('account.orders.index') }}" @class(['order-tabs__link', 'is-active' => $currentStatus === null]) @if ($currentStatus === null) aria-current="page" @endif>
                        Tất cả <span class="order-tabs__count">{{ $counts->sum() }}</span>
                    </a>
                    @foreach (\App\Models\Order::STATUSES as $status => $statusInfo)
                        <a href="{{ route('account.orders.index', ['status' => $status]) }}" @class(['order-tabs__link', 'is-active' => $currentStatus === $status]) @if ($currentStatus === $status) aria-current="page" @endif>
                            {{ $statusInfo['label'] }} <span class="order-tabs__count">{{ $counts[$status] ?? 0 }}</span>
                        </a>
                    @endforeach
                </nav>

                @forelse ($orders as $order)
                    <article class="order-card">
                        <header class="order-card__head">
                            <div>
                                <h2 class="order-card__code">
                                    <a href="{{ route('account.orders.show', $order) }}">Đơn {{ $order->code }}</a>
                                </h2>
                                <time class="order-card__date" datetime="{{ $order->created_at->toIso8601String() }}">Đặt lúc {{ $order->created_at->format('H:i d/m/Y') }}</time>
                            </div>
                            <x-status-badge :status="$order->status" />
                        </header>

                        <div class="order-card__body">
                            <ul class="order-card__thumbs" aria-label="Sản phẩm trong đơn">
                                @foreach ($order->items->take(3) as $item)
                                    <li><img src="{{ $item->thumbnailUrl() }}" alt="{{ $item->product_name }}" width="56" height="75" loading="lazy"></li>
                                @endforeach
                                @if ($order->items->count() > 3)
                                    <li class="order-card__more">+{{ $order->items->count() - 3 }}</li>
                                @endif
                            </ul>
                            <p class="order-card__summary">
                                {{ $order->items->sum('quantity') }} sản phẩm · {{ \App\Models\Order::PAYMENT_METHODS[$order->payment_method]['short'] }}
                                @if ($order->payment_method === 'bank_transfer')
                                    · {{ $order->is_paid ? 'Đã thanh toán' : 'Chưa thanh toán' }}
                                @endif
                            </p>
                            <p class="order-card__total">{{ format_vnd($order->total) }}</p>
                        </div>

                        <footer class="order-card__foot">
                            <a href="{{ route('account.orders.show', $order) }}" class="btn-bloom btn-bloom--outline btn-bloom--sm">Xem chi tiết</a>
                        </footer>
                    </article>
                @empty
                    <x-empty-state icon="bi-bag" :title="$currentStatus ? 'Chưa có đơn nào ở trạng thái này' : 'Bạn chưa có đơn hàng nào'" :action-url="route('products.index')" action-label="Mua sắm ngay">
                        Những món đồ xinh xắn đang chờ bạn đó.
                    </x-empty-state>
                @endforelse

                {{ $orders->links() }}
            </div>
        </div>
    </section>
@endsection
