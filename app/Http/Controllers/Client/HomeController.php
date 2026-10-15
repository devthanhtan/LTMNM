<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Trang chủ. · [TV2]
 * Nội dung tĩnh (ảnh hero, lookbook, Instagram) khai báo trong config/home.php,
 * nội dung động (sản phẩm, danh mục) truy vấn ngay trong controller này.
 */
class HomeController extends Controller
{
    public function index(): View
    {
        // Danh mục nổi bật: 5 danh mục gốc đầu tiên trong menu
        $featuredCategories = Category::menu()->take(5);

        // Số sản phẩm đang bán của từng danh mục: SELECT category_id, COUNT(*) ... GROUP BY category_id (như Lab 5)
        $countsByCategory = DB::table('products')
            ->where('is_active', true)
            ->select('category_id', DB::raw('COUNT(*) AS total'))
            ->groupBy('category_id')
            ->pluck('total', 'category_id');

        // Danh mục gốc = sản phẩm gắn thẳng vào nó + sản phẩm của các danh mục con
        $categoryProductCounts = [];

        foreach ($featuredCategories as $category) {
            $total = $countsByCategory[$category->id] ?? 0;

            foreach ($category->children as $child) {
                $total += $countsByCategory[$child->id] ?? 0;
            }

            $categoryProductCounts[$category->id] = $total;
        }

        // 8 sản phẩm mới nhất, vừa đủ 2 hàng trên lưới 4 cột.
        // with('variants'): nạp sẵn biến thể cho thẻ sản phẩm (chấm màu, hết hàng), tránh mỗi thẻ tự truy vấn thêm
        $newArrivals = Product::where('is_active', true)
            ->with('variants')
            ->latest()
            ->take(8)
            ->get();

        // Flash sale: sản phẩm đang giảm giá, giảm sâu nhất (theo phần trăm) xếp trước.
        // Nhân 1.0 để CSDL chia số thực, nếu không phép chia số nguyên sẽ làm tròn mọi tỉ lệ về 0
        $flashSaleProducts = Product::where('is_active', true)
            ->whereNotNull('sale_price')
            ->whereColumn('sale_price', '<', 'price')
            ->with('variants')
            ->orderByRaw('(price - sale_price) * 1.0 / price DESC')
            ->take(4)
            ->get();

        // Bán chạy nhất: tổng số lượng đã bán trong các đơn hoàn thành, JOIN 4 bảng + GROUP BY như Lab 5.
        // Câu SQL này chỉ lấy id sản phẩm theo thứ tự bán chạy, Product::findInOrder() lấy model theo đúng thứ tự đó
        $bestSellerIds = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('product_variants', 'product_variants.id', '=', 'order_items.product_variant_id')
            ->join('products', 'products.id', '=', 'product_variants.product_id')
            ->where('orders.status', 'completed')
            ->where('products.is_active', true)
            ->select('product_variants.product_id', DB::raw('SUM(order_items.quantity) AS sold'))
            ->groupBy('product_variants.product_id')
            ->orderByDesc('sold')
            // Bán bằng nhau thì sản phẩm mới hơn (id lớn hơn) đứng trước, giống thứ tự ở trang danh sách
            ->orderByDesc('product_variants.product_id')
            ->limit(8)
            ->pluck('product_id')
            ->all();

        return view('client.home', [
            'heroSlides' => config('home.hero_slides'),
            'featuredCategories' => $featuredCategories,
            'categoryProductCounts' => $categoryProductCounts,
            'newArrivals' => $newArrivals,
            'looks' => $this->lookbook(config('home.lookbook')),
            'flashSaleProducts' => $flashSaleProducts,
            // Flash sale theo ngày: đếm ngược tới 23:59:59 hôm nay
            'flashSaleSecondsLeft' => (int) now()->diffInSeconds(now()->endOfDay()),
            'bestSellers' => Product::findInOrder($bestSellerIds),
            'instagramPosts' => config('home.instagram'),
        ]);
    }

    /**
     * Lookbook "Shop the look": đổi danh sách slug sản phẩm trong config/home.php thành model thật,
     * bỏ qua sản phẩm đã bị ẩn hoặc xóa. Chỉ chạy 1 câu truy vấn cho mọi bộ phối đồ.
     */
    private function lookbook(array $looks): array
    {
        $slugs = [];

        foreach ($looks as $look) {
            $slugs = array_merge($slugs, $look['products']);
        }

        // keyBy('slug'): mảng kết quả có khóa là slug, tra $products[$slug] không cần vòng lặp
        $products = Product::where('is_active', true)->whereIn('slug', $slugs)->get()->keyBy('slug');

        foreach ($looks as $index => $look) {
            $lookProducts = [];

            foreach ($look['products'] as $slug) {
                if (isset($products[$slug])) {
                    $lookProducts[] = $products[$slug];
                }
            }

            $looks[$index]['products'] = $lookProducts;
        }

        return $looks;
    }
}
