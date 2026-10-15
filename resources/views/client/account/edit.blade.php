{{--
    Hồ sơ cá nhân + đổi mật khẩu · [TV1]
    Hai form trên cùng một trang nhưng tên các ô khác nhau, nên lỗi của form nào hiện đúng dưới ô của form đó.
--}}
@extends('layouts.app')

@section('title', 'Hồ sơ của tôi')
@section('meta_description', 'Quản lý thông tin cá nhân, địa chỉ giao hàng và mật khẩu tài khoản Bloomie.')

@section('content')
    <section class="page-section container-bloom">
        <header class="page-header">
            <p class="eyebrow">Tài khoản</p>
            <h1 class="page-title">Hồ sơ <em>của tôi</em></h1>
        </header>

        <div class="account-layout">
            @include('partials.account-nav')

            <div class="account-content">
                <div class="bloom-card">
                    <h2 class="card-title">Thông tin cá nhân</h2>
                    <p class="card-subtitle">Họ tên, số điện thoại và địa chỉ được điền sẵn khi bạn thanh toán.</p>

                    <form method="POST" action="{{ route('account.update') }}" class="form-grid" novalidate>
                        @csrf
                        @method('PUT')

                        <x-input name="name" label="Họ tên" :value="$user->name" required autocomplete="name" />
                        <x-input name="email" type="email" label="Email" :value="$user->email" required autocomplete="email" />
                        <x-input name="phone" type="tel" label="Số điện thoại" :value="$user->phone" autocomplete="tel" placeholder="0912345678" />
                        <x-input name="address" label="Địa chỉ giao hàng" :value="$user->address" autocomplete="street-address" placeholder="Số nhà, đường, phường, tỉnh/thành" />

                        <div class="form-grid__actions">
                            <button type="submit" class="btn-bloom">Lưu thay đổi</button>
                        </div>
                    </form>
                </div>

                <div class="bloom-card">
                    <h2 class="card-title">Đổi mật khẩu</h2>
                    <p class="card-subtitle">Nhập đúng mật khẩu hiện tại, mật khẩu mới tối thiểu 8 ký tự và khác mật khẩu cũ.</p>

                    <form method="POST" action="{{ route('account.password') }}" class="form-grid" novalidate>
                        @csrf
                        @method('PUT')

                        <div class="form-grid__full">
                            <x-input name="current_password" type="password" label="Mật khẩu hiện tại" required autocomplete="current-password" />
                        </div>
                        <x-input name="password" type="password" label="Mật khẩu mới" required autocomplete="new-password" />
                        <x-input name="password_confirmation" type="password" label="Nhập lại mật khẩu mới" required autocomplete="new-password" />

                        <div class="form-grid__actions">
                            <button type="submit" class="btn-bloom btn-bloom--outline">Đổi mật khẩu</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
