{{--
    Form bộ lọc, gửi bằng GET · [TV2]
    onchange="this.submit()": sự kiện change của mọi ô bên trong nổi lên tới thẻ form, nên đổi ô nào là gửi form ngay.
    action luôn là /san-pham: chọn danh mục thì ProductController::index tự chuyển sang /danh-muc/{slug}.
--}}
@php
    // Danh mục gốc đang xem (đang ở danh mục con thì lấy danh mục cha), để mở sẵn danh sách con của nhánh đó
    $activeRootId = null;
    $currentCategoryId = null;

    if ($category !== null) {
        $currentCategoryId = $category->id;
        $activeRootId = $category->parent_id ?? $category->id;
    }
@endphp

<form id="filterForm" class="filters" action="{{ route('products.index') }}" method="GET" onchange="this.submit()">
    @if ($filters['q'] !== null)
        <input type="hidden" name="q" value="{{ $filters['q'] }}">
    @endif

    <fieldset class="filters__group">
        <legend class="filters__title">Danh mục</legend>
        <ul class="filters__list">
            <li>
                <label class="filters__option">
                    <input type="radio" name="category" value="" @checked($category === null)>
                    <span>Tất cả sản phẩm</span>
                </label>
            </li>
            @foreach ($categories as $root)
                <li>
                    <label class="filters__option">
                        <input type="radio" name="category" value="{{ $root->slug }}" @checked($currentCategoryId === $root->id)>
                        <span>{{ $root->name }}</span>
                    </label>

                    {{-- Chỉ mở danh mục con của nhánh đang xem để cột lọc không quá dài --}}
                    @if ($activeRootId === $root->id && $root->children->isNotEmpty())
                        <ul class="filters__sublist">
                            @foreach ($root->children as $child)
                                <li>
                                    <label class="filters__option">
                                        <input type="radio" name="category" value="{{ $child->slug }}" @checked($currentCategoryId === $child->id)>
                                        <span>{{ $child->name }}</span>
                                    </label>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </li>
            @endforeach
        </ul>
    </fieldset>

    <fieldset class="filters__group">
        <legend class="filters__title">Mức giá</legend>
        <ul class="filters__list">
            <li>
                <label class="filters__option">
                    <input type="radio" name="price" value="" @checked($filters['price'] === null)>
                    <span>Tất cả mức giá</span>
                </label>
            </li>
            @foreach ($priceRanges as $key => $range)
                <li>
                    <label class="filters__option">
                        <input type="radio" name="price" value="{{ $key }}" @checked($filters['price'] === $key)>
                        <span>{{ $range['label'] }}</span>
                    </label>
                </li>
            @endforeach
        </ul>
    </fieldset>

    <fieldset class="filters__group">
        <legend class="filters__title">Size</legend>
        <div class="filters__chips">
            @foreach ($sizes as $size)
                <label class="choice-chip">
                    <input type="checkbox" name="sizes[]" value="{{ $size }}" @checked(in_array($size, $filters['sizes'], true))>
                    <span>{{ $size }}</span>
                </label>
            @endforeach
        </div>
    </fieldset>

    <fieldset class="filters__group">
        <legend class="filters__title">Màu sắc</legend>
        <div class="filters__swatches">
            @foreach ($colors as $color)
                <label class="swatch-option" title="{{ $color->color }}">
                    <input type="checkbox" name="colors[]" value="{{ $color->color }}" @checked(in_array($color->color, $filters['colors'], true))>
                    <span class="swatch-option__dot" style="--dot: {{ $color->color_hex }}"></span>
                    <span class="swatch-option__label">{{ $color->color }}</span>
                </label>
            @endforeach
        </div>
    </fieldset>

    <fieldset class="filters__group">
        <legend class="visually-hidden">Khuyến mãi</legend>
        <label class="filters__toggle">
            <input type="checkbox" class="form-check-input" name="sale" value="1" @checked($filters['sale'])>
            <span>Chỉ hiện sản phẩm đang giảm giá</span>
        </label>
    </fieldset>

    {{-- Nút gửi dành cho máy tắt JavaScript; có JavaScript thì đổi lựa chọn là form tự gửi --}}
    <div class="filters__actions">
        <button type="submit" class="btn-bloom btn-bloom--block">Xem kết quả</button>
        <a href="{{ $pageUrl }}" class="link-underline">Xóa bộ lọc</a>
    </div>
</form>
