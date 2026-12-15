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
                                <form method="POST" action="{{ route('admin.variants.destroy', $variant) }}" class="admin-inline-form"
                                    data-confirm="Xóa biến thể {{ $variant->label() }}?"
                                    data-confirm-title="Xóa biến thể"
                                    data-confirm-note="Các đơn hàng cũ đã đặt biến thể này vẫn giữ đủ thông tin."
                                    data-confirm-ok="Xóa biến thể"
                                    data-confirm-danger="1">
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

@push('scripts')
<script>
    (function () {
        const hexInput = document.getElementById('new-color-hex');
        const nameInput = document.querySelector('.variant-add-form input[name="color"]');

        if (!hexInput || !nameInput) {
            return;
        }

        // Bảng màu thời trang tiếng Việt phổ biến để tự điền tên màu gần nhất khi chọn từ bảng màu
        const palette = [
            { name: 'Trắng', r: 255, g: 255, b: 255 },
            { name: 'Trắng ngà', r: 250, g: 247, b: 240 },
            { name: 'Kem', r: 245, g: 236, b: 215 },
            { name: 'Be', r: 222, g: 205, b: 180 },
            { name: 'Nude', r: 230, g: 198, b: 182 },
            { name: 'Xám nhạt', r: 205, g: 205, b: 210 },
            { name: 'Xám', r: 145, g: 145, b: 152 },
            { name: 'Xám đậm', r: 85, g: 85, b: 92 },
            { name: 'Đen', r: 25, g: 25, b: 28 },
            { name: 'Hồng phấn', r: 246, g: 207, b: 221 },
            { name: 'Hồng pastel', r: 244, g: 194, b: 194 },
            { name: 'Hồng đất', r: 196, g: 132, b: 142 },
            { name: 'Hồng cánh sen', r: 235, g: 105, b: 165 },
            { name: 'Hồng đậm', r: 184, g: 60, b: 112 },
            { name: 'Hồng san hô', r: 242, g: 128, b: 118 },
            { name: 'Đỏ tươi', r: 220, g: 38, b: 38 },
            { name: 'Đỏ đô', r: 145, g: 28, b: 42 },
            { name: 'Đỏ rượu', r: 105, g: 22, b: 38 },
            { name: 'Cam đào', r: 248, g: 182, b: 152 },
            { name: 'Cam đất', r: 198, g: 105, b: 68 },
            { name: 'Cam tươi', r: 242, g: 125, b: 32 },
            { name: 'Vàng kem', r: 250, g: 235, b: 175 },
            { name: 'Vàng chanh', r: 245, g: 220, b: 65 },
            { name: 'Vàng nghệ', r: 212, g: 158, b: 42 },
            { name: 'Xanh bơ', r: 174, g: 198, b: 132 },
            { name: 'Xanh lá nhạt', r: 142, g: 210, b: 150 },
            { name: 'Xanh lá', r: 46, g: 158, b: 78 },
            { name: 'Xanh rêu', r: 85, g: 107, b: 68 },
            { name: 'Xanh lá đậm', r: 26, g: 92, b: 56 },
            { name: 'Xanh bạc hà', r: 165, g: 225, b: 205 },
            { name: 'Xanh ngọc', r: 52, g: 178, b: 168 },
            { name: 'Xanh dương nhạt', r: 165, g: 206, b: 242 },
            { name: 'Xanh dương', r: 45, g: 120, b: 215 },
            { name: 'Xanh coban', r: 24, g: 68, b: 175 },
            { name: 'Xanh navy', r: 28, g: 44, b: 84 },
            { name: 'Tím lavender', r: 204, g: 186, b: 232 },
            { name: 'Tím pastel', r: 185, g: 148, b: 215 },
            { name: 'Tím đậm', r: 108, g: 52, b: 148 },
            { name: 'Tím than', r: 58, g: 42, b: 86 },
            { name: 'Nâu nhạt', r: 186, g: 145, b: 112 },
            { name: 'Nâu đất', r: 148, g: 98, b: 66 },
            { name: 'Nâu cà phê', r: 102, g: 66, b: 44 },
            { name: 'Nâu đậm', r: 66, g: 42, b: 32 }
        ];

        function hexToRgb(hex) {
            const clean = hex.replace('#', '');
            return {
                r: parseInt(clean.slice(0, 2), 16),
                g: parseInt(clean.slice(2, 4), 16),
                b: parseInt(clean.slice(4, 6), 16)
            };
        }

        // Tìm tên màu tiếng Việt gần nhất bằng khoảng cách RGB có trọng số theo mắt người
        function nearestColorName(hex) {
            const c = hexToRgb(hex);
            let best = palette[0].name;
            let minDist = Infinity;

            for (let i = 0; i < palette.length; i++) {
                const p = palette[i];
                const dr = c.r - p.r;
                const dg = c.g - p.g;
                const db = c.b - p.b;
                const dist = 2 * dr * dr + 4 * dg * dg + 3 * db * db;

                if (dist < minDist) {
                    minDist = dist;
                    best = p.name;
                }
            }

            return best;
        }

        function fillColorName() {
            nameInput.value = nearestColorName(hexInput.value);
        }

        hexInput.addEventListener('input', fillColorName);
        hexInput.addEventListener('change', fillColorName);
    })();
</script>
@endpush
