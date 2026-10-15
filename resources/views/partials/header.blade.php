{{--
    Header · [TV2]
    - Dính trên đầu trang khi cuộn nhờ class sticky-top của Bootstrap.
    - "Sản phẩm" và kính lúp là dropdown của Bootstrap: chỉ cần thuộc tính data-bs-toggle="dropdown", không viết JS.
    - $menuCategories, $cartCount do layouts/app tính sẵn ở đầu file, @include tự nhận các biến này.
--}}
<header class="site-header sticky-top">
    <div class="site-header__inner container-bloom">
        <div class="site-header__left">
            <button class="icon-btn d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu" aria-controls="mobileMenu" aria-label="Mở menu">
                <i class="bi bi-list" aria-hidden="true"></i>
            </button>

            <nav class="main-nav d-none d-lg-flex" aria-label="Menu chính">
                <div class="dropdown">
                    <button class="main-nav__link" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Sản phẩm <i class="bi bi-chevron-down" aria-hidden="true"></i>
                    </button>
                    {{-- Mỗi cột là một danh mục gốc, bên dưới là các danh mục con --}}
                    <div class="dropdown-menu category-menu">
                        <a href="{{ route('products.index') }}" class="category-menu__all">Tất cả sản phẩm</a>
                        <div class="category-menu__columns">
                            @foreach ($menuCategories as $rootCategory)
                                <div>
                                    <a href="{{ route('categories.show', $rootCategory->slug) }}" class="category-menu__title">{{ $rootCategory->name }}</a>
                                    <ul class="category-menu__list">
                                        @foreach ($rootCategory->children as $childCategory)
                                            <li><a href="{{ route('categories.show', $childCategory->slug) }}">{{ $childCategory->name }}</a></li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <a href="{{ route('products.index', ['sort' => 'newest']) }}" class="main-nav__link">Hàng mới</a>
                <a href="{{ route('products.index', ['sale' => 1]) }}" class="main-nav__link main-nav__link--sale">Sale</a>
                <a href="{{ route('pages.about') }}" class="main-nav__link {{ active_class('pages.about') }}">Về Bloomie</a>
            </nav>
        </div>

        <a href="{{ route('home') }}" class="site-logo" aria-label="Bloomie, về trang chủ">Bloomie</a>

        <div class="site-header__right">
            {{-- data-bs-auto-close="outside": bấm vào ô nhập không làm dropdown đóng lại.
                 Form gửi GET bình thường: gõ từ khóa rồi Enter là sang trang /san-pham?q=...
                 Trong lúc gõ, search.js gọi API ở data-suggest-url rồi hiện gợi ý vào #searchResults --}}
            <div class="dropdown">
                <button class="icon-btn" type="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" aria-label="Tìm kiếm">
                    <i class="bi bi-search" aria-hidden="true"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-end header-search">
                    <form action="{{ route('products.index') }}" method="GET" class="search-form" role="search">
                        <label for="headerSearch" class="visually-hidden">Tìm sản phẩm</label>
                        <input id="headerSearch" type="search" name="q" class="form-control" placeholder="Bạn đang tìm gì hôm nay?" maxlength="100" autocomplete="off" data-suggest-url="{{ route('api.search.suggest') }}">
                        <button type="submit" class="icon-btn" aria-label="Tìm kiếm"><i class="bi bi-search" aria-hidden="true"></i></button>
                    </form>
                    <ul class="search-results" id="searchResults" aria-live="polite"></ul>
                    <p class="eyebrow mt-3 mb-2">Tìm kiếm phổ biến</p>
                    <div class="chip-nav">
                        @foreach (config('home.popular_searches') as $term)
                            <a href="{{ route('products.index', ['q' => $term]) }}" class="chip">{{ $term }}</a>
                        @endforeach
                    </div>
                </div>
            </div>
            <a href="{{ route('wishlist.index') }}" class="icon-btn d-none d-sm-inline-flex" aria-label="Sản phẩm yêu thích">
                <i class="bi bi-heart" aria-hidden="true"></i>
            </a>

            {{-- Màn hình rất nhỏ ẩn biểu tượng tài khoản (đã có trong menu mobile) để logo nằm đúng giữa --}}
            @auth
                <div class="dropdown d-none d-sm-block">
                    <button class="icon-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Tài khoản của {{ auth()->user()->name }}">
                        <i class="bi bi-person" aria-hidden="true"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end bloom-dropdown">
                        <li class="bloom-dropdown__head">Xin chào, <strong>{{ auth()->user()->name }}</strong></li>
                        @if (auth()->user()->isAdmin())
                            <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2" aria-hidden="true"></i> Trang quản trị</a></li>
                        @endif
                        <li><a class="dropdown-item" href="{{ route('account.edit') }}"><i class="bi bi-person" aria-hidden="true"></i> Hồ sơ của tôi</a></li>
                        <li><a class="dropdown-item" href="{{ route('account.orders.index') }}"><i class="bi bi-bag-check" aria-hidden="true"></i> Đơn hàng của tôi</a></li>
                        <li><a class="dropdown-item" href="{{ route('wishlist.index') }}"><i class="bi bi-heart" aria-hidden="true"></i> Yêu thích</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item"><i class="bi bi-box-arrow-right" aria-hidden="true"></i> Đăng xuất</button>
                            </form>
                        </li>
                    </ul>
                </div>
            @else
                <a href="{{ route('login') }}" class="icon-btn d-none d-sm-inline-flex" aria-label="Đăng nhập">
                    <i class="bi bi-person" aria-hidden="true"></i>
                </a>
            @endauth

            {{-- Số trên biểu tượng giỏ: cart.js cập nhật lại sau khi thêm vào giỏ bằng fetch ở trang chi tiết --}}
            <a href="{{ route('cart.index') }}" class="icon-btn cart-btn" aria-label="Giỏ hàng">
                <i class="bi bi-bag" aria-hidden="true"></i>
                <span class="cart-count" data-cart-count="{{ $cartCount }}">{{ $cartCount }}</span>
            </a>
        </div>
    </div>
</header>
