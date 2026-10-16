{{--
    Form mã giảm giá, dùng chung cho trang tạo và sửa · [TV4]
    Ô ngày chỉ chọn ngày: ngày bắt đầu tính từ 00:00, ngày hết hạn tính tới hết 23:59:59 (xem CouponController::couponData()).
--}}
@php
    $isEditing = $coupon->exists;
    $selectedType = old('type', $coupon->type ?? 'percent');
    // Giá trị cho ô chọn ngày, dạng 2026-10-16; mã chưa có ngày thì để trống
    $startsAt = $coupon->starts_at ? $coupon->starts_at->format('Y-m-d') : null;
    $expiresAt = $coupon->expires_at ? $coupon->expires_at->format('Y-m-d') : null;
@endphp

<form method="POST" action="{{ $isEditing ? route('admin.coupons.update', $coupon) : route('admin.coupons.store') }}" class="admin-form" novalidate>
    @csrf
    @if ($isEditing)
        @method('PUT')
    @endif

    <div class="admin-form__main">
        <section class="admin-card admin-form__section">
            <h2 class="admin-card__title">Thông tin mã</h2>

            <div class="form-grid">
                <x-input name="code" label="Mã" :value="$coupon->code" required maxlength="30" placeholder="VD SUMMER50K" help="Chữ không dấu và số, tự chuyển thành chữ in hoa." />

                <div class="field">
                    <label for="field-type" class="form-label">Loại giảm <span class="field__required" aria-hidden="true">*</span></label>
                    {{-- Chọn loại số tiền thì ẩn ô "Giảm tối đa" vì ô đó chỉ dùng cho loại phần trăm --}}
                    <select id="field-type" name="type" @class(['form-select', 'is-invalid' => $errors->has('type')]) onchange="document.getElementById('maxDiscountField').hidden = this.value !== 'percent'">
                        @foreach (\App\Models\Coupon::TYPES as $type => $typeLabel)
                            <option value="{{ $type }}" @selected($selectedType === $type)>{{ $typeLabel }}</option>
                        @endforeach
                    </select>
                    @error('type')
                        <p class="field__error">{{ $message }}</p>
                    @enderror
                </div>

                <x-input name="value" type="number" label="Mức giảm" :value="$coupon->value" required min="1" help="Loại phần trăm: nhập 10 là giảm 10%. Loại số tiền: nhập 50000." />
                <div id="maxDiscountField" @if ($selectedType !== 'percent') hidden @endif>
                    <x-input name="max_discount" type="number" label="Giảm tối đa (₫)" :value="$coupon->max_discount" min="1000" help="Để trống là không giới hạn." />
                </div>
                <x-input name="min_order" type="number" label="Đơn tối thiểu (₫)" :value="$coupon->min_order ?? 0" required min="0" />
                <x-input name="max_uses" type="number" label="Số lượt dùng tối đa" :value="$coupon->max_uses" min="1" :help="$isEditing ? 'Đã dùng '.$coupon->used_count.' lượt. Để trống là không giới hạn.' : 'Để trống là không giới hạn.'" />
                <x-input name="starts_at" type="date" label="Ngày bắt đầu" :value="$startsAt" />
                <x-input name="expires_at" type="date" label="Ngày hết hạn" :value="$expiresAt" help="Mã dùng được hết ngày này." />
            </div>
        </section>
    </div>

    <aside class="admin-form__side">
        <section class="admin-card admin-form__section">
            <h2 class="admin-card__title">Kích hoạt</h2>
            <label class="form-check form-switch admin-switch">
                <input type="checkbox" name="is_active" value="1" class="form-check-input" role="switch" @checked(old('is_active', $coupon->is_active ?? true))>
                <span class="form-check-label">Cho phép khách dùng mã</span>
            </label>
        </section>

        <div class="admin-form__actions">
            <button type="submit" class="btn-bloom btn-bloom--block">{{ $isEditing ? 'Lưu thay đổi' : 'Tạo mã' }}</button>
            <a href="{{ route('admin.coupons.index') }}" class="btn-bloom btn-bloom--outline btn-bloom--block">Quay lại</a>
        </div>
    </aside>
</form>
