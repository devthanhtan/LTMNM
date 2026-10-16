{{--
    <x-status-badge> nhãn trạng thái đơn hàng · [TV3]
    VD: <x-status-badge :status="$order->status" />, $status là chuỗi lưu trong cột orders.status như 'pending'.
    Nhãn tiếng Việt và class màu lấy từ mảng Order::STATUSES (màu định nghĩa ở CSS mục 07).
--}}
@props(['status'])

@php
    $statusInfo = \App\Models\Order::STATUSES[$status];
@endphp

<span {{ $attributes->class(['status-badge', $statusInfo['badge']]) }}>
    <span class="status-badge__dot" aria-hidden="true"></span>{{ $statusInfo['label'] }}
</span>
