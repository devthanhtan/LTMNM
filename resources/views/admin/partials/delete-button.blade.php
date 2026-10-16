{{--
    Nút xóa dùng chung của trang quản trị · [TV4]
    Form POST kèm @method('DELETE') vì HTML chỉ gửi được GET, POST. onsubmit="return confirm(...)": trình duyệt hỏi lại,
    bấm "Cancel" thì confirm trả về false và form không được gửi.
    addslashes() thêm dấu \ trước dấu nháy trong câu hỏi (VD tên sản phẩm có dấu ') để chuỗi JavaScript không bị vỡ.
    Biến: $action (URL xóa), $confirm (câu hỏi), tùy chọn $label (chữ cho trình đọc màn hình).
--}}
<form method="POST" action="{{ $action }}" class="admin-inline-form" onsubmit="return confirm('{{ addslashes($confirm) }}')">
    @csrf
    @method('DELETE')
    <button type="submit" class="admin-icon-btn admin-icon-btn--danger" aria-label="{{ $label ?? 'Xóa' }}" title="{{ $label ?? 'Xóa' }}">
        <i class="bi bi-trash3" aria-hidden="true"></i>
    </button>
</form>
