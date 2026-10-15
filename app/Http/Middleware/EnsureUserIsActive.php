<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Đăng xuất ngay tài khoản đã bị admin khóa. · [TV1]
 *
 * Middleware được gắn vào cả nhóm "web" (bootstrap/app.php) nên chạy ở MỌI request.
 * Mỗi request Laravel đọc lại user từ CSDL, vì vậy admin vừa khóa thì ở request kế tiếp
 * khách bị đăng xuất, kể cả khi khách đăng nhập bằng "Ghi nhớ đăng nhập".
 */
class EnsureUserIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user === null || $user->is_active) {
            return $next($request);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $message = __('auth.inactive');

        // Request gửi bằng fetch (cart.js) cần JSON để hiện câu thông báo, không thể đi theo lệnh chuyển trang
        if ($request->expectsJson()) {
            return response()->json(['message' => $message], Response::HTTP_UNAUTHORIZED);
        }

        return redirect()->route('login')->with('error', $message);
    }
}
