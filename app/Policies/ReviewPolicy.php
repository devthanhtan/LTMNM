<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Quyền viết và sửa đánh giá sản phẩm. · [TV3]
 *
 * Dùng trong ReviewController: abort_unless($request->user()->can('create', [Review::class, $product]), 403);
 * ProductController::show cũng gọi can('create', ...) để biết có hiện form viết đánh giá hay không.
 * Quản trị viên ẩn/hiện đánh giá ở khu vực /admin, không đi qua policy này.
 */
class ReviewPolicy
{
    /**
     * Chỉ khách có đơn HOÀN THÀNH chứa sản phẩm này mới được đánh giá, và mỗi người chỉ 1 đánh giá cho 1 sản phẩm.
     * VÌ SAO: đánh giá từ người thật sự đã nhận hàng thì đáng tin, chặn được đánh giá ảo.
     */
    public function create(User $user, Product $product): bool
    {
        $hasReviewed = Review::where('user_id', $user->id)->where('product_id', $product->id)->exists();

        if ($hasReviewed) {
            return false;
        }

        // Đơn hoàn thành của khách có dòng hàng thuộc một biến thể của sản phẩm này: JOIN 3 bảng như Lab 5
        return DB::table('orders')
            ->join('order_items', 'order_items.order_id', '=', 'orders.id')
            ->join('product_variants', 'product_variants.id', '=', 'order_items.product_variant_id')
            ->where('orders.user_id', $user->id)
            ->where('orders.status', 'completed')
            ->where('product_variants.product_id', $product->id)
            ->exists();
    }

    /**
     * Khách chỉ sửa được đánh giá của chính mình.
     */
    public function update(User $user, Review $review): bool
    {
        return $review->user_id === $user->id;
    }
}
