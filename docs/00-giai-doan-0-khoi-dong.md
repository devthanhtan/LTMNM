# Giai đoạn 0 – Khởi động dự án Bloomie

> Học phần Lập trình mã nguồn mở – HUIT · Nhóm 4 người · Laravel 13 · Laragon · MySQL
> Người phụ trách giai đoạn này: **[TV1] – Trưởng nhóm**

## 1. Thông tin môi trường thực tế trên máy khởi tạo

| Thành phần | Giá trị |
|---|---|
| Thư mục dự án | `F:\laragon\www\WebsiteThoiTrang` |
| URL | `http://websitethoitrang.test:8080` (Apache của Laragon đang đặt cổng 8080) |
| Laravel | 13.36 (cấu trúc `bootstrap/app.php` giống hệt Laravel 11/12) |
| PHP | 8.3.30 (`F:\laragon\bin\php\php-8.3.30-Win32-vs16-x64`) |
| MySQL | 8.4.3, database `websitethoitrang`, charset `utf8mb4` |
| Composer | 2.9 |

**Lưu ý cho thành viên khác khi clone:** nếu Laragon của bạn chạy Apache cổng 80 thì sửa `APP_URL` trong `.env` thành `http://websitethoitrang.test` (bỏ `:8080`).

## 2. Các bước tạo dự án trên Laragon (đã thực hiện – ghi lại để báo cáo)

1. Mở Laragon → **Menu → Quick app → Laravel** → nhập tên `WebsiteThoiTrang` → Laragon chạy `composer create-project` và tự tạo virtual host `websitethoitrang.test`.
2. Tạo database: **Menu → Database** (HeidiSQL/phpMyAdmin) → `CREATE DATABASE websitethoitrang CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;`
3. Cấu hình `.env` (xem mục 3).
4. Thêm `app/helpers.php` vào `composer.json` (`autoload.files`) → `composer dump-autoload`.
5. Xóa phần Vite/npm (`package.json`, `vite.config.js`, `resources/css`, `resources/js`) vì dự án không dùng build tool.
6. `git init -b main`, commit đầu tiên, tạo repo GitHub, push, tạo nhánh `dev`.

## 3. Những thay đổi cấu hình quan trọng

| File | Thay đổi | Vì sao |
|---|---|---|
| `.env` | `DB_CONNECTION=mysql`, `DB_DATABASE=websitethoitrang` | Dùng MySQL của Laragon thay cho SQLite mặc định |
| `.env` | `APP_LOCALE=vi`, `APP_FAKER_LOCALE=vi_VN` | Thông báo lỗi và dữ liệu mẫu tiếng Việt |
| `.env` | `SESSION_DRIVER=file`, `CACHE_STORE=file`, `QUEUE_CONNECTION=sync` | Không cần bảng phụ hay worker, 4 máy chạy giống nhau |
| `.env` | `SHOP_BANK_ID`, `SHOP_BANK_ACCOUNT`, `SHOP_BANK_NAME` | Sinh mã VietQR khi khách chọn chuyển khoản |
| `config/app.php` | `'timezone' => 'Asia/Ho_Chi_Minh'` | Laravel 13 không còn đọc `APP_TIMEZONE` từ .env; giờ đơn hàng phải đúng giờ Việt Nam |
| `config/shop.php` | File mới, gom mọi `env('SHOP_*')` | `env()` chỉ hoạt động trong thư mục `config/` khi đã `config:cache` |
| `composer.json` | `"autoload": {"files": ["app/helpers.php"]}` | `format_vnd()` gọi được ở mọi nơi, kể cả Blade |

## 4. Cây thư mục (phần tự viết, cập nhật sau Giai đoạn 8)

Cây dưới là cấu trúc hiện tại. Bản dự kiến lúc khởi động còn thư mục `app/Enums`, nhiều service và 6 file JS hiệu ứng; các phần này đã bỏ ở Giai đoạn 8, xem [`docs/12`](12-giai-doan-8-don-gian-hoa.md).

```
WebsiteThoiTrang/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/   LoginController, RegisterController            [TV1]
│   │   │   ├── Client/ HomeController, ProductController, SearchController,
│   │   │   │           PageController, ContactController               [TV2]
│   │   │   │           CartController, CheckoutController, OrderController,
│   │   │   │           WishlistController, ReviewController             [TV3]
│   │   │   │           AccountController                                [TV1]
│   │   │   └── Admin/  DashboardController, CategoryController, ProductController,
│   │   │               ProductVariantController, OrderController, UserController,
│   │   │               CouponController, ReviewController, ContactController,
│   │   │               BackupController                                 [TV4]
│   │   ├── Middleware/ EnsureUserIsAdmin, EnsureUserIsActive            [TV1]
│   │   └── Requests/   Auth/   LoginRequest, RegisterRequest            [TV1]
│   │                   Client/ UpdateProfileRequest, UpdatePasswordRequest [TV1]
│   │                           ContactRequest                           [TV2]
│   │                           AddToCartRequest, UpdateCartItemRequest, ApplyCouponRequest,
│   │                           CheckoutRequest, CancelOrderRequest, ReviewRequest [TV3]
│   │                   Admin/  CategoryRequest, ProductRequest, CouponRequest,
│   │                           UpdateOrderStatusRequest                 [TV4]
│   ├── Models/ User, Category, Product, ProductImage, ProductVariant,
│   │           Coupon, Order, OrderItem, Review, Contact              [TV1]
│   ├── Policies/ OrderPolicy, ReviewPolicy                            [TV1]
│   ├── Providers/AppServiceProvider.php                               [TV1]
│   ├── Services/ CartService, OrderService                            [TV3]
│   └── helpers.php                                                    [TV1]
├── config/shop.php                                                    [TV1]
├── database/
│   ├── bloomie.sql   dữ liệu mẫu chính thức, Import bằng phpMyAdmin, Adminer, HeidiSQL [TV1]
│   ├── factories/  10 factory, mỗi model một file
│   ├── migrations/ (10 bảng nghiệp vụ, xem ERD)
│   └── seeders/    DatabaseSeeder, UserSeeder, CategorySeeder, ProductSeeder, CouponSeeder,
│                   OrderSeeder, ReviewSeeder, WishlistSeeder, ContactSeeder
├── docs/           tài liệu phục vụ báo cáo (ERD, use case, routes, đọc hiểu code, vấn đáp)
├── lang/vi/        validation.php, auth.php, pagination.php, passwords.php [TV1]
├── public/
│   ├── css/  app.css [TV2] · admin.css [TV4]
│   ├── js/   search.js [TV2] · cart.js [TV3]
│   ├── images/   placeholder.svg và ảnh trang trí nếu nhóm thêm
│   └── uploads/  ảnh quản trị viên tải lên, tạo khi chạy, không lên Git [TV4]
├── resources/views/
│   ├── layouts/     app.blade.php [TV1/TV2] · admin.blade.php [TV4]
│   ├── partials/    header, mobile-menu, footer, announcement-bar, flash, account-nav,
│   │                size-table, vendor-styles, vendor-scripts
│   ├── components/  alert, breadcrumb, empty-state, input, price, product-card,
│   │                rating-stars, status-badge
│   ├── client/      home, products/, cart/, checkout/, account/, wishlist/, pages/, contact
│   ├── admin/       dashboard, partials/, categories/, products/, orders/, users/,
│   │                coupons/, reviews/, contacts/, backups/
│   ├── auth/        login, register
│   └── errors/      layout, 403, 404, 419, 429, 500
├── routes/web.php
└── tests/Feature/Http/Controllers/
    ├── Client/  HomeControllerTest, CheckoutControllerTest, OrderControllerTest
    └── Admin/   OrderControllerTest, DashboardControllerTest      (8 test của đề bài)
```

## 5. ERD – Sơ đồ thực thể (Mermaid)

```mermaid
erDiagram
    USERS {
        bigint id PK
        varchar name
        varchar email UK
        varchar phone
        varchar address
        varchar password
        enum role "customer | admin"
        boolean is_active
        varchar remember_token
    }
    CATEGORIES {
        bigint id PK
        varchar name
        varchar slug UK
        bigint parent_id FK "nullable, tự tham chiếu"
        varchar image
        int sort_order
    }
    PRODUCTS {
        bigint id PK
        bigint category_id FK
        varchar name
        varchar slug UK
        text description
        text material
        decimal price
        decimal sale_price "nullable"
        varchar thumbnail
        boolean is_featured
        boolean is_active
    }
    PRODUCT_IMAGES {
        bigint id PK
        bigint product_id FK
        varchar path
        int sort_order
    }
    PRODUCT_VARIANTS {
        bigint id PK
        bigint product_id FK
        enum size "S M L XL Free"
        varchar color
        varchar color_hex
        varchar sku UK
        uint stock
    }
    WISHLISTS {
        bigint user_id PK_FK
        bigint product_id PK_FK
        timestamp created_at
    }
    COUPONS {
        bigint id PK
        varchar code UK
        enum type "percent | fixed"
        decimal value
        decimal max_discount "nullable"
        decimal min_order
        uint max_uses
        uint used_count
        datetime starts_at
        datetime expires_at
        boolean is_active
    }
    ORDERS {
        bigint id PK
        bigint user_id FK
        varchar code UK "BL241014K7Q2M"
        varchar checkout_token UK "nullable, chống đặt trùng"
        varchar receiver_name
        varchar phone
        varchar address
        text note
        decimal subtotal
        decimal discount
        decimal shipping_fee
        decimal total
        bigint coupon_id FK "nullable"
        enum payment_method "cod | bank_transfer"
        boolean is_paid
        enum status "pending confirmed shipping completed cancelled"
        varchar cancelled_reason
    }
    ORDER_ITEMS {
        bigint id PK
        bigint order_id FK
        bigint product_variant_id FK "nullable"
        varchar product_name "snapshot"
        varchar size
        varchar color
        varchar thumbnail
        decimal price "snapshot"
        uint quantity
    }
    REVIEWS {
        bigint id PK
        bigint user_id FK
        bigint product_id FK
        tinyint rating "1-5"
        text comment
        boolean is_visible
    }
    CONTACTS {
        bigint id PK
        varchar name
        varchar email
        varchar phone
        text message
        boolean is_read
    }

    CATEGORIES ||--o{ CATEGORIES : "parent_id"
    CATEGORIES ||--o{ PRODUCTS : "có"
    PRODUCTS ||--o{ PRODUCT_IMAGES : "có nhiều ảnh"
    PRODUCTS ||--o{ PRODUCT_VARIANTS : "có nhiều biến thể"
    USERS ||--o{ WISHLISTS : "yêu thích"
    PRODUCTS ||--o{ WISHLISTS : "được yêu thích"
    USERS ||--o{ ORDERS : "đặt"
    COUPONS |o--o{ ORDERS : "áp dụng"
    ORDERS ||--|{ ORDER_ITEMS : "gồm"
    PRODUCT_VARIANTS |o--o{ ORDER_ITEMS : "snapshot của"
    USERS ||--o{ REVIEWS : "viết"
    PRODUCTS ||--o{ REVIEWS : "nhận"
```

### Quy tắc khóa ngoại (giải thích để vấn đáp)

| Bảng.cột | onDelete | Vì sao |
|---|---|---|
| categories.parent_id | `restrictOnDelete` | Không xóa được danh mục cha khi còn danh mục con (quy tắc nghiệp vụ 9.2). *Giai đoạn 1 đổi từ nullOnDelete sang restrict cho khớp quy tắc này.* |
| products.category_id | `restrictOnDelete` | Admin không được xóa danh mục còn sản phẩm (quy tắc nghiệp vụ 9.2) |
| product_images.product_id | `cascadeOnDelete` | Ảnh không có ý nghĩa khi sản phẩm mất; file vật lý xóa thêm trong Controller |
| product_variants.product_id | `cascadeOnDelete` | Biến thể thuộc hoàn toàn về sản phẩm |
| wishlists.* | `cascadeOnDelete` | Bảng trung gian, xóa user/sản phẩm thì dòng yêu thích vô nghĩa |
| orders.user_id | `restrictOnDelete` | Không được xóa khách còn đơn hàng (giữ lịch sử doanh thu) |
| orders.coupon_id | `nullOnDelete` | Xóa coupon thì đơn cũ vẫn giữ số tiền `discount` đã lưu |
| order_items.order_id | `cascadeOnDelete` | Dòng hàng thuộc đơn |
| order_items.product_variant_id | `nullOnDelete` | Xóa sản phẩm vẫn giữ hóa đơn nhờ các cột snapshot |
| reviews.* | `cascadeOnDelete` | Đánh giá không tồn tại độc lập |

## 6. Sơ đồ Use case (Mermaid)

```mermaid
flowchart LR
    subgraph Khach["Khách (chưa đăng nhập)"]
        UC1[Xem trang chủ]
        UC2[Xem / lọc / tìm sản phẩm]
        UC3[Xem chi tiết sản phẩm]
        UC4[Thêm vào giỏ, sửa giỏ]
        UC5[Gửi liên hệ]
        UC6[Đăng ký / Đăng nhập]
    end
    subgraph ThanhVien["Khách hàng (đã đăng nhập)"]
        UC7[Áp mã giảm giá và thanh toán COD / chuyển khoản VietQR]
        UC8[Xem lịch sử và chi tiết đơn]
        UC9[Hủy đơn khi còn chờ xử lý]
        UC10[Yêu thích sản phẩm]
        UC11[Đánh giá sản phẩm đã mua]
        UC12[Sửa hồ sơ, đổi mật khẩu]
    end
    subgraph Admin["Quản trị viên"]
        UC13[Xem dashboard thống kê]
        UC14[CRUD danh mục]
        UC15[CRUD sản phẩm, ảnh, biến thể]
        UC16[Xử lý đơn: đổi trạng thái, xác nhận thanh toán, in hóa đơn]
        UC17[Quản lý khách: khóa / mở]
        UC18[CRUD mã giảm giá]
        UC19[Ẩn / hiện đánh giá]
        UC20[Đọc / xóa liên hệ]
        UC21[Sao lưu, phục hồi dữ liệu]
    end
    K((Khách)) --> Khach
    T((Khách hàng)) --> Khach
    T --> ThanhVien
    A((Admin)) --> Admin
    UC4 -. "include" .-> UC7
    UC8 -. "precondition: đơn completed" .-> UC11
```

## 7. Bảng toàn bộ routes

Quy ước: URL tiếng Việt không dấu; tên route tiếng Anh; `{product:slug}` là route model binding theo slug; `{order:code}` theo mã đơn. Middleware `active` (EnsureUserIsActive) được gắn cho toàn bộ nhóm `web` nên không ghi lại từng dòng.

> **Cập nhật sau Giai đoạn 8.** Bảng dưới là 78 route hiện tại (`php artisan route:list --except-vendor`). Giỏ hàng, mã giảm giá,
> yêu thích chuyển từ API sang form thường; chỉ còn một API trả JSON là gợi ý tìm kiếm. Quyền xem, hủy đơn và viết, sửa đánh giá
> không còn gắn `->can()` trên route mà kiểm tra trong controller bằng `abort_unless(... ->can(...), 403)`.
> Các route `throttle` có tên bộ đếm riêng ở tham số thứ ba. Chi tiết thay đổi xem [`docs/12`](12-giai-doan-8-don-gian-hoa.md).

### 7.1 Khách hàng – trang HTML và form

| Method | URL | Name | Controller@action | Middleware | TV |
|---|---|---|---|---|---|
| GET | `/` | `home` | Client\HomeController@index | – | TV2 |
| GET | `/san-pham` | `products.index` | Client\ProductController@index | – | TV2 |
| GET | `/danh-muc/{category:slug}` | `categories.show` | Client\ProductController@category | – | TV2 |
| GET | `/san-pham/{product:slug}` | `products.show` | Client\ProductController@show | – | TV2 |
| GET | `/gio-hang` | `cart.index` | Client\CartController@index | – | TV3 |
| POST | `/gio-hang` | `cart.store` | Client\CartController@store | – | TV3 |
| PATCH | `/gio-hang/{variant}` | `cart.update` | Client\CartController@update | `whereNumber('variant')` | TV3 |
| DELETE | `/gio-hang/{variant}` | `cart.destroy` | Client\CartController@destroy | `whereNumber('variant')` | TV3 |
| POST | `/gio-hang/ma-giam-gia` | `coupon.apply` | Client\CartController@applyCoupon | throttle:10,1,ma-giam-gia | TV3 |
| DELETE | `/gio-hang/ma-giam-gia` | `coupon.remove` | Client\CartController@removeCoupon | – | TV3 |
| GET | `/thanh-toan` | `checkout.index` | Client\CheckoutController@index | auth | TV3 |
| POST | `/thanh-toan` | `checkout.store` | Client\CheckoutController@store | auth | TV3 |
| GET | `/dat-hang-thanh-cong/{order:code}` | `checkout.success` | Client\CheckoutController@success | auth; OrderPolicy::view trong controller | TV3 |
| GET | `/yeu-thich` | `wishlist.index` | Client\WishlistController@index | auth | TV3 |
| POST | `/yeu-thich/{product}` | `wishlist.toggle` | Client\WishlistController@toggle | auth | TV3 |
| GET | `/tai-khoan` | `account.edit` | Client\AccountController@edit | auth | TV1 |
| PUT | `/tai-khoan` | `account.update` | Client\AccountController@update | auth | TV1 |
| PUT | `/tai-khoan/mat-khau` | `account.password` | Client\AccountController@updatePassword | auth | TV1 |
| GET | `/tai-khoan/don-hang` | `account.orders.index` | Client\OrderController@index | auth | TV3 |
| GET | `/tai-khoan/don-hang/{order:code}` | `account.orders.show` | Client\OrderController@show | auth; OrderPolicy::view trong controller | TV3 |
| POST | `/tai-khoan/don-hang/{order:code}/huy` | `account.orders.cancel` | Client\OrderController@cancel | auth; OrderPolicy::cancel trong controller | TV3 |
| POST | `/san-pham/{product:slug}/danh-gia` | `reviews.store` | Client\ReviewController@store | auth; ReviewPolicy::create trong controller | TV3 |
| PUT | `/danh-gia/{review}` | `reviews.update` | Client\ReviewController@update | auth; ReviewPolicy::update trong controller | TV3 |
| GET | `/lien-he` | `contact.create` | Client\ContactController@create | – | TV2 |
| POST | `/lien-he` | `contact.store` | Client\ContactController@store | throttle:5,1,lien-he | TV2 |
| GET | `/gioi-thieu` | `pages.about` | Client\PageController@about | – | TV2 |
| GET | `/huong-dan-chon-size` | `pages.size-guide` | Client\PageController@sizeGuide | – | TV2 |

### 7.2 Xác thực

| Method | URL | Name | Controller@action | Middleware | TV |
|---|---|---|---|---|---|
| GET | `/dang-nhap` | `login` | Auth\LoginController@create | guest | TV1 |
| POST | `/dang-nhap` | `login.store` | Auth\LoginController@store | guest, throttle:5,1,dang-nhap | TV1 |
| GET | `/dang-ky` | `register` | Auth\RegisterController@create | guest | TV1 |
| POST | `/dang-ky` | `register.store` | Auth\RegisterController@store | guest | TV1 |
| POST | `/dang-xuat` | `logout` | Auth\LoginController@destroy | auth | TV1 |

### 7.3 API gợi ý tìm kiếm (trả JSON, `search.js` gọi bằng fetch)

| Method | URL | Name | Controller@action | Middleware | TV |
|---|---|---|---|---|---|
| GET | `/api/tim-kiem/goi-y` | `api.search.suggest` | Client\SearchController@suggest | throttle:60,1,tim-kiem | TV2 |

### 7.4 Quản trị – prefix `/admin`, middleware `auth` + `admin`, name `admin.*`

| Method | URL | Name | Controller@action | TV |
|---|---|---|---|---|
| GET | `/admin` | `admin.dashboard` | Admin\DashboardController@index | TV4 |
| GET | `/admin/categories` | `admin.categories.index` | Admin\CategoryController@index | TV4 |
| GET | `/admin/categories/create` | `admin.categories.create` | Admin\CategoryController@create | TV4 |
| POST | `/admin/categories` | `admin.categories.store` | Admin\CategoryController@store | TV4 |
| GET | `/admin/categories/{category}/edit` | `admin.categories.edit` | Admin\CategoryController@edit | TV4 |
| PUT | `/admin/categories/{category}` | `admin.categories.update` | Admin\CategoryController@update | TV4 |
| DELETE | `/admin/categories/{category}` | `admin.categories.destroy` | Admin\CategoryController@destroy | TV4 |
| GET | `/admin/products` | `admin.products.index` | Admin\ProductController@index | TV4 |
| GET | `/admin/products/create` | `admin.products.create` | Admin\ProductController@create | TV4 |
| POST | `/admin/products` | `admin.products.store` | Admin\ProductController@store | TV4 |
| GET | `/admin/products/{product}/edit` | `admin.products.edit` | Admin\ProductController@edit | TV4 |
| PUT | `/admin/products/{product}` | `admin.products.update` | Admin\ProductController@update | TV4 |
| DELETE | `/admin/products/{product}` | `admin.products.destroy` | Admin\ProductController@destroy | TV4 |
| PATCH | `/admin/products/{product}/toggle` | `admin.products.toggle` | Admin\ProductController@toggle | TV4 |
| DELETE | `/admin/products/images/{image}` | `admin.products.images.destroy` | Admin\ProductController@destroyImage | TV4 |
| POST | `/admin/products/{product}/variants` | `admin.products.variants.store` | Admin\ProductVariantController@store | TV4 |
| PATCH | `/admin/variants/{variant}` | `admin.variants.update` | Admin\ProductVariantController@update | TV4 |
| DELETE | `/admin/variants/{variant}` | `admin.variants.destroy` | Admin\ProductVariantController@destroy | TV4 |
| GET | `/admin/orders` | `admin.orders.index` | Admin\OrderController@index | TV4 |
| GET | `/admin/orders/{order}` | `admin.orders.show` | Admin\OrderController@show | TV4 |
| PATCH | `/admin/orders/{order}/status` | `admin.orders.status` | Admin\OrderController@updateStatus | TV4 |
| PATCH | `/admin/orders/{order}/paid` | `admin.orders.paid` | Admin\OrderController@markPaid | TV4 |
| GET | `/admin/orders/{order}/in` | `admin.orders.print` | Admin\OrderController@print | TV4 |
| GET | `/admin/users` | `admin.users.index` | Admin\UserController@index | TV4 |
| GET | `/admin/users/{user}` | `admin.users.show` | Admin\UserController@show | TV4 |
| PATCH | `/admin/users/{user}/toggle` | `admin.users.toggle` | Admin\UserController@toggle | TV4 |
| GET | `/admin/coupons` | `admin.coupons.index` | Admin\CouponController@index | TV4 |
| GET | `/admin/coupons/create` | `admin.coupons.create` | Admin\CouponController@create | TV4 |
| POST | `/admin/coupons` | `admin.coupons.store` | Admin\CouponController@store | TV4 |
| GET | `/admin/coupons/{coupon}/edit` | `admin.coupons.edit` | Admin\CouponController@edit | TV4 |
| PUT | `/admin/coupons/{coupon}` | `admin.coupons.update` | Admin\CouponController@update | TV4 |
| DELETE | `/admin/coupons/{coupon}` | `admin.coupons.destroy` | Admin\CouponController@destroy | TV4 |
| GET | `/admin/reviews` | `admin.reviews.index` | Admin\ReviewController@index | TV4 |
| PATCH | `/admin/reviews/{review}/toggle` | `admin.reviews.toggle` | Admin\ReviewController@toggle | TV4 |
| DELETE | `/admin/reviews/{review}` | `admin.reviews.destroy` | Admin\ReviewController@destroy | TV4 |
| GET | `/admin/contacts` | `admin.contacts.index` | Admin\ContactController@index | TV4 |
| GET | `/admin/contacts/{contact}` | `admin.contacts.show` | Admin\ContactController@show | TV4 |
| PATCH | `/admin/contacts/{contact}/read` | `admin.contacts.read` | Admin\ContactController@markRead | TV4 |
| DELETE | `/admin/contacts/{contact}` | `admin.contacts.destroy` | Admin\ContactController@destroy | TV4 |
| GET | `/admin/sao-luu` | `admin.backups.index` | Admin\BackupController@index | TV4 |
| POST | `/admin/sao-luu` | `admin.backups.store` | Admin\BackupController@store | TV4 |
| POST | `/admin/sao-luu/tai-len` | `admin.backups.upload` | Admin\BackupController@upload | TV4 |
| GET | `/admin/sao-luu/{file}` | `admin.backups.download` | Admin\BackupController@download | TV4 |
| POST | `/admin/sao-luu/{file}/phuc-hoi` | `admin.backups.restore` | Admin\BackupController@restore | TV4 |
| DELETE | `/admin/sao-luu/{file}` | `admin.backups.destroy` | Admin\BackupController@destroy | TV4 |

Tham số `{file}` của 3 route sao lưu cuối ràng buộc `->where('file', '[A-Za-z0-9_-]+\.sql')`: chỉ nhận tên gồm chữ, số, `-`, `_` và đuôi `.sql`.

**Lịch sử:** từ Giai đoạn 2 tới Giai đoạn 5, route chưa có Controller được khai báo tạm bằng `Route::view(...)` để menu không lỗi; Giai đoạn 6 đã thay hết bằng route tới Controller. Các route `/design-system`, `/xem-trang-loi/{code}`, API lọc sản phẩm, xem nhanh, giỏ hàng, mã giảm giá, yêu thích đã bỏ ở Giai đoạn 8.

Các nhóm `categories`, `products`, `coupons` dùng `Route::resource()->except('show')`; `orders`, `users` dùng `->only(['index','show'])`; `reviews` dùng `->only(['index','destroy'])`; `contacts` dùng `->only(['index','show','destroy'])`.

## 8. Quy trình Git của nhóm

```bash
# TV1 làm một lần
git init -b main
git add .
git commit -m "feat: khởi tạo dự án Bloomie (Laravel 13, Laragon, cấu hình .env, helpers)"
git remote add origin https://github.com/<tai-khoan>/bloomie.git
git push -u origin main
git checkout -b dev && git push -u origin dev

# Mỗi thành viên, mỗi chức năng
git checkout dev && git pull
git checkout -b feature/tv3-gio-hang
# ... code ...
git add . && git commit -m "feat: CartService và trang giỏ hàng"
git push -u origin feature/tv3-gio-hang
# → tạo Pull Request vào dev trên GitHub, TV1 review rồi merge

# Sau khi dev có migration mới: chạy migrate để thêm bảng, cột mới
php artisan migrate
# Dữ liệu mẫu chung của nhóm là database/bloomie.sql: muốn về đúng bộ mẫu thì Import lại file này (README, mục Cài đặt)
```

Trên GitHub: **Settings → Branches → Add rule** cho `main` và `dev`: bật "Require a pull request before merging" để không ai push thẳng.
