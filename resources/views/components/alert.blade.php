{{--
    <x-alert> hộp thông báo nằm cố định trong trang · [TV1]
    VD: <x-alert type="success">Đã lưu thay đổi.</x-alert>
    type: success | error | warning | info. Thông báo flash sau mỗi thao tác thì xem partials/flash.
--}}
@props([
    'type' => 'info',
])

@php
    if ($type === 'success') {
        $icon = 'bi-check-circle';
    } elseif ($type === 'error') {
        $icon = 'bi-exclamation-octagon';
    } elseif ($type === 'warning') {
        $icon = 'bi-exclamation-triangle';
    } else {
        $icon = 'bi-info-circle';
    }
@endphp

<div {{ $attributes->class(['bloom-alert', "bloom-alert--{$type}"]) }} role="{{ $type === 'error' ? 'alert' : 'status' }}">
    <i class="bi {{ $icon }} bloom-alert__icon" aria-hidden="true"></i>
    <div class="bloom-alert__body">{{ $slot }}</div>
</div>
