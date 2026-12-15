{{--
    Trang đăng nhập · [TV1]
    novalidate: tắt thông báo kiểm tra mặc định của trình duyệt (có thể là tiếng Anh),
    để mọi lỗi đều do server trả về bằng tiếng Việt và hiện ngay dưới ô nhập.
--}}
@extends('layouts.app')

@section('title', 'Đăng nhập')
@section('meta_description', 'Đăng nhập Bloomie để theo dõi đơn hàng, lưu sản phẩm yêu thích và nhận ưu đãi dành riêng cho thành viên.')

@section('content')
    <section class="auth-split">
        <div class="auth-split__media">
            <img src="{{ brand_image('images/auth/login.jpg', 'bloomie-login', 900, 1200) }}" alt="Người mẫu Bloomie trong trang phục tông hồng pastel" width="900" height="1200">
            <blockquote class="auth-split__quote">
                <p>“{{ config('shop.slogan') }}”</p>
                <footer>Bloomie · Thu Đông 2026</footer>
            </blockquote>
        </div>

        <div class="auth-split__panel">
            <div class="auth-card">
                <p class="eyebrow">Chào mừng trở lại</p>
                <h1 class="auth-card__title">Đăng <em>nhập</em></h1>
                <p class="auth-card__lead">Theo dõi đơn hàng, lưu món đồ yêu thích và nhận ưu đãi dành riêng cho thành viên.</p>

                <form method="POST" action="{{ route('login.store') }}" class="auth-form" novalidate>
                    @csrf

                    <x-input name="email" type="email" label="Email" required autocomplete="email" autofocus placeholder="ban@email.com" />
                    <x-input name="password" type="password" label="Mật khẩu" required autocomplete="current-password" />

                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div class="form-check m-0">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1" @checked(old('remember'))>
                            <label class="form-check-label" for="remember">Ghi nhớ đăng nhập</label>
                        </div>
                        <a href="{{ route('password.request') }}" class="link-underline">Quên mật khẩu?</a>
                    </div>

                    <button type="submit" class="btn-bloom btn-bloom--block">Đăng nhập</button>
                </form>

                <p class="auth-card__switch">Chưa có tài khoản? <a href="{{ route('register') }}" class="link-underline">Đăng ký ngay</a></p>
            </div>
        </div>
    </section>
@endsection
