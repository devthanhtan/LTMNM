<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    /**
     * Nhận xét mẫu theo số sao.
     */
    private const COMMENTS = [
        5 => [
            'Vải mềm, mặc rất mát, form chuẩn như hình. Sẽ ủng hộ shop dài dài!',
            'Màu ngoài đời còn xinh hơn trong ảnh, đóng gói cực kỳ cẩn thận.',
            'Mình cao 1m58 nặng 48kg mặc size S vừa in. Rất đáng tiền.',
            'Giao hàng nhanh, có thiệp cảm ơn dễ thương. Đường may chắc chắn.',
            'Mặc đi làm được đồng nghiệp khen quá trời, sẽ mua thêm màu khác.',
            'Đúng phong cách mình thích, nhẹ nhàng mà vẫn nổi bật.',
        ],
        4 => [
            'Sản phẩm đẹp, chỉ hơi nhăn khi mới lấy ra, ủi xong là ổn.',
            'Form đẹp nhưng size M hơi rộng so với mình, các bạn nên lấy lùi một size.',
            'Chất lượng ổn trong tầm giá, màu đậm hơn ảnh một chút.',
            'Shop tư vấn nhiệt tình, giao chậm một ngày nhưng hàng đẹp.',
        ],
        3 => [
            'Vải hơi mỏng so với mong đợi, nhưng mặc mùa hè thì mát.',
            'Màu không giống ảnh lắm, may mà shop hỗ trợ đổi nhanh.',
        ],
    ];

    /**
     * Số sao ngẫu nhiên lấy từ mảng này nên 5 sao xuất hiện nhiều nhất.
     */
    private const RATINGS = [5, 5, 5, 4, 4, 3];

    /**
     * Bình luận spam, được tạo ở trạng thái ẩn để demo chức năng ẩn, hiện đánh giá của quản trị viên.
     */
    private const SPAM_COMMENTS = [
        'Inbox mình để nhận mã giảm 90% nha, link ở trang cá nhân!!!',
        'Chuyên sỉ quần áo giá xưởng, liên hệ Zalo để lấy bảng giá.',
    ];

    public function run(): void
    {
        $demoCustomer = User::where('email', 'khach@bloomie.test')->first();

        // Chừa đơn hoàn thành mới nhất của khách demo: lúc demo vẫn còn sản phẩm để viết đánh giá
        $reservedOrderId = Order::where('user_id', $demoCustomer->id)
            ->where('status', 'completed')
            ->orderByDesc('created_at')
            ->value('id');

        // Quy tắc nghiệp vụ: chỉ khách có đơn HOÀN THÀNH chứa sản phẩm mới được đánh giá sản phẩm đó
        $query = Order::where('status', 'completed')->with('items.variant')->orderBy('created_at');

        if ($reservedOrderId !== null) {
            $query->where('id', '!=', $reservedOrderId);
        }

        $completedOrders = $query->get();
        $reviewedPairs = [];
        $reviewCount = 0;

        foreach ($completedOrders as $order) {
            foreach ($order->items as $item) {
                $productId = $item->variant->product_id;
                $pairKey = $order->user_id.'-'.$productId;

                // Mỗi khách chỉ đánh giá 1 lần cho 1 sản phẩm (bảng reviews có ràng buộc unique);
                // khoảng 60% khách viết đánh giá sau khi nhận hàng
                if (isset($reviewedPairs[$pairKey]) || rand(1, 100) > 60) {
                    continue;
                }

                $reviewedPairs[$pairKey] = true;
                $reviewCount++;

                // Đánh giá thứ 3 và thứ 11 là bình luận spam
                $isSpam = $reviewCount === 3 || $reviewCount === 11;

                if ($isSpam) {
                    $rating = 5;
                    $comment = self::SPAM_COMMENTS[array_rand(self::SPAM_COMMENTS)];
                } else {
                    $rating = self::RATINGS[array_rand(self::RATINGS)];
                    $comment = self::COMMENTS[$rating][array_rand(self::COMMENTS[$rating])];
                }

                $review = new Review([
                    'user_id' => $order->user_id,
                    'product_id' => $productId,
                    'rating' => $rating,
                    'comment' => $comment,
                ]);

                // is_visible không nằm trong $fillable nên gán trực tiếp
                $review->is_visible = ! $isSpam;
                $review->save();
            }
        }
    }
}
