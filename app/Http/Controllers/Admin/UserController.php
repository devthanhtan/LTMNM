<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Quản lý khách hàng: danh sách, tìm kiếm, lịch sử mua, khóa/mở tài khoản. · [TV4]
 * Tài khoản bị khóa bị đăng xuất ở request kế tiếp nhờ middleware EnsureUserIsActive.
 */
class UserController extends Controller
{
    public function index(Request $request): View
    {
        // Đọc bộ lọc trên URL; $filters chỉ giữ bộ lọc hợp lệ để view chọn sẵn
        $filters = [];
        $query = User::where('role', 'customer');

        $keyword = $request->query('q');

        if (is_string($keyword)) {
            $filters['q'] = $keyword;
            // Tìm cùng lúc trên 3 cột bằng OR, dấu ? được thay bằng giá trị như câu lệnh chuẩn bị (prepared statement) của Lab 4
            $pattern = '%'.$keyword.'%';
            $query->whereRaw('(name LIKE ? OR email LIKE ? OR phone LIKE ?)', [$pattern, $pattern, $pattern]);
        }

        $status = $request->query('status');

        if ($status === 'active') {
            $filters['status'] = $status;
            $query->where('is_active', true);
        } elseif ($status === 'locked') {
            $filters['status'] = $status;
            $query->where('is_active', false);
        }

        $users = $query->latest()->orderByDesc('id')->paginate(15)->withQueryString();
        $userIds = $users->pluck('id');

        // Số đơn của từng khách trên trang: SELECT user_id, COUNT(*) AS total FROM orders WHERE user_id IN (...) GROUP BY user_id
        $orderCounts = DB::table('orders')
            ->whereIn('user_id', $userIds)
            ->select('user_id', DB::raw('COUNT(*) AS total'))
            ->groupBy('user_id')
            ->pluck('total', 'user_id');

        // Tổng chi tiêu = tổng tiền các đơn HOÀN THÀNH: SELECT user_id, SUM(total) ... WHERE status = 'completed' GROUP BY user_id
        $totalSpent = DB::table('orders')
            ->whereIn('user_id', $userIds)
            ->where('status', 'completed')
            ->select('user_id', DB::raw('SUM(total) AS total'))
            ->groupBy('user_id')
            ->pluck('total', 'user_id');

        return view('admin.users.index', [
            'users' => $users,
            'orderCounts' => $orderCounts,
            'totalSpent' => $totalSpent,
            'filters' => $filters,
        ]);
    }

    public function show(User $user): View
    {
        // Trang này chỉ xem hồ sơ khách hàng, không mở tài khoản quản trị viên
        abort_if($user->isAdmin(), 404);

        // with('items'): nạp sẵn dòng hàng để đếm số sản phẩm của từng đơn
        $orders = Order::where('user_id', $user->id)
            ->with('items')
            ->latest()
            ->orderByDesc('id')
            ->paginate(10);

        // Số đơn theo từng trạng thái của khách này: SELECT status, COUNT(*) ... GROUP BY status
        $countsByStatus = DB::table('orders')
            ->where('user_id', $user->id)
            ->select('status', DB::raw('COUNT(*) AS total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.users.show', [
            'user' => $user,
            'orders' => $orders,
            'countsByStatus' => $countsByStatus,
            'totalSpent' => (int) Order::where('user_id', $user->id)->where('status', 'completed')->sum('total'),
        ]);
    }

    public function toggle(User $user): RedirectResponse
    {
        // Tài khoản quản trị không khóa ở đây, tránh admin lỡ tay tự khóa chính mình và mất quyền vào trang quản trị
        if ($user->isAdmin()) {
            return back()->with('error', 'Không khóa tài khoản quản trị viên tại trang này.');
        }

        $user->is_active = ! $user->is_active;
        $user->save();

        if ($user->is_active) {
            return back()->with('success', "Đã mở khóa tài khoản {$user->name}.");
        }

        return back()->with('success', "Đã khóa tài khoản {$user->name}. Khách sẽ bị đăng xuất ở lần tải trang kế tiếp.");
    }
}
