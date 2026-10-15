{{--
    <x-empty-state> khối "chưa có gì" cho giỏ hàng trống, chưa có đơn, chưa có yêu thích, không tìm thấy sản phẩm · [TV2]
    VD: <x-empty-state icon="bi-heart" title="Chưa có sản phẩm yêu thích" :action-url="route('products.index')" action-label="Khám phá ngay">
            Bấm nút "Thêm vào yêu thích" ở trang chi tiết sản phẩm để lưu lại nhé.
        </x-empty-state>
--}}
@props([
    'icon' => 'bi-bag-heart',
    'title',
    'actionUrl' => null,
    'actionLabel' => 'Tiếp tục mua sắm',
])

<div {{ $attributes->class(['empty-state']) }}>
    <span class="empty-state__icon" aria-hidden="true"><i class="bi {{ $icon }}"></i></span>
    <h2 class="empty-state__title">{{ $title }}</h2>
    @if ($slot->isNotEmpty())
        <p class="empty-state__text">{{ $slot }}</p>
    @endif
    @if ($actionUrl)
        <a href="{{ $actionUrl }}" class="btn-bloom">{{ $actionLabel }}</a>
    @endif
</div>
