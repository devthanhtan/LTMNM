{{--
    Trang đăng ký tài khoản khách hàng · [TV1]
--}}
@extends('layouts.app')

@section('title', 'Tạo tài khoản')
@section('meta_description', 'Tạo tài khoản Bloomie để nhận ưu đãi giảm 10% cho thành viên mới và theo dõi đơn hàng dễ dàng.')

@section('content')
    <section class="auth-split">
        <div class="auth-split__media">
            <img src="{{ brand_image('images/auth/register.jpg', 'bloomie-register', 900, 1200) }}" alt="Bộ sưu tập Bloomie với gam màu kem và hồng phấn" width="900" height="1200">
            <blockquote class="auth-split__quote">
                <p>“Thành viên mới giảm 10% cho đơn đầu tiên.”</p>
                <footer>Mã ưu đãi: BLOOMIE10</footer>
            </blockquote>
        </div>

        <div class="auth-split__panel">
            <div class="auth-card">
                <p class="eyebrow">Thành viên Bloomie</p>
                <h1 class="auth-card__title">Tạo <em>tài khoản</em></h1>
                <p class="auth-card__lead">Chỉ mất một phút để lưu địa chỉ giao hàng, theo dõi đơn và nhận ưu đãi riêng.</p>

                <form method="POST" action="{{ route('register.store') }}" class="auth-form" novalidate>
                    @csrf

                    <x-input name="name" label="Họ tên" required autocomplete="name" autofocus placeholder="Nguyễn Ngọc Lan Anh" />
                    <x-input name="email" type="email" label="Email" required autocomplete="email" placeholder="ban@email.com" />
                    <x-input name="phone" type="tel" label="Số điện thoại" autocomplete="tel" placeholder="0912345678" help="Không bắt buộc, giúp Bloomie liên hệ khi giao hàng." />
                    <x-input name="password" type="password" label="Mật khẩu" required autocomplete="new-password" help="Tối thiểu 8 ký tự." />
                    <x-input name="password_confirmation" type="password" label="Nhập lại mật khẩu" required autocomplete="new-password" />

                    <button type="submit" class="btn-bloom btn-bloom--block">Gửi mã OTP xác minh</button>
                </form>

                <p class="auth-card__switch">Đã có tài khoản? <a href="{{ route('login') }}" class="link-underline">Đăng nhập</a></p>
            </div>
        </div>
    </section>
@endsection
