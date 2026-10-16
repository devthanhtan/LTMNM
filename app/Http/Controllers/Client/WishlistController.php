<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Sản phẩm yêu thích, lưu trong bảng trung gian wishlists (user_id, product_id, created_at). · [TV3]
 * Cần đăng nhập (middleware auth ở route).
 */
class WishlistController extends Controller
{
    public function index(Request $request): View
    {
        // JOIN bảng wishlists để lấy sản phẩm khách đã thích, sản phẩm mới thích xếp trước.
        // with('variants'): nạp sẵn biến thể cho <x-product-card>, tránh mỗi thẻ tự truy vấn thêm
        $products = Product::join('wishlists', 'wishlists.product_id', '=', 'products.id')
            ->where('wishlists.user_id', $request->user()->id)
            ->where('products.is_active', true)
            ->select('products.*')
            ->with('variants')
            ->orderByDesc('wishlists.created_at')
            ->paginate(12);

        return view('client.wishlist.index', ['products' => $products]);
    }

    public function toggle(Request $request, Product $product): RedirectResponse
    {
        abort_unless($product->is_active, 404);

        $userId = $request->user()->id;
        $alreadyLiked = DB::table('wishlists')
            ->where('user_id', $userId)
            ->where('product_id', $product->id)
            ->exists();

        // Đã thích thì bỏ, chưa thích thì thêm
        if ($alreadyLiked) {
            DB::table('wishlists')
                ->where('user_id', $userId)
                ->where('product_id', $product->id)
                ->delete();

            return back()->with('success', "Đã bỏ {$product->name} khỏi danh sách yêu thích.");
        }

        DB::table('wishlists')->insert([
            'user_id' => $userId,
            'product_id' => $product->id,
            'created_at' => now(),
        ]);

        return back()->with('success', "Đã thêm {$product->name} vào danh sách yêu thích.");
    }
}
