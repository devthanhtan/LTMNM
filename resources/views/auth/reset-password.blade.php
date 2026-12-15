{{--
    Bước 3 / 3 Quên mật khẩu: trang đặt mật khẩu mới (chỉ vào được sau khi đã xác minh OTP) · [TV1]
--}}
@extends('layouts.app')

@section('title', 'Đặt lại mật khẩu')
@section('meta_description', 'Tạo mật khẩu mới cho tài khoản Bloomie sau khi đã xác minh mã OTP.')

@section('content')
    <section class="auth-split">
        <div class="auth-split__media">
            <img src="{{ brand_image('images/auth/login.jpg', 'bloomie-login', 900, 1200) }}" alt="Người mẫu Bloomie trong trang phục tông hồng pastel" width="900" height="1200">
            <blockquote class="auth-split__quote">
                <p>“Mã OTP đã được xác minh thành công. Hãy tạo mật khẩu mới cho tài khoản của bạn.”</p>
                <footer>Bloomie · Bảo mật tài khoản</footer>
            </blockquote>
        </div>

        <div class="auth-split__panel">
            <div class="auth-card">
                <p class="eyebrow">Bước 3 / 3 · Đặt lại mật khẩu</p>
                <h1 class="auth-card__title">Mật khẩu <em>mới</em></h1>
                <p class="auth-card__lead">
                    Tài khoản <strong>{{ $email }}</strong> đã xác minh OTP thành công. Nhập mật khẩu mới bên dưới để hoàn tất.
                </p>

                <form method="POST" action="{{ route('password.update') }}" class="auth-form" novalidate>
                    @csrf

                    <x-input name="password" type="password" label="Mật khẩu mới" required autofocus autocomplete="new-password" help="Tối thiểu 8 ký tự." />
                    <x-input name="password_confirmation" type="password" label="Nhập lại mật khẩu mới" required autocomplete="new-password" />

                    <button type="submit" class="btn-bloom btn-bloom--block">Lưu mật khẩu mới</button>
                </form>

                <p class="auth-card__switch"><a href="{{ route('login') }}" class="link-underline">Quay lại trang đăng nhập</a></p>
            </div>
        </div>
    </section>
@endsection
