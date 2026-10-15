<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API gợi ý cho ô tìm kiếm trên header: search.js gọi bằng fetch mỗi lần khách gõ rồi tự dựng danh sách. · [TV2]
 * Trả JSON gồm items (tối đa 6 sản phẩm), total (tổng số kết quả), all_url (link sang trang đầy đủ).
 */
class SearchController extends Controller
{
    public function suggest(Request $request): JsonResponse
    {
        $keyword = $request->query('q');

        // Dưới 2 ký tự thì kết quả quá rộng, chưa cần truy vấn CSDL
        if (! is_string($keyword) || mb_strlen($keyword) < 2) {
            return response()->json(['items' => [], 'total' => 0, 'all_url' => route('products.index')]);
        }

        // Tìm theo tên bằng LIKE '%từ khóa%' như bài tìm kiếm của Lab 4
        $products = Product::where('is_active', true)
            ->where('name', 'like', '%'.$keyword.'%')
            ->latest()
            ->take(6)
            ->get();

        $total = Product::where('is_active', true)
            ->where('name', 'like', '%'.$keyword.'%')
            ->count();

        // Chỉ gửi các trường search.js cần (giá đã định dạng sẵn), không trả nguyên model ra ngoài
        $items = [];

        foreach ($products as $product) {
            $items[] = [
                'name' => $product->name,
                'url' => route('products.show', $product),
                'image' => $product->thumbnailUrl(),
                'price' => format_vnd($product->finalPrice()),
            ];
        }

        return response()->json([
            'items' => $items,
            'total' => $total,
            'all_url' => route('products.index', ['q' => $keyword]),
        ]);
    }
}
