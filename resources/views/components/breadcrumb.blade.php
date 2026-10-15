{{--
    <x-breadcrumb :items="['Sản phẩm' => route('products.index'), 'Đầm dự tiệc' => null]" /> · [TV2]
    "Trang chủ" tự thêm ở đầu; mục cuối là trang hiện tại (không có link).
--}}
@props(['items' => []])

@php
    $crumbs = array_merge(['Trang chủ' => route('home')], $items);
@endphp

<nav {{ $attributes->class(['breadcrumb-bloom']) }} aria-label="Đường dẫn">
    <ol>
        @foreach ($crumbs as $label => $url)
            <li>
                @if ($url && ! $loop->last)
                    <a href="{{ $url }}">{{ $label }}</a>
                @else
                    <span aria-current="page">{{ $label }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
