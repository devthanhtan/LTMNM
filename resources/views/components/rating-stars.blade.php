{{--
    <x-rating-stars :value="4.5" /> 5 ngôi sao (đầy, nửa, rỗng) theo điểm trung bình · [TV2]
    size: sm | md | lg. Trình đọc màn hình đọc "4,5 trên 5 sao" thay cho 5 biểu tượng.
--}}
@props([
    'value' => 0,
    'size' => 'md',
])

@php
    $score = max(0, min(5, (float) $value));
    $fraction = $score - floor($score);
    // Làm tròn tới nửa sao gần nhất: 4,2 → 4 sao; 4,3 → 4 sao rưỡi; 4,8 → 5 sao
    $fullStars = (int) floor($score) + ($fraction >= 0.75 ? 1 : 0);
    $halfStars = ($fraction >= 0.25 && $fraction < 0.75) ? 1 : 0;
    $emptyStars = 5 - $fullStars - $halfStars;
@endphp

<span {{ $attributes->class(['rating-stars', "rating-stars--{$size}"]) }} role="img" aria-label="{{ number_format($score, 1, ',', '.') }} trên 5 sao">
    @for ($star = 0; $star < $fullStars; $star++)
        <i class="bi bi-star-fill" aria-hidden="true"></i>
    @endfor
    @if ($halfStars)
        <i class="bi bi-star-half" aria-hidden="true"></i>
    @endif
    @for ($star = 0; $star < $emptyStars; $star++)
        <i class="bi bi-star" aria-hidden="true"></i>
    @endfor
</span>
