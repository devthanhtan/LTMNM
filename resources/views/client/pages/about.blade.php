{{--
    Trang Giới thiệu · [TV2]
--}}
@extends('layouts.app')

@section('title', 'Về Bloomie')
@section('meta_description', 'Câu chuyện Bloomie: thương hiệu thời trang nữ dịu dàng, thanh lịch cho cô gái 18–30 tuổi. Chất liệu chọn lọc, phom dáng tôn dáng người Việt.')

@section('content')
    <section class="page-section container-bloom about-hero">
        <x-breadcrumb :items="['Về Bloomie' => null]" />
        <p class="eyebrow">Câu chuyện thương hiệu</p>
        <h1 class="display-hero">Dịu dàng là<br><em>một kiểu cá tính</em></h1>
    </section>

    <section class="section container-bloom about-story">
        <figure class="about-story__media">
            <img src="{{ brand_image('images/about/about-1.jpg', 'bloomie-about-1', 900, 1125) }}" alt="Xưởng may và những cuộn vải lụa của Bloomie" width="900" height="1125" loading="lazy">
        </figure>
        <div class="about-story__text">
            <p class="eyebrow">Bắt đầu từ năm 2026</p>
            <h2>Thời trang cho <em>cô gái hiện đại</em></h2>
            <p>Bloomie ra đời từ một ý nghĩ giản dị: phụ nữ không cần chọn giữa nữ tính và mạnh mẽ. Một chiếc sơ mi lụa mềm, một chân váy xếp ly hay một chiếc blazer tweed có thể vừa dịu dàng vừa đầy bản lĩnh.</p>
            <p>Mỗi thiết kế được may thử trên nhiều vóc dáng người Việt trước khi lên kệ. Chúng mình chọn gam màu pastel, chất liệu thoáng mát và những đường cắt tối giản để bạn phối đồ dễ dàng từ công sở tới những buổi hẹn cuối tuần.</p>
            <a href="{{ route('products.index', ['sort' => 'newest']) }}" class="btn-bloom">Xem bộ sưu tập mới</a>
        </div>
    </section>

    <section class="section section--tint">
        <div class="container-bloom">
            <div class="section-head">
                <h2 class="section-head__title">Điều Bloomie <em>luôn giữ</em></h2>
            </div>
            <div class="pillars">
                <article class="pillar">
                    <i class="bi bi-flower1" aria-hidden="true"></i>
                    <h3>Chất liệu chọn lọc</h3>
                    <p>Lụa satin, linen, len mỏng và cotton được chọn vì độ mềm, độ thoáng và độ bền sau nhiều lần giặt.</p>
                </article>
                <article class="pillar">
                    <i class="bi bi-rulers" aria-hidden="true"></i>
                    <h3>Phom dáng tôn dáng</h3>
                    <p>Bảng size xây dựng theo số đo phụ nữ Việt, có hướng dẫn chọn size và đổi size miễn phí trong 7 ngày.</p>
                </article>
                <article class="pillar">
                    <i class="bi bi-recycle" aria-hidden="true"></i>
                    <h3>Sản xuất có trách nhiệm</h3>
                    <p>Đặt may số lượng vừa đủ, hạn chế tồn kho và đóng gói bằng giấy tái chế thay cho túi nhựa.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="section container-bloom about-team" aria-labelledby="teamTitle">
        <div class="section-head">
            <div>
                <p class="eyebrow">Đồ án Lập trình mã nguồn mở · Khoa Công nghệ thông tin · HUIT</p>
                <h2 id="teamTitle" class="section-head__title">Nhóm <em>thực hiện</em></h2>
            </div>
        </div>
        <ul class="team-grid">
            @foreach ($team as $member)
                <li class="team-card">
                    <span class="team-card__number">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    <strong class="team-card__name">{{ $member['name'] }}</strong>
                    <span class="team-card__role">{{ $member['role'] }}</span>
                </li>
            @endforeach
        </ul>
    </section>
@endsection
