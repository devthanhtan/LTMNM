{{--
    Khung viết / sửa đánh giá cuối trang chi tiết sản phẩm · [TV3]
    Biến do ProductController::show gửi sang:
      - $userReview: đánh giá khách đã viết cho sản phẩm này (null nếu chưa viết). Có thì hiện form sửa (PUT /danh-gia/{id}).
      - $canReview: kết quả ReviewPolicy::create, true khi khách có đơn hoàn thành chứa sản phẩm và chưa đánh giá.
    Khách vãng lai thấy link đăng nhập; khách chưa được viết thấy câu giải thích.
--}}
<div class="review-form-box" id="review-form">
    @guest
        <p class="review-form-box__note">
            <i class="bi bi-chat-heart" aria-hidden="true"></i>
            Bạn đã mua sản phẩm này?
            <a href="{{ route('login') }}" class="link-underline">Đăng nhập để viết đánh giá</a>
        </p>
    @else
        @if ($userReview || $canReview)
            <h3 class="review-form-box__title">{{ $userReview ? 'Đánh giá của bạn' : 'Viết đánh giá' }}</h3>

            @if ($userReview && ! $userReview->is_visible)
                <x-alert type="info" class="review-form-box__alert">Đánh giá của bạn đang được Bloomie tạm ẩn để kiểm tra.</x-alert>
            @endif

            {{-- onsubmit: khóa nút gửi ngay khi bấm, lỡ bấm 2 lần cũng chỉ gửi form 1 lần --}}
            <form method="POST" action="{{ $userReview ? route('reviews.update', $userReview) : route('reviews.store', $product) }}" class="review-form" onsubmit="document.getElementById('reviewSubmitButton').disabled = true" novalidate>
                @csrf
                @if ($userReview)
                    @method('PUT')
                @endif

                {{-- Số sao đang chọn: số khách vừa gửi (form lỗi), nếu không có thì lấy số sao của đánh giá cũ --}}
                @php($currentRating = (int) old('rating', $userReview->rating ?? 0))

                {{-- 5 ô radio đặt theo thứ tự 5 → 1, CSS đảo lại (row-reverse) để rê chuột vào sao nào thì
                     các sao bên trái nó cùng sáng (dùng bộ chọn "~" của CSS, không cần JS) --}}
                <fieldset class="star-input">
                    <legend class="form-label">Chấm điểm <span class="field__required" aria-hidden="true">*</span></legend>
                    <div class="star-input__stars">
                        @for ($star = 5; $star >= 1; $star--)
                            <input type="radio" id="rating-{{ $star }}" name="rating" value="{{ $star }}" @checked($currentRating === $star)>
                            <label for="rating-{{ $star }}" title="{{ $star }} sao">
                                <i class="bi bi-star-fill" aria-hidden="true"></i>
                                <span class="visually-hidden">{{ $star }} sao</span>
                            </label>
                        @endfor
                    </div>
                    @error('rating')
                        <p class="field__error">{{ $message }}</p>
                    @enderror
                </fieldset>

                <x-input name="comment" type="textarea" label="Nhận xét" :value="$userReview->comment ?? null" rows="4" maxlength="1000" placeholder="Chất liệu, form dáng, màu sắc có đúng như bạn mong đợi không?" />

                <button type="submit" id="reviewSubmitButton" class="btn-bloom">{{ $userReview ? 'Cập nhật đánh giá' : 'Gửi đánh giá' }}</button>
            </form>
        @else
            <p class="review-form-box__note">
                <i class="bi bi-info-circle" aria-hidden="true"></i>
                Chỉ khách đã nhận hàng thành công mới đánh giá được sản phẩm này.
            </p>
        @endif
    @endguest
</div>
