{{--
    Menu bên trái các trang tài khoản (hồ sơ, đơn hàng, yêu thích). · [TV1]
--}}
<nav class="account-nav" aria-label="Tài khoản">
    <p class="account-nav__hello">Xin chào,<br><strong>{{ auth()->user()->name }}</strong></p>

    <a href="{{ route('account.edit') }}" class="account-nav__link {{ active_class('account.edit') }}" @if (request()->routeIs('account.edit')) aria-current="page" @endif>
        <i class="bi bi-person" aria-hidden="true"></i> Hồ sơ của tôi
    </a>
    <a href="{{ route('account.orders.index') }}" class="account-nav__link {{ active_class('account.orders.*') }}" @if (request()->routeIs('account.orders.*')) aria-current="page" @endif>
        <i class="bi bi-bag-check" aria-hidden="true"></i> Đơn hàng của tôi
    </a>
    <a href="{{ route('wishlist.index') }}" class="account-nav__link {{ active_class('wishlist.index') }}" @if (request()->routeIs('wishlist.index')) aria-current="page" @endif>
        <i class="bi bi-heart" aria-hidden="true"></i> Sản phẩm yêu thích
    </a>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="account-nav__link"><i class="bi bi-box-arrow-right" aria-hidden="true"></i> Đăng xuất</button>
    </form>
</nav>
