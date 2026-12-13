# Phân công TV1 · Nền tảng và bảo mật

> Tài liệu dành cho **TV1, trưởng nhóm**. Bạn giữ phần nền móng mà ba bạn còn lại xây lên trên: khởi tạo dự án, cơ sở dữ liệu, đăng nhập và phân quyền, khung giao diện, trang lỗi, kiểm thử, gộp nhánh và tài liệu.
> Mỗi nhiệm vụ ghi rõ mục tiêu, file, cách làm từng bước và kiến thức đã học dùng ở đó; cuối file là cách tự kiểm tra, câu vấn đáp, việc bàn giao còn lại và lộ trình đọc.
> Code theo bản sau Giai đoạn 8, ngày 16/10/2026. Ba bạn còn lại: [TV2 · Giao diện](14-phan-cong-tv2-giao-dien-trai-nghiem.md) · [TV3 · Mua hàng](15-phan-cong-tv3-nghiep-vu-mua-hang.md) · [TV4 · Quản trị](16-phan-cong-tv4-quan-tri-thong-ke.md).
> Bức tranh chung của cả dự án đọc ở [08-doc-hieu-tong-quan.md](08-doc-hieu-tong-quan.md).

## 1. Tóm tắt phần việc

Bạn dựng dự án Laravel trên Laragon và cấu hình để cả 4 máy chạy giống nhau, chữ tiếng Việt, giờ Việt Nam. Bạn thiết kế cơ sở dữ liệu: 14 migration, 10 model, factory, seeder và file dữ liệu mẫu chính thức `database/bloomie.sql`. Bạn làm đăng ký, đăng nhập, hồ sơ, đổi mật khẩu cùng các lớp bảo vệ: middleware `admin` và `active`, `OrderPolicy`, CSRF, chống gán hàng loạt, giới hạn số lần đăng nhập. Phía giao diện, bạn dựng khung `layouts/app`, thông báo flash, 2 component `<x-input>`, `<x-alert>` và 5 trang lỗi. Bạn còn giữ file route chung, cấu hình test, gộp nhánh của cả nhóm và viết README cùng phần lớn tài liệu.

| Mục | Số lượng |
|---|---|
| File phụ trách | 96 file, liệt kê ở [mục 4](#4-danh-sách-file-phụ-trách) |
| Route phụ trách | 8 route: `login`, `login.store`, `register`, `register.store`, `logout`, `account.edit`, `account.update`, `account.password`; ngoài ra bạn giữ file `routes/web.php` chứa cả 78 route |
| Luồng trong docs/09 | 6 luồng: [12](09-doc-hieu-luong-hoat-dong.md#luong-12), [13](09-doc-hieu-luong-hoat-dong.md#luong-13), [18](09-doc-hieu-luong-hoat-dong.md#luong-18) phần middleware, [19](09-doc-hieu-luong-hoat-dong.md#luong-19), [20](09-doc-hieu-luong-hoat-dong.md#luong-20) phần dữ liệu mẫu, [21](09-doc-hieu-luong-hoat-dong.md#luong-21); thêm Luồng 0 ở [docs/08 mục 3](08-doc-hieu-tong-quan.md#3-luồng-0-một-yêu-cầu-đi-từ-trình-duyệt-tới-csdl-rồi-quay-về) |
| Test của đề bài thuộc phần bạn | Không có test riêng: 8 test do TV2, TV3, TV4 viết, bạn chạy và tích hợp cả 8. Trong đó test 2 kiểm middleware `auth` chuyển người chưa đăng nhập tới trang đăng nhập, test 8 kiểm middleware `admin` của bạn chặn khách hàng bằng 403 |
| Câu vấn đáp | Câu 1 tới 5 trong [07-cau-hoi-van-dap.md](07-cau-hoi-van-dap.md#tv1--nền-tảng-và-bảo-mật) |

## 2. Nhiệm vụ đã làm qua các giai đoạn

| Giai đoạn | Nhiệm vụ | Kết quả chính |
|---|---|---|
| GĐ0 Khởi động | Tạo dự án, cấu hình môi trường, thiết kế CSDL và route | `.env.example`, múi giờ `Asia/Ho_Chi_Minh` trong `config/app.php`, `config/shop.php`, `app/helpers.php` với `format_vnd()`; ERD, use case, bảng route trong [docs/00](00-giai-doan-0-khoi-dong.md); kho Git với nhánh `main`, `dev` |
| GĐ1 Cơ sở dữ liệu | Migration, model, factory, seeder | 10 bảng nghiệp vụ và bảng `users` sửa thêm cột; 10 model; factory, seeder tiếng Việt; `image_url()` và ảnh thay thế `public/images/placeholder.svg`; từ điển dữ liệu trong [docs/01](01-giai-doan-1-csdl.md) |
| GĐ2 Nền tảng | Xác thực, phân quyền, khung giao diện | Đăng ký, đăng nhập, hồ sơ, đổi mật khẩu; `EnsureUserIsAdmin`, `EnsureUserIsActive`, `OrderPolicy`; khung `layouts/app`, `<x-input>`, `<x-alert>`, 5 trang lỗi; `lang/vi`; `brand_image()`, `versioned_asset()` |
| GĐ3 tới GĐ5 | Tích hợp phần của TV2, TV3, TV4 | Khai báo route tạm để menu không lỗi rồi thay dần bằng controller thật; review và gộp Pull Request vào `dev` |
| GĐ6 Hoàn thiện | Kiểm thử, chặn rủi ro test xóa CSDL thật | `phpunit.xml` chạy SQLite trong bộ nhớ, 3 dòng chặn đọc cấu hình đã cache; hướng dẫn bật OPcache trong [docs/06](06-giai-doan-6-hoan-thien.md#33-bật-opcache-trên-máy-laragon-khuyến-nghị-cho-cả-nhóm) |
| GĐ7 Bàn giao | Tài liệu bàn giao | `README.md`, [docs/07 bàn giao](07-giai-doan-7-ban-giao.md), tổng hợp [câu hỏi vấn đáp](07-cau-hoi-van-dap.md) |
| Đọc hiểu | Tài liệu đọc hiểu mã nguồn | [docs/08](08-doc-hieu-tong-quan.md): kiến trúc, Luồng 0, bản đồ thư mục, chỉ mục theo thành viên |
| GĐ 8.0 | Mốc Git và quy tắc | Commit mốc `14efdda` trên `main`, làm Giai đoạn 8 trên nhánh riêng `don-gian-hoa`, sau 8.9 xóa nhánh này và commit thẳng vào `main`; mục "Quy tắc Giai đoạn 8" trong `CLAUDE.md`, `AGENTS.md` |
| GĐ 8.1 | Dữ liệu bằng file `.sql` | Sao lưu CSDL cũ trước; xuất `database/bloomie.sql` từ CSDL tạm bằng `mysqldump`; README hướng dẫn Import |
| GĐ 8.2 | Bộ test | 242 test trong 33 file còn 8 test của đề bài trong 5 file |
| GĐ 8.3 | Thư viện qua CDN | `partials/vendor-styles`, `partials/vendor-scripts` chỉ còn phông chữ, Bootstrap, Bootstrap Icons; thẻ script chuyển xuống cuối `<body>`; bỏ trang xem trước lỗi `/xem-trang-loi` |
| GĐ 8.4 | Model và dữ liệu mẫu | Xóa thư mục `app/Enums`, thay bằng mảng hằng như `Order::STATUSES`, `Coupon::TYPES`; accessor thành hàm thường như `finalPrice()`, `label()`; bỏ trait `HasSlug`, `preventLazyLoading`; seeder viết lại kiểu Lab 6 |
| GĐ 8.5 | Thông báo | Xóa file `app.js` (đối tượng `window.Bloomie`, toast, hộp xác nhận tự dựng) và partial toast; thêm `partials/flash` dùng alert của Bootstrap |
| GĐ 8.6 | Form Request, đăng nhập, phân quyền | 4 Form Request của bạn bỏ `RateLimiter`, `prepareForValidation()`, `Password::min()`, `Rule::unique()`, `$errorBag`, chỉ còn `rules()` dạng chuỗi; giới hạn đăng nhập bằng `throttle:5,1,dang-nhap`; `OrderPolicy` trả true, false và controller gọi `abort_unless`; bỏ View Composer, `layouts/app` tự tính `$menuCategories`, `$cartCount` |
| GĐ 8.7 | Ảnh tải lên | `image_url()` đổi theo cách lưu ảnh mới vào `public/uploads` (hàm tải ảnh do TV4 viết); bỏ `storage:link` khỏi `composer setup` và README |
| GĐ 8.8 | README | Mục "Sao lưu và phục hồi" hướng dẫn 3 cách; trang sao lưu do TV4 làm |
| GĐ 8.9 | Dọn dẹp, tài liệu | Chạy Pint, tìm từ khóa lần cuối; viết lại README, docs/00, docs/01, docs/07, docs/08; thêm [docs/12](12-giai-doan-8-don-gian-hoa.md) |

## 3. Giải thích từng nhiệm vụ

### 3.1 Khởi tạo dự án và cấu hình chung

- **Mục tiêu:** ai clone dự án về máy có Laragon cũng chạy được giống nhau; thông báo tiếng Việt; giờ đặt đơn đúng giờ Việt Nam.
- **File:** `.env.example`, `config/app.php`, `config/shop.php`, `composer.json`, `app/helpers.php`, `app/Providers/AppServiceProvider.php`.
- **Cách làm:**
  1. `.env.example` đặt sẵn `APP_LOCALE=vi`, `APP_FAKER_LOCALE=vi_VN`, `DB_DATABASE=websitethoitrang`, `DB_COLLATION=utf8mb4_unicode_ci`, `SESSION_DRIVER=file`, `CACHE_STORE=file`, `QUEUE_CONNECTION=sync` và các biến `SHOP_*`. Mỗi người chép thành `.env`; file `.env` không đưa lên Git.
  2. `config/app.php` chỉ đổi một chỗ: `'timezone' => 'Asia/Ho_Chi_Minh'`.
  3. `config/shop.php` gom mọi `env('SHOP_*')`, code chỉ gọi `config('shop.hotline')`. Lý do: sau `php artisan config:cache`, lời gọi `env()` nằm ngoài thư mục `config` trả về `null`. Bạn tạo file và giữ các khóa chung `name`, `slogan`, `hotline`, `email`, `address`, `team`, `socials`; khóa `per_page`, `announcements`, `size_chart` do TV2 dùng; `free_ship_threshold`, `shipping_fee`, `max_quantity_per_item`, `bank` do TV3 dùng.
  4. `composer.json` khai báo `"files": ["app/helpers.php"]` trong `autoload`, nên hàm trong file này gọi được ở mọi nơi, kể cả Blade. Mỗi hàm bọc trong `function_exists()` để không lỗi khai báo trùng.
  5. Hàm của bạn trong `app/helpers.php`: `format_vnd()` đổi `350000` thành `350.000₫` bằng `number_format()`; `discount_percent()` tính phần trăm giảm; `image_url()` đổi giá trị cột ảnh thành URL (trống thì ảnh thay thế, link `http` giữ nguyên, còn lại `asset()`); `brand_image()` dùng ảnh thật nếu có file, chưa có thì ảnh picsum; `versioned_asset()` gắn `?v=` theo giờ sửa file để trình duyệt không dùng CSS cũ; `active_class()` tô đậm menu đang mở. Ba hàm `upload_image()`, `unique_slug()`, `delete_uploaded_image()` do TV4 thêm.
  6. `AppServiceProvider` chỉ còn `Paginator::useBootstrapFive()` để link phân trang dùng class của Bootstrap.
- **Kiến thức đã học:** tự định nghĩa hàm `function tenHam($thamso)` như Lab 1, bên trong gọi hàm có sẵn của PHP như `number_format()`, `filemtime()`; cấu trúc thư mục dự án Laravel (đề cương mục 4.1.4).
- **Đọc thêm:** [helpers](10-doc-hieu-file-backend.md#be-helpers) · [config](10-doc-hieu-file-backend.md#be-config) · [config/shop.php](10-doc-hieu-file-backend.md#be-config-shop) · [AppServiceProvider](10-doc-hieu-file-backend.md#be-provider) · [file ở thư mục gốc](10-doc-hieu-file-backend.md#be-root).

### 3.2 File route chung và cấu hình middleware

- **Mục tiêu:** một file route duy nhất, đặt tên rõ ràng, nhóm theo quyền, để cả nhóm luôn gọi `route()` thay vì viết cứng URL.
- **File:** `routes/web.php`, `bootstrap/app.php`.
- **Cách làm:**
  1. Quy ước: URL tiếng Việt không dấu như `/dang-nhap`, `/tai-khoan/don-hang`; tên route tiếng Anh như `login`, `account.orders.index`. Bảng đủ 78 route ở [docs/00 mục 7](00-giai-doan-0-khoi-dong.md#7-bảng-toàn-bộ-routes).
  2. Nhóm theo middleware: `Route::middleware('guest')->group(...)` cho đăng nhập, đăng ký; `Route::middleware('auth')->group(...)` cho tài khoản, thanh toán, đơn hàng, yêu thích, đánh giá; `Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])` cho trang quản trị.
  3. Ràng buộc tham số: `whereNumber('variant')` ở `cart.update`, `cart.destroy` để `/gio-hang/ma-giam-gia` không bị hiểu là `{variant}`; `where('file', '[A-Za-z0-9_-]+\.sql')` ở 3 route sao lưu để tên file không chứa được `../`.
  4. Route model binding: `{product:slug}`, `{category:slug}` tìm theo cột `slug`; `{order:code}` tìm đơn theo mã nên người khác không đoán được số đơn.
  5. Giới hạn tần suất có tên bộ đếm riêng ở tham số thứ ba: `throttle:5,1,dang-nhap` cho `login.store`, `throttle:5,1,lien-he` cho `contact.store`, `throttle:60,1,tim-kiem` cho `api.search.suggest`, `throttle:10,1,ma-giam-gia` cho `coupon.apply`. Thiếu tên thì mọi route có `throttle` dùng chung một bộ đếm theo IP.
  6. `logout` là route `POST` có CSRF chứ không phải link GET.
  7. `bootstrap/app.php` thay cho file `Kernel.php` đã bỏ từ Laravel 11: `$middleware->alias([...])` đặt tên `admin`, `active`; `$middleware->web(append: [EnsureUserIsActive::class])` để kiểm tra tài khoản bị khóa ở mọi request; `redirectGuestsTo()` đưa người chưa đăng nhập về `login`, `redirectUsersTo()` đưa người đã đăng nhập về `home`. Phần `withExceptions` để trống: trang thường nhận trang lỗi riêng, request `fetch` gửi kèm `Accept: application/json` nhận JSON.
  8. Route của từng mảng được giải thích trong file của người phụ trách: [TV2](14-phan-cong-tv2-giao-dien-trai-nghiem.md), [TV3](15-phan-cong-tv3-nghiep-vu-mua-hang.md), [TV4](16-phan-cong-tv4-quan-tri-thong-ke.md).
- **Kiến thức đã học:** Lab 7 bài 1 (route có tham số, `whereNumber`, `where` với regex, `prefix`, route có tên); Lab 7 bài 2 (`Route::resource`); Lab 7 bài 6 (route model binding); slide chương 4 mục Middleware: cấu hình tập trung ở `bootstrap/app.php` qua `withMiddleware()`.
- **Đọc thêm:** [routes/web.php](10-doc-hieu-file-backend.md#be-routes-web) · [bootstrap/app.php](10-doc-hieu-file-backend.md#be-bootstrap-app) · [Luồng 0](08-doc-hieu-tong-quan.md#3-luồng-0-một-yêu-cầu-đi-từ-trình-duyệt-tới-csdl-rồi-quay-về).

### 3.3 Cơ sở dữ liệu: migration, model, mảng hằng

- **Mục tiêu:** bảng và khóa ngoại đúng nghiệp vụ; model gọn, chỉ dùng cú pháp đã học, để cả nhóm gọi chung.
- **File:** 14 file trong `database/migrations` (file thứ 14 thêm cột `orders.checkout_token` ngày 13/12/2026), 10 file trong `app/Models`.
- **Cách làm:**
  1. Migration nghiệp vụ đánh số `2026_10_14_000001` tới `000010` theo thứ tự khóa ngoại, vì Laravel chạy theo thứ tự tên file: bảng được tham chiếu phải tạo trước. File `users` mặc định được sửa thêm `phone`, `address`, `role` (ENUM `customer`, `admin`), `is_active`.
  2. Tiền lưu `DECIMAL(12,0)` để không lệch như FLOAT; tồn kho theo từng biến thể size, màu; `order_items` lưu bản chụp tên, size, màu, ảnh, giá lúc mua.
  3. Khóa ngoại chọn theo nghiệp vụ: `cascadeOnDelete` cho ảnh, biến thể, đánh giá; `restrictOnDelete` cho danh mục còn sản phẩm, khách còn đơn; `nullOnDelete` cho mã giảm giá của đơn và biến thể của dòng đơn. Lý do từng khóa ở [docs/00](00-giai-doan-0-khoi-dong.md#quy-tắc-khóa-ngoại-giải-thích-để-vấn-đáp).
  4. `$fillable` liệt kê cột được gán hàng loạt. Cột trạng thái `users.role`, `users.is_active`, `orders.status`, `orders.is_paid`, `coupons.used_count`, `reviews.is_visible`, `contacts.is_read` cố ý không có, chỉ gán trực tiếp rồi `save()`. `casts()` đổi tiền thành `integer`, cờ thành `boolean`, `password` thành `hashed`.
  5. Quan hệ `hasMany`, `belongsTo`, kể cả danh mục tự tham chiếu `parent()`, `children()`.
  6. Mảng hằng thay cho enum: `Order::STATUSES` (nhãn, class badge, icon của 5 trạng thái), `Order::FLOW`, `Order::NEXT_STATUSES`, `Order::PAYMENT_METHODS`, `Coupon::TYPES`, `ProductVariant::SIZES`. Cột trong CSDL vẫn lưu chuỗi như `'pending'`.
  7. Hàm của bạn trong model: `$user->isAdmin()`; `$order->statusLabel()`, `paymentLabel()`, `canChangeTo($status)` chỉ gọi `in_array` trên `NEXT_STATUSES`; `Order::generateCode()` ghép `'BL'.date('ymd')` với 5 ký tự ngẫu nhiên; `Category::menu()`; các hàm hiển thị đổi từ accessor ở GĐ 8.4 như `finalPrice()`, `thumbnailUrl()`, `label()`, `lineTotal()`. Hàm nghiệp vụ thêm sau thuộc TV3 như `Coupon::checkUsable()`, `$order->qrUrl()`, và TV4 như `Order::pendingCount()`, `Contact::unreadCount()`.
- **Kiến thức đã học:** Lab 6 bài 4 (model, migration, Eloquent), bài 9 (thêm cột bằng migration mới); đề cương mục 4.3.1, 4.3.2; lớp, hằng, `static` của PHP hướng đối tượng (đề cương mục 2.1).
- **Đọc thêm:** [ERD](00-giai-doan-0-khoi-dong.md#5-erd--sơ-đồ-thực-thể-mermaid) · [quyết định thiết kế](01-giai-doan-1-csdl.md#4-quyết-định-thiết-kế-chuẩn-bị-vấn-đáp) · [từ điển dữ liệu](01-giai-doan-1-csdl.md#7-từ-điển-dữ-liệu) · [model](10-doc-hieu-file-backend.md#be-models) · [mảng hằng](10-doc-hieu-file-backend.md#be-model-constants).

### 3.4 Dữ liệu mẫu: file `bloomie.sql`, factory, seeder

- **Mục tiêu:** mọi máy có cùng một bộ dữ liệu để demo và chụp ảnh; vẫn sinh được dữ liệu thử theo cách của Lab 6.
- **File:** `database/bloomie.sql`, 10 file trong `database/factories`, 9 file trong `database/seeders`.
- **Cách làm:**
  1. `bloomie.sql` xuất bằng `mysqldump` ở GĐ 8.1 từ một CSDL tạm: 19 bảng, mỗi bảng có `DROP TABLE IF EXISTS`, `CREATE TABLE` và một câu `INSERT` cho mỗi dòng; không có `CREATE DATABASE`, `USE`; có sẵn bảng `migrations` nên sau khi Import thì `php artisan migrate` báo không còn gì để chạy. File này đóng băng, không xuất lại.
  2. Cách nạp: tạo CSDL `websitethoitrang` bảng mã `utf8mb4_unicode_ci`, chọn CSDL đó rồi Import bằng HeidiSQL, phpMyAdmin hoặc lệnh `mysql` ([README](../README.md#cài-đặt-trên-laragon)).
  3. Nội dung: 11 tài khoản gồm `admin@bloomie.test`, `khach@bloomie.test` (mật khẩu `12345678`); 31 danh mục, 40 sản phẩm, 286 biến thể, 128 ảnh, 49 đơn, 30 đánh giá, 23 lượt yêu thích, 6 liên hệ, 3 mã giảm giá dùng tới hết 31/12/2027. Ngày tháng cố định theo ngày xuất 16/10/2026; câu SQL dời ngày ở [README](../README.md#tài-khoản-và-dữ-liệu-mẫu).
  4. Factory sinh dữ liệu giả cho 8 test và seeder; chỉ còn 3 state `UserFactory::admin()`, `OrderFactory::completed()`, `OrderItemFactory::forVariant()`.
  5. `DatabaseSeeder::run()` gọi 8 seeder theo thứ tự bảng được tham chiếu trước: `UserSeeder`, `CategorySeeder`, `ProductSeeder`, `CouponSeeder`, `OrderSeeder`, `ReviewSeeder`, `WishlistSeeder`, `ContactSeeder`. Mỗi seeder viết kiểu Lab 6: mảng cố định, `foreach`, `create()`, `factory()->count()`; cột ngoài `$fillable` gán trực tiếp rồi `save()`; ảnh là link picsum.
  6. `php artisan migrate:fresh --seed` xóa sạch mọi bảng rồi tạo lại, nên chỉ chạy trên CSDL thử, không chạy vào CSDL nhóm đang dùng. Seeder dùng `rand()` nên mỗi lần chạy số đơn, số đánh giá hơi khác `bloomie.sql`.
- **Kiến thức đã học:** đề cương mục 3.1.4 (sao lưu và phục hồi dữ liệu bằng file SQL), mục 4.3.3 (seeder, factory); Lab 6 bài 4 (factory, seed dữ liệu mẫu), bài 9 (seed lại dữ liệu).
- **Đọc thêm:** [Luồng 20](09-doc-hieu-luong-hoat-dong.md#luong-20) · [bloomie.sql](10-doc-hieu-file-backend.md#be-bloomie-sql) · [migration, factory, seeder](10-doc-hieu-file-backend.md#be-database) · [số liệu dữ liệu mẫu](01-giai-doan-1-csdl.md#5-dữ-liệu-mẫu).

### 3.5 Đăng ký, đăng nhập, đăng xuất

- **Mục tiêu:** đăng nhập an toàn: chặn dò mật khẩu, chống chiếm phiên, chặn tài khoản bị khóa; xong thì đưa người dùng về đúng trang đang định vào.
- **File:** `app/Http/Controllers/Auth/LoginController.php`, `app/Http/Controllers/Auth/RegisterController.php`, `app/Http/Requests/Auth/LoginRequest.php`, `app/Http/Requests/Auth/RegisterRequest.php`, `resources/views/auth/login.blade.php`, `resources/views/auth/register.blade.php`, `lang/vi/auth.php`.
- **Cách làm:**
  1. Form Request là lớp kiểm tra dữ liệu form trước khi vào controller. `LoginRequest::rules()` chỉ yêu cầu `email` đúng dạng email và có `password`.
  2. `LoginController::store()` gọi `Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))`: hàm này băm mật khẩu vừa nhập rồi so với chuỗi bcrypt trong CSDL; tham số thứ hai là ô "Ghi nhớ đăng nhập". Sai thì `back()->withErrors(['email' => __('auth.failed')])->onlyInput('email', 'remember')`.
  3. Đúng mật khẩu nhưng `is_active` là `false` thì `Auth::logout()` ngay và báo `__('auth.inactive')`.
  4. Hợp lệ thì `$request->session()->regenerate()` cấp mã phiên mới, chống session fixation; `redirect()->intended()` về trang định vào trước đó, không có thì quản trị viên vào `admin.dashboard`, khách về `home`, kèm flash "Chào mừng ... quay lại Bloomie!".
  5. Route `login.store` có `throttle:5,1,dang-nhap`: lần gửi thứ 6 trong 1 phút nhận trang `errors/429`.
  6. Đăng ký: `RegisterRequest` kiểm `unique:users,email`, số điện thoại `regex:/^0[2-9]\d{8}$/`, mật khẩu `min:8|confirmed`; `RegisterController::store()` gọi `User::create($request->validated())`, `Auth::login($user)`, `regenerate()`. `role`, `is_active` không nằm trong `rules()` lẫn `$fillable` nên gửi lén `role=admin` cũng vô ích; cast `hashed` tự băm mật khẩu.
  7. Đăng xuất `LoginController::destroy()`: `Auth::logout()`, `invalidate()` xóa sạch session, `regenerateToken()` tạo CSRF token mới.
  8. Câu lỗi tiếng Việt lấy từ `lang/vi/auth.php` và `lang/vi/validation.php` (mảng `custom`, `attributes`), nên 4 Form Request của bạn không cần hàm `messages()`.
- **Kiến thức đã học:** Lab 1 bài 13 (form đăng nhập, lưu trạng thái vào session), bài 14 (cookie ghi nhớ); slide chương 4 mục Authentication, Validation, Form Request; Lab 7 bài 5 (CSRF, kiểm tra dữ liệu); đề cương mục 4.4.1, 4.4.3.
- **Đọc thêm:** [Luồng 12](09-doc-hieu-luong-hoat-dong.md#luong-12) · [controller xác thực](10-doc-hieu-file-backend.md#be-controllers-auth) · [Form Request](10-doc-hieu-file-backend.md#be-requests) · [trang đăng nhập, đăng ký](11-doc-hieu-file-giao-dien.md#fe-auth) · [lang](10-doc-hieu-file-backend.md#be-lang).

### 3.6 Hồ sơ cá nhân và đổi mật khẩu

- **Mục tiêu:** khách tự sửa họ tên, email, số điện thoại, địa chỉ giao hàng và đổi mật khẩu an toàn.
- **File:** `app/Http/Controllers/Client/AccountController.php`, `app/Http/Requests/Client/UpdateProfileRequest.php`, `app/Http/Requests/Client/UpdatePasswordRequest.php`, `resources/views/client/account/edit.blade.php`, `resources/views/partials/account-nav.blade.php`.
- **Cách làm:**
  1. 3 route trong nhóm `auth`: `account.edit` mở trang, `account.update` lưu hồ sơ, `account.password` đổi mật khẩu. Hai form dùng `@method('PUT')`.
  2. `UpdateProfileRequest` viết rule dạng chuỗi `'unique:users,email,'.$this->user()->id`: giữ nguyên email của chính mình vẫn hợp lệ, trùng email tài khoản khác thì báo lỗi.
  3. `UpdatePasswordRequest` dùng rule có sẵn `current_password` để bắt nhập đúng mật khẩu cũ; mật khẩu mới `min:8|confirmed|different:current_password`.
  4. `AccountController::update()` gọi `$request->user()->update($request->validated())`; `updatePassword()` gán mật khẩu thường, cast `hashed` của `User` tự băm.
  5. Hai form trên cùng trang dùng tên ô khác nhau, nên `<x-input>` hiện lỗi đúng ô của form vừa gửi mà không cần túi lỗi riêng.
  6. `partials/account-nav` là menu Hồ sơ, Đơn hàng, Yêu thích, Đăng xuất; `active_class()` tô đậm mục đang mở.
- **Kiến thức đã học:** Lab 7 bài 5 (`@method('PUT')`, kiểm tra dữ liệu, hiện lỗi dưới ô); Lab 6 bài 8 (rule `unique`, flash sau khi lưu).
- **Đọc thêm:** [Luồng 13](09-doc-hieu-luong-hoat-dong.md#luong-13) · [AccountController](10-doc-hieu-file-backend.md#be-account-controller) · [trang tài khoản](11-doc-hieu-file-giao-dien.md#fe-client).

### 3.7 Phân quyền: middleware và policy

- **Mục tiêu:** chặn theo vai trò cho cả khu vực quản trị, chặn theo từng bản ghi cho đơn hàng, đăng xuất ngay tài khoản bị khóa.
- **File:** `app/Http/Middleware/EnsureUserIsAdmin.php`, `app/Http/Middleware/EnsureUserIsActive.php`, `app/Policies/OrderPolicy.php`, `bootstrap/app.php`.
- **Cách làm:**
  1. Middleware là lớp lọc request trước khi tới controller. `EnsureUserIsAdmin::handle()`: người dùng không phải quản trị (`! $user->isAdmin()`) thì `abort(403, 'Khu vực này chỉ dành cho quản trị viên.')`. Middleware này luôn đứng sau `auth`.
  2. `EnsureUserIsActive::handle()` chạy ở mọi request nhóm web: tài khoản bị khóa thì `Auth::logout()`, `invalidate()`, `regenerateToken()`; request `fetch` (`expectsJson()`) nhận JSON 401 có khóa `message`, trang thường chuyển về `login` kèm flash `error`.
  3. Policy kiểm tra quyền trên từng bản ghi. `OrderPolicy::view()` trả true khi `$order->user_id === $user->id`; `OrderPolicy::cancel()` thêm điều kiện `status === 'pending'` và chưa thanh toán (`! $order->is_paid`), vì hủy đơn đã chuyển khoản phải qua nhân viên để hoàn tiền. Laravel tự tìm policy theo tên model, không cần đăng ký.
  4. Controller của TV3 gọi `abort_unless($request->user()->can('view', $order), 403)`; Blade dùng `@can('cancel', $order)` để chỉ hiện form hủy khi được phép. `ReviewPolicy` của TV3 viết theo cùng mẫu.
- **Kiến thức đã học:** slide chương 4 mục Middleware (ví dụ `CheckAdmin`, nhóm `auth`, `admin`) và mục Authentication, Authorization (Gate, Policy); đề cương mục 4.4.2, 4.4.3.
- **Đọc thêm:** [Luồng 18](09-doc-hieu-luong-hoat-dong.md#luong-18) · [middleware](10-doc-hieu-file-backend.md#be-middleware) · [policy](10-doc-hieu-file-backend.md#be-policies).

### 3.8 Khung giao diện, thông báo, component, trang lỗi

- **Mục tiêu:** mọi trang khách dùng chung một khung; thông báo sau thao tác, ô nhập, hộp cảnh báo viết một lần dùng mọi nơi; lỗi hiện trang tiếng Việt thay vì trang mặc định.
- **File:** `resources/views/layouts/app.blade.php`, `resources/views/partials/flash.blade.php`, `resources/views/partials/vendor-styles.blade.php`, `resources/views/partials/vendor-scripts.blade.php`, `resources/views/components/input.blade.php`, `resources/views/components/alert.blade.php`, 6 file trong `resources/views/errors`.
- **Cách làm:**
  1. `layouts/app`: khối `@php` đầu file tính `$menuCategories = \App\Models\Category::menu()` và `$cartCount = array_sum(session('cart', []))` cho header, footer, menu điện thoại; chỗ trống `@yield('title')`, `@yield('meta_description')`, `@yield('content')`; `@stack('meta')`, `@stack('styles')`, `@stack('scripts')`. Thẻ script đặt cuối `<body>`, không `defer`, theo thứ tự `vendor-scripts`, `js/search.js`, `@stack('scripts')`. Phần nhìn của header, footer, CSS do TV2 làm.
  2. `partials/flash` duyệt 4 loại `success`, `error`, `warning`, `info`; có `session($type)` thì in hộp `alert alert-{màu} alert-dismissible fade show`, nút X dùng `data-bs-dismiss="alert"`. Controller nào cũng chỉ cần `->with('success', 'Nội dung')`.
  3. `<x-input>` có nhãn, giữ giá trị cũ bằng `old()` (riêng mật khẩu không điền lại), hiện câu lỗi `$errors->first()` ngay dưới ô và thêm class `is-invalid`. Form của cả 4 người dùng component này.
  4. `<x-alert type="warning">` là hộp thông báo đặt cố định trong trang, 4 loại `success`, `error`, `warning`, `info`.
  5. `vendor-styles`, `vendor-scripts` nạp qua CDN, ghim đúng phiên bản: Bootstrap 5.3.8, Bootstrap Icons 1.13.1, phông Google Fonts.
  6. `errors/layout` là khung riêng, **không** kế thừa `layouts.app` vì layout đó truy vấn CSDL: trang 500 vẫn hiện được khi CSDL hỏng. `errors/403` hiện lý do truyền vào `abort(403, '...')` và thay câu tiếng Anh mặc định; `errors/419` có nút quay lại trang trước; `errors/429` đọc header `Retry-After` để nói số giây phải chờ; `errors/500` chỉ hiện khi `APP_DEBUG=false`.
- **Kiến thức đã học:** Lab 7 bài 3 (layout, partial, stack, flash `session('success')`); Lab 7 bài 4 (component `<x-alert>`, `<x-input>`); Lab 6 bài 6 và bài 10 (layout, component, partial).
- **Đọc thêm:** [Luồng 19](09-doc-hieu-luong-hoat-dong.md#luong-19) · [layout](11-doc-hieu-file-giao-dien.md#fe-layouts) · [partial](11-doc-hieu-file-giao-dien.md#fe-partials) · [component](11-doc-hieu-file-giao-dien.md#fe-components) · [`<x-input>`](11-doc-hieu-file-giao-dien.md#fe-input) · [trang lỗi](11-doc-hieu-file-giao-dien.md#fe-errors).

### 3.9 Bảo mật chung của website

- **Mục tiêu:** chặn các lỗi bảo mật web phổ biến (đề cương mục 4.6.3), mỗi lỗi chỉ ra được dòng code chặn.
- **File:** nằm rải ở các file trên; bảng dưới chỉ nơi cần mở.
- **Cách làm:**

  | Nguy cơ | Cách chặn | Mở ở đâu |
  |---|---|---|
  | CSRF: trang khác giả form gửi thay người dùng | Mọi form POST, PUT, PATCH, DELETE có `@csrf`; thiếu hoặc sai token nhận trang 419. `cart.js` gửi `new FormData(form)` nên đã có ô `_token` | `resources/views/auth/login.blade.php`, `resources/views/errors/419.blade.php` |
  | XSS: chèn mã JavaScript vào trang | `{{ }}` của Blade tự escape ký tự HTML; `search.js` gán chữ bằng `textContent` | Mọi view; `public/js/search.js` |
  | SQL injection | Eloquent, Query Builder dùng prepared statement; chỗ viết `whereRaw` truyền giá trị bằng dấu `?` | Các controller có `whereRaw` |
  | Mass assignment: gửi lén cột không cho phép | `$request->validated()` chỉ giữ trường có trong `rules()`; `$fillable` không có cột trạng thái | `app/Models/User.php`, `app/Http/Requests/Auth/RegisterRequest.php` |
  | Session fixation: kẻ xấu cài sẵn mã phiên | `regenerate()` sau khi đăng nhập; `invalidate()`, `regenerateToken()` khi đăng xuất | `LoginController::store()`, `LoginController::destroy()` |
  | Dò mật khẩu | `throttle:5,1,dang-nhap` | `routes/web.php`, route `login.store` |
  | Lộ mật khẩu | Cast `hashed` băm bcrypt; `$hidden` ẩn `password`, `remember_token` | `app/Models/User.php` |
  | Xem đơn của người khác | URL dùng mã đơn; `OrderPolicy::view()` trả 403 | `app/Policies/OrderPolicy.php` |

- **Kiến thức đã học:** Lab 4 bài 10 (Prepared Statement chống SQL injection); Lab 4 bài 7 (`htmlspecialchars` khi in dữ liệu); Lab 7 bài 5 (CSRF); slide chương 4 (mã hóa mật khẩu bằng bcrypt).
- **Đọc thêm:** [câu 5](07-cau-hoi-van-dap.md#câu-5-mass-assignment-là-gì-dự-án-chặn-xss-sql-injection-csrf-ra-sao) · [quy ước trong code](08-doc-hieu-tong-quan.md#5-quy-ước-trong-code).

### 3.10 Kiểm thử, gộp nhánh và tài liệu

- **Mục tiêu:** 8 test của đề bài luôn đạt; test không bao giờ chạm dữ liệu MySQL thật; nhánh `main` luôn chạy được; tài liệu khớp code.
- **File:** `phpunit.xml`, `tests/TestCase.php`, `README.md`, tài liệu trong `docs`, `CLAUDE.md`, `AGENTS.md`.
- **Cách làm:**
  1. `phpunit.xml` chỉ có bộ test `Feature`, chạy SQLite trong bộ nhớ (`DB_CONNECTION=sqlite`, `DB_DATABASE=:memory:`), session và cache dạng mảng, `BCRYPT_ROUNDS=4` cho nhanh.
  2. Ba biến `APP_CONFIG_CACHE`, `APP_ROUTES_CACHE`, `APP_EVENTS_CACHE` trỏ tới file không tồn tại: nếu test đọc cấu hình đã cache bằng `php artisan optimize`, test sẽ dùng MySQL thật và `RefreshDatabase` xóa sạch dữ liệu.
  3. 8 test do TV2, TV3, TV4 viết ([danh sách ở mục 4](#4-danh-sách-file-phụ-trách)); bạn chạy `php artisan test` trước mỗi lần gộp nhánh và xử lý khi có test đỏ.
  4. Git: `main` là bản nộp, `dev` để tích hợp, mỗi chức năng một nhánh `feature/<tên>-<chức-năng>`; bạn review Pull Request rồi gộp vào `dev` ([docs/00 mục 8](00-giai-doan-0-khoi-dong.md#8-quy-trình-git-của-nhóm)). Giai đoạn 8 làm từ mốc `14efdda`; nhánh riêng `don-gian-hoa` đã xóa, thay đổi được commit thẳng vào `main`.
  5. Tài liệu: README, docs/00, docs/01, docs/07 (tổng hợp), docs/08, docs/12; giữ mục "Quy tắc Giai đoạn 8" trong `CLAUDE.md`, `AGENTS.md` để công cụ AI không đưa lại kỹ thuật đã bỏ.
- **Kiến thức đã học:** Lab 6 bài 11 (PHPUnit, `php artisan test`).
- **Đọc thêm:** [Luồng 21](09-doc-hieu-luong-hoat-dong.md#luong-21) · [tests](10-doc-hieu-file-backend.md#be-tests) · [README mục Kiểm thử](../README.md#kiểm-thử) · [chặn test xóa nhầm CSDL](06-giai-doan-6-hoan-thien.md#32-chặn-test-xóa-nhầm-csdl-thật).

## 4. Danh sách file phụ trách

**Route, cấu hình, khởi động** · 8 file

| File | Vai trò | Đọc chi tiết |
|---|---|---|
| `routes/web.php` | 78 route của cả nhóm; bạn giữ cấu trúc, tên, nhóm middleware và 8 route xác thực, tài khoản | [be-routes-web](10-doc-hieu-file-backend.md#be-routes-web) |
| `bootstrap/app.php` | Đặt tên middleware, gắn `EnsureUserIsActive` vào nhóm web, chuyển hướng người chưa đăng nhập | [be-bootstrap-app](10-doc-hieu-file-backend.md#be-bootstrap-app) |
| `config/shop.php` | Dùng chung với TV2, TV3: bạn tạo file, giữ các khóa chung | [be-config-shop](10-doc-hieu-file-backend.md#be-config-shop) |
| `config/app.php` | Chỉ đổi múi giờ | [be-config](10-doc-hieu-file-backend.md#be-config) |
| `.env.example` | Mẫu cấu hình để mỗi người chép thành `.env` | [be-root](10-doc-hieu-file-backend.md#be-root) |
| `composer.json` | Nạp `app/helpers.php`; script `setup` | [be-root](10-doc-hieu-file-backend.md#be-root) |
| `app/Providers/AppServiceProvider.php` | Phân trang dùng class Bootstrap | [be-provider](10-doc-hieu-file-backend.md#be-provider) |
| `app/helpers.php` | Dùng chung với TV4: 6 hàm của bạn, 3 hàm tải ảnh của TV4 | [be-helpers](10-doc-hieu-file-backend.md#be-helpers) |

**Controller, middleware, policy, Form Request** · 10 file

| File | Vai trò | Đọc chi tiết |
|---|---|---|
| `app/Http/Controllers/Auth/LoginController.php` | Mở trang, đăng nhập, đăng xuất | [be-controllers-auth](10-doc-hieu-file-backend.md#be-controllers-auth) |
| `app/Http/Controllers/Auth/RegisterController.php` | Đăng ký rồi đăng nhập luôn | [be-controllers-auth](10-doc-hieu-file-backend.md#be-controllers-auth) |
| `app/Http/Controllers/Client/AccountController.php` | Hồ sơ, đổi mật khẩu | [be-account-controller](10-doc-hieu-file-backend.md#be-account-controller) |
| `app/Http/Middleware/EnsureUserIsAdmin.php` | Chặn người không phải quản trị bằng 403 | [be-middleware](10-doc-hieu-file-backend.md#be-middleware) |
| `app/Http/Middleware/EnsureUserIsActive.php` | Đăng xuất tài khoản bị khóa ở mọi request | [be-middleware](10-doc-hieu-file-backend.md#be-middleware) |
| `app/Policies/OrderPolicy.php` | Khách chỉ xem, hủy đơn của mình | [be-policies](10-doc-hieu-file-backend.md#be-policies) |
| `app/Http/Requests/Auth/LoginRequest.php` | Kiểm form đăng nhập | [be-requests](10-doc-hieu-file-backend.md#be-requests) |
| `app/Http/Requests/Auth/RegisterRequest.php` | Kiểm form đăng ký | [be-requests](10-doc-hieu-file-backend.md#be-requests) |
| `app/Http/Requests/Client/UpdateProfileRequest.php` | Kiểm form hồ sơ | [be-requests](10-doc-hieu-file-backend.md#be-requests) |
| `app/Http/Requests/Client/UpdatePasswordRequest.php` | Kiểm form đổi mật khẩu | [be-requests](10-doc-hieu-file-backend.md#be-requests) |

**Model** · 10 file, bạn tạo ở GĐ1; hàm nghiệp vụ thêm sau thuộc người viết hàm

| File | Phần của bạn | Đọc chi tiết |
|---|---|---|
| `app/Models/User.php` | `$fillable` không có `role`, `is_active`; cast `hashed`; `isAdmin()` | [be-models](10-doc-hieu-file-backend.md#be-models) |
| `app/Models/Order.php` | Dùng chung với TV3, TV4: mảng hằng, `statusLabel()`, `paymentLabel()`, `canChangeTo()`, `generateCode()` | [be-model-constants](10-doc-hieu-file-backend.md#be-model-constants) |
| `app/Models/Coupon.php` | Dùng chung với TV3: quan hệ, `TYPES`, `calculateDiscount()`, `hasUsesLeft()` của bạn; `checkUsable()`, `label()` do TV3 chuyển từ service cũ vào ở GĐ8 | [be-model-constants](10-doc-hieu-file-backend.md#be-model-constants) |
| `app/Models/Product.php` | Dùng chung với TV2: quan hệ, hàm giá và ảnh như `finalPrice()`, `thumbnailUrl()` | [be-product-model](10-doc-hieu-file-backend.md#be-product-model) |
| `app/Models/Category.php` | Quan hệ tự tham chiếu, `menu()`, `imageUrl()` | [be-models](10-doc-hieu-file-backend.md#be-models) |
| `app/Models/ProductVariant.php` | `SIZES`, `LOW_STOCK_THRESHOLD`, `label()`, `isRunningLow()`, `isOutOfStock()` | [be-models](10-doc-hieu-file-backend.md#be-models) |
| `app/Models/ProductImage.php` | `url()` | [be-models](10-doc-hieu-file-backend.md#be-models) |
| `app/Models/OrderItem.php` | Bản chụp dòng đơn, `lineTotal()`, `thumbnailUrl()` | [be-models](10-doc-hieu-file-backend.md#be-models) |
| `app/Models/Review.php` | Quan hệ; cast `user_id` để `ReviewPolicy` so sánh đúng kiểu | [be-models](10-doc-hieu-file-backend.md#be-models) |
| `app/Models/Contact.php` | `$fillable`; hàm đếm tin chưa đọc là của TV4 | [be-models](10-doc-hieu-file-backend.md#be-models) |

**Cơ sở dữ liệu** · 33 file

| File | Vai trò | Đọc chi tiết |
|---|---|---|
| `database/bloomie.sql` | Dữ liệu mẫu chính thức, 19 bảng | [be-bloomie-sql](10-doc-hieu-file-backend.md#be-bloomie-sql) |
| `database/migrations/0001_01_01_000000_create_users_table.php` | Bảng `users` sửa thêm `phone`, `address`, `role`, `is_active` | [be-database](10-doc-hieu-file-backend.md#be-database) |
| `0001_01_01_000001_create_cache_table.php`, `0001_01_01_000002_create_jobs_table.php` | Mặc định của Laravel, giữ nguyên | [be-database](10-doc-hieu-file-backend.md#be-database) |
| 10 file `2026_10_14_000001` tới `2026_10_14_000010` | Bảng `categories`, `products`, `product_images`, `product_variants`, `wishlists`, `coupons`, `orders`, `order_items`, `reviews`, `contacts` | [docs/01 mục 7](01-giai-doan-1-csdl.md#7-từ-điển-dữ-liệu) |
| 10 file trong `database/factories` | `CategoryFactory`, `ContactFactory`, `CouponFactory`, `OrderFactory`, `OrderItemFactory`, `ProductFactory`, `ProductImageFactory`, `ProductVariantFactory`, `ReviewFactory`, `UserFactory` | [be-database](10-doc-hieu-file-backend.md#be-database) |
| 9 file trong `database/seeders` | `DatabaseSeeder` và 8 seeder theo bảng | [be-database](10-doc-hieu-file-backend.md#be-database) |

**View** · 16 file

| File | Vai trò | Đọc chi tiết |
|---|---|---|
| `resources/views/layouts/app.blade.php` | Dùng chung với TV2: bạn dựng khung, biến chung, thứ tự script | [fe-layouts](11-doc-hieu-file-giao-dien.md#fe-layouts) |
| `resources/views/partials/flash.blade.php` | Thông báo sau mỗi thao tác | [fe-partials](11-doc-hieu-file-giao-dien.md#fe-partials) |
| `resources/views/partials/account-nav.blade.php` | Menu trang tài khoản | [fe-partials](11-doc-hieu-file-giao-dien.md#fe-partials) |
| `resources/views/partials/vendor-styles.blade.php` | CSS qua CDN | [fe-partials](11-doc-hieu-file-giao-dien.md#fe-partials) |
| `resources/views/partials/vendor-scripts.blade.php` | JS Bootstrap qua CDN | [fe-partials](11-doc-hieu-file-giao-dien.md#fe-partials) |
| `resources/views/components/input.blade.php` | `<x-input>` | [fe-input](11-doc-hieu-file-giao-dien.md#fe-input) |
| `resources/views/components/alert.blade.php` | `<x-alert>` | [fe-components](11-doc-hieu-file-giao-dien.md#fe-components) |
| `resources/views/auth/login.blade.php` | Trang đăng nhập | [fe-auth](11-doc-hieu-file-giao-dien.md#fe-auth) |
| `resources/views/auth/register.blade.php` | Trang đăng ký | [fe-auth](11-doc-hieu-file-giao-dien.md#fe-auth) |
| `resources/views/client/account/edit.blade.php` | Hồ sơ và đổi mật khẩu | [fe-client](11-doc-hieu-file-giao-dien.md#fe-client) |
| `resources/views/errors/layout.blade.php` | Khung trang lỗi, không truy vấn CSDL | [fe-errors](11-doc-hieu-file-giao-dien.md#fe-errors) |
| `resources/views/errors/403.blade.php`, `404`, `419`, `429`, `500` | 5 trang lỗi tiếng Việt | [fe-errors](11-doc-hieu-file-giao-dien.md#fe-errors) |

**Ngôn ngữ, ảnh, test** · 8 file

| File | Vai trò | Đọc chi tiết |
|---|---|---|
| `lang/vi/validation.php` | Câu lỗi kiểm tra dữ liệu, tên trường tiếng Việt | [be-lang](10-doc-hieu-file-backend.md#be-lang) |
| `lang/vi/auth.php` | Câu báo đăng nhập sai, tài khoản bị khóa | [be-lang](10-doc-hieu-file-backend.md#be-lang) |
| `lang/vi/pagination.php`, `lang/vi/passwords.php`, `lang/vi.json` | Chữ phân trang và các câu còn lại | [be-lang](10-doc-hieu-file-backend.md#be-lang) |
| `public/images/placeholder.svg` | Ảnh thay thế khi sản phẩm, danh mục chưa có ảnh | [fe-public](11-doc-hieu-file-giao-dien.md#fe-public) |
| `phpunit.xml` | Cấu hình test | [be-tests](10-doc-hieu-file-backend.md#be-tests) |
| `tests/TestCase.php` | Lớp cha của mọi test, để trống | [be-tests](10-doc-hieu-file-backend.md#be-tests) |

8 test do người khác viết, bạn chạy và tích hợp: `Client/HomeControllerTest` (TV2, 1 test), `Client/CheckoutControllerTest` (TV3, 3 test), `Client/OrderControllerTest` (TV3, 1 test), `Admin/OrderControllerTest` (TV4, 2 test), `Admin/DashboardControllerTest` (TV4, 1 test), đều trong `tests/Feature/Http/Controllers`.

**Tài liệu** · 11 file

| File | Vai trò |
|---|---|
| `README.md` | Giới thiệu, cài đặt, Import dữ liệu, sao lưu, kiểm thử, phân công |
| `docs/00-giai-doan-0-khoi-dong.md`, `docs/01-giai-doan-1-csdl.md` | ERD, use case, bảng route; từ điển dữ liệu, dữ liệu mẫu |
| `docs/02-giai-doan-2-nen-tang.md`, `docs/06-giai-doan-6-hoan-thien.md` | Tài liệu lịch sử của Giai đoạn 2 và 6 |
| `docs/07-giai-doan-7-ban-giao.md`, `docs/07-cau-hoi-van-dap.md` | Tổng hợp phần bàn giao và 21 câu vấn đáp |
| `docs/08-doc-hieu-tong-quan.md`, `docs/12-giai-doan-8-don-gian-hoa.md` | Tổng quan đọc hiểu; lý do và kết quả Giai đoạn 8 |
| `CLAUDE.md`, `AGENTS.md` | Quy tắc Giai đoạn 8 cho công cụ AI |

## 5. Phối hợp với thành viên khác

| Phần của bạn | Thành viên liên quan | Điều cần giữ nguyên |
|---|---|---|
| Tên route trong `routes/web.php` | Cả nhóm | Có thể đổi URL nhưng giữ tên route, vì view gọi `route()` theo tên; route mới đặt đúng nhóm `guest`, `auth` hoặc `admin` |
| `partials/flash` | Cả nhóm | 4 khóa flash `success`, `error`, `warning`, `info` |
| `<x-input>`, `<x-alert>` | TV2 form liên hệ; TV3 thanh toán, hủy đơn, đánh giá, giỏ hàng; TV4 form quản trị, trang sao lưu | Thuộc tính `name`, `label`, `type`, `value`, `help` của ô nhập; `type` của hộp thông báo |
| `layouts/app` | TV2 | Biến `$menuCategories`, `$cartCount` mà header, footer, menu điện thoại dùng; `@stack('scripts')` ở cuối `<body>` |
| `$cartCount` đọc `session('cart')` | TV3 | Giỏ lưu dưới khóa `cart` dạng `[id biến thể => số lượng]` |
| `Order::STATUSES`, `Order::NEXT_STATUSES`, `canChangeTo()` | TV3 `OrderService`, timeline, `<x-status-badge>`; TV4 trang đơn quản trị | Khóa `pending`, `confirmed`, `shipping`, `completed`, `cancelled` và nhãn tiếng Việt: 2 test quản trị so đúng câu lỗi có nhãn |
| `OrderPolicy` | TV3 | Hàm `view`, `cancel` trả true, false; controller gọi `abort_unless(..., 403)` |
| Middleware `admin`, `EnsureUserIsActive` | TV4 nhóm route `/admin` và nút khóa tài khoản; TV3 `cart.js` đọc JSON 401 | Tên `admin`; JSON lỗi có khóa `message` |
| State của factory | TV2, TV3, TV4 trong test | `admin()`, `completed()`, `forVariant()` |
| `lang/vi/validation.php` | Cả nhóm | Trường mới thêm tên tiếng Việt vào mảng `attributes` |
| `config/shop.php` | TV2, TV3 | Không đổi tên khóa đang được gọi |
| `database/bloomie.sql` | TV4 trang sao lưu tạo file cùng dạng | File đóng băng; muốn đổi dữ liệu mẫu thì sửa trên trang quản trị rồi tạo bản sao lưu |
| `format_vnd()`, `image_url()`, `active_class()`, `versioned_asset()`, `brand_image()` | Cả nhóm | Giữ tên hàm và thứ tự tham số |

## 6. Tự kiểm tra trên máy

Thao tác ghi dữ liệu như đăng ký, sửa hồ sơ, khóa tài khoản thì tạo bản sao lưu trước ở `/admin/sao-luu`, hoặc Import lại `database/bloomie.sql` sau khi thử xong.

| Mở hoặc chạy | Thao tác | Kết quả mong đợi |
|---|---|---|
| Terminal tại thư mục dự án | `php artisan test` | `Tests: 8 passed` |
| Terminal | `php artisan route:list --except-vendor` | 78 route; có `login.store` với middleware `throttle:5,1,dang-nhap` |
| http://websitethoitrang.test:8080/dang-nhap | Nhập `khach@bloomie.test` với mật khẩu sai | Dưới ô email hiện "Email hoặc mật khẩu không đúng.", ô email giữ nguyên chữ đã nhập |
| http://websitethoitrang.test:8080/dang-nhap | Gửi form 6 lần trong 1 phút | Lần thứ 6 ra trang 429 "Bạn thao tác hơi nhanh"; chờ 1 phút là thử lại được |
| http://websitethoitrang.test:8080/tai-khoan | Mở khi chưa đăng nhập, rồi đăng nhập `khach@bloomie.test` / `12345678` | Bị chuyển tới `/dang-nhap`; đăng nhập xong quay lại đúng `/tai-khoan` |
| http://websitethoitrang.test:8080/dang-nhap | Đăng nhập `admin@bloomie.test` / `12345678` | Vào thẳng trang Tổng quan `/admin`, có thông báo chào mừng |
| http://websitethoitrang.test:8080/admin | Đang đăng nhập tài khoản khách | Trang 403 "Khu vực này chỉ dành cho quản trị viên." |
| http://websitethoitrang.test:8080/tai-khoan | Đổi email thành `admin@bloomie.test` rồi Lưu | Lỗi "Email này đã có tài khoản..." dưới ô email; giữ email cũ của mình thì lưu được |
| http://websitethoitrang.test:8080/tai-khoan | Đổi mật khẩu, ô mật khẩu hiện tại nhập sai | "Mật khẩu hiện tại không đúng." dưới đúng ô đó |
| http://websitethoitrang.test:8080/tai-khoan/don-hang | Lấy mã một đơn của khách khác ở `/admin/orders`, đăng nhập khách demo rồi mở `/tai-khoan/don-hang/<mã đó>` | Trang 403 |
| http://websitethoitrang.test:8080/san-pham/khong-co | Mở thẳng địa chỉ | Trang 404 tiếng Việt, có nút về trang chủ |
| 2 trình duyệt | Một bên đăng nhập khách demo; bên kia quản trị khóa tài khoản đó ở `/admin/users`; bên khách tải lại trang | Bên khách bị đưa về `/dang-nhap` kèm "Tài khoản của bạn đã bị khóa..."; nhớ mở khóa lại |

| Lỗi hay gặp | Cách sửa |
|---|---|
| Đăng nhập báo trang 429 | Đúng thiết kế: đã gửi quá 5 lần trong 1 phút, chờ 1 phút |
| Gửi form ra trang 419 | Để form mở quá lâu hoặc session đã bị xóa: tải lại trang rồi gửi lại |
| Thông báo lỗi tiếng Anh | Kiểm tra `APP_LOCALE=vi` trong `.env`, rồi chạy `php artisan optimize:clear` |
| Sửa `.env` hoặc route không có tác dụng | Cấu hình đang được cache: `php artisan optimize:clear` |
| Phục hồi dữ liệu xong bị đưa về trang đăng nhập | File phục hồi không có tài khoản đang dùng: đăng nhập lại bằng tài khoản có trong file, VD `admin@bloomie.test` |

## 7. Chuẩn bị vấn đáp

Gợi ý trả lời đầy đủ, chỗ mở code và câu hỏi nối tiếp nằm trong [07-cau-hoi-van-dap.md](07-cau-hoi-van-dap.md#tv1--nền-tảng-và-bảo-mật). Tập nói trong khoảng 1 phút, vừa nói vừa mở đúng file.

**Câu 1. Nhóm chia sẻ dữ liệu mẫu cho nhau bằng cách nào? Migration và file `.sql` khác nhau ra sao?**
- Cả nhóm Import cùng file `database/bloomie.sql`, xuất bằng `mysqldump`, giống thao tác Export, Import của phpMyAdmin trong phần sao lưu, phục hồi đã học.
- File chỉ gồm `DROP TABLE IF EXISTS`, `CREATE TABLE`, `INSERT`, không có `CREATE DATABASE`, `USE`, nên dữ liệu vào đúng CSDL đang chọn.
- Migration là code PHP mô tả bảng, cột, khóa ngoại như Lab 6; seeder, factory vẫn sinh được dữ liệu thử trên CSDL thử. Xem [Luồng 20](09-doc-hieu-luong-hoat-dong.md#luong-20).

**Câu 2. Session fixation là gì, dự án chống thế nào?**
- Kẻ xấu cài sẵn một mã phiên cho nạn nhân rồi dùng chung phiên sau khi nạn nhân đăng nhập.
- Chống bằng `$request->session()->regenerate()` ngay sau khi đăng nhập; đăng xuất thì `invalidate()` và `regenerateToken()`.
- Đăng xuất dùng form POST có CSRF, link GET có thể bị trang khác gọi lén. Xem [Luồng 12](09-doc-hieu-luong-hoat-dong.md#luong-12).

**Câu 3. Giới hạn số lần đăng nhập làm thế nào?**
- Route `login.store` gắn `throttle:5,1,dang-nhap`: 5 lần mỗi phút, lần thứ 6 nhận trang 429.
- Tham số thứ ba là tên bộ đếm riêng; nhóm từng gặp lỗi gõ ô tìm kiếm làm khóa nhầm đăng nhập vì bộ đếm dùng chung.
- Tài khoản bị khóa: `LoginController::store()` kiểm `is_active`; đang đăng nhập thì `EnsureUserIsActive` đăng xuất ở request kế tiếp.

**Câu 4. Middleware `admin` và `OrderPolicy` khác nhau thế nào?**
- Middleware chặn theo vai trò cho cả nhóm route `/admin`; policy kiểm tra quyền trên từng đơn hàng.
- `OrderPolicy::view()` so `user_id` của đơn với người đang đăng nhập; `cancel()` thêm điều kiện đơn còn "Chờ xác nhận" và chưa thanh toán.
- 401 là chưa biết bạn là ai, 403 là đã biết nhưng không có quyền. Xem [Luồng 18](09-doc-hieu-luong-hoat-dong.md#luong-18).

**Câu 5. Mass assignment là gì? Dự án chặn XSS, SQL injection, CSRF ra sao?**
- Mass assignment bị chặn 2 lớp: `validated()` chỉ giữ trường trong `rules()`, `$fillable` không có cột trạng thái.
- XSS: `{{ }}` tự escape, `search.js` dùng `textContent`; SQL injection: prepared statement, `whereRaw` dùng dấu `?` như Lab 4; CSRF: `@csrf` ở mọi form.
- `cart.js` gửi `FormData` nên đã có sẵn ô `_token`. Bảng tổng hợp ở [mục 3.9](#39-bảo-mật-chung-của-website).

**Câu hỏi thêm nên chuẩn bị** (mục [Ngoài 21 câu](07-cau-hoi-van-dap.md#ngoài-21-câu-ai-trong-nhóm-cũng-nên-trả-lời-được)):
- Laravel 12 hay 13? Máy cài Laravel 13; cấu trúc từ bản 11 với `bootstrap/app.php` giống hệt bản 12.
- Một request đi qua những bước nào? Trả lời theo [Luồng 0](08-doc-hieu-tong-quan.md#3-luồng-0-một-yêu-cầu-đi-từ-trình-duyệt-tới-csdl-rồi-quay-về).
- Làm sao biết dự án không lỗi? `php artisan test` chạy 8 test của đề bài trong vài giây, cộng các lượt thử tay theo mục ✅ KIỂM TRA.
- Phần khó nhất của bạn: lỗi bộ đếm `throttle` dùng chung khiến khách bị khóa đăng nhập sau khi gõ ô tìm kiếm, cách tìm ra và cách sửa bằng tên bộ đếm.

## 8. Việc còn lại khi bàn giao

| Việc | Nằm ở đâu | Ghi chú |
|---|---|---|
| Commit Giai đoạn 8 vào `main` rồi đưa lên GitHub, giữ `main` luôn chạy được | GitHub | Chạy `php artisan test` trước khi commit; nhánh `don-gian-hoa` đã xóa nên commit thẳng vào `main` |
| Điền tên nhóm, tên thành viên | `README.md` dòng `[TÊN NHÓM]`; khóa `team` trong `config/shop.php` | Tên thành viên hiện ở trang Giới thiệu |
| `database/bloomie.sql` và một bản sao lưu ngay trước khi nộp | Mã nguồn, thư mục nộp bài | Làm cùng TV4 theo [docs/07 mục 2](07-giai-doan-7-ban-giao.md#2-sản-phẩm-bàn-giao-và-checklist-nộp-bài) |
| Báo cáo Word | Chương 1, Chương 5; mục 2.1, 2.3, 2.6, 2.7, 2.12; mục 2.2, 2.4 cùng TV4; ghép báo cáo của cả nhóm | Dàn ý ở [docs/07 mục 3](07-giai-doan-7-ban-giao.md#3-dàn-ý-báo-cáo-word) |
| Đặc tả use case | Đăng ký, đăng nhập | Mục 3.2 của báo cáo |
| Đoạn code tiêu biểu | `LoginController::store()` và route `login.store`; `Order::NEXT_STATUSES` với `canChangeTo()` | Mục 4.4 của báo cáo |
| Slide | Slide 1, 2, 3, 4, 5, 14, 15 | [docs/07 mục 4](07-giai-doan-7-ban-giao.md#4-dàn-ý-slide) |
| Video demo | Dựng video; cảnh 0:00 tới 0:20 mở đầu, 3:45 tới 4:05 bảo mật, 4:20 tới 4:30 chạy `php artisan test` | [docs/07 mục 5](07-giai-doan-7-ban-giao.md#5-kịch-bản-video-demo) |
| Ảnh chụp lại | Ảnh 16 Đăng nhập, ảnh 17 Trang 404 thuộc phần bạn; ảnh 01 dùng ở slide 1 | Đã chụp lại theo giao diện sau Giai đoạn 8 |
| Bảng tự đánh giá đóng góp | Phụ lục B của báo cáo | Cả nhóm điền; số commit lấy bằng `git shortlog -sn --all` |

## 9. Lộ trình đọc hiểu

1. Đọc [docs/08 mục 1 tới 3](08-doc-hieu-tong-quan.md#1-website-gồm-những-gì): biết website gồm những phần nào và một request đi qua route, middleware, controller, model, view ra sao.
2. Mở `routes/web.php` từ trên xuống, so với [bảng route](00-giai-doan-0-khoi-dong.md#7-bảng-toàn-bộ-routes): hiểu nhóm `guest`, `auth`, `admin`, tên route, `throttle`, `whereNumber`.
3. Đọc `bootstrap/app.php` và 2 file trong `app/Http/Middleware`: hiểu tên `admin`, vì sao `EnsureUserIsActive` chạy ở mọi request.
4. Xem [ERD](00-giai-doan-0-khoi-dong.md#5-erd--sơ-đồ-thực-thể-mermaid), vài file migration và [quyết định thiết kế](01-giai-doan-1-csdl.md#4-quyết-định-thiết-kế-chuẩn-bị-vấn-đáp): hiểu bảng, khóa ngoại, vì sao tiền dùng DECIMAL.
5. Đọc `app/Models/User.php` và `app/Models/Order.php`: hiểu `$fillable`, `casts()`, mảng hằng, `canChangeTo()`.
6. Đọc phần chú thích đầu `database/bloomie.sql`, rồi `DatabaseSeeder`, `UserSeeder`, `OrderSeeder`: hiểu hai cách có dữ liệu mẫu.
7. Đọc [Luồng 12](09-doc-hieu-luong-hoat-dong.md#luong-12) cùng `LoginController`, `RegisterController`, `LoginRequest`, `RegisterRequest`, trang `auth/login`: nắm trọn đăng nhập, đăng ký.
8. Đọc [Luồng 13](09-doc-hieu-luong-hoat-dong.md#luong-13) cùng `AccountController` và trang `client/account/edit`: nắm hồ sơ, đổi mật khẩu.
9. Đọc `OrderPolicy` rồi hàm `show()`, `cancel()` của `Client\OrderController` do TV3 viết: thấy policy được gọi ở đâu.
10. Đọc `layouts/app`, `partials/flash`, `components/input`, `errors/layout`, `errors/403` cùng [Luồng 19](09-doc-hieu-luong-hoat-dong.md#luong-19): nắm khung giao diện và cách báo lỗi.
11. Đọc `phpunit.xml` và [Luồng 21](09-doc-hieu-luong-hoat-dong.md#luong-21), rồi chạy `php artisan test`: thấy 8 test đạt.
12. Tập trả lời câu 1 tới 5 ở [mục 7](#7-chuẩn-bị-vấn-đáp), vừa nói vừa mở đúng file; nhờ một bạn trong nhóm hỏi thêm các câu nối tiếp.
