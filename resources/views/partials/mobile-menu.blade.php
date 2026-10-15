{{--
    Menu trên điện thoại: offcanvas của Bootstrap trượt từ trái, danh mục dạng xếp gọn (collapse). · [TV2]
--}}
<div class="offcanvas offcanvas-start mobile-menu" tabindex="-1" id="mobileMenu" aria-labelledby="mobileMenuLabel">
    <div class="offcanvas-header">
        <a href="{{ route('home') }}" class="site-logo" id="mobileMenuLabel">Bloomie</a>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Đóng menu"></button>
    </div>

    <div class="offcanvas-body">
        <form action="{{ route('products.index') }}" method="GET" class="search-form" role="search">
            <label for="mobileSearch" class="visually-hidden">Tìm sản phẩm</label>
            <input id="mobileSearch" type="search" name="q" class="form-control" placeholder="Tìm áo, váy, quần...">
            <button type="submit" class="icon-btn" aria-label="Tìm kiếm"><i class="bi bi-search" aria-hidden="true"></i></button>
        </form>

        <nav aria-label="Danh mục sản phẩm">
            <ul class="mobile-menu__list">
                @foreach ($menuCategories as $rootCategory)
                    <li>
                        <button class="mobile-menu__toggle collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#mobileCategory{{ $rootCategory->id }}" aria-expanded="false" aria-controls="mobileCategory{{ $rootCategory->id }}">
                            {{ $rootCategory->name }}
                            <i class="bi bi-plus-lg" aria-hidden="true"></i>
                        </button>
                        <div class="collapse" id="mobileCategory{{ $rootCategory->id }}">
                            <ul class="mobile-menu__sub">
                                <li><a href="{{ route('categories.show', $rootCategory->slug) }}">Tất cả {{ mb_strtolower($rootCategory->name) }}</a></li>
                                @foreach ($rootCategory->children as $childCategory)
                                    <li><a href="{{ route('categories.show', $childCategory->slug) }}">{{ $childCategory->name }}</a></li>
                                @endforeach
                            </ul>
                        </div>
                    </li>
                @endforeach
            </ul>
        </nav>

        <ul class="mobile-menu__links">
            <li><a href="{{ route('products.index', ['sort' => 'newest']) }}">Hàng mới về</a></li>
            <li><a href="{{ route('products.index', ['sale' => 1]) }}" class="text-sale">Sale</a></li>
            <li><a href="{{ route('pages.about') }}">Về Bloomie</a></li>
            <li><a href="{{ route('pages.size-guide') }}">Hướng dẫn chọn size</a></li>
            <li><a href="{{ route('contact.create') }}">Liên hệ</a></li>
        </ul>

        <div class="mobile-menu__account">
            @auth
                <p class="eyebrow">Xin chào, {{ auth()->user()->name }}</p>
                <a href="{{ route('account.edit') }}">Hồ sơ của tôi</a>
                <a href="{{ route('account.orders.index') }}">Đơn hàng của tôi</a>
                <a href="{{ route('wishlist.index') }}">Sản phẩm yêu thích</a>
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}">Trang quản trị</a>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-bloom btn-bloom--outline btn-bloom--block">Đăng xuất</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn-bloom btn-bloom--block">Đăng nhập</a>
                <a href="{{ route('register') }}" class="btn-bloom btn-bloom--outline btn-bloom--block">Tạo tài khoản</a>
            @endauth
        </div>
    </div>
</div>
