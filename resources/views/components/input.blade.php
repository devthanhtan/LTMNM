{{--
    <x-input> ô nhập có nhãn, tự giữ giá trị cũ khi form lỗi (old) và hiện lỗi ngay dưới ô (@error) · [TV1]
    VD: <x-input name="email" type="email" label="Email" required />
        <x-input name="password" type="password" label="Mật khẩu" />
        <x-input name="note" type="textarea" label="Ghi chú" rows="3" />
    Thuộc tính khác (required, placeholder, autocomplete...) được chuyển thẳng vào thẻ input.
--}}
@props([
    'name',
    'label' => null,
    'type' => 'text',
    'value' => null,
    'help' => null,
])

@php
    // Tên dạng mảng "variants[0][size]" có khóa lỗi và khóa old() dạng chấm "variants.0.size"
    $dotName = trim(str_replace(['[]', '[', ']'], ['', '.', ''], $name), '.');
    $id = $attributes->get('id') ?? 'field-'.str_replace('.', '-', $dotName);
    // Câu lỗi đầu tiên của ô này, chuỗi rỗng nếu ô không có lỗi
    $message = $errors->first($dotName);
    $hasError = $message !== '';
    // Không bao giờ đổ lại mật khẩu vào ô input khi trang tải lại
    $currentValue = $type === 'password' ? null : old($dotName, $value);
    $describedBy = $hasError ? "{$id}-error" : ($help ? "{$id}-help" : null);

    $inputAttributes = $attributes
        ->except(['id'])
        ->class(['form-control', 'is-invalid' => $hasError])
        ->merge([
            'id' => $id,
            'name' => $name,
            'aria-invalid' => $hasError ? 'true' : null,
            'aria-describedby' => $describedBy,
        ]);
@endphp

<div class="field">
    @if ($label)
        <label for="{{ $id }}" class="form-label">
            {{ $label }}
            @if ($attributes->has('required'))
                <span class="field__required" aria-hidden="true">*</span>
            @endif
        </label>
    @endif

    @if ($type === 'textarea')
        <textarea {{ $inputAttributes }}>{{ $currentValue }}</textarea>
    @elseif ($type === 'password')
        <div class="field__password">
            <input type="password" {{ $inputAttributes }}>
            {{-- Bấm con mắt: đổi type giữa password (ẩn) và text (hiện) để khách xem lại mật khẩu vừa gõ --}}
            <button type="button" class="field__eye" onclick="let input = document.getElementById('{{ $id }}'); input.type = input.type === 'password' ? 'text' : 'password';" aria-label="Hiện hoặc ẩn mật khẩu">
                <i class="bi bi-eye" aria-hidden="true"></i>
            </button>
        </div>
    @else
        <input type="{{ $type }}" value="{{ $currentValue }}" {{ $inputAttributes }}>
    @endif

    @if ($hasError)
        <p id="{{ $id }}-error" class="field__error">{{ $message }}</p>
    @elseif ($help)
        <p id="{{ $id }}-help" class="field__help">{{ $help }}</p>
    @endif
</div>
