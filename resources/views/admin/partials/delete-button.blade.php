{{--
    Nút xóa dùng chung của trang quản trị · [TV4]
    Form POST kèm @method('DELETE') vì HTML chỉ gửi được GET, POST.
    Thuộc tính data-confirm mở hộp thoại xác nhận Bloomie (Bootstrap 5 Modal trong partials/confirm-modal.blade.php).
    Biến: $action (URL xóa), $confirm (câu hỏi), tùy chọn $label (chữ cho trình đọc màn hình).
--}}
<form method="POST" action="{{ $action }}" class="admin-inline-form"
    data-confirm="{{ $confirm }}"
    data-confirm-title="Xác nhận xóa"
    data-confirm-ok="Xóa ngay"
    data-confirm-danger="1">
    @csrf
    @method('DELETE')
    <button type="submit" class="admin-icon-btn admin-icon-btn--danger" aria-label="{{ $label ?? 'Xóa' }}" title="{{ $label ?? 'Xóa' }}">
        <i class="bi bi-trash3" aria-hidden="true"></i>
    </button>
</form>
