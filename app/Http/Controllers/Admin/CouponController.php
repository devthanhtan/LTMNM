<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CouponRequest;
use App\Models\Coupon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Quản lý mã giảm giá (Route::resource, không có trang show). · [TV4]
 */
class CouponController extends Controller
{
    public function index(): View
    {
        // Số đơn đã dùng từng mã: SELECT coupon_id, COUNT(*) AS total FROM orders WHERE coupon_id IS NOT NULL GROUP BY coupon_id
        $orderCounts = DB::table('orders')
            ->whereNotNull('coupon_id')
            ->select('coupon_id', DB::raw('COUNT(*) AS total'))
            ->groupBy('coupon_id')
            ->pluck('total', 'coupon_id');

        return view('admin.coupons.index', [
            'coupons' => Coupon::orderByDesc('id')->paginate(15),
            'orderCounts' => $orderCounts,
        ]);
    }

    public function create(): View
    {
        return view('admin.coupons.create', ['coupon' => new Coupon(['is_active' => true, 'min_order' => 0])]);
    }

    public function store(CouponRequest $request): RedirectResponse
    {
        $error = $this->checkValue($request);

        if ($error !== null) {
            return back()->withErrors(['value' => $error])->withInput();
        }

        $coupon = Coupon::create($this->couponData($request));

        return redirect()->route('admin.coupons.index')->with('success', "Đã tạo mã {$coupon->code}.");
    }

    public function edit(Coupon $coupon): View
    {
        return view('admin.coupons.edit', ['coupon' => $coupon]);
    }

    public function update(CouponRequest $request, Coupon $coupon): RedirectResponse
    {
        $error = $this->checkValue($request);

        if ($error !== null) {
            return back()->withErrors(['value' => $error])->withInput();
        }

        $coupon->update($this->couponData($request));

        return redirect()->route('admin.coupons.index')->with('success', "Đã cập nhật mã {$coupon->code}.");
    }

    /**
     * Đơn cũ đã dùng mã vẫn giữ nguyên số tiền được giảm (cột discount); khóa ngoại coupon_id chuyển thành NULL.
     */
    public function destroy(Coupon $coupon): RedirectResponse
    {
        $coupon->delete();

        return redirect()->route('admin.coupons.index')->with('success', "Đã xóa mã {$coupon->code}.");
    }

    /**
     * Ràng buộc theo loại mã: phần trăm chỉ từ 1 đến 100, số tiền cố định từ 1.000₫. Trả về câu lỗi hoặc null.
     */
    private function checkValue(CouponRequest $request): ?string
    {
        if ($request->input('type') === 'percent' && $request->input('value') > 100) {
            return 'Mã giảm theo phần trăm chỉ được từ 1 đến 100.';
        }

        if ($request->input('type') === 'fixed' && $request->input('value') < 1000) {
            return 'Số tiền giảm tối thiểu là 1.000₫.';
        }

        return null;
    }

    /**
     * Các cột của bảng coupons lấy từ form.
     */
    private function couponData(CouponRequest $request): array
    {
        $data = [
            // Mã lưu chữ in hoa: khách gõ "bloomie10" hay "BLOOMIE10" đều tìm được
            'code' => strtoupper($request->input('code')),
            'type' => $request->input('type'),
            'value' => $request->input('value'),
            'max_discount' => $request->input('max_discount'),
            'min_order' => $request->input('min_order'),
            'max_uses' => $request->input('max_uses'),
            // Ô checkbox không được tích thì trình duyệt không gửi gì: boolean() trả về false
            'is_active' => $request->boolean('is_active'),
            'starts_at' => null,
            'expires_at' => null,
        ];

        // "Giảm tối đa" chỉ có nghĩa với mã giảm theo phần trăm
        if ($request->input('type') === 'fixed') {
            $data['max_discount'] = null;
        }

        // Ô ngày chỉ có ngày: bắt đầu tính từ 00:00:00, hết hạn tính tới 23:59:59 để mã dùng được trọn ngày cuối
        if ($request->input('starts_at') !== null) {
            $data['starts_at'] = $request->input('starts_at').' 00:00:00';
        }

        if ($request->input('expires_at') !== null) {
            $data['expires_at'] = $request->input('expires_at').' 23:59:59';
        }

        return $data;
    }
}
