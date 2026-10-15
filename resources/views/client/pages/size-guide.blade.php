{{--
    Trang Hướng dẫn chọn size: bảng số đo và cách tự đo tại nhà · [TV2]
    Bảng size dùng chung partial partials.size-table với tab "Bảng size" ở trang chi tiết sản phẩm.
--}}
@extends('layouts.app')

@section('title', 'Hướng dẫn chọn size')
@section('meta_description', 'Bảng size Bloomie theo số đo vòng ngực, eo, mông, chiều cao, cân nặng. Cách tự đo ba vòng tại nhà.')

@section('content')
    <section class="page-section container-bloom">
        <x-breadcrumb :items="['Hướng dẫn chọn size' => null]" />

        <header class="page-header">
            <p class="eyebrow">Vừa vặn mới thật đẹp</p>
            <h1 class="page-title">Hướng dẫn <em>chọn size</em></h1>
            <p class="lead-text">Đo ba vòng theo hướng dẫn bên dưới rồi đối chiếu với bảng size. Nếu số đo nằm giữa hai size, bạn chọn size lớn hơn cho đồ ôm và size nhỏ hơn cho đồ dáng suông.</p>
        </header>

        <div class="size-guide">
            <div class="size-guide__table">
                @include('partials.size-table')
            </div>
        </div>

        <section class="section measure-guide" aria-labelledby="measureTitle">
            <div class="section-head">
                <h2 id="measureTitle" class="section-head__title">Cách đo <em>tại nhà</em></h2>
            </div>
            <ol class="measure-steps">
                <li>
                    <span class="measure-steps__number">01</span>
                    <h3>Vòng ngực</h3>
                    <p>Đặt thước dây vòng qua phần đầy nhất của ngực, giữ thước song song với mặt đất và không kéo quá căng.</p>
                </li>
                <li>
                    <span class="measure-steps__number">02</span>
                    <h3>Vòng eo</h3>
                    <p>Đo quanh phần nhỏ nhất của eo, thường cao hơn rốn khoảng 2 đến 3 cm. Thở ra tự nhiên trước khi đọc số.</p>
                </li>
                <li>
                    <span class="measure-steps__number">03</span>
                    <h3>Vòng mông</h3>
                    <p>Đứng thẳng, hai chân khép, đo vòng qua phần đầy nhất của mông.</p>
                </li>
            </ol>
        </section>
    </section>
@endsection
