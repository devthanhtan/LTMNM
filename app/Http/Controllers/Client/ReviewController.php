<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\Client\ReviewRequest;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;

/**
 * Viết và sửa đánh giá sản phẩm. · [TV3]
 */
class ReviewController extends Controller
{
    public function store(ReviewRequest $request, Product $product): RedirectResponse
    {
        abort_unless($product->is_active, 404);

        // ReviewPolicy::create: đã nhận hàng (có đơn hoàn thành chứa sản phẩm) và chưa đánh giá sản phẩm này
        abort_unless($request->user()->can('create', [Review::class, $product]), 403);

        Review::create([
            'user_id' => $request->user()->id,
            'product_id' => $product->id,
            'rating' => $request->input('rating'),
            'comment' => $request->input('comment'),
        ]);

        return redirect()->to(route('products.show', $product).'#reviews')
            ->with('success', 'Cảm ơn bạn đã đánh giá! Chia sẻ của bạn giúp các cô gái khác chọn đồ dễ hơn.');
    }

    public function update(ReviewRequest $request, Review $review): RedirectResponse
    {
        abort_unless($review->product !== null && $review->product->is_active, 404);

        // ReviewPolicy::update: chỉ sửa được đánh giá của chính mình
        abort_unless($request->user()->can('update', $review), 403);

        $review->update([
            'rating' => $request->input('rating'),
            'comment' => $request->input('comment'),
        ]);

        return redirect()->to(route('products.show', $review->product).'#reviews')
            ->with('success', 'Đã cập nhật đánh giá của bạn.');
    }
}
