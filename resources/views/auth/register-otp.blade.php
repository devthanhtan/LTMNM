{{--
    Trang nhập mã OTP 6 ô vuông xác minh email khi đăng ký tài khoản · [TV1]
    Chỉ khi nhập đúng mã OTP còn hạn thì tài khoản mới được lưu vào bảng users.
--}}
@extends('layouts.app')

@section('title', 'Xác minh email')
@section('meta_description', 'Nhập mã OTP gửi tới Gmail để hoàn tất đăng ký tài khoản Bloomie.')

@push('scripts')
    <script src="{{ versioned_asset('js/otp-input.js') }}"></script>
@endpush

@section('content')
    <section class="auth-split">
        <div class="auth-split__media">
            <img src="{{ brand_image('images/auth/register.jpg', 'bloomie-register', 900, 1200) }}" alt="Bộ sưu tập Bloomie với gam màu kem và hồng phấn" width="900" height="1200">
            <blockquote class="auth-split__quote">
                <p>“Xác minh email giúp bảo vệ tài khoản và nhận thông báo đơn hàng chính xác.”</p>
                <footer>Bloomie · Xác thực OTP</footer>
            </blockquote>
        </div>

        <div class="auth-split__panel">
            <div class="auth-card">
                <p class="eyebrow">Bước 2 / 2 · Xác minh Gmail</p>
                <h1 class="auth-card__title">Nhập mã <em>OTP</em></h1>
                <p class="auth-card__lead">
                    Mã gồm 6 chữ số đã được gửi tới <strong>{{ $email }}</strong>.
                    Tài khoản chỉ được tạo sau khi bạn xác nhận đúng mã.
                </p>

                <form method="POST" action="{{ route('register.otp.verify') }}" class="auth-form" id="registerOtpForm" data-otp-auto-verify="1" novalidate>
                    @csrf
                    <input type="hidden" name="otp" id="otpHiddenInput" value="{{ old('otp') }}">

                    <div class="field">
                        <label class="form-label">Mã OTP (6 chữ số) *</label>
                        <div class="otp-boxes" id="otpBoxes" role="group" aria-label="Nhập 6 chữ số mã OTP">
                            @for ($i = 0; $i < 6; $i++)
                                <input
                                    type="text"
                                    class="otp-box @error('otp') is-invalid @enderror"
                                    inputmode="numeric"
                                    maxlength="1"
                                    autocomplete="{{ $i === 0 ? 'one-time-code' : 'off' }}"
                                    aria-label="Chữ số thứ {{ $i + 1 }}"
                                    @if ($i === 0) autofocus @endif
                                >
                            @endfor
                        </div>

                        <p class="otp-meta" id="otpExpiryMeta" data-seconds="{{ $otpExpiresIn }}">
                            <i class="bi bi-clock" aria-hidden="true"></i>
                            <span>Mã có hiệu lực trong <strong id="otpExpiryClock">05:00</strong></span>
                        </p>

                        <p class="otp-status d-none" id="otpSuccess" role="status"></p>
                        <p class="field__error {{ $errors->has('otp') ? '' : 'd-none' }}" id="otpError" role="alert">@error('otp'){{ $message }}@enderror</p>
                    </div>
                </form>

                <form method="POST" action="{{ route('register.otp.resend') }}" class="mt-3">
                    @csrf
                    <button type="submit" id="otpResendBtn" data-cooldown="{{ $resendCooldown }}" class="btn-bloom btn-bloom--outline btn-bloom--block btn-bloom--sm" @disabled($resendCooldown > 0)>
                        {{ $resendCooldown > 0 ? "Gửi lại mã OTP ({$resendCooldown}s)" : 'Gửi lại mã OTP' }}
                    </button>
                </form>

                <p class="auth-card__switch">Nhập nhầm email? <a href="{{ route('register') }}" class="link-underline">Quay lại trang đăng ký</a></p>
            </div>
        </div>
    </section>
@endsection
