<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Trang Tổng quan của quản trị. · [TV4]
 *
 * Quy tắc chung: DOANH THU chỉ tính từ đơn có status = 'completed' (đơn chờ, đang giao vẫn có thể bị hủy).
 * Các bảng thống kê viết bằng JOIN + GROUP BY như Lab 5; câu SQL tương đương ghi ngay trên mỗi truy vấn.
 */
class DashboardController extends Controller
{
    /**
     * Khách thân thiết: có từ bấy nhiêu đơn hoàn thành trở lên.
     */
    private const LOYAL_MIN_ORDERS = 2;

    public function index(): View
    {
        // ---- 4 thẻ số liệu đầu trang
        // Doanh thu từ ngày 1 tháng này tới hiện tại, so với CẢ tháng trước
        $revenueThisMonth = (int) Order::where('status', 'completed')
            ->whereBetween('created_at', [now()->startOfMonth(), now()])
            ->sum('total');

        // subMonthNoOverflow: ngày 31/3 lùi 1 tháng thành 28/2 (hoặc 29/2), không bị tràn sang tháng 3
        $lastMonth = now()->subMonthNoOverflow();
        $revenueLastMonth = (int) Order::where('status', 'completed')
            ->whereBetween('created_at', [$lastMonth->copy()->startOfMonth(), $lastMonth->copy()->endOfMonth()])
            ->sum('total');

        // Phần trăm tăng giảm; tháng trước chưa có doanh thu thì không chia được nên để null
        $revenueChange = null;

        if ($revenueLastMonth > 0) {
            $revenueChange = round(($revenueThisMonth - $revenueLastMonth) / $revenueLastMonth * 100, 1);
        }

        // Biến thể sắp hết của sản phẩm đang bán: sản phẩm đã ẩn có hết hàng cũng không cần nhập thêm
        $lowStockVariants = DB::table('product_variants')
            ->join('products', 'products.id', '=', 'product_variants.product_id')
            ->where('products.is_active', true)
            ->where('product_variants.stock', '<', ProductVariant::LOW_STOCK_THRESHOLD)
            ->count();

        // ---- Doanh thu 6 tháng gần nhất cho biểu đồ đường: vòng lặp PHP, mỗi tháng 1 câu
        // SELECT SUM(total) FROM orders WHERE status = 'completed' AND created_at BETWEEN đầu tháng AND cuối tháng
        $monthLabels = [];
        $monthRevenues = [];

        for ($monthsAgo = 5; $monthsAgo >= 0; $monthsAgo--) {
            $month = now()->startOfMonth()->subMonthsNoOverflow($monthsAgo);

            $monthLabels[] = 'T'.$month->month.'/'.$month->year;
            $monthRevenues[] = (int) Order::where('status', 'completed')
                ->whereBetween('created_at', [$month, $month->copy()->endOfMonth()])
                ->sum('total');
        }

        // ---- Doanh thu theo danh mục cho biểu đồ tròn
        // Bước 1: SELECT products.category_id, SUM(order_items.price * order_items.quantity) AS revenue
        //         FROM order_items JOIN orders ... JOIN product_variants ... JOIN products ...
        //         WHERE orders.status = 'completed' GROUP BY products.category_id
        $revenueByCategoryId = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('product_variants', 'product_variants.id', '=', 'order_items.product_variant_id')
            ->join('products', 'products.id', '=', 'product_variants.product_id')
            ->where('orders.status', 'completed')
            ->select('products.category_id', DB::raw('SUM(order_items.price * order_items.quantity) AS revenue'))
            ->groupBy('products.category_id')
            ->pluck('revenue', 'category_id');

        // Bước 2: cộng doanh thu của danh mục con vào danh mục gốc (Áo sơ mi, Áo thun cộng vào Áo)
        $categoryLabels = [];
        $categoryRevenues = [];

        foreach (Category::menu() as $root) {
            $total = $revenueByCategoryId[$root->id] ?? 0;

            foreach ($root->children as $child) {
                $total += $revenueByCategoryId[$child->id] ?? 0;
            }

            if ($total > 0) {
                $categoryLabels[] = $root->name;
                $categoryRevenues[] = (int) $total;
            }
        }

        // ---- Top 5 sản phẩm bán chạy theo số lượng trong các đơn hoàn thành
        // SELECT products.id, products.name, products.thumbnail, SUM(order_items.quantity) AS sold_quantity,
        //        SUM(order_items.price * order_items.quantity) AS revenue
        // FROM order_items JOIN orders ... JOIN product_variants ... JOIN products ...
        // WHERE orders.status = 'completed'
        // GROUP BY products.id, products.name, products.thumbnail ORDER BY sold_quantity DESC LIMIT 5
        $topProducts = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('product_variants', 'product_variants.id', '=', 'order_items.product_variant_id')
            ->join('products', 'products.id', '=', 'product_variants.product_id')
            ->where('orders.status', 'completed')
            ->select(
                'products.id',
                'products.name',
                'products.thumbnail',
                DB::raw('SUM(order_items.quantity) AS sold_quantity'),
                DB::raw('SUM(order_items.price * order_items.quantity) AS revenue'),
            )
            ->groupBy('products.id', 'products.name', 'products.thumbnail')
            ->orderByDesc('sold_quantity')
            ->orderBy('products.id')
            ->limit(5)
            ->get();

        // ---- Top 5 khách thân thiết: chi tiêu nhiều nhất trong các khách có từ 2 đơn hoàn thành
        // SELECT users.id, users.name, users.email, COUNT(orders.id) AS orders_count, SUM(orders.total) AS total_spent
        // FROM orders JOIN users ON users.id = orders.user_id
        // WHERE orders.status = 'completed'
        // GROUP BY users.id, users.name, users.email
        // HAVING COUNT(orders.id) >= 2
        // ORDER BY total_spent DESC LIMIT 5
        // VÌ SAO dùng HAVING: điều kiện đặt trên kết quả COUNT() sau khi gom nhóm, WHERE không dùng được hàm gộp
        $topCustomers = DB::table('orders')
            ->join('users', 'users.id', '=', 'orders.user_id')
            ->where('orders.status', 'completed')
            ->select(
                'users.id',
                'users.name',
                'users.email',
                DB::raw('COUNT(orders.id) AS orders_count'),
                DB::raw('SUM(orders.total) AS total_spent'),
            )
            ->groupBy('users.id', 'users.name', 'users.email')
            ->havingRaw('COUNT(orders.id) >= ?', [self::LOYAL_MIN_ORDERS])
            ->orderByDesc('total_spent')
            ->orderBy('users.id')
            ->limit(5)
            ->get();

        return view('admin.dashboard', [
            'revenueThisMonth' => $revenueThisMonth,
            'revenueChange' => $revenueChange,
            'pendingOrders' => Order::pendingCount(),
            'customers' => User::where('role', 'customer')->count(),
            'lowStockVariants' => $lowStockVariants,
            'monthLabels' => $monthLabels,
            'monthRevenues' => $monthRevenues,
            'categoryLabels' => $categoryLabels,
            'categoryRevenues' => $categoryRevenues,
            'topProducts' => $topProducts,
            'topCustomers' => $topCustomers,
            'loyalMinOrders' => self::LOYAL_MIN_ORDERS,
            'latestOrders' => Order::with('user')->latest()->orderByDesc('id')->take(5)->get(),
        ]);
    }
}
