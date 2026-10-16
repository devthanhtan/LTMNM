{{--
    Timeline trạng thái đơn: Chờ xác nhận, Đã xác nhận, Đang giao, Hoàn thành · [TV3]
    Các bước lấy từ mảng Order::FLOW, nhãn và icon lấy từ Order::STATUSES.
    CSDL không lưu lịch sử từng lần đổi trạng thái (đề không có bảng này), nên chỉ hiện giờ đặt hàng
    và giờ cập nhật gần nhất ở bước hiện tại.
--}}
@php
    $flow = \App\Models\Order::FLOW;
    $currentIndex = array_search($order->status, $flow, true);
@endphp

@if ($order->status === 'cancelled')
    <div class="order-cancelled">
        <i class="bi bi-x-circle" aria-hidden="true"></i>
        <div>
            <p class="order-cancelled__title">Đơn hàng đã hủy lúc {{ $order->updated_at->format('H:i d/m/Y') }}</p>
            @if ($order->cancelled_reason)
                <p class="order-cancelled__reason">Lý do: {{ $order->cancelled_reason }}</p>
            @endif
        </div>
    </div>
@else
    {{-- --progress: tỉ lệ đoạn đường đã đi, CSS vẽ thanh tiến trình bằng transform: scaleX --}}
    <ol class="order-timeline" style="--progress: {{ $currentIndex / (count($flow) - 1) }}" aria-label="Tiến trình đơn hàng">
        @foreach ($flow as $index => $step)
            <li @class(['order-timeline__step', 'is-done' => $index < $currentIndex, 'is-current' => $index === $currentIndex]) @if ($index === $currentIndex) aria-current="step" @endif>
                <span class="order-timeline__icon" aria-hidden="true"><i class="bi {{ \App\Models\Order::STATUSES[$step]['icon'] }}"></i></span>
                <span class="order-timeline__label">{{ \App\Models\Order::STATUSES[$step]['label'] }}</span>
                @if ($index === 0)
                    <time class="order-timeline__time" datetime="{{ $order->created_at->toIso8601String() }}">{{ $order->created_at->format('H:i d/m') }}</time>
                @elseif ($index === $currentIndex)
                    <time class="order-timeline__time" datetime="{{ $order->updated_at->toIso8601String() }}">{{ $order->updated_at->format('H:i d/m') }}</time>
                @endif
            </li>
        @endforeach
    </ol>
@endif
