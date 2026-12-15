{{--
    Form thông tin sản phẩm và ảnh, dùng chung cho trang thêm và sửa · [TV4]
    Biến: $product (model mới hoặc đang sửa, trang sửa đã nạp images), $categories (danh mục gốc kèm con).
    - Ảnh: chọn nhiều ảnh một lần, ảnh lưu vào public/uploads/products; ảnh đứng đầu là ảnh đại diện.
      Nút xóa ảnh thuộc các form riêng đặt SAU form này (HTML không cho form lồng nhau), liên kết qua thuộc tính form="...".
    - Biến thể (size, màu, tồn kho) quản lý ở khung riêng của trang sửa, xem admin/products/_variants.
--}}
@php
    $isEditing = $product->exists;
    $selectedCategory = (string) old('category_id', $product->category_id);
@endphp

<form method="POST" action="{{ $isEditing ? route('admin.products.update', $product) : route('admin.products.store') }}" enctype="multipart/form-data" class="admin-form" novalidate>
    @csrf
    @if ($isEditing)
        @method('PUT')
    @endif

    <div class="admin-form__main">
        <section class="admin-card admin-form__section">
            <h2 class="admin-card__title">Thông tin sản phẩm</h2>

            <div class="form-grid">
                <div class="form-grid__full">
                    <x-input name="name" label="Tên sản phẩm" :value="$product->name" required maxlength="150" help="Đường dẫn sản phẩm tự tạo từ tên, VD “Đầm lụa hai dây” thành dam-lua-hai-day." />
                </div>

                <div class="field form-grid__full">
                    <label for="field-category_id" class="form-label">Danh mục <span class="field__required" aria-hidden="true">*</span></label>
                    <select id="field-category_id" name="category_id" @class(['form-select', 'is-invalid' => $errors->has('category_id')]) required>
                        <option value="">Chọn danh mục</option>
                        @foreach ($categories as $root)
                            <optgroup label="{{ $root->name }}">
                                <option value="{{ $root->id }}" @selected($selectedCategory === (string) $root->id)>{{ $root->name }} (chung)</option>
                                @foreach ($root->children as $child)
                                    <option value="{{ $child->id }}" @selected($selectedCategory === (string) $child->id)>{{ $child->name }}</option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="field__error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- type="number": trình duyệt chỉ cho gõ số, gửi lên dạng 450000 --}}
                <x-input name="price" type="number" label="Giá gốc (₫)" :value="$product->price" required min="1000" placeholder="VD 450000" />
                <x-input name="sale_price" type="number" label="Giá khuyến mãi (₫)" :value="$product->sale_price" min="1000" placeholder="Để trống nếu không giảm" />

                <div class="form-grid__full">
                    <x-input name="description" type="textarea" label="Mô tả" :value="$product->description" rows="5" maxlength="5000" />
                </div>
                <div class="form-grid__full">
                    <x-input name="material" type="textarea" label="Chất liệu và bảo quản" :value="$product->material" rows="3" maxlength="2000" />
                </div>
            </div>
        </section>

        <section class="admin-card admin-form__section" aria-labelledby="imagesTitle">
            <h2 class="admin-card__title" id="imagesTitle">Ảnh sản phẩm</h2>

            @if ($isEditing && $product->images->isNotEmpty())
                <ul class="image-manager" aria-label="Ảnh hiện có, ảnh đầu tiên là ảnh đại diện">
                    @php
                        $variantColors = $product->variants->pluck('color')->unique()->values();
                    @endphp
                    @foreach ($product->images as $image)
                        <li class="image-manager__item">
                            <img src="{{ $image->url() }}" alt="Ảnh {{ $loop->iteration }} của {{ $product->name }}" width="150" height="200" loading="lazy">
                            <span class="image-manager__cover">Ảnh đại diện</span>
                            <div class="image-manager__tools">
                                <button type="submit" form="delete-image-{{ $image->id }}" class="admin-icon-btn admin-icon-btn--danger" aria-label="Xóa ảnh {{ $loop->iteration }}" title="Xóa ảnh"><i class="bi bi-trash3" aria-hidden="true"></i></button>
                            </div>
                            @if ($variantColors->isNotEmpty())
                                <select name="image_colors[{{ $image->id }}]" class="form-select form-select-sm mt-1" aria-label="Màu của ảnh {{ $loop->iteration }}">
                                    <option value="">Mọi màu</option>
                                    @foreach ($variantColors as $vColor)
                                        <option value="{{ $vColor }}" @selected($image->color === $vColor)>{{ $vColor }}</option>
                                    @endforeach
                                </select>
                            @endif
                        </li>
                    @endforeach
                </ul>
                <p class="field__help">Ảnh đứng đầu là ảnh đại diện ở trang danh sách. Xóa ảnh đầu thì ảnh kế tiếp thành ảnh đại diện.</p>
            @endif

            <div class="field">
                <label for="field-images" class="form-label">Tải ảnh mới lên</label>
                <input type="file" id="field-images" name="images[]" accept=".jpg,.jpeg,.png,.webp" multiple @class(['form-control', 'is-invalid' => $errors->has('images') || $errors->has('images.*')])>
                {{-- Lỗi 'images' là lỗi chung (quá số ảnh), 'images.*' là lỗi của từng file (sai định dạng, quá 2MB) --}}
                @if ($errors->has('images'))
                    <p class="field__error">{{ $errors->first('images') }}</p>
                @elseif ($errors->has('images.*'))
                    <p class="field__error">{{ $errors->first('images.*') }}</p>
                @else
                    <p class="field__help">Tối đa {{ \App\Http\Requests\Admin\ProductRequest::MAX_IMAGES }} ảnh mỗi lần, JPG, PNG hoặc WEBP, mỗi ảnh tối đa 2MB. Ảnh mới được xếp sau ảnh cũ.</p>
                @endif
            </div>
        </section>
    </div>

    <aside class="admin-form__side">
        <section class="admin-card admin-form__section">
            <h2 class="admin-card__title">Hiển thị</h2>
            <label class="form-check form-switch admin-switch">
                <input type="checkbox" name="is_active" value="1" class="form-check-input" role="switch" @checked(old('is_active', $product->is_active ?? true))>
                <span class="form-check-label">Đang bán (hiện trên cửa hàng)</span>
            </label>
            <label class="form-check form-switch admin-switch">
                <input type="checkbox" name="is_featured" value="1" class="form-check-input" role="switch" @checked(old('is_featured', $product->is_featured))>
                <span class="form-check-label">Sản phẩm nổi bật</span>
            </label>

            @if ($isEditing)
                <dl class="admin-meta">
                    <div><dt>Tạo lúc</dt><dd>{{ $product->created_at->format('H:i d/m/Y') }}</dd></div>
                    <div><dt>Sửa lần cuối</dt><dd>{{ $product->updated_at->format('H:i d/m/Y') }}</dd></div>
                </dl>
                @if ($product->is_active)
                    <a href="{{ route('products.show', $product) }}" class="link-underline" target="_blank" rel="noopener">Xem trên cửa hàng</a>
                @endif
            @else
                <p class="field__help">Lưu sản phẩm xong, trang sửa sẽ có khung thêm biến thể (size, màu, tồn kho).</p>
            @endif
        </section>

        <div class="admin-form__actions">
            <button type="submit" class="btn-bloom btn-bloom--block">{{ $isEditing ? 'Lưu thay đổi' : 'Thêm sản phẩm' }}</button>
            <a href="{{ route('admin.products.index') }}" class="btn-bloom btn-bloom--outline btn-bloom--block">Quay lại danh sách</a>
        </div>
    </aside>
</form>

{{-- Form xóa từng ảnh, nằm NGOÀI form sản phẩm; nút xóa bên trên trỏ tới đây bằng thuộc tính form="delete-image-..." --}}
@if ($isEditing)
    @foreach ($product->images as $image)
        <form id="delete-image-{{ $image->id }}" method="POST" action="{{ route('admin.products.images.destroy', $image) }}" class="d-none"
            data-confirm="Bạn có chắc muốn xóa ảnh sản phẩm này?"
            data-confirm-title="Xóa ảnh sản phẩm"
            data-confirm-note="File ảnh tải lên sẽ bị xóa khỏi máy chủ và không thể hoàn tác."
            data-confirm-ok="Xóa ảnh"
            data-confirm-danger="1">
            @csrf
            @method('DELETE')
        </form>
    @endforeach
@endif
