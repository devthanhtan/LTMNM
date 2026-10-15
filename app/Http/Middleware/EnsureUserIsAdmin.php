<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Chặn người không phải quản trị viên vào khu vực /admin. · [TV1]
 *
 * Luôn đặt SAU middleware "auth" (Route::middleware(['auth', 'admin'])): auth lo việc
 * "đã đăng nhập chưa", middleware này lo việc "có quyền admin không".
 */
class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user === null || ! $user->isAdmin()) {
            // 403 Forbidden: đã biết bạn là ai nhưng bạn không có quyền, khác 401 là chưa đăng nhập
            abort(Response::HTTP_FORBIDDEN, 'Khu vực này chỉ dành cho quản trị viên.');
        }

        return $next($request);
    }
}
