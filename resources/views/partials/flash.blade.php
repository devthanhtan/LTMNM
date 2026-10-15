{{--
    Thông báo sau mỗi thao tác (flash message) · [TV1]
    Controller gọi ->with('success', 'Nội dung') (hoặc error, warning, info) rồi chuyển trang; trang mới hiện hộp
    thông báo của Bootstrap, bấm dấu X để đóng nhờ thuộc tính data-bs-dismiss="alert". Giống bài flash của Lab 7.
--}}
@php
    // Loại thông báo trong session => màu tương ứng của Bootstrap
    $flashTypes = ['success' => 'success', 'error' => 'danger', 'warning' => 'warning', 'info' => 'info'];
@endphp

<div class="flash-stack">
    @foreach ($flashTypes as $type => $color)
        @if (session($type))
            <div class="alert alert-{{ $color }} alert-dismissible fade show" role="{{ $type === 'error' ? 'alert' : 'status' }}">
                {{ session($type) }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng thông báo"></button>
            </div>
        @endif
    @endforeach
</div>
