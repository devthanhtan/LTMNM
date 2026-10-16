{{--
    Danh sách dòng hàng của một đơn, hiển thị bằng dữ liệu snapshot trong order_items (tên, size, màu, ảnh, giá lúc đặt). · [TV3]
    Cần: $order (đã nạp items; trang chi tiết nạp thêm items.variant.product để có link sản phẩm).
    Tùy chọn: $reviewedProductIds (mảng id) khi đơn đã hoàn thành, để hiện nút "Viết đánh giá" / "Sửa đánh giá".
--}}
@php
    $reviewedProductIds = $reviewedProductIds ?? null;
    $canReview = is_array($reviewedProductIds) && $order->status === 'completed';
@endphp

<ul class="order-items">
    @foreach ($order->items as $item)
        @php
            // Sản phẩm còn bán thì tên có link; biến thể hoặc sản phẩm đã bị xóa/ẩn thì chỉ hiện chữ
            $product = null;
            $productUrl = null;

            if ($item->relationLoaded('variant') && $item->variant !== null) {
                $product = $item->variant->product;
            }

            if ($product !== null && $product->is_active) {
                $productUrl = route('products.show', $product);
            }
        @endphp

        <li class="order-item">
            <img src="{{ $item->thumbnailUrl() }}" alt="{{ $item->product_name }}" width="72" height="96" loading="lazy" class="order-item__image">

            <div class="order-item__body">
                <p class="order-item__name">
                    @if ($productUrl)
                        <a href="{{ $productUrl }}">{{ $item->product_name }}</a>
                    @else
                        {{ $item->product_name }}
                    @endif
                </p>
                <p class="order-item__meta">{{ $item->color }} · Size {{ $item->size }} · {{ format_vnd($item->price) }} × {{ $item->quantity }}</p>

                @if ($canReview && $productUrl)
                    @if (in_array($product->id, $reviewedProductIds, true))
                        <a href="{{ $productUrl }}#review-form" class="order-item__review is-done">
                            <i class="bi bi-star-fill" aria-hidden="true"></i> Đã đánh giá · Sửa
                        </a>
                    @else
                        <a href="{{ $productUrl }}#review-form" class="order-item__review">
                            <i class="bi bi-star" aria-hidden="true"></i> Viết đánh giá
                        </a>
                    @endif
                @endif
            </div>

            <strong class="order-item__total">{{ format_vnd($item->lineTotal()) }}</strong>
        </li>
    @endforeach
</ul>
