{{--
    Form danh mục, dùng chung cho trang thêm và sửa · [TV4]
    Biến: $category (model, mới hoặc đang sửa), $parents (danh mục gốc để chọn làm cha).
    enctype multipart/form-data: bắt buộc để trình duyệt gửi được file ảnh; ảnh lưu vào public/uploads/categories.
--}}
@php($isEditing = $category->exists)

<form method="POST" action="{{ $isEditing ? route('admin.categories.update', $category) : route('admin.categories.store') }}" enctype="multipart/form-data" class="admin-form" novalidate>
    @csrf
    @if ($isEditing)
        @method('PUT')
    @endif

    <div class="admin-form__main">
        <section class="admin-card admin-form__section">
            <h2 class="admin-card__title">Thông tin danh mục</h2>

            <div class="form-grid">
                <x-input name="name" label="Tên danh mục" :value="$category->name" required maxlength="100" help="Đường dẫn tự tạo từ tên, VD “Áo sơ mi” thành ao-so-mi." />

                <div class="field">
                    <label for="field-parent_id" class="form-label">Danh mục cha</label>
                    <select id="field-parent_id" name="parent_id" @class(['form-select', 'is-invalid' => $errors->has('parent_id')])>
                        <option value="">Không có (đây là danh mục gốc)</option>
                        @foreach ($parents as $parent)
                            <option value="{{ $parent->id }}" @selected((string) old('parent_id', $category->parent_id) === (string) $parent->id)>{{ $parent->name }}</option>
                        @endforeach
                    </select>
                    @error('parent_id')
                        <p class="field__error">{{ $message }}</p>
                    @else
                        <p class="field__help">Hệ thống có 2 cấp: danh mục cha chỉ chọn trong các danh mục gốc.</p>
                    @enderror
                </div>

                <x-input name="sort_order" type="number" label="Thứ tự hiển thị" :value="$category->sort_order ?? 0" min="0" max="9999" help="Số nhỏ đứng trước trên menu." />
            </div>
        </section>
    </div>

    <aside class="admin-form__side">
        <section class="admin-card admin-form__section">
            <h2 class="admin-card__title">Ảnh danh mục</h2>
            <img src="{{ $category->imageUrl() }}" alt="" class="admin-preview" width="300" height="375">

            <div class="field">
                <label for="field-image" class="form-label">Chọn ảnh mới</label>
                <input type="file" id="field-image" name="image" accept=".jpg,.jpeg,.png,.webp" @class(['form-control', 'is-invalid' => $errors->has('image')])>
                @error('image')
                    <p class="field__error">{{ $message }}</p>
                @else
                    <p class="field__help">JPG, PNG hoặc WEBP, tối đa 2MB. Hiện ở lưới “Danh mục nổi bật” trang chủ.</p>
                @enderror
            </div>

            @if ($isEditing && $category->image)
                <label class="form-check">
                    <input type="checkbox" name="remove_image" value="1" class="form-check-input">
                    <span class="form-check-label">Gỡ ảnh hiện tại</span>
                </label>
            @endif
        </section>

        <div class="admin-form__actions">
            <button type="submit" class="btn-bloom btn-bloom--block">{{ $isEditing ? 'Lưu thay đổi' : 'Thêm danh mục' }}</button>
            <a href="{{ route('admin.categories.index') }}" class="btn-bloom btn-bloom--outline btn-bloom--block">Quay lại</a>
        </div>
    </aside>
</form>
