{{--
    Thư viện JS qua CDN, ghim đúng phiên bản · [TV1]
    Chỉ còn Bootstrap (bản bundle đã gồm Popper) cho dropdown, carousel, offcanvas, collapse, modal.
    Layout đặt file này ở cuối body. Chart.js do trang Tổng quan quản trị tự thêm bằng stack scripts.
--}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ versioned_asset('js/confirm.js') }}"></script>
