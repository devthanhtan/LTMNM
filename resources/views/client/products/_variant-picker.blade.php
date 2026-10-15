{{--
    Chọn phân loại, số lượng, thêm vào giỏ và nút yêu thích ở trang chi tiết · [TV2]
    Form "Thêm vào giỏ" là form POST bình thường tới /gio-hang nên tắt JavaScript vẫn mua được.
    Có JavaScript thì cart.js gửi form bằng fetch, trang không phải tải lại (xem public/js/cart.js).
    Cần nạp sẵn $product->variants (đã sắp theo size); $isWishlisted do ProductController::show gửi sang.
--}}
@php
    $inStock = $product->isInStock();
@endphp

<form method="POST" action="{{ route('cart.store') }}" class="variant-picker" id="addToCartForm">
    @csrf

    <div class="field">
        <label for="variantSelect" class="form-label">Màu sắc và size</label>
        <select id="variantSelect" name="product_variant_id" class="form-select" required>
            <option value="">Chọn màu và size</option>
            @foreach ($product->variants as $variant)
                {{-- Biến thể hết hàng vẫn hiện để khách biết nhưng không chọn được (disabled) --}}
                <option value="{{ $variant->id }}" @disabled($variant->isOutOfStock()) @selected((int) old('product_variant_id') === $variant->id)>
                    {{ $variant->color }} · Size {{ $variant->size }}
                    @if ($variant->isOutOfStock())
                        · Hết hàng
                    @elseif ($variant->isRunningLow())
                        · Chỉ còn {{ $variant->stock }}
                    @endif
                </option>
            @endforeach
        </select>
        @error('product_variant_id')
            <p class="field__error">{{ $message }}</p>
        @enderror
        <a href="{{ route('pages.size-guide') }}" class="variant-picker__guide" target="_blank" rel="noopener">Hướng dẫn chọn size</a>
    </div>

    <div class="variant-picker__buy">
        <label for="quantityInput" class="visually-hidden">Số lượng</label>
        <input type="number" id="quantityInput" name="quantity" value="{{ old('quantity', 1) }}" min="1" max="{{ config('shop.max_quantity_per_item') }}" class="form-control variant-picker__qty" required>

        <button type="submit" class="btn-bloom variant-picker__add" @disabled(! $inStock)>
            {{ $inStock ? 'Thêm vào giỏ' : 'Hết hàng' }}
        </button>
    </div>

    @error('quantity')
        <p class="field__error">{{ $message }}</p>
    @enderror

    {{-- cart.js ghi câu thông báo vào đây sau khi thêm vào giỏ bằng fetch --}}
    <p class="variant-picker__message" id="addToCartMessage" role="status"></p>
</form>

{{-- Yêu thích là form riêng (HTML không cho form lồng trong form). Khách chưa đăng nhập thì hiện link đăng nhập --}}
@auth
    <form method="POST" action="{{ route('wishlist.toggle', $product) }}" class="variant-picker__wish-form">
        @csrf
        <button type="submit" class="btn-bloom btn-bloom--outline btn-bloom--block">
            <i class="bi {{ $isWishlisted ? 'bi-heart-fill' : 'bi-heart' }}" aria-hidden="true"></i>
            {{ $isWishlisted ? 'Bỏ khỏi yêu thích' : 'Thêm vào yêu thích' }}
        </button>
    </form>
@else
    <p class="variant-picker__wish-form">
        <a href="{{ route('login') }}" class="link-underline">Đăng nhập để lưu sản phẩm yêu thích</a>
    </p>
@endauth
