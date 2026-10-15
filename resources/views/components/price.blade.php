{{--
    <x-price> hiển thị giá: đang giảm thì giá sale màu hồng đậm + giá gốc gạch ngang · [TV2]
    VD: <x-price :price="$product->price" :sale-price="$product->sale_price" />
        <x-price :price="$item->price" />                        (dòng đơn hàng, không có giá sale)
        <x-price :price="..." :sale-price="..." show-percent />  (kèm nhãn -30%)
--}}
@props([
    'price',
    'salePrice' => null,
    'showPercent' => false,
])

@php($isOnSale = $salePrice !== null && $salePrice < $price)

<span {{ $attributes->class(['price', 'price--sale' => $isOnSale]) }}>
    @if ($isOnSale)
        <span class="visually-hidden">Giá khuyến mãi</span>
        <span class="price__current">{{ format_vnd($salePrice) }}</span>
        <span class="visually-hidden">, giá gốc</span>
        <del class="price__original">{{ format_vnd($price) }}</del>
        @if ($showPercent)
            <span class="price__percent">-{{ discount_percent($price, $salePrice) }}%</span>
        @endif
    @else
        <span class="price__current">{{ format_vnd($price) }}</span>
    @endif
</span>
