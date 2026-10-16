{{--
    Thanh 3 bước mua hàng: Giỏ hàng → Thanh toán → Hoàn tất · [TV3]
    VD: @include('client.checkout._steps', ['current' => 2])
--}}
<ol class="checkout-steps" aria-label="Các bước mua hàng">
    @foreach (['Giỏ hàng', 'Thanh toán', 'Hoàn tất'] as $index => $label)
        @php($step = $index + 1)
        <li @class(['checkout-steps__item', 'is-done' => $step < $current, 'is-current' => $step === $current]) @if ($step === $current) aria-current="step" @endif>
            <span class="checkout-steps__dot" aria-hidden="true">
                @if ($step < $current)
                    <i class="bi bi-check-lg"></i>
                @else
                    {{ $step }}
                @endif
            </span>
            <span class="checkout-steps__label">{{ $label }}</span>
        </li>
    @endforeach
</ol>
