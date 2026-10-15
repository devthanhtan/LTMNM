<?php

/*
|--------------------------------------------------------------------------
| Nội dung trang chủ Bloomie · [TV2]
|--------------------------------------------------------------------------
| Ảnh: đặt file thật vào public/images/... đúng tên dưới đây là trang tự dùng ảnh thật
| (hàm brand_image), chưa có thì hiện ảnh picsum theo "seed".
| Lookbook: "products" là danh sách slug các món trong bộ phối đồ, hiện thành link dưới ảnh.
*/

return [

    'hero_slides' => [
        [
            'image' => 'https://res.cloudinary.com/d0koaqb7/image/upload/v1796274299/uploads/brand/gt5eldq0gsrnrx0y73c1.jpg',
            'seed' => 'bloomie-hero-1',
            'caption' => 'Lụa satin · Thu Đông 2026',
        ],
        [
            'image' => 'https://res.cloudinary.com/d0koaqb7/image/upload/v1796276794/uploads/brand/shdnbqiy1lkwshjkiwfa.jpg',
            'seed' => 'bloomie-hero-2',
            'caption' => 'Len mỏng cho ngày se lạnh',
        ],
        [
            'image' => 'https://res.cloudinary.com/d0koaqb7/image/upload/v1796274303/uploads/brand/jbvlakdgn9mrismkjh4c.jpg',
            'seed' => 'bloomie-hero-3',
            'caption' => 'Áo khoác & Măng tô thanh lịch',
        ],
    ],

    'lookbook' => [
        [
            'title' => 'Công sở dịu dàng',
            'caption' => 'Sơ mi lụa, chân váy midi và chiếc túi kẹp nách cho tuần làm việc nhẹ nhàng.',
            'image' => 'https://res.cloudinary.com/d0koaqb7/image/upload/v1796275128/uploads/brand/am5a2gmixokxp5nkchza.jpg',
            'seed' => 'bloomie-look-1',
            'products' => ['ao-so-mi-lua-nessa-mau-kem-da', 'chan-vay-lua-cupro-trang-dang-midi', 'tui-kep-nach-da-den-bong-toi-gian'],
        ],
        [
            'title' => 'Hẹn hò cuối tuần',
            'caption' => 'Đầm lụa hai dây cùng túi đeo vai thanh lịch, vừa đủ nổi bật.',
            'image' => 'https://res.cloudinary.com/d0koaqb7/image/upload/v1796275130/uploads/brand/nzc2kdfpcyruelhaxxhm.jpg',
            'seed' => 'bloomie-look-2',
            'products' => ['dam-lua-hai-day-nessa-dang-midi', 'tui-deo-vai-mau-be-dinh-khuy-thanh-lich'],
        ],
        [
            'title' => 'Thu se lạnh',
            'caption' => 'Măng tô dáng dài khoác ngoài áo len cổ lọ và quần tây ống loe.',
            'image' => 'https://res.cloudinary.com/d0koaqb7/image/upload/v1796275131/uploads/brand/i0myv5fknmgcfyfamqyy.jpg',
            'seed' => 'bloomie-look-3',
            'products' => ['ao-mang-to-dang-dai-do-ruou-vang', 'ao-len-co-lo-dang-rong-mau-xam', 'quan-tay-ong-loe-den-ton-dang'],
        ],
        [
            'title' => 'Dạo phố ngọt ngào',
            'caption' => 'Đầm cotton dáng xòe, khăn lụa buộc tóc và một buổi chiều không vội vã.',
            'image' => 'https://res.cloudinary.com/d0koaqb7/image/upload/v1796275132/uploads/brand/oxjmlxkt3twyqd1mxx8g.jpg',
            'seed' => 'bloomie-look-4',
            'products' => ['dam-cotton-trang-elisa-dang-xoe', 'khan-lua-ramie-buoc-toc-mau-nau-socola'],
        ],
    ],

    'instagram' => [
        ['image' => 'https://res.cloudinary.com/d0koaqb7/image/upload/v1796275134/uploads/brand/aswdxmgwlrwjxqvwkxco.jpg', 'seed' => 'bloomie-ig-1', 'handle' => '@lananh.ng'],
        ['image' => 'https://res.cloudinary.com/d0koaqb7/image/upload/v1796275136/uploads/brand/da9xrindrpk4mbanytep.jpg', 'seed' => 'bloomie-ig-2', 'handle' => '@thutrang.daily'],
        ['image' => 'https://res.cloudinary.com/d0koaqb7/image/upload/v1796275137/uploads/brand/a9do7tbs4eqomhwisoxv.jpg', 'seed' => 'bloomie-ig-3', 'handle' => '@minhthu.wears'],
        ['image' => 'https://res.cloudinary.com/d0koaqb7/image/upload/v1796275140/uploads/brand/evtrvdhkyefzxkjykmcj.jpg', 'seed' => 'bloomie-ig-4', 'handle' => '@khanhlinh'],
        ['image' => 'https://res.cloudinary.com/d0koaqb7/image/upload/v1796275141/uploads/brand/x776ienshs4ijdepuk6e.jpg', 'seed' => 'bloomie-ig-5', 'handle' => '@hamy.style'],
        ['image' => 'https://res.cloudinary.com/d0koaqb7/image/upload/v1796275143/uploads/brand/rp7vuizkcdmaoilhclcv.jpg', 'seed' => 'bloomie-ig-6', 'handle' => '@bloomie.vn'],
    ],

    // Ảnh trang đăng nhập, đăng ký, giới thiệu, lỗi (lưu riêng ở uploads/brand, không bị xóa khi xóa sản phẩm)
    'brand_images' => [
        'images/auth/login.jpg' => 'https://res.cloudinary.com/d0koaqb7/image/upload/v1796276791/uploads/brand/c9pcxo8xhaxnfihv3mta.jpg',
        'images/auth/register.jpg' => 'https://res.cloudinary.com/d0koaqb7/image/upload/v1796276793/uploads/brand/fbql7yupaybzgx9fmrbo.jpg',
        'images/about/about-1.jpg' => 'https://res.cloudinary.com/d0koaqb7/image/upload/v1796275148/uploads/brand/b2eqdylhaykjyqakuypj.jpg',
        'images/errors/error.jpg' => 'https://res.cloudinary.com/d0koaqb7/image/upload/v1796275151/uploads/brand/rzi4af871h0ut3tspqwv.jpg',
    ],

    // Từ khóa gợi ý hiện trong dropdown tìm kiếm của header
    'popular_searches' => ['Đầm lụa', 'Cardigan', 'Chân váy midi', 'Giày cao gót', 'Quần jeans', 'Túi xách'],

];
