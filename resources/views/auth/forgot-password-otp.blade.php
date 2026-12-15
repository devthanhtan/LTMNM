{{--
    Bước 2 / 3 Quên mật khẩu: trang nhập mã OTP 6 ô vuông rời · [TV1]
    Chưa nhập đủ 6 chữ số thì không báo lỗi; vừa nhập đủ 6 số thì tự kiểm tra:
    đúng thì chạy hiệu ứng sóng nhảy rồi mới chuyển sang trang đổi mật khẩu, sai thì lắc ngang và báo lỗi.
--}}
@extends('layouts.app')

@section('title', 'Xác minh mã OTP')
@section('meta_description', 'Nhập mã OTP gửi tới Gmail để xác nhận trước khi đặt lại mật khẩu Bloomie.')

@push('scripts')
    <script src="{{ versioned_asset('js/otp-input.js') }}"></script>
@endpush

@section('content')
    <section class="auth-split">
        <div class="auth-split__media">
            <img src="{{ brand_image('images/auth/login.jpg', 'bloomie-login', 900, 1200) }}" alt="Người mẫu Bloomie trong trang phục tông hồng pastel" width="900" height="1200">
            <blockquote class="auth-split__quote">
                <p>“Xác minh đúng mã OTP trước khi đặt lại mật khẩu mới.”</p>
                <footer>Bloomie · Bảo mật tài khoản</footer>
            </blockquote>
        </div>

        <div class="auth-split__panel">
            <div class="auth-card">
                <p class="eyebrow">Bước 2 / 3 · Xác minh OTP</p>
                <h1 class="auth-card__title">Nhập mã <em>OTP</em></h1>
                <p class="auth-card__lead">
                    Mã gồm 6 chữ số đã được gửi tới <strong>{{ $email }}</strong>.
                </p>

                <form method="POST" action="{{ route('password.otp.verify') }}" class="auth-form" id="resetOtpForm" data-otp-auto-verify="1" novalidate>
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

                <form method="POST" action="{{ route('password.resend') }}" class="mt-3">
                    @csrf
                    <button type="submit" id="otpResendBtn" data-cooldown="{{ $resendCooldown }}" class="btn-bloom btn-bloom--outline btn-bloom--block btn-bloom--sm" @disabled($resendCooldown > 0)>
                        {{ $resendCooldown > 0 ? "Gửi lại mã OTP ({$resendCooldown}s)" : 'Gửi lại mã OTP' }}
                    </button>
                </form>

                <p class="auth-card__switch">Dùng email khác? <a href="{{ route('password.request') }}" class="link-underline">Nhập lại email</a></p>
            </div>
        </div>
    </section>
@endsection
