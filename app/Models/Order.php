<?php

namespace App\Models;

use Database\Factories\OrderFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Order extends Model
{
    /** @use HasFactory<OrderFactory> */
    use HasFactory;

    /**
     * Trạng thái đơn. Khóa là chuỗi lưu trong cột orders.status, mỗi trạng thái có nhãn tiếng Việt,
     * class CSS của badge (màu định nghĩa trong app.css, trang quản trị cũng nạp file này) và icon Bootstrap Icons cho timeline.
     */
    public const STATUSES = [
        'pending' => ['label' => 'Chờ xác nhận', 'badge' => 'status-pending', 'icon' => 'bi-hourglass-split'],
        'confirmed' => ['label' => 'Đã xác nhận', 'badge' => 'status-confirmed', 'icon' => 'bi-clipboard-check'],
        'shipping' => ['label' => 'Đang giao', 'badge' => 'status-shipping', 'icon' => 'bi-truck'],
        'completed' => ['label' => 'Hoàn thành', 'badge' => 'status-completed', 'icon' => 'bi-bag-check'],
        'cancelled' => ['label' => 'Đã hủy', 'badge' => 'status-cancelled', 'icon' => 'bi-x-circle'],
    ];

    /**
     * Các bước của luồng chuẩn theo thứ tự, dùng để vẽ timeline ở trang chi tiết đơn.
     */
    public const FLOW = ['pending', 'confirmed', 'shipping', 'completed'];

    /**
     * Trạng thái được phép chuyển tới từ mỗi trạng thái.
     * Luồng chuẩn: pending, confirmed, shipping, completed. Chỉ hủy được khi hàng chưa rời kho.
     * completed và cancelled là trạng thái cuối nên không đi tiếp được nữa.
     */
    public const NEXT_STATUSES = [
        'pending' => ['confirmed', 'cancelled'],
        'confirmed' => ['shipping', 'cancelled'],
        'shipping' => ['completed'],
        'completed' => [],
        'cancelled' => [],
    ];

    /**
     * Phương thức thanh toán, khóa là chuỗi lưu trong cột orders.payment_method.
     */
    public const PAYMENT_METHODS = [
        'cod' => [
            'label' => 'Thanh toán khi nhận hàng (COD)',
            'short' => 'COD',
            'icon' => 'bi-cash-coin',
            'description' => 'Kiểm tra hàng rồi trả tiền mặt cho shipper.',
        ],
        'bank_transfer' => [
            'label' => 'Chuyển khoản ngân hàng (VietQR)',
            'short' => 'Chuyển khoản',
            'icon' => 'bi-qr-code',
            'description' => 'Quét mã VietQR ở bước sau, số tiền và nội dung chuyển khoản đã điền sẵn.',
        ],
    ];

    /**
     * Không có status, is_paid, cancelled_reason: các cột trạng thái chỉ được đổi bởi code
     * nghiệp vụ (OrderService, Admin\OrderController) bằng cách gán trực tiếp sau khi đã
     * kiểm tra luồng, không bao giờ lấy thẳng từ dữ liệu form.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'code',
        'checkout_token',
        'receiver_name',
        'phone',
        'address',
        'note',
        'subtotal',
        'discount',
        'shipping_fee',
        'total',
        'coupon_id',
        'payment_method',
    ];

    /**
     * Giống giá trị mặc định trong migration, để đơn vừa create() (chưa đọc lại từ CSDL)
     * cũng có ngay $order->status = 'pending' thay vì null.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => 'pending',
        'is_paid' => false,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            // Ép kiểu số để OrderPolicy so sánh user_id === id người đăng nhập chính xác
            'user_id' => 'integer',
            'subtotal' => 'integer',
            'discount' => 'integer',
            'shipping_fee' => 'integer',
            'total' => 'integer',
            'is_paid' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function coupon(): BelongsTo
    {
        return $this->belongsTo(Coupon::class);
    }

    /**
     * Nhãn tiếng Việt của trạng thái hiện tại, VD "Chờ xác nhận".
     */
    public function statusLabel(): string
    {
        return self::STATUSES[$this->status]['label'];
    }

    /**
     * Nhãn đầy đủ của phương thức thanh toán, VD "Thanh toán khi nhận hàng (COD)".
     */
    public function paymentLabel(): string
    {
        return self::PAYMENT_METHODS[$this->payment_method]['label'];
    }

    /**
     * Kiểm tra luồng ở phía SERVER: OrderService gọi hàm này trước khi lưu,
     * nên dù ai đó sửa HTML để gửi trạng thái sai luồng thì vẫn bị chặn.
     */
    public function canChangeTo(string $status): bool
    {
        return in_array($status, self::NEXT_STATUSES[$this->status], true);
    }

    /**
     * Đơn cần khách chuyển khoản: chọn chuyển khoản, chưa thanh toán, đơn chưa hủy và chưa hoàn thành.
     * Chỉ khi đó trang đặt hàng thành công và trang chi tiết đơn mới hiện mã VietQR.
     */
    public function needsTransfer(): bool
    {
        return $this->payment_method === 'bank_transfer'
            && ! $this->is_paid
            && $this->status !== 'cancelled'
            && $this->status !== 'completed';
    }

    /**
     * Đơn chuyển khoản mà shop CHƯA nhận được tiền. · [TV4]
     * Đơn như vậy chưa được xác nhận, giao hay hoàn thành: OrderService::changeStatus() chặn ở server,
     * trang quản trị ẩn các nút chuyển tiếp và nhắc đối chiếu sao kê trước.
     */
    public function waitingForTransfer(): bool
    {
        return $this->payment_method === 'bank_transfer' && ! $this->is_paid;
    }

    /**
     * Đơn đã hủy nhưng khách đã trả tiền (chuyển khoản xong rồi mới hủy): shop phải hoàn lại tiền cho khách. · [TV4]
     */
    public function needsRefund(): bool
    {
        return $this->status === 'cancelled' && $this->is_paid;
    }

    /**
     * Link ảnh mã VietQR đã điền sẵn số tiền và nội dung chuyển khoản (chính là mã đơn), khách chỉ việc quét.
     * Ảnh do img.vietqr.io tạo nên không phải cài thư viện; ngân hàng, số tài khoản lấy từ config/shop.php.
     * VD https://img.vietqr.io/image/MB-0000000000-compact2.png?amount=579000&addInfo=BL261016K7Q2M&accountName=...
     */
    public function qrUrl(): string
    {
        return 'https://img.vietqr.io/image/'
            .config('shop.bank.id').'-'.config('shop.bank.account').'-'.config('shop.bank.qr_template').'.png'
            .'?amount='.$this->total
            .'&addInfo='.$this->code
            // rawurlencode: tên chủ tài khoản có khoảng trắng, phải mã hóa thành %20 mới đặt được vào URL
            .'&accountName='.rawurlencode(config('shop.bank.name'));
    }

    /**
     * Số đơn đang chờ xác nhận, hiện cạnh mục "Đơn hàng" ở menu quản trị.
     */
    public static function pendingCount(): int
    {
        return self::where('status', 'pending')->count();
    }

    /**
     * Sinh mã đơn dạng BL + năm tháng ngày + 5 ký tự ngẫu nhiên, VD BL261016K7Q2M.
     * Dùng mã này (thay vì id 1, 2, 3...) trên URL để người khác không đoán được số đơn.
     */
    public static function generateCode(): string
    {
        // Lặp lại trong trường hợp rất hiếm mã vừa sinh đã có trong CSDL
        do {
            $code = 'BL'.date('ymd').strtoupper(Str::random(5));
        } while (self::where('code', $code)->exists());

        return $code;
    }
}
