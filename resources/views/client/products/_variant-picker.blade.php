{{--
    Chọn phân loại (màu sắc & kích cỡ dạng nút bấm), số lượng, thêm vào giỏ và nút yêu thích ở trang chi tiết · [TV2]
    Form "Thêm vào giỏ" vẫn là form POST bình thường tới /gio-hang; cart.js xử lý bấm chọn màu/size, tăng giảm
    số lượng và gửi form bằng fetch để không tải lại trang (xem public/js/cart.js).
    Cần nạp sẵn $product->variants (đã sắp theo size); $isWishlisted do ProductController::show gửi sang.
--}}
@php
    $inStock = $product->isInStock();

    // Màu của ảnh đại diện (ảnh đầu tiên) để ưu tiên chọn đúng màu trùng với ảnh khi vừa mở trang
    $firstImage = $product->images->first();
    $mainImageColor = $firstImage !== null ? $firstImage->color : null;

    // Tách danh sách màu duy nhất và size duy nhất từ các biến thể của sản phẩm
    $colors = [];
    $sizes = [];
    $variantData = [];

    foreach ($product->variants as $variant) {
        if (! isset($colors[$variant->color])) {
            $colors[$variant->color] = [
                'color' => $variant->color,
                'hex' => $variant->color_hex ?: '#EADDE2',
                'in_stock' => false,
            ];
        }

        if ($variant->stock > 0) {
            $colors[$variant->color]['in_stock'] = true;
        }

        if (! in_array($variant->size, $sizes, true)) {
            $sizes[] = $variant->size;
        }

        $variantData[] = [
            'id' => $variant->id,
            'color' => $variant->color,
            'size' => $variant->size,
            'stock' => $variant->stock,
        ];
    }

    // Đưa màu khớp với ảnh đại diện lên đầu dãy nút màu cho dễ nhìn
    if ($mainImageColor !== null && isset($colors[$mainImageColor])) {
        $mainColorItem = $colors[$mainImageColor];
        unset($colors[$mainImageColor]);
        $colors = [$mainImageColor => $mainColorItem] + $colors;
    }

    // Sản phẩm phụ kiện / chỉ có 1 size "Free": ẩn hoàn toàn mục chọn kích cỡ và hướng dẫn chọn size
    $hasSizePicker = ! (count($sizes) === 1 && $sizes[0] === 'Free');

    // Chọn sẵn biến thể: ưu tiên old(), sau đó ưu tiên biến thể CÒN HÀNG khớp đúng màu ảnh đại diện
    $oldVariantId = (int) old('product_variant_id');
    $initialVariant = null;

    foreach ($product->variants as $variant) {
        if ($oldVariantId > 0 && $variant->id === $oldVariantId) {
            $initialVariant = $variant;
            break;
        }
    }

    if ($initialVariant === null && $mainImageColor !== null) {
        foreach ($product->variants as $variant) {
            if ($variant->stock > 0 && mb_strtolower(trim($variant->color)) === mb_strtolower(trim($mainImageColor))) {
                $initialVariant = $variant;
                break;
            }
        }
    }

    if ($initialVariant === null) {
        foreach ($product->variants as $variant) {
            if ($variant->stock > 0) {
                $initialVariant = $variant;
                break;
            }
        }
    }

    $initialColor = $initialVariant ? $initialVariant->color : ($colors !== [] ? array_key_first($colors) : '');
    $initialSize = $initialVariant ? $initialVariant->size : '';
    $maxQty = (int) config('shop.max_quantity_per_item');

    // Ánh xạ mỗi tên màu -> URL ảnh tương ứng trong product_images (ưu tiên ảnh đã gắn đúng màu)
    $colorImages = [];
    $imageList = $product->images->values();
    $colorKeys = array_keys($colors);

    foreach ($colorKeys as $idx => $colorName) {
        $matchedUrl = null;

        foreach ($imageList as $img) {
            if ($img->color !== null && mb_strtolower(trim($img->color)) === mb_strtolower(trim($colorName))) {
                $matchedUrl = $img->url();
                break;
            }
        }

        if ($matchedUrl === null && isset($imageList[$idx])) {
            $matchedUrl = $imageList[$idx]->url();
        }

        if ($matchedUrl !== null) {
            $colorImages[$colorName] = $matchedUrl;
        }
    }
@endphp

<form method="POST" action="{{ route('cart.store') }}" class="variant-picker" id="addToCartForm"
    data-variants='@json($variantData)'
    data-color-images='@json($colorImages)'
    data-fixed-size="{{ $hasSizePicker ? '' : 'Free' }}"
    data-low-stock="{{ \App\Models\ProductVariant::LOW_STOCK_THRESHOLD }}"
    data-max-qty="{{ $maxQty }}">
    @csrf
    <input type="hidden" id="variantIdInput" name="product_variant_id" value="{{ $initialVariant ? $initialVariant->id : '' }}">

    {{-- Nhóm 1: Chọn màu sắc --}}
    @if ($colors !== [])
        <div class="variant-picker__group">
            <div class="variant-picker__head">
                <span class="variant-picker__label">
                    Màu sắc <strong id="selectedColorLabel">{{ $initialColor !== '' ? $initialColor : 'Chưa chọn' }}</strong>
                </span>
            </div>
            <div class="variant-picker__grid" id="colorOptions" role="group" aria-label="Chọn màu sắc">
                @foreach ($colors as $item)
                    <button type="button"
                        @class(['variant-opt', 'is-active' => $initialColor === $item['color'] && $item['in_stock']])
                        data-color="{{ $item['color'] }}"
                        @disabled(! $item['in_stock'])>
                        <span class="variant-opt__dot" style="background-color: {{ $item['hex'] }}" aria-hidden="true"></span>
                        <span>{{ $item['color'] }}</span>
                    </button>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Nhóm 2: Chọn kích cỡ (ẩn với phụ kiện chỉ có 1 size Free) --}}
    @if ($hasSizePicker && $sizes !== [])
        <div class="variant-picker__group">
            <div class="variant-picker__head">
                <span class="variant-picker__label">
                    Kích cỡ <strong id="selectedSizeLabel">{{ $initialSize !== '' ? ($initialSize === 'Free' ? 'Freesize' : 'Size '.$initialSize) : 'Chưa chọn' }}</strong>
                </span>
                <a href="#heading-size" class="variant-picker__guide" id="openSizeGuide">Hướng dẫn chọn size</a>
            </div>
            <div class="variant-picker__grid" id="sizeOptions" role="group" aria-label="Chọn kích cỡ">
                @foreach ($sizes as $size)
                    @php
                        $matched = null;
                        foreach ($product->variants as $variant) {
                            if ($variant->color === $initialColor && $variant->size === $size) {
                                $matched = $variant;
                                break;
                            }
                        }
                        $sizeOutOfStock = $matched === null || $matched->isOutOfStock();
                    @endphp
                    <button type="button"
                        @class(['variant-opt', 'is-active' => $initialSize === $size && ! $sizeOutOfStock])
                        data-size="{{ $size }}"
                        @disabled($sizeOutOfStock)>
                        {{ $size === 'Free' ? 'Freesize' : 'Size '.$size }}
                    </button>
                @endforeach
            </div>
        </div>
    @endif

    @error('product_variant_id')
        <p class="field__error">{{ $message }}</p>
    @enderror

    {{-- Dòng báo tồn kho của phân loại đang chọn --}}
    <p id="variantStock" @class([
        'variant-picker__stock',
        'is-low' => $initialVariant !== null && $initialVariant->isRunningLow(),
        'is-empty' => $initialVariant === null || $initialVariant->isOutOfStock(),
    ])>
        @if (! $inStock)
            Sản phẩm hiện đã hết hàng.
        @elseif ($initialVariant !== null && $initialVariant->isRunningLow())
            Chỉ còn {{ $initialVariant->stock }} sản phẩm cho phân loại này
        @elseif ($initialVariant !== null)
            Còn {{ $initialVariant->stock }} sản phẩm sẵn sàng giao
        @else
            Vui lòng chọn màu sắc và kích cỡ còn hàng.
        @endif
    </p>

    <div class="variant-picker__buy">
        <div class="variant-qty">
            <button type="button" class="variant-qty__btn" id="qtyMinusBtn" aria-label="Giảm số lượng">−</button>
            <label for="quantityInput" class="visually-hidden">Số lượng</label>
            <input type="number" id="quantityInput" name="quantity" value="{{ old('quantity', 1) }}" min="1" max="{{ $initialVariant ? min($maxQty, $initialVariant->stock) : $maxQty }}" class="variant-qty__input" required>
            <button type="button" class="variant-qty__btn" id="qtyPlusBtn" aria-label="Tăng số lượng">+</button>
        </div>

        <button type="submit" id="addToCartBtn" class="btn-bloom variant-picker__add" @disabled(! $inStock || $initialVariant === null)>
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
