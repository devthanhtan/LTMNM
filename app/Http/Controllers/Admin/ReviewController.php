<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Kiểm duyệt đánh giá: lọc, ẩn/hiện, xóa. · [TV4]
 */
class ReviewController extends Controller
{
    public function index(Request $request): View
    {
        // Đọc bộ lọc trên URL; $filters chỉ giữ bộ lọc hợp lệ để view chọn sẵn
        $filters = [];

        // JOIN bảng products và users để tìm được theo tên sản phẩm, tên khách (như Lab 5).
        // select('reviews.*'): chỉ lấy cột của bảng reviews, tên, ảnh... nạp riêng bằng with()
        $query = Review::join('products', 'products.id', '=', 'reviews.product_id')
            ->join('users', 'users.id', '=', 'reviews.user_id')
            ->select('reviews.*')
            ->with(['user', 'product']);

        $keyword = $request->query('q');

        if (is_string($keyword)) {
            $filters['q'] = $keyword;
            $pattern = '%'.$keyword.'%';
            $query->whereRaw('(products.name LIKE ? OR users.name LIKE ? OR reviews.comment LIKE ?)', [$pattern, $pattern, $pattern]);
        }

        $visibility = $request->query('visibility');

        if ($visibility === 'visible') {
            $filters['visibility'] = $visibility;
            $query->where('reviews.is_visible', true);
        } elseif ($visibility === 'hidden') {
            $filters['visibility'] = $visibility;
            $query->where('reviews.is_visible', false);
        }

        $rating = $request->query('rating');

        if (in_array($rating, ['1', '2', '3', '4', '5'], true)) {
            $filters['rating'] = $rating;
            $query->where('reviews.rating', $rating);
        }

        return view('admin.reviews.index', [
            'reviews' => $query->orderByDesc('reviews.created_at')->orderByDesc('reviews.id')->paginate(15)->withQueryString(),
            'filters' => $filters,
        ]);
    }

    /**
     * is_visible không có trong $fillable của Review nên gán trực tiếp: chỉ thao tác này của admin được đổi.
     */
    public function toggle(Review $review): RedirectResponse
    {
        $review->is_visible = ! $review->is_visible;
        $review->save();

        if ($review->is_visible) {
            return back()->with('success', 'Đã hiện lại đánh giá.');
        }

        return back()->with('success', 'Đã ẩn đánh giá khỏi trang sản phẩm.');
    }

    public function destroy(Review $review): RedirectResponse
    {
        $review->delete();

        return back()->with('success', 'Đã xóa đánh giá.');
    }
}
