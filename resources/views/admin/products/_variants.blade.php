{{--
    Khung biến thể ở trang sửa sản phẩm · [TV4]
    Biến: $product (đã nạp variants, sắp theo size).
    Mỗi dòng có form nhỏ sửa tồn kho (PATCH) và form xóa (DELETE); cuối khung là form thêm biến thể (POST).
    Các form này nằm NGOÀI form thông tin sản phẩm vì HTML không cho form lồng nhau.
--}}
<section class="admin-card variant-manager" id="variants" aria-labelledby="variantsTitle">
    <div class="admin-card__head">
        <h2 class="admin-card__title" id="variantsTitle">Biến thể (size, màu, tồn kho)</h2>
        <span class="admin-card__hint">{{ $product->variants->count() }} biến thể</span>
    </div>

    @if ($product->variants->isEmpty())
        <p class="admin-muted">Sản phẩm chưa có biến thể nào nên khách chưa mua được. Thêm biến thể ở form bên dưới.</p>
    @else
        <div class="table-responsive">
            <table class="table admin-table variant-table">
                <thead>
                    <tr>
                        <th scope="col">Size</th>
                        <th scope="col">Màu</th>
                        <th scope="col">SKU</th>
                        <th scope="col">Tồn kho</th>
                        <th scope="col"><span class="visually-hidden">Xóa</span></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($product->variants as $variant)
                        <tr>
                            <td><strong>{{ $variant->size }}</strong></td>
                            <td>
                                <span class="color-dot" style="--dot: {{ $variant->color_hex }}" aria-hidden="true"></span>
                                {{ $variant->color }}
                            </td>
                            <td><code class="admin-code">{{ $variant->sku }}</code></td>
                            <td>
                                <form method="POST" action="{{ route('admin.variants.update', $variant) }}" class="variant-stock-form">
                                    @csrf
                                    @method('PATCH')
                                    <label for="stock-{{ $variant->id }}" class="visually-hidden">Tồn kho {{ $variant->label() }}</label>
                                    <input type="number" id="stock-{{ $variant->id }}" name="stock" value="{{ $variant->stock }}" min="0" max="100000" class="form-control form-control-sm" required>
                                    <button type="submit" class="btn-bloom btn-bloom--outline btn-bloom--sm">Lưu</button>
                                </form>
                            </td>
                            <td class="text-end">
                                {{-- addslashes(): tên màu có dấu ' cũng không làm vỡ chuỗi JavaScript trong confirm() --}}
                                <form method="POST" action="{{ route('admin.variants.destroy', $variant) }}" class="admin-inline-form" onsubmit="return confirm('Xóa biến thể {{ addslashes($variant->label()) }}? Đơn hàng cũ vẫn giữ đủ thông tin.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="admin-icon-btn admin-icon-btn--danger" aria-label="Xóa biến thể {{ $variant->label() }}" title="Xóa biến thể">
                                        <i class="bi bi-trash3" aria-hidden="true"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.products.variants.store', $product) }}" class="variant-add-form">
        @csrf
        <h3 class="variant-add-form__title">Thêm biến thể</h3>

        <div class="variant-add-form__grid">
            <div class="field">
                <label for="new-size" class="form-label">Size</label>
                <select id="new-size" name="size" class="form-select">
                    @foreach (\App\Models\ProductVariant::SIZES as $size)
                        <option value="{{ $size }}" @selected(old('size', 'M') === $size)>{{ $size }}</option>
                    @endforeach
                </select>
            </div>

            <x-input name="color" label="Tên màu" required maxlength="50" placeholder="VD Hồng phấn" />

            <div class="field">
                <label for="new-color-hex" class="form-label">Mã màu</label>
                <input type="color" id="new-color-hex" name="color_hex" value="{{ strtolower(old('color_hex', '#f4c2c2')) }}" class="form-control form-control-color">
                @error('color_hex')
                    <p class="field__error">{{ $message }}</p>
                @enderror
            </div>

            <x-input name="stock" type="number" label="Tồn kho" :value="0" required min="0" max="100000" />
        </div>

        <button type="submit" class="btn-bloom btn-bloom--sm">
            <i class="bi bi-plus-lg" aria-hidden="true"></i> Thêm biến thể
        </button>
        <p class="field__help">Mã SKU tự tạo theo mẫu BL + mã sản phẩm + size + màu, VD BL007-M-HONGPHAN.</p>
    </form>
</section>
