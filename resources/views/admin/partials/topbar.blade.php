{{--
    Thanh trên cùng của trang quản trị: tiêu đề trang, nút thao tác, tài khoản. · [TV4]
--}}
<header class="admin-topbar">
    <button class="icon-btn d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminSidebar" aria-controls="adminSidebar" aria-label="Mở menu quản trị">
        <i class="bi bi-list" aria-hidden="true"></i>
    </button>

    <div class="admin-topbar__title">
        <p class="eyebrow">Quản trị</p>
        <h1>@yield('page_title', 'Tổng quan')</h1>
    </div>

    <div class="admin-topbar__actions">
        @yield('page_actions')

        <div class="dropdown">
            <button class="admin-user" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <span class="admin-user__avatar" aria-hidden="true">{{ mb_substr(auth()->user()->name, 0, 1) }}</span>
                <span class="d-none d-md-inline">{{ auth()->user()->name }}</span>
                <i class="bi bi-chevron-down" aria-hidden="true"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end bloom-dropdown">
                <li><a class="dropdown-item" href="{{ route('account.edit') }}"><i class="bi bi-person" aria-hidden="true"></i> Hồ sơ của tôi</a></li>
                <li><a class="dropdown-item" href="{{ route('home') }}"><i class="bi bi-shop" aria-hidden="true"></i> Xem cửa hàng</a></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item"><i class="bi bi-box-arrow-right" aria-hidden="true"></i> Đăng xuất</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>
