<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class OrderSeeder extends Seeder
{
    private const CANCEL_REASONS = [
        'Đổi ý, không muốn mua nữa',
        'Muốn đổi sang size khác',
        'Đặt nhầm địa chỉ nhận hàng',
        'Tìm được sản phẩm phù hợp hơn',
        'Thời gian giao hàng không phù hợp',
    ];

    public function run(): void
    {
        $demoCustomer = User::where('email', 'khach@bloomie.test')->first();
        $customers = User::where('role', 'customer')->get();

        // 1) Khách demo có đơn ở đủ trạng thái để trình diễn: hủy đơn, xem tiến trình đơn, viết đánh giá
        $this->createOrder($demoCustomer, 'pending', now()->subHours(20));
        $this->createOrder($demoCustomer, 'shipping', now()->subDays(3));
        $this->createOrder($demoCustomer, 'completed', now()->subDays(25));
        $this->createOrder($demoCustomer, 'cancelled', now()->subDays(50));
        $this->createOrder($demoCustomer, 'completed', now()->subDays(75));

        // 2) Vài đơn mới chưa xử lý xong, để trang quản trị có việc cần làm
        foreach (['pending', 'pending', 'confirmed', 'shipping'] as $status) {
            $this->createOrder($customers->random(), $status, now()->subHours(rand(2, 72)));
        }

        // 3) Mỗi tháng trong 6 tháng gần nhất có 4 đơn hoàn thành và 1 đơn hủy, để biểu đồ doanh thu có số liệu
        for ($month = 0; $month < 6; $month++) {
            for ($i = 1; $i <= 5; $i++) {
                $status = $i === 5 ? 'cancelled' : 'completed';
                $placedAt = now()->subMonths($month)->subDays(rand(1, 10));

                $this->createOrder($customers->random(), $status, $placedAt);
            }
        }
    }

    /**
     * Tạo 1 đơn gồm 1 đến 3 biến thể ngẫu nhiên, tính tiền giống OrderService (chưa dùng mã giảm giá).
     */
    private function createOrder(User $customer, string $status, Carbon $placedAt): void
    {
        // Chỉ chọn sản phẩm đã được đăng bán trước ngày đặt đơn
        $productIds = Product::where('created_at', '<', $placedAt)->pluck('id');
        $variants = ProductVariant::with('product')
            ->whereIn('product_id', $productIds)
            ->inRandomOrder()
            ->take(rand(1, 3))
            ->get();

        if ($variants->isEmpty()) {
            return;
        }

        $lines = [];
        $subtotal = 0;

        foreach ($variants as $variant) {
            $quantity = rand(1, 2);
            $price = $variant->product->finalPrice();
            $subtotal = $subtotal + $price * $quantity;

            // Chép tên, size, màu, ảnh, giá lúc đặt hàng vào dòng đơn (snapshot), giống OrderService
            $lines[] = [
                'product_variant_id' => $variant->id,
                'product_name' => $variant->product->name,
                'size' => $variant->size,
                'color' => $variant->color,
                'thumbnail' => $variant->product->thumbnail,
                'price' => $price,
                'quantity' => $quantity,
            ];
        }

        if ($subtotal >= config('shop.free_ship_threshold')) {
            $shippingFee = 0;
        } else {
            $shippingFee = config('shop.shipping_fee');
        }

        // Khoảng 2 phần 3 số đơn trả tiền mặt khi nhận hàng, còn lại chuyển khoản
        $paymentMethod = rand(1, 3) <= 2 ? 'cod' : 'bank_transfer';

        $order = new Order([
            'user_id' => $customer->id,
            'code' => Order::generateCode(),
            'receiver_name' => $customer->name,
            'phone' => $customer->phone,
            'address' => $customer->address,
            'subtotal' => $subtotal,
            'discount' => 0,
            'shipping_fee' => $shippingFee,
            'total' => $subtotal + $shippingFee,
            'payment_method' => $paymentMethod,
        ]);

        // status, is_paid, cancelled_reason, created_at không nằm trong $fillable nên gán trực tiếp
        $order->status = $status;

        if ($status === 'completed') {
            $order->is_paid = true;
        } elseif ($paymentMethod === 'bank_transfer' && ($status === 'confirmed' || $status === 'shipping')) {
            // Chuyển khoản: quản trị viên xác nhận đã nhận tiền rồi mới giao hàng
            $order->is_paid = true;
        }

        if ($status === 'cancelled') {
            $order->cancelled_reason = self::CANCEL_REASONS[array_rand(self::CANCEL_REASONS)];
        }

        $order->created_at = $placedAt;
        $order->updated_at = $placedAt;
        $order->save();

        foreach ($lines as $line) {
            $line['order_id'] = $order->id;
            OrderItem::create($line);
        }
    }
}
