<?php

/*
|--------------------------------------------------------------------------
| Cấu hình cửa hàng Bloomie
|--------------------------------------------------------------------------
| VÌ SAO không gọi env() thẳng trong code: khi chạy `php artisan config:cache`
| Laravel chỉ đọc file config, mọi lời gọi env() ngoài thư mục config sẽ trả
| về null. Vì vậy mọi giá trị .env đều đi qua đây và code dùng config('shop.x').
*/

return [
    'name' => env('APP_NAME', 'Bloomie'),
    'slogan' => 'Dịu dàng là một kiểu cá tính',
    'hotline' => env('SHOP_HOTLINE', '0909000000'),
    'email' => env('SHOP_EMAIL', 'hello@bloomie.test'),
    'address' => env('SHOP_ADDRESS', 'TP. Hồ Chí Minh'),

    // Miễn phí vận chuyển khi tổng tiền sau giảm giá >= ngưỡng này (đơn vị: đồng)
    'free_ship_threshold' => (int) env('SHOP_FREE_SHIP_THRESHOLD', 499000),
    'shipping_fee' => (int) env('SHOP_SHIPPING_FEE', 30000),

    // Số sản phẩm mỗi trang ở danh sách khách hàng
    'per_page' => 12,

    // Mỗi biến thể chỉ mua tối đa bấy nhiêu chiếc trong một đơn (khớp ô số lượng ở trang chi tiết). · [TV3]
    // Chặn một người gom hết hàng của đợt sale, và chặn lỗi gõ nhầm 100 thay vì 1.
    'max_quantity_per_item' => 10,

    // Các câu chạy trên thanh thông báo đầu trang
    'announcements' => [
        'Miễn phí giao hàng từ 499K',
        'Đổi trả 7 ngày',
        'Thành viên mới giảm 10%',
    ],

    // Bảng số đo (cm, kg) dùng chung cho trang "Hướng dẫn chọn size" và tab "Bảng size" ở trang chi tiết
    'size_chart' => [
        ['size' => 'S', 'bust' => '80 – 84', 'waist' => '62 – 66', 'hips' => '86 – 90', 'height' => '150 – 158', 'weight' => '42 – 48'],
        ['size' => 'M', 'bust' => '84 – 88', 'waist' => '66 – 70', 'hips' => '90 – 94', 'height' => '155 – 163', 'weight' => '48 – 54'],
        ['size' => 'L', 'bust' => '88 – 92', 'waist' => '70 – 74', 'hips' => '94 – 98', 'height' => '158 – 166', 'weight' => '54 – 60'],
        ['size' => 'XL', 'bust' => '92 – 97', 'waist' => '74 – 79', 'hips' => '98 – 103', 'height' => '160 – 168', 'weight' => '60 – 66'],
    ],

    // Nhóm thực hiện đồ án, hiện ở trang Giới thiệu. Nhóm thay bằng tên thật.
    'team' => [
        ['name' => 'Nguyễn Trường Sơn', 'role' => 'Trưởng nhóm · Nền tảng & bảo mật'],
        ['name' => 'Nguyễn Thanh Tấn', 'role' => 'Giao diện & trải nghiệm khách hàng'],
        ['name' => 'Võ Thái Ngọc Trâm', 'role' => 'Nghiệp vụ mua hàng'],
        ['name' => 'Võ Công Tài', 'role' => 'Quản trị & thống kê'],
    ],

    // Mạng xã hội ở footer. Nhóm thay bằng trang thật của mình trong .env nếu có
    'socials' => [
        'instagram' => env('SHOP_INSTAGRAM', 'https://www.instagram.com/'),
        'facebook' => env('SHOP_FACEBOOK', 'https://www.facebook.com/'),
        'tiktok' => env('SHOP_TIKTOK', 'https://www.tiktok.com/'),
    ],

    // Thông tin ngân hàng để sinh ảnh VietQR khi khách chọn chuyển khoản
    'bank' => [
        'id' => env('SHOP_BANK_ID', 'MB'),
        'account' => env('SHOP_BANK_ACCOUNT', '0000000000'),
        'name' => env('SHOP_BANK_NAME', 'BLOOMIE FASHION'),
        // Mẫu ảnh VietQR: https://img.vietqr.io/image/{bankId}-{account}-compact2.png?amount=..&addInfo=..&accountName=..
        'qr_template' => 'compact2',
    ],
];
