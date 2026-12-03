# Đọc hiểu mã nguồn Bloomie · Phần 1: Tổng quan

> Bộ tài liệu đọc hiểu gồm 4 phần, đọc theo thứ tự:
>
> | Phần | File | Trả lời câu hỏi |
> |---|---|---|
> | 1 | `08-doc-hieu-tong-quan.md` (file này) | Website gồm những tầng nào, một yêu cầu đi qua những đâu, thư mục nào chứa gì |
> | 2 | [`09-doc-hieu-luong-hoat-dong.md`](09-doc-hieu-luong-hoat-dong.md) | Mỗi chức năng chạy qua những file, hàm nào, theo thứ tự nào |
> | 3 | [`10-doc-hieu-file-backend.md`](10-doc-hieu-file-backend.md) | Từng file phía server làm gì, ai gọi nó, nó gọi ai |
> | 4 | [`11-doc-hieu-file-giao-dien.md`](11-doc-hieu-file-giao-dien.md) | Từng file giao diện (Blade, CSS, JS) làm gì, nối với nhau thế nào |
>
> Tài liệu viết theo mã nguồn sau Giai đoạn 8 (16/10/2026), khi đồ án đã được đơn giản hóa về mức kiến thức đã học;
> những gì đã thay đổi so với trước xem [`12-giai-doan-8-don-gian-hoa.md`](12-giai-doan-8-don-gian-hoa.md).
> Tài liệu **không ghi số dòng**, vì số dòng thay đổi mỗi lần sửa code.
> Tìm nhanh trong VS Code: `Ctrl+P` gõ tên file để mở, `Ctrl+Shift+F` tìm một tên hàm trong cả dự án, `Ctrl+Shift+O` liệt kê các hàm trong file đang mở.

## 1. Website gồm những gì

Bloomie là **một** ứng dụng Laravel phục vụ cả hai phía, dùng chung một CSDL MySQL:

| Phần | Địa chỉ | Ai dùng | Ví dụ chức năng |
|---|---|---|---|
| Website khách hàng | `/`, `/san-pham`, `/gio-hang`, `/thanh-toan`, `/tai-khoan`... | Khách vãng lai, khách đã đăng nhập | Xem, lọc, tìm sản phẩm; giỏ hàng; đặt hàng; đơn của tôi; yêu thích; đánh giá |
| Trang quản trị | `/admin/...` | Tài khoản có `role = 'admin'` | Thống kê, quản lý danh mục, sản phẩm, biến thể, đơn hàng, khách, mã giảm giá, đánh giá, liên hệ, sao lưu dữ liệu |
| API gợi ý tìm kiếm | `/api/tim-kiem/goi-y` | `search.js` của chính website | Trả JSON danh sách sản phẩm khớp từ khóa khi khách gõ |

| Thành phần | Công nghệ | Nằm ở đâu |
|---|---|---|
| Server | PHP 8.3, Laravel 13 | `app/`, `routes/`, `bootstrap/`, `config/` |
| CSDL | MySQL của Laragon; bảng tạo bằng migration, dữ liệu mẫu Import từ `database/bloomie.sql` | `database/` |
| Giao diện | Blade + Bootstrap 5.3.8 (CDN) + CSS tự viết | `resources/views/`, `public/css/` |
| Tương tác | JavaScript thuần như Lab 3: `fetch().then()`, `createElement`; thuộc tính `onclick`, `onsubmit`, `onchange` | `public/js/search.js`, `public/js/cart.js` và các đoạn script ngắn cuối trang |
| Biểu đồ | Chart.js 4.5.1, chỉ trang Tổng quan quản trị | CDN + đoạn script cuối `admin/dashboard.blade.php` |

Không có bước build: không npm, không Vite. File CSS, JS trong `public/` được trình duyệt tải thẳng, kèm `?v=<thời điểm sửa file>` để trình duyệt không dùng bản cũ trong cache (hàm `versioned_asset()` trong `app/helpers.php`).

## 2. Kiến trúc nhiều tầng

```mermaid
flowchart TB
    B[Trình duyệt] -->|HTTP| A[Apache + public/.htaccess]
    A --> I[public/index.php]
    I --> BA[bootstrap/app.php<br/>đăng ký route, middleware]
    BA --> MW[Middleware<br/>session, CSRF, khóa tài khoản, auth, admin, throttle]
    MW --> R[routes/web.php<br/>URL ứng với Controller nào]
    R --> FR[Form Request<br/>kiểm tra dữ liệu gửi lên]
    FR --> C[Controller<br/>nhận yêu cầu, truy vấn, gọi Service khi cần]
    C --> S[Service<br/>giỏ hàng, đặt hàng]
    C --> M[Model Eloquent, DB::table]
    S --> M
    M --> DB[(MySQL)]
    C --> V[View Blade<br/>layout + partial + component]
    V -->|HTML| B
    C -->|JSON cho fetch| B
```

| Tầng | Thư mục | Nhiệm vụ | Ví dụ trong dự án |
|---|---|---|---|
| Route | `routes/web.php` | Ánh xạ URL và phương thức HTTP tới hàm của Controller, gắn middleware | `GET /san-pham/{product:slug}` gọi `Client\ProductController::show` |
| Middleware | `app/Http/Middleware`, `bootstrap/app.php` | Chặn hoặc chuẩn bị yêu cầu trước khi tới Controller | `admin` chặn khách vào `/admin`; `EnsureUserIsActive` đăng xuất tài khoản bị khóa; `throttle:5,1,dang-nhap` giới hạn số lần gửi form đăng nhập |
| Form Request | `app/Http/Requests` | Chỉ gồm `rules()`, `messages()`: kiểm tra dữ liệu, sai thì quay lại form kèm lỗi tiếng Việt | `CheckoutRequest` bắt buộc tên, số điện thoại, địa chỉ, phương thức thanh toán |
| Controller | `app/Http/Controllers` | Nhận yêu cầu, đọc bộ lọc bằng `$request->query()` và `if`, truy vấn CSDL, gọi Service, trả view hoặc JSON | `Client\ProductController::listing` lọc và sắp xếp sản phẩm; `CheckoutController::store` gọi `OrderService::place()` trong `try/catch` |
| Service | `app/Services` | Chỉ 2 service cho nghiệp vụ dùng ở nhiều nơi: giỏ hàng trong session và đặt hàng, hủy đơn | `CartService` dùng ở trang giỏ, trang thanh toán, lúc đặt hàng |
| Model, Policy | `app/Models`, `app/Policies` | Bảng CSDL và quan hệ; mảng hằng như trạng thái đơn; hàm nhỏ như `finalPrice()`; quyền trên từng bản ghi trả về true hoặc false | `Order::STATUSES`, `Coupon::checkUsable()`, `OrderPolicy::view()` |
| View | `resources/views` | Dựng HTML từ dữ liệu Controller truyền vào | `client/products/show.blade.php` |
| CSS, JS | `public/css`, `public/js` | Trình bày; gợi ý tìm kiếm và thêm vào giỏ không tải lại trang | `cart.js` gửi form thêm vào giỏ bằng `fetch` |

VÌ SAO chia như vậy: mỗi tầng một việc. Phần lớn chức năng chỉ cần Route, Controller, View như Lab 7. Riêng giỏ hàng và đặt hàng dùng ở nhiều trang và đụng nhiều bảng nên tách thành Service, giống cách slide chương 4 cho controller nhận Service qua tham số.

## 3. Luồng 0: một yêu cầu đi từ trình duyệt tới CSDL rồi quay về

Ví dụ: khách mở `http://websitethoitrang.test:8080/san-pham/dam-lua-hai-day-dang-suong`.

### 3.1 Phía server

| Bước | File, hàm | Việc xảy ra |
|---|---|---|
| 1 | `public/.htaccess` | Apache chuyển mọi đường dẫn không phải file thật (không phải ảnh, CSS, JS) vào `public/index.php` |
| 2 | `public/index.php` | Nạp `vendor/autoload.php` của Composer (nạp luôn `app/helpers.php` nhờ khai báo `autoload.files` trong `composer.json`), tạo ứng dụng từ `bootstrap/app.php` |
| 3 | `bootstrap/app.php` | Khai báo file route; đặt tên ngắn `admin`, `active` cho middleware; gắn `EnsureUserIsActive` vào nhóm `web`; chỉ chỗ chuyển hướng khi chưa hoặc đã đăng nhập |
| 4 | `AppServiceProvider::boot()` | Chỉ một việc: link phân trang dùng class của Bootstrap 5 |
| 5 | Middleware nhóm `web` của Laravel | Giải mã cookie, mở session (lưu file), kiểm CSRF với yêu cầu POST, PUT, PATCH, DELETE; đổi `{product:slug}` thành model `Product` tìm theo cột `slug` (không có thì 404); rồi chạy `EnsureUserIsActive` |
| 6 | `routes/web.php` | Khớp `products.show` với `Client\ProductController::show`. Route khác có thể kèm middleware riêng: `auth`, `admin`, `throttle` |
| 7 | Form Request (nếu hàm nhận Form Request) | Chạy `rules()`. Sai thì: yêu cầu thường được chuyển về trang trước kèm lỗi và dữ liệu cũ; yêu cầu gửi bằng `fetch` kèm `Accept: application/json` nhận JSON 422 |
| 8 | `Client\ProductController::show` | Sản phẩm đã ẩn thì 404; nạp sẵn quan hệ bằng `load()`; đếm số sao bằng `GROUP BY rating`, tính điểm bằng `AVG`; lấy sản phẩm cùng danh mục, sản phẩm đã xem gần đây trong session; kiểm tra quyền viết đánh giá bằng `ReviewPolicy` |
| 9 | Model, `DB::table` › MySQL | Eloquent và Query Builder sinh câu SQL có tham số (chống SQL injection), trả về đối tượng PHP |
| 10 | `view('client.products.show', [...])` | Blade dựng trang: `@extends('layouts.app')` lấy khung chung; đầu layout tự lấy menu bằng `Category::menu()` và đếm giỏ từ `session('cart')`; `@include` các partial; `<x-product-card>` là component |
| 11 | Laravel | Lưu session, đặt cookie, gửi HTML về trình duyệt |

### 3.2 Phía trình duyệt

| Bước | File | Việc xảy ra |
|---|---|---|
| 1 | `layouts/app.blade.php`, phần `<head>` | `<title>`, `meta description`; tải CSS Bootstrap, Bootstrap Icons từ CDN qua `partials/vendor-styles`, rồi `css/app.css` của dự án |
| 2 | Phần thân trang | Header, menu điện thoại, khung thông báo `partials/flash` (alert Bootstrap đọc `session('success')`, `session('error')`...), nội dung trang, footer |
| 3 | Cuối `<body>` | Thẻ `<script>` đặt cuối trang như bài thực hành JavaScript, chạy theo thứ tự: Bootstrap từ CDN (`partials/vendor-scripts`) › `search.js` (mọi trang) › script riêng của trang qua `@stack('scripts')`: `cart.js` ở trang chi tiết sản phẩm, đồng hồ flash sale ở trang chủ, Chart.js và đoạn vẽ biểu đồ ở trang Tổng quan |
| 4 | Khi khách thao tác | Phần lớn thao tác là **form thường**: gửi lên server, server xử lý rồi chuyển trang kèm thông báo. Hỏi lại trước khi xóa, hủy bằng `onsubmit="return confirm('...')"`; bộ lọc tự gửi bằng `onchange="this.form.submit()"` |
| 5 | Hai chỗ dùng `fetch` | `search.js`: gõ vào ô tìm kiếm thì gọi `/api/tim-kiem/goi-y?q=...`, nhận JSON rồi dựng danh sách bằng `createElement`. `cart.js`: chặn việc gửi form Thêm vào giỏ, gửi chính form đó bằng `fetch` với `FormData`, nhận JSON `{message, count}` rồi cập nhật câu thông báo và số trên biểu tượng giỏ |

VÌ SAO giữ form thường: tắt JavaScript vẫn mua được hàng, và mỗi nút chỉ là một form có `@csrf`, `@method` như Lab 7, dễ giải thích. `fetch` chỉ dùng ở 2 chỗ cần trải nghiệm không tải lại trang.

## 4. Bản đồ thư mục

```text
WebsiteThoiTrang/
├── app/
│   ├── Http/
│   │   ├── Controllers/Auth/      Đăng nhập, đăng ký                                                             › phần 3
│   │   ├── Controllers/Client/    11 controller trang khách và API gợi ý tìm kiếm                                › phần 3
│   │   ├── Controllers/Admin/     10 controller trang quản trị, gồm biến thể và sao lưu                          › phần 3
│   │   ├── Middleware/            Chặn người không phải admin, đăng xuất tài khoản bị khóa                       › phần 3
│   │   └── Requests/              15 Form Request kiểm tra dữ liệu                                              › phần 3
│   ├── Models/                10 model; Order, Coupon có mảng hằng trạng thái, phương thức thanh toán, loại mã › phần 3
│   ├── Policies/              Quyền trên đơn hàng, đánh giá                                                     › phần 3
│   ├── Providers/             AppServiceProvider: phân trang kiểu Bootstrap                                     › phần 3
│   ├── Services/              CartService, OrderService                                                         › phần 3
│   └── helpers.php            format_vnd(), image_url(), upload_image(), unique_slug()...                       › phần 3
├── bootstrap/                 Khởi động ứng dụng, đăng ký middleware                                           › phần 3
├── config/                    Cấu hình; riêng của dự án là shop.php, home.php                                   › phần 3
├── database/                  bloomie.sql (dữ liệu mẫu chính thức), migrations, factories, seeders             › phần 3
├── lang/                      Câu thông báo tiếng Việt                                                          › phần 3
├── public/                    Thư mục web gốc: index.php, css/, js/, ảnh, favicon; uploads/ chứa ảnh tải lên   › phần 4
├── resources/views/           Toàn bộ giao diện Blade, 76 file                                                  › phần 4
├── routes/                    web.php: 78 route; console.php: lệnh artisan mẫu                                  › phần 3
├── storage/                   File sinh ra khi chạy: session, log, view đã biên dịch, bản sao lưu .sql         (không sửa tay)
├── tests/                     8 test PHPUnit của đề bài                                                         › phần 3
├── vendor/                    Thư viện Composer cài về                                                          (không sửa tay)
└── docs/                      Tài liệu từng giai đoạn, bộ đọc hiểu này, ảnh chụp màn hình
```

## 5. Quy ước trong code

| Quy ước | Ví dụ | VÌ SAO |
|---|---|---|
| URL tiếng Việt không dấu, tên route tiếng Anh | URL `/tai-khoan/don-hang`, tên `account.orders.index` | URL đẹp cho khách và tốt cho SEO; trong code luôn gọi `route('account.orders.index')` nên đổi URL không phải sửa view |
| Tên view theo đường dẫn, phân cách bằng dấu chấm | `client.products.show` là file `resources/views/client/products/show.blade.php` | Laravel tự tìm file theo tên |
| File Blade bắt đầu bằng `_` là mảnh ghép, được `@include` vào trang khác | `_form`, `_content`, `_items`, `_variants` | Nhìn tên biết ngay không phải một trang hoàn chỉnh |
| Component dùng dạng thẻ `<x-ten>` | `<x-product-card>` là `components/product-card.blade.php` | Một bản mẫu dùng ở nhiều trang |
| Form Request chỉ có `rules()`, `messages()`, rule viết dạng chuỗi | `'phone' => 'required\|regex:/^0[2-9]\d{8}$/'` | Giống bài kiểm tra dữ liệu của Lab 7 |
| Service báo lỗi bằng `throw new Exception('...')`, controller bắt bằng `try/catch` | `CheckoutController::store` bắt lỗi của `OrderService::place()` rồi `back()->withErrors(['cart' => ...])` | Giống cách bắt lỗi khi làm việc với PDO |
| Cột trạng thái không nằm trong `$fillable` | `orders.status`, `users.role` gán trực tiếp | Chặn mass assignment: người dùng không tự đổi được vai trò hay trạng thái |
| Tiền lưu số nguyên đồng, chỉ định dạng khi hiển thị | `350000` hiển thị `350.000₫` qua `format_vnd()` | Cộng trừ chính xác, sắp xếp được |
| JavaScript tìm phần tử bằng `id` | `#addToCartForm`, `#headerSearch`, `#placeOrderButton` | Giống `getElementById` của Lab 3 |
| CSS dùng biến màu và tên kiểu BEM | `--rose-deep`; `.product-card__name`, `.btn-bloom--outline` | Đổi màu một chỗ; tên class nói rõ thuộc khối nào |
| Chú thích đầu file ghi thành viên | `· [TV3]` | Bằng chứng phân công khi vấn đáp |

## 6. Cách đọc một mục file ở phần 3 và phần 4

| Trường | Ý nghĩa |
|---|---|
| **Vai trò** | File này để làm gì, nằm ở tầng nào |
| **Hàm chính** | Các hàm public hoặc phần chính của file, mỗi hàm một dòng |
| **Được gọi bởi** | File nào dùng tới file này: route, controller, view, JS... |
| **Gọi tới** | File này dùng những class, view, route, cấu hình nào của dự án |
| **Dữ liệu** | Với view: các biến nhận vào; với config: các khóa; với JS: các `id` bám vào |
| **Test** | Test nào chứng minh file này chạy đúng |
| **Luồng** | Xuất hiện trong luồng nào của phần 2 |
| **TV** | Thành viên phụ trách. File nhiều người sửa ghi "chính + bổ sung" |

## 7. Chỉ mục theo thành viên

Mỗi người đọc kỹ phần của mình trước khi vấn đáp; câu hỏi dự kiến ở [`07-cau-hoi-van-dap.md`](07-cau-hoi-van-dap.md).
Bản phân công đầy đủ của từng người, gồm nhiệm vụ đã làm, file phụ trách, cách tự kiểm tra và lộ trình đọc: [TV1](13-phan-cong-tv1-nen-tang-bao-mat.md), [TV2](14-phan-cong-tv2-giao-dien-trai-nghiem.md), [TV3](15-phan-cong-tv3-nghiep-vu-mua-hang.md), [TV4](16-phan-cong-tv4-quan-tri-thong-ke.md).

| Thành viên | Đọc trong phần 2 (luồng) | Đọc trong phần 3, 4 (file) |
|---|---|---|
| **TV1** Nền tảng, bảo mật | Luồng 0, 12, 13, 18, 19, 20, 21 | [Route](10-doc-hieu-file-backend.md#be-routes), [bootstrap](10-doc-hieu-file-backend.md#be-bootstrap), [middleware](10-doc-hieu-file-backend.md#be-middleware), [Form Request](10-doc-hieu-file-backend.md#be-requests), [LoginController, RegisterController, AccountController](10-doc-hieu-file-backend.md#be-controllers-auth), [model](10-doc-hieu-file-backend.md#be-models), [OrderPolicy](10-doc-hieu-file-backend.md#be-policies), [AppServiceProvider](10-doc-hieu-file-backend.md#be-provider), [helpers](10-doc-hieu-file-backend.md#be-helpers), [database](10-doc-hieu-file-backend.md#be-database), [lang](10-doc-hieu-file-backend.md#be-lang), [tests](10-doc-hieu-file-backend.md#be-tests), [layout gốc, partial flash, trang lỗi](11-doc-hieu-file-giao-dien.md#fe-layouts), [component input, alert](11-doc-hieu-file-giao-dien.md#fe-components) |
| **TV2** Giao diện, trải nghiệm khách | Luồng 1, 2, 3, 4, 11 | [Home, Product, Search, Contact, Page Controller](10-doc-hieu-file-backend.md#be-controllers-client), [`config/home.php`](10-doc-hieu-file-backend.md#be-config), [partials khách](11-doc-hieu-file-giao-dien.md#fe-partials), [component](11-doc-hieu-file-giao-dien.md#fe-components), [trang chủ, danh sách, chi tiết, trang tĩnh](11-doc-hieu-file-giao-dien.md#fe-client), [`app.css`](11-doc-hieu-file-giao-dien.md#fe-css), [`search.js`](11-doc-hieu-file-giao-dien.md#fe-search-js) |
| **TV3** Mua hàng | Luồng 5, 6, 7, 8, 9, 10 | [CartService, OrderService](10-doc-hieu-file-backend.md#be-services), [Cart, Checkout, Order, Wishlist, Review Controller](10-doc-hieu-file-backend.md#be-controllers-client), [ReviewPolicy](10-doc-hieu-file-backend.md#be-policies), [giỏ hàng, thanh toán, đơn của tôi, yêu thích](11-doc-hieu-file-giao-dien.md#fe-client), [`cart.js`](11-doc-hieu-file-giao-dien.md#fe-cart-js), `app.css` mục 29 tới 33 |
| **TV4** Quản trị, thống kê | Luồng 14, 15, 16, 17, 18, 20 | [10 controller quản trị, gồm biến thể và sao lưu](10-doc-hieu-file-backend.md#be-controllers-admin), [Form Request quản trị](10-doc-hieu-file-backend.md#be-requests), [`layouts/admin` và 27 view quản trị](11-doc-hieu-file-giao-dien.md#fe-admin), [`admin.css`](11-doc-hieu-file-giao-dien.md#fe-css) |

## 8. Muốn sửa X thì mở file nào

| Muốn | Mở file |
|---|---|
| Đổi tên, slogan, hotline, email, địa chỉ cửa hàng | `.env` (các biến `SHOP_*`), mặc định trong `config/shop.php` |
| Đổi ngưỡng miễn phí giao hàng, phí giao hàng | `.env`: `SHOP_FREE_SHIP_THRESHOLD`, `SHOP_SHIPPING_FEE` |
| Đổi tài khoản ngân hàng nhận chuyển khoản | `.env`: `SHOP_BANK_ID`, `SHOP_BANK_ACCOUNT`, `SHOP_BANK_NAME` |
| Đổi số sản phẩm mỗi trang, số lượng tối đa mỗi món | `config/shop.php`: `per_page`, `max_quantity_per_item` |
| Đổi chữ trên thanh thông báo | `config/shop.php`: `announcements` |
| Đổi ảnh hero, lookbook, ảnh Instagram, từ khóa tìm kiếm phổ biến | `config/home.php`; đặt ảnh thật vào `public/images/...` |
| Đổi bảng size | `config/shop.php`: `size_chart` |
| Đổi màu, phông, khoảng cách chung | `public/css/app.css`, mục 01 Tokens |
| Sửa header, menu, footer | `resources/views/partials/header.blade.php`, `mobile-menu`, `footer` |
| Sửa thẻ sản phẩm | `resources/views/components/product-card.blade.php`, CSS mục 21 |
| Sửa trang chủ | `resources/views/client/home.blade.php`, `Client\HomeController` |
| Sửa cách lọc, sắp xếp sản phẩm | `Client\ProductController`: hằng `SORTS`, `PRICE_RANGES`, hàm `listing()`; `client/products/_filters.blade.php` |
| Sửa quy tắc giỏ hàng, phí giao hàng | `app/Services/CartService.php` |
| Sửa điều kiện mã giảm giá | `app/Models/Coupon.php`, hàm `checkUsable()` |
| Sửa quy trình đặt hàng, hủy đơn | `app/Services/OrderService.php` |
| Sửa luồng trạng thái đơn | `app/Models/Order.php`, mảng `NEXT_STATUSES` |
| Thêm hoặc đổi thông báo lỗi tiếng Việt | `lang/vi/validation.php` (chung), hàm `messages()` của Form Request (riêng) |
| Thêm một trang mới | Route trong `routes/web.php` › hàm Controller › view trong `resources/views` |
| Thêm một cột vào bảng | Tạo migration mới bằng `php artisan make:migration`, thêm vào `$fillable` của model nếu cho phép gán hàng loạt |
| Đổi dữ liệu mẫu | Sửa trên trang quản trị rồi tạo bản sao lưu; hoặc sửa `database/seeders/*.php` rồi chạy `php artisan migrate:fresh --seed` trên CSDL thử |
| Sửa trang Tổng quan quản trị | `Admin\DashboardController`, `resources/views/admin/dashboard.blade.php` |
| Sửa form sản phẩm, biến thể quản trị | `Admin\ProductController`, `Admin\ProductVariantController`, `admin/products/_form.blade.php`, `_variants.blade.php` |
| Sửa sao lưu, phục hồi | `Admin\BackupController`, `resources/views/admin/backups/index.blade.php` |
| Sửa trang lỗi 404, 403... | `resources/views/errors/` |
