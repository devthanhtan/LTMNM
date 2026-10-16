{{--
    Sidebar quản trị. offcanvas-lg: màn hình lớn hiện cố định bên trái, màn hình nhỏ thành menu trượt. · [TV4]
--}}
@php
    // Số nhỏ cạnh mục menu: đơn chờ xác nhận, tin liên hệ chưa đọc (2 câu COUNT, xem Order::pendingCount, Contact::unreadCount)
    $pendingOrdersCount = \App\Models\Order::pendingCount();
    $unreadContactsCount = \App\Models\Contact::unreadCount();
@endphp

<aside class="admin-sidebar offcanvas-lg offcanvas-start" tabindex="-1" id="adminSidebar" aria-labelledby="adminSidebarLabel">
    <div class="admin-sidebar__head">
        <a href="{{ route('admin.dashboard') }}" class="site-logo" id="adminSidebarLabel">Bloomie</a>
        <span class="admin-sidebar__badge">Quản trị</span>
        <button type="button" class="btn-close d-lg-none ms-auto" data-bs-dismiss="offcanvas" data-bs-target="#adminSidebar" aria-label="Đóng menu"></button>
    </div>

    <nav class="admin-nav" aria-label="Menu quản trị">
        <a href="{{ route('admin.dashboard') }}" class="admin-nav__link {{ active_class('admin.dashboard') }}">
            <i class="bi bi-grid-1x2" aria-hidden="true"></i> Tổng quan
        </a>

        <p class="admin-nav__group">Bán hàng</p>
        <a href="{{ route('admin.orders.index') }}" class="admin-nav__link {{ active_class('admin.orders.*') }}">
            <i class="bi bi-receipt" aria-hidden="true"></i> Đơn hàng
            @if ($pendingOrdersCount > 0)
                <span class="admin-nav__count" title="Đơn chờ xác nhận">{{ $pendingOrdersCount }}</span>
            @endif
        </a>
        <a href="{{ route('admin.coupons.index') }}" class="admin-nav__link {{ active_class('admin.coupons.*') }}">
            <i class="bi bi-ticket-perforated" aria-hidden="true"></i> Mã giảm giá
        </a>

        <p class="admin-nav__group">Sản phẩm</p>
        <a href="{{ route('admin.categories.index') }}" class="admin-nav__link {{ active_class('admin.categories.*') }}">
            <i class="bi bi-diagram-3" aria-hidden="true"></i> Danh mục
        </a>
        <a href="{{ route('admin.products.index') }}" class="admin-nav__link {{ active_class('admin.products.*') }}">
            <i class="bi bi-handbag" aria-hidden="true"></i> Sản phẩm
        </a>

        <p class="admin-nav__group">Khách hàng</p>
        <a href="{{ route('admin.users.index') }}" class="admin-nav__link {{ active_class('admin.users.*') }}">
            <i class="bi bi-people" aria-hidden="true"></i> Khách hàng
        </a>
        <a href="{{ route('admin.reviews.index') }}" class="admin-nav__link {{ active_class('admin.reviews.*') }}">
            <i class="bi bi-star" aria-hidden="true"></i> Đánh giá
        </a>
        <a href="{{ route('admin.contacts.index') }}" class="admin-nav__link {{ active_class('admin.contacts.*') }}">
            <i class="bi bi-envelope" aria-hidden="true"></i> Liên hệ
            @if ($unreadContactsCount > 0)
                <span class="admin-nav__count" title="Tin chưa đọc">{{ $unreadContactsCount }}</span>
            @endif
        </a>

        <p class="admin-nav__group">Hệ thống</p>
        <a href="{{ route('admin.backups.index') }}" class="admin-nav__link {{ active_class('admin.backups.*') }}">
            <i class="bi bi-database-down" aria-hidden="true"></i> Sao lưu dữ liệu
        </a>
    </nav>

    <div class="admin-sidebar__foot">
        <a href="{{ route('home') }}" class="admin-nav__link" target="_blank" rel="noopener">
            <i class="bi bi-shop" aria-hidden="true"></i> Xem cửa hàng
        </a>
    </div>
</aside>
