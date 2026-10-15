{{--
    Trang Liên hệ · [TV2]
    Đã đăng nhập thì điền sẵn họ tên, email, số điện thoại. Chống spam: route giới hạn 5 lần gửi mỗi phút (throttle).
--}}
@extends('layouts.app')

@section('title', 'Liên hệ')
@section('meta_description', 'Liên hệ Bloomie để được tư vấn size, hỗ trợ đơn hàng hoặc hợp tác. Phản hồi trong vòng 24 giờ làm việc.')

@php($customer = auth()->user())

@section('content')
    <section class="page-section container-bloom contact">
        <x-breadcrumb :items="['Liên hệ' => null]" />

        <div class="contact__layout">
            <div class="contact__intro">
                <p class="eyebrow">Luôn lắng nghe</p>
                <h1 class="page-title">Liên hệ <em>Bloomie</em></h1>
                <p class="lead-text">Bạn cần tư vấn size, hỏi về đơn hàng hay muốn hợp tác? Để lại lời nhắn, Bloomie phản hồi trong vòng 24 giờ làm việc.</p>

                <ul class="contact__info">
                    <li><i class="bi bi-geo-alt" aria-hidden="true"></i><span>{{ config('shop.address') }}</span></li>
                    <li><i class="bi bi-telephone" aria-hidden="true"></i><a href="tel:{{ config('shop.hotline') }}">{{ config('shop.hotline') }}</a></li>
                    <li><i class="bi bi-envelope" aria-hidden="true"></i><a href="mailto:{{ config('shop.email') }}">{{ config('shop.email') }}</a></li>
                    <li><i class="bi bi-clock" aria-hidden="true"></i><span>8:30 đến 21:00, tất cả các ngày trong tuần</span></li>
                </ul>
            </div>

            <div class="bloom-card contact__form-card">
                <h2 class="card-title">Gửi lời nhắn</h2>
                <p class="card-subtitle">Các ô có dấu * là bắt buộc.</p>

                <form method="POST" action="{{ route('contact.store') }}" class="form-grid" novalidate>
                    @csrf

                    {{-- Khách chưa đăng nhập thì $customer là null, toán tử ?? trả về null nên các ô để trống --}}
                    <x-input name="name" label="Họ tên" :value="$customer->name ?? null" required autocomplete="name" />
                    <x-input name="email" type="email" label="Email" :value="$customer->email ?? null" required autocomplete="email" />
                    <div class="form-grid__full">
                        <x-input name="phone" type="tel" label="Số điện thoại" :value="$customer->phone ?? null" autocomplete="tel" placeholder="0912345678" />
                    </div>
                    <div class="form-grid__full">
                        <x-input name="message" type="textarea" label="Nội dung" rows="5" required placeholder="Mình muốn hỏi về..." help="Tối thiểu 10 ký tự." />
                    </div>

                    <div class="form-grid__actions">
                        <button type="submit" class="btn-bloom">Gửi lời nhắn</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
