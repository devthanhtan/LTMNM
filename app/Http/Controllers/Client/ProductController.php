<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Danh sách, danh mục và chi tiết sản phẩm. · [TV2]
 * Bộ lọc là form GET bình thường: mỗi lần lọc là tải lại trang với tham số trên URL, VD ?price=300-500&sizes[]=M.
 */
class ProductController extends Controller
{
    public const SORTS = [
        'newest' => 'Mới nhất',
        'best_selling' => 'Bán chạy',
        'price_asc' => 'Giá tăng dần',
        'price_desc' => 'Giá giảm dần',
    ];

    /**
     * Khoảng giá trong bộ lọc. Khóa (VD "300-500") chính là giá trị trên URL ?price=300-500.
     * Lọc theo cột price (giá gốc) bằng whereBetween(min, max).
     */
    public const PRICE_RANGES = [
        'under-300' => ['label' => 'Dưới 300.000₫', 'min' => 0, 'max' => 299999],
        '300-500' => ['label' => '300.000₫ đến 500.000₫', 'min' => 300000, 'max' => 500000],
        '500-800' => ['label' => '500.000₫ đến 800.000₫', 'min' => 500000, 'max' => 800000],
        'over-800' => ['label' => 'Trên 800.000₫', 'min' => 800000, 'max' => 1000000000],
    ];

    /**
     * /san-pham: tất cả sản phẩm, có thể kèm ?q= tìm kiếm.
     * Chọn danh mục trong cột lọc thì form gửi ?category=slug: chuyển sang /danh-muc/slug để mỗi danh mục
     * chỉ có một địa chỉ, các bộ lọc khác (giá, size, sắp xếp...) vẫn giữ nguyên.
     */
    public function index(Request $request): View|RedirectResponse
    {
        $slug = $request->query('category');

        if (is_string($slug)) {
            $category = Category::where('slug', $slug)->first();

            if ($category !== null) {
                $params = $request->query();
                unset($params['page']);
                $params['category'] = $category->slug;

                return redirect()->route('categories.show', $params);
            }
        }

        return $this->listing($request, null);
    }

    /**
     * /danh-muc/{slug}: route model binding theo slug, danh mục không tồn tại thì Laravel trả 404.
     */
    public function category(Request $request, Category $category): View
    {
        return $this->listing($request, $category);
    }

    public function show(Request $request, Product $product): View
    {
        abort_unless($product->is_active, 404);

        // Biến thể đã được sắp theo size ngay trong quan hệ Product::variants()
        $product->load(['category.parent', 'images', 'variants']);

        // 6 đánh giá mới nhất đang hiển thị, kèm tên người viết
        $reviews = $product->visibleReviews()->with('user')->latest()->take(6)->get();

        // Phân bố số sao: SELECT rating, COUNT(*) AS total FROM reviews WHERE ... GROUP BY rating
        $ratingCounts = DB::table('reviews')
            ->where('product_id', $product->id)
            ->where('is_visible', true)
            ->select('rating', DB::raw('COUNT(*) AS total'))
            ->groupBy('rating')
            ->pluck('total', 'rating');

        $distribution = [];

        foreach ([5, 4, 3, 2, 1] as $stars) {
            $distribution[$stars] = (int) ($ratingCounts[$stars] ?? 0);
        }

        // Điểm trung bình: SELECT AVG(rating) FROM reviews WHERE ...
        $average = DB::table('reviews')
            ->where('product_id', $product->id)
            ->where('is_visible', true)
            ->avg('rating');

        $reviewSummary = [
            'average' => round((float) $average, 1),
            'total' => array_sum($distribution),
            'distribution' => $distribution,
        ];

        // Sản phẩm cùng danh mục, mới nhất trước
        $related = Product::where('is_active', true)
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->with('variants')
            ->latest()
            ->take(4)
            ->get();

        // Đã xem gần đây: session('recently_viewed') là mảng id, sản phẩm xem sau cùng đứng đầu.
        // Lấy 4 sản phẩm đã xem (trừ sản phẩm đang xem) TRƯỚC khi ghi sản phẩm hiện tại vào danh sách
        $viewedIds = session('recently_viewed', []);
        $recentIds = [];

        foreach ($viewedIds as $id) {
            if ($id !== $product->id && count($recentIds) < 4) {
                $recentIds[] = $id;
            }
        }

        // Ghi sản phẩm đang xem lên đầu danh sách, bỏ lần xem cũ của chính nó, giữ tối đa 8 id
        $newViewedIds = [$product->id];

        foreach ($viewedIds as $id) {
            if ($id !== $product->id && count($newViewedIds) < 8) {
                $newViewedIds[] = $id;
            }
        }

        session(['recently_viewed' => $newViewedIds]);

        // Phần dành cho khách đã đăng nhập: nút yêu thích và khung viết đánh giá
        $isWishlisted = false;
        $userReview = null;
        $canReview = false;
        $user = $request->user();

        if ($user !== null) {
            $isWishlisted = DB::table('wishlists')
                ->where('user_id', $user->id)
                ->where('product_id', $product->id)
                ->exists();

            // Đánh giá khách đã viết (có thì hiện form sửa) và quyền viết mới theo ReviewPolicy::create
            $userReview = Review::where('user_id', $user->id)->where('product_id', $product->id)->first();
            $canReview = $user->can('create', [Review::class, $product]);
        }

        return view('client.products.show', [
            'product' => $product,
            'reviews' => $reviews,
            'reviewSummary' => $reviewSummary,
            'related' => $related,
            'recentlyViewed' => Product::findInOrder($recentIds),
            'isWishlisted' => $isWishlisted,
            'userReview' => $userReview,
            'canReview' => $canReview,
        ]);
    }

    /**
     * Trang danh sách dùng chung cho /san-pham và /danh-muc/{slug}: đọc bộ lọc trên URL, lọc, sắp xếp, phân trang.
     */
    private function listing(Request $request, ?Category $category): View
    {
        // Đọc bộ lọc trên URL. Giá trị lạ do sửa tay (VD ?sort=abc) bị bỏ qua thay vì báo lỗi
        $keyword = $request->query('q');

        if (! is_string($keyword)) {
            $keyword = null;
        }

        $price = $request->query('price');

        if (! is_string($price) || ! isset(self::PRICE_RANGES[$price])) {
            $price = null;
        }

        $sort = $request->query('sort');

        if (! is_string($sort) || ! isset(self::SORTS[$sort])) {
            $sort = 'newest';
        }

        $sizes = [];

        foreach ((array) $request->query('sizes', []) as $size) {
            if (in_array($size, ProductVariant::SIZES, true)) {
                $sizes[] = $size;
            }
        }

        $colors = [];

        foreach ((array) $request->query('colors', []) as $color) {
            if (is_string($color)) {
                $colors[] = $color;
            }
        }

        $onSale = $request->query('sale') === '1';

        // Bắt đầu từ các sản phẩm đang bán, rồi thêm từng điều kiện lọc bằng if
        $query = Product::where('is_active', true)->with('variants');

        if ($category !== null) {
            // Danh mục gốc gồm cả sản phẩm của danh mục con: chọn "Áo" thì thấy cả "Áo sơ mi", "Áo thun"
            $query->whereIn('category_id', $category->selfAndChildrenIds());
        }

        if ($keyword !== null) {
            // Tìm theo tên bằng LIKE '%từ khóa%' như bài tìm kiếm của Lab 4
            $query->where('name', 'like', '%'.$keyword.'%');
        }

        if ($onSale) {
            $query->whereNotNull('sale_price')->whereColumn('sale_price', '<', 'price');
        }

        if ($price !== null) {
            $query->whereBetween('price', [self::PRICE_RANGES[$price]['min'], self::PRICE_RANGES[$price]['max']]);
        }

        if ($sizes !== [] || $colors !== []) {
            // Bước 1: lấy id các sản phẩm có ít nhất 1 biến thể còn hàng đúng size và màu đã chọn.
            // Bước 2: chỉ giữ các sản phẩm có id nằm trong danh sách đó (whereIn)
            $variantQuery = ProductVariant::where('stock', '>', 0);

            if ($sizes !== []) {
                $variantQuery->whereIn('size', $sizes);
            }

            if ($colors !== []) {
                $variantQuery->whereIn('color', $colors);
            }

            $query->whereIn('id', $variantQuery->pluck('product_id'));
        }

        if ($sort === 'price_asc') {
            $query->orderBy('price');
        } elseif ($sort === 'price_desc') {
            $query->orderByDesc('price');
        } elseif ($sort === 'best_selling') {
            // Bán chạy: với mỗi sản phẩm, câu SELECT con cộng số lượng đã bán trong các đơn hoàn thành,
            // rồi sắp giảm dần. Sản phẩm chưa bán được thì câu con ra NULL, COALESCE đổi thành 0 nên vẫn có trong danh sách
            $query->orderByRaw(
                '(SELECT COALESCE(SUM(order_items.quantity), 0)
                    FROM order_items
                    JOIN product_variants ON product_variants.id = order_items.product_variant_id
                    JOIN orders ON orders.id = order_items.order_id
                    WHERE product_variants.product_id = products.id AND orders.status = ?) DESC',
                ['completed']
            );
        } else {
            $query->orderByDesc('created_at');
        }

        // Sắp xếp phụ theo id để 2 sản phẩm cùng giá không đổi chỗ giữa các trang.
        // withQueryString(): link phân trang giữ nguyên bộ lọc đang chọn
        $products = $query->orderByDesc('id')->paginate(config('shop.per_page'))->withQueryString();

        if ($keyword !== null) {
            $title = 'Kết quả cho “'.$keyword.'”';
        } elseif ($category !== null) {
            $title = $category->name;
        } else {
            $title = 'Tất cả sản phẩm';
        }

        $pageUrl = route('products.index');

        if ($category !== null) {
            // parent.children: danh mục cùng cấp, hiện thành dãy chip để chuyển nhanh (VD Đầm dự tiệc, Đầm công sở)
            $category->load(['parent.children', 'children']);
            $pageUrl = route('categories.show', $category->slug);
        }

        // Màu cho cột lọc: mỗi màu 1 dòng dù xuất hiện ở nhiều sản phẩm (JOIN + GROUP BY như Lab 5)
        $colorOptions = DB::table('product_variants')
            ->join('products', 'products.id', '=', 'product_variants.product_id')
            ->where('products.is_active', true)
            ->select('product_variants.color', DB::raw('MIN(product_variants.color_hex) AS color_hex'))
            ->groupBy('product_variants.color')
            ->orderBy('product_variants.color')
            ->get();

        return view('client.products.index', [
            'products' => $products,
            'category' => $category,
            'title' => $title,
            'pageUrl' => $pageUrl,
            'filters' => [
                'q' => $keyword,
                'price' => $price,
                'sizes' => $sizes,
                'colors' => $colors,
                'sale' => $onSale,
                'sort' => $sort,
            ],
            'categories' => Category::menu(),
            'colors' => $colorOptions,
            'sizes' => ProductVariant::SIZES,
            'priceRanges' => self::PRICE_RANGES,
            'sorts' => self::SORTS,
        ]);
    }
}
