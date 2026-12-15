{{--
    Nút khóa / mở khóa tài khoản khách (form PATCH + hộp xác nhận) · [TV4]
    Biến: $user, tùy chọn $compact (true: nút biểu tượng nhỏ trong bảng).
--}}
@php
    $compact = $compact ?? false;
    $question = $user->is_active
        ? "Khóa tài khoản {$user->name}? Khách sẽ bị đăng xuất và không đăng nhập lại được."
        : "Mở khóa tài khoản {$user->name}?";
@endphp

<form method="POST" action="{{ route('admin.users.toggle', $user) }}" class="admin-inline-form"
    data-confirm="{{ $question }}"
    data-confirm-title="{{ $user->is_active ? 'Khóa tài khoản khách hàng' : 'Mở khóa tài khoản' }}"
    data-confirm-ok="{{ $user->is_active ? 'Khóa tài khoản' : 'Mở khóa' }}"
    @if ($user->is_active) data-confirm-danger="1" @endif>
    @csrf
    @method('PATCH')
    @if ($compact)
        <button type="submit" @class(['admin-icon-btn', 'admin-icon-btn--danger' => $user->is_active]) aria-label="{{ $user->is_active ? 'Khóa' : 'Mở khóa' }} {{ $user->name }}" title="{{ $user->is_active ? 'Khóa tài khoản' : 'Mở khóa tài khoản' }}">
            <i class="bi {{ $user->is_active ? 'bi-lock' : 'bi-unlock' }}" aria-hidden="true"></i>
        </button>
    @else
        <button type="submit" @class(['btn-bloom', 'btn-bloom--sm', 'btn-bloom--block', 'btn-bloom--outline' => $user->is_active])>
            <i class="bi {{ $user->is_active ? 'bi-lock' : 'bi-unlock' }}" aria-hidden="true"></i>
            {{ $user->is_active ? 'Khóa tài khoản' : 'Mở khóa tài khoản' }}
        </button>
    @endif
</form>
