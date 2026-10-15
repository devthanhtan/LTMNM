{{--
    <x-product-card :product="$product" /> · [TV2]
    Nạp sẵn $product->variants bằng with() trước khi dùng, nếu không mỗi thẻ sẽ tự truy vấn thêm (N+1 query).
    Thẻ gồm ảnh tỉ lệ 3:4, nhãn (hết hàng, giảm giá, hàng mới), tên, giá và các chấm màu có sẵn.
    Bấm ảnh hoặc tên để sang trang chi tiết; chọn size và thêm vào giỏ nằm ở trang chi tiết.
--}}
@props([
    'product',
    'eager' => false,
])

@php
    $colors = $product->variants->unique('color')->values();
    $inStock = $product->isInStock();
    $productUrl = route('products.show', $product);
@endphp

<article {{ $attributes->class(['product-card', 'is-sold-out' => ! $inStock]) }}>
    <div class="product-card__media">
        {{-- Link ảnh trùng với link tên bên dưới nên ẩn khỏi bàn phím và trình đọc màn hình, tránh đọc 2 lần --}}
        <a href="{{ $productUrl }}" class="product-card__image-link" tabindex="-1" aria-hidden="true">
            <img src="{{ $product->thumbnailUrl() }}" alt="{{ $product->name }}" class="product-card__image" width="600" height="800" @unless ($eager) loading="lazy" @endunless>
        </a>

        <div class="product-card__badges">
            @if (! $inStock)
                <span class="badge-tag">Hết hàng</span>
            @elseif ($product->isOnSale())
                <span class="badge-tag badge-tag--sale">-{{ $product->discountPercent() }}%</span>
            @endif
            @if ($product->isNew())
                <span class="badge-tag badge-tag--new">New</span>
            @endif
        </div>
    </div>

    <div class="product-card__body">
        <h3 class="product-card__name"><a href="{{ $productUrl }}">{{ $product->name }}</a></h3>
        <x-price :price="$product->price" :sale-price="$product->sale_price" class="product-card__price" />
        <ul class="product-card__colors" aria-label="Màu có sẵn">
            @foreach ($colors as $variant)
                <li>
                    <span class="color-dot" style="--dot: {{ $variant->color_hex }}" title="{{ $variant->color }}"></span>
                    <span class="visually-hidden">{{ $variant->color }}</span>
                </li>
            @endforeach
        </ul>
    </div>
</article>
