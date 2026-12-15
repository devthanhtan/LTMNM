<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Biến thể (size, màu, tồn kho) của sản phẩm, quản lý ngay ở trang sửa sản phẩm. · [TV4]
 * 3 route: thêm biến thể, sửa tồn kho, xóa biến thể. Mỗi thao tác là một form nhỏ, xong thì quay lại trang sửa.
 */
class ProductVariantController extends Controller
{
    public function store(Request $request, Product $product): RedirectResponse
    {
        $request->validate([
            'size' => 'required|in:'.implode(',', ProductVariant::SIZES),
            'color' => 'required|string|max:50',
            // Ô <input type="color"> gửi mã màu dạng #rrggbb
            'color_hex' => 'required|regex:/^#[0-9a-fA-F]{6}$/',
            'stock' => 'required|integer|min:0|max:100000',
        ], [
            'color_hex.regex' => 'Mã màu phải có dạng #RRGGBB, VD #F4C2C2.',
        ]);

        $size = $request->input('size');
        $color = $request->input('color');

        // Mỗi sản phẩm chỉ có 1 biến thể cho mỗi cặp size và màu (bảng có ràng buộc unique)
        $isDuplicate = ProductVariant::where('product_id', $product->id)
            ->where('size', $size)
            ->where('color', $color)
            ->exists();

        if ($isDuplicate) {
            return back()->withErrors(['color' => "Sản phẩm đã có biến thể size {$size} màu {$color}."])->withInput();
        }

        // SKU tự ghép: BL + mã sản phẩm đủ 3 chữ số + size + tên màu viết liền không dấu, VD BL007-M-HONGPHAN.
        // Cắt ngắn phần tên màu để kể cả khi trùng cần nối thêm -timestamp vẫn nằm gọn trong 50 ký tự của cột sku.
        $prefix = 'BL'.str_pad((string) $product->id, 3, '0', STR_PAD_LEFT).'-'.$size.'-';
        $maxColorLen = max(1, 50 - strlen($prefix) - 11);
        $colorSlug = substr(strtoupper(Str::slug($color, '')), 0, $maxColorLen);
        $sku = $prefix.$colorSlug;

        // 2 tên màu khác nhau vẫn có thể ra cùng chữ viết liền (VD "Hồng" và "Hong"): trùng thì thêm số giây phía sau
        if (ProductVariant::where('sku', $sku)->exists()) {
            $sku = $sku.'-'.time();
        }

        ProductVariant::create([
            'product_id' => $product->id,
            'size' => $size,
            'color' => $color,
            'color_hex' => strtoupper($request->input('color_hex')),
            'sku' => $sku,
            'stock' => $request->input('stock'),
        ]);

        return redirect()->to(route('admin.products.edit', $product).'#variants')
            ->with('success', "Đã thêm biến thể size {$size} màu {$color}.");
    }

    public function update(Request $request, ProductVariant $variant): RedirectResponse
    {
        $request->validate([
            'stock' => 'required|integer|min:0|max:100000',
        ]);

        $variant->update(['stock' => $request->input('stock')]);

        return redirect()->to(route('admin.products.edit', $variant->product_id).'#variants')
            ->with('success', "Đã cập nhật tồn kho {$variant->label()}: còn {$variant->stock} chiếc.");
    }

    /**
     * Đơn hàng cũ có biến thể này chỉ mất liên kết (khóa ngoại SET NULL), vẫn đủ tên, size, màu, giá
     * nhờ dữ liệu chụp lại lúc đặt hàng.
     */
    public function destroy(ProductVariant $variant): RedirectResponse
    {
        $variant->delete();

        return redirect()->to(route('admin.products.edit', $variant->product_id).'#variants')
            ->with('success', "Đã xóa biến thể {$variant->label()}.");
    }
}
