{{--
    Trang yêu cầu gửi mã OTP đặt lại mật khẩu · [TV1]
--}}
@extends('layouts.app')

@section('title', 'Quên mật khẩu')
@section('meta_description', 'Nhập email tài khoản Bloomie để nhận mã OTP đặt lại mật khẩu mới.')

@section('content')
    <section class="auth-split">
        <div class="auth-split__media">
            <img src="{{ brand_image('images/auth/login.jpg', 'bloomie-login', 900, 1200) }}" alt="Người mẫu Bloomie trong trang phục tông hồng pastel" width="900" height="1200">
            <blockquote class="auth-split__quote">
                <p>“{{ config('shop.slogan') }}”</p>
                <footer>Bloomie · Khôi phục tài khoản</footer>
            </blockquote>
        </div>

        <div class="auth-split__panel">
            <div class="auth-card">
                <p class="eyebrow">Khôi phục tài khoản</p>
                <h1 class="auth-card__title">Quên <em>mật khẩu</em></h1>
                <p class="auth-card__lead">Nhập địa chỉ Gmail bạn đã đăng ký. Bloomie sẽ gửi mã OTP gồm 6 chữ số để xác nhận trước khi đổi mật khẩu.</p>

                <form method="POST" action="{{ route('password.email') }}" class="auth-form" novalidate>
                    @csrf

                    <x-input name="email" type="email" label="Email đã đăng ký" required autocomplete="email" autofocus placeholder="ban@gmail.com" />

                    <button type="submit" class="btn-bloom btn-bloom--block">Gửi mã OTP</button>
                </form>

                <p class="auth-card__switch">Nhớ mật khẩu rồi? <a href="{{ route('login') }}" class="link-underline">Quay lại đăng nhập</a></p>
            </div>
        </div>
    </section>
@endsection
