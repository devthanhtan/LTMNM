# Giai đoạn 1 – Cơ sở dữ liệu

> Migration · Model · Factory · Seeder · dữ liệu mẫu `database/bloomie.sql`. Người phụ trách: **[TV1] – Trưởng nhóm**.
> **Cập nhật sau Giai đoạn 8.** Model không còn enum, trait, scope, accessor; dữ liệu mẫu chính thức là file `database/bloomie.sql`,
> nạp bằng cách Import như bài sao lưu, phục hồi trên lớp. Seeder vẫn giữ, viết lại kiểu Lab 6. Chi tiết thay đổi xem [`docs/12`](12-giai-doan-8-don-gian-hoa.md).

## 1. Danh sách file

| File | Nội dung | TV |
|---|---|---|
| `database/migrations/0001_01_01_000000_create_users_table.php` | Sửa bảng users mặc định: thêm phone, address, role, is_active; bỏ email_verified_at | TV1 |
| `database/migrations/2026_10_14_000001` … `000010` | 10 bảng nghiệp vụ, đánh số theo thứ tự khóa ngoại | TV1 |
| `app/Models/User, Category, Product, ProductImage, ProductVariant, Coupon, Order, OrderItem, Review, Contact` | Quan hệ `hasMany`, `belongsTo`; `$fillable`; `casts()`; mảng hằng như `Order::STATUSES`; hàm thường như `finalPrice()`, `label()` | TV1 (TV3, TV4 bổ sung hàm nghiệp vụ ở giai đoạn 4, 5) |
| `database/factories/*Factory.php` (10 file) | Dữ liệu giả cho 8 test và seeder; còn 3 state `UserFactory::admin()`, `OrderFactory::completed()`, `OrderItemFactory::forVariant()` | TV1 |
| `database/seeders/*Seeder.php` (9 file) | Dữ liệu thử kiểu Lab 6: mảng cố định, vòng lặp, `create()`, `factory()->count()` | TV1 |
| `database/bloomie.sql` | Dữ liệu mẫu chính thức, xuất bằng `mysqldump`; Import bằng phpMyAdmin, Adminer, HeidiSQL hoặc lệnh `mysql` | TV1 |
| `app/helpers.php` (`image_url()`), `public/images/placeholder.svg` | Đổi đường dẫn ảnh trong CSDL thành URL; ảnh thay thế khi thiếu | TV1 |

Migration được đổi tên thành số thứ tự `000001` … `000010` vì Laravel chạy migration theo thứ tự tên file: bảng được tham chiếu (categories, products, users) phải tạo trước bảng chứa khóa ngoại (products, order_items…).

## 2. Luồng trạng thái đơn hàng

```mermaid
stateDiagram-v2
    [*] --> pending: Khách đặt hàng
    pending --> confirmed: Admin xác nhận
    pending --> cancelled: Khách hoặc admin hủy, hoàn kho
    confirmed --> shipping: Bàn giao vận chuyển
    confirmed --> cancelled: Admin hủy, hoàn kho
    shipping --> completed: Giao thành công
    completed --> [*]
    cancelled --> [*]
```

Luồng này là mảng hằng `Order::NEXT_STATUSES` (mỗi trạng thái kèm danh sách trạng thái được đi tiếp) và được kiểm tra ở server bằng `$order->canChangeTo($status)`, hàm này chỉ gọi `in_array`. Khách chỉ tự hủy được khi đơn còn `pending`: `OrderPolicy::cancel()` và `OrderService::cancel()` cùng kiểm tra điều này.

## 3. Quan hệ Eloquent

| Model | Phương thức | Loại quan hệ | Ý nghĩa |
|---|---|---|---|
| User | `orders()`, `reviews()` | hasMany | Đơn hàng, đánh giá của khách |
| Category | `parent()` / `children()` | belongsTo / hasMany **tự tham chiếu** | Áo > Áo sơ mi |
| Category | `products()` | hasMany | Sản phẩm trực tiếp của danh mục |
| Product | `category()` | belongsTo | Danh mục con chứa sản phẩm |
| Product | `images()`, `variants()`, `reviews()`, `visibleReviews()` | hasMany | Ảnh theo `sort_order`, biến thể theo size rồi màu, đánh giá, đánh giá đang hiện |
| ProductImage, ProductVariant | `product()` | belongsTo | |
| ProductVariant | `orderItems()` | hasMany | |
| Coupon | `orders()` | hasMany | Đơn đã dùng mã |
| Order | `user()`, `coupon()` / `items()` | belongsTo / hasMany | |
| OrderItem | `order()`, `variant()` | belongsTo | `variant` có thể null khi biến thể đã bị xóa |
| Review | `user()`, `product()` | belongsTo | |

Bảng `wishlists` không có model: `WishlistController` đọc, ghi bằng `DB::table('wishlists')` với `exists()`, `insert()`, `delete()`; trang `/yeu-thich` lấy danh sách bằng JOIN như Lab 5. Cột `size` kiểu ENUM nên `orderBy('size')` trên MySQL sắp đúng thứ tự khai báo S, M, L, XL, Free.

**Mảng hằng thay cho enum:** `Order::STATUSES` (nhãn, class badge, icon của 5 trạng thái), `Order::FLOW`, `Order::NEXT_STATUSES`, `Order::PAYMENT_METHODS`, `Coupon::TYPES`, `ProductVariant::SIZES`, `ProductVariant::LOW_STOCK_THRESHOLD`, `Product::NEW_ARRIVAL_DAYS`. Cột trong CSDL vẫn lưu chuỗi như `'pending'`, `'cod'`.

**Hàm thường thay cho accessor:** `$product->finalPrice()`, `isOnSale()`, `discountPercent()`, `isNew()`, `isInStock()`, `thumbnailUrl()`; `$category->imageUrl()`, `selfAndChildrenIds()`; `$image->url()`; `$variant->label()` ("M / Hồng phấn"), `isRunningLow()`, `isOutOfStock()`; `$item->lineTotal()`, `thumbnailUrl()`; `$order->statusLabel()`, `paymentLabel()`, `canChangeTo()`, `needsTransfer()`, `qrUrl()`; `$coupon->checkUsable()`, `label()`, `calculateDiscount()`, `hasUsesLeft()`; `$user->isAdmin()`.

**Hàm static dùng chung:** `Category::menu()` (danh mục gốc kèm con cho header, footer, menu điện thoại), `Product::findInOrder($ids)`, `Order::pendingCount()`, `Order::generateCode()`, `Contact::unreadCount()`.

## 4. Quyết định thiết kế (chuẩn bị vấn đáp)

1. **Tiền lưu `DECIMAL(12,0)`, model ép kiểu `integer`.** DECIMAL lưu chính xác tuyệt đối, FLOAT lưu xấp xỉ nên cộng tiền có thể lệch. Tiền Việt không có phần lẻ nên PHP làm việc với số nguyên.
2. **Tồn kho theo biến thể** (size + màu) chứ không theo sản phẩm, vì mỗi tổ hợp hết hàng độc lập. Cột `stock` là UNSIGNED nên CSDL từ chối số âm, là lớp bảo vệ cuối nếu code trừ kho sai.
3. **`order_items` lưu snapshot** tên, size, màu, ảnh, giá. Sản phẩm đổi giá hay bị xóa thì hóa đơn cũ vẫn đúng như lúc mua.
4. **Chọn onDelete theo ý nghĩa nghiệp vụ.** `restrict` cho danh mục (còn con, còn sản phẩm) và users có đơn; `cascade` cho ảnh, biến thể, wishlist, đánh giá; `set null` cho coupon của đơn và biến thể của dòng đơn. Tên ràng buộc thật trong CSDL xem ở mục 7.
5. **Ràng buộc unique kép**: `product_variants(product_id, size, color)`, `reviews(user_id, product_id)`, khóa chính kép `wishlists(user_id, product_id)`. CSDL tự chặn dữ liệu trùng kể cả khi code quên kiểm tra.
6. **Index theo truy vấn thật**: `products(is_active, created_at)` cho trang danh sách "mới nhất"; `orders(status, created_at)` cho dashboard doanh thu; `reviews(product_id, is_visible)` cho trang chi tiết. Không thêm index đơn lẻ trùng với cột đầu của index ghép.
7. **Cột trạng thái không nằm trong `$fillable`**: `users.role`, `users.is_active`, `orders.status`, `orders.is_paid`, `coupons.used_count`, `reviews.is_visible`, `contacts.is_read`. Kẻ xấu thêm `<input name="role" value="admin">` vào form đăng ký cũng không thành admin được. Code nghiệp vụ đổi các cột này bằng cách gán trực tiếp rồi `save()`, VD `$order->status = 'confirmed';`.
8. **Mảng hằng trong model thay cho enum PHP.** Nhãn tiếng Việt, màu badge, luồng chuyển trạng thái nằm tập trung trong `Order::STATUSES`, `Order::NEXT_STATUSES`; form dùng `foreach` trên mảng để in `<option>`, Form Request kiểm tra bằng rule chuỗi `in:pending,confirmed,...`. Cách này chỉ cần mảng và `in_array` của PHP cơ bản.
9. **Slug tạo ở controller quản trị**: hàm `unique_slug()` trong `app/helpers.php` gọi `Str::slug()` để bỏ dấu tiếng Việt, "Đầm dự tiệc" thành `dam-du-tiec`; nếu slug đã có thì thêm số `time()` phía sau. Form Request kiểm tra tên không trùng bằng `unique:products,name`. Factory tự ghép slug cho dữ liệu thử.
10. **Mã đơn `BL` + yymmdd + 5 ký tự ngẫu nhiên** (VD `BL261016K7Q2M`), tạo bằng `'BL'.date('ymd').strtoupper(Str::random(5))`, lặp lại nếu trùng. URL dùng mã này thay cho id 1, 2, 3 nên người khác không đoán được số đơn.
11. **Luôn nạp trước quan hệ bằng `with()`** khi lặp danh sách, VD `Product::with(['images', 'variants'])`, để không phát sinh N+1 câu truy vấn. `AppServiceProvider` chỉ còn `Paginator::useBootstrapFive()`.
12. **Seeder gán cột ngoài `$fillable` trực tiếp rồi `save()`**, VD `$order->status = $status; $order->created_at = $placedAt; $order->save();`, giống cách code nghiệp vụ đổi trạng thái, không dùng `forceCreate()`.
13. **Dữ liệu chung của nhóm là file `.sql`** chứ không phải lệnh seed: seeder dùng `rand()`, `inRandomOrder()` nên mỗi lần chạy ra số liệu hơi khác; file `bloomie.sql` thì ai Import cũng có cùng sản phẩm, đơn, tồn kho để demo và chụp ảnh.
14. **Cú pháp model cổ điển**: Laravel 13 có thêm attribute `#[Fillable]`, nhưng nhóm dùng `$fillable`, `casts()` cho khớp giáo trình; hai cách tương đương nhau.

## 5. Dữ liệu mẫu

Dữ liệu chính thức là `database/bloomie.sql`, cách Import xem [README, mục Cài đặt](../README.md#cài-đặt-trên-laragon). Lệnh `php artisan migrate:fresh --seed` xóa sạch mọi bảng rồi tạo lại bằng seeder, chỉ chạy trên CSDL thử.

| Tài khoản | Email | Mật khẩu | Ghi chú |
|---|---|---|---|
| Quản trị | admin@bloomie.test | 12345678 | role = admin |
| Khách demo | khach@bloomie.test | 12345678 | Có 6 đơn (chờ xác nhận, đang giao, hoàn thành, đã hủy), 5 sản phẩm yêu thích, 1 đánh giá |
| 9 khách khác | `<tên>.<số>@example.com` | 12345678 | Tên nữ tiếng Việt, địa chỉ 2 cấp sau sáp nhập 2025 |

| Bảng | Số dòng trong `bloomie.sql` | Ghi chú |
|---|---|---|
| users | 11 | 1 quản trị, 10 khách hàng |
| categories | 34 | 9 danh mục gốc, 25 danh mục con |
| products | 58 | 11 nổi bật, 30 đang giảm giá |
| product_images | 174 | Mỗi sản phẩm 3 ảnh, lưu trên Cloudinary |
| product_variants | 334 | 15 biến thể hết hàng, 21 biến thể còn 1 đến 4 cái |
| coupons | 3 | BLOOMIE10 (10%, tối đa 100.000₫, đơn từ 300.000₫), FREESHIP (30.000₫, đơn từ 199.000₫), SUMMER50K (50.000₫, đơn từ 599.000₫); dùng được tới hết 31/12/2027 |
| orders | 39 | 3 chờ xác nhận, 1 đã xác nhận, 2 đang giao, 26 hoàn thành, 7 đã hủy; 13 đơn chuyển khoản |
| order_items | 72 | Sản phẩm nổi bật được chọn nhiều hơn để mục "Bán chạy" rõ ràng |
| reviews | 25 | Chỉ từ đơn hoàn thành; 2 đánh giá spam đang bị ẩn |
| wishlists | 28 | |
| contacts | 6 | 3 đã đọc, 3 chưa đọc |
| migrations | 14 | Có sẵn nên sau khi Import, `php artisan migrate` báo không còn gì để chạy |

Đơn hoàn thành rải đều 6 tháng (từ 06/2026 tới 11/2026), tháng nào cũng có đơn hủy, để biểu đồ ở trang Tổng quan có số liệu rõ ràng. Khách demo còn đơn hoàn thành chưa đánh giá để trình diễn chức năng viết đánh giá. Ngày trong file cố định theo lúc xuất (đơn mới nhất ngày 03/12/2026). Đơn mẫu đã khớp các quy tắc thanh toán: đơn chuyển khoản đã xác nhận, đang giao, hoàn thành đều đã thanh toán.

**Seeder kiểu Lab 6** chạy theo thứ tự `UserSeeder`, `CategorySeeder`, `ProductSeeder`, `CouponSeeder`, `OrderSeeder`, `ReviewSeeder`, `WishlistSeeder`, `ContactSeeder`:

| Seeder | Cách tạo dữ liệu |
|---|---|
| UserSeeder | `User::create()` cho tài khoản quản trị và khách demo, gán `role` rồi `save()`; `User::factory()->count(9)->create()` |
| CategorySeeder, ProductSeeder, CouponSeeder, ContactSeeder | Mảng cố định viết sẵn tiếng Việt, `foreach` rồi `create()`; ảnh là link picsum cố định theo slug |
| OrderSeeder | Khách demo 5 đơn đủ trạng thái, 4 đơn mới chưa xử lý, mỗi tháng trong 6 tháng 4 đơn hoàn thành và 1 đơn hủy; tính tiền giống `OrderService` |
| ReviewSeeder | Chỉ đánh giá sản phẩm trong đơn hoàn thành, mỗi khách 1 lần cho 1 sản phẩm, 2 bình luận spam bị ẩn |
| WishlistSeeder | `DB::table('wishlists')->insert()`, khách demo 5 sản phẩm, khách khác 0 đến 4 |

Seeder dùng `rand()` nên số đơn, đánh giá, lượt yêu thích mỗi lần chạy hơi khác `bloomie.sql`, VD lần chạy thử ở Giai đoạn 8.9 ra 39 đơn, 27 đánh giá, 31 lượt yêu thích, 131 ảnh.

## 6. Ảnh mẫu

Ảnh sản phẩm và danh mục trong dữ liệu mẫu là link tới `https://picsum.photos/seed/{slug}-{n}/600/800`: cùng "seed" thì luôn ra cùng một ảnh nên mọi máy thấy giống nhau, cần có Internet khi demo. Hàm `image_url()` giữ nguyên link bắt đầu bằng `http`, còn đường dẫn khác thì ghép bằng `asset()`.

Ảnh quản trị viên tải lên ở trang Sản phẩm, Danh mục được lưu bằng `$file->move(public_path('uploads/...'), $tenFile)` như bài tải file của Lab 1, CSDL lưu đường dẫn dạng `uploads/products/1760600000_ab12cd.jpg`. Thư mục `public/uploads` không đưa lên Git, nên ảnh tự tải lên chỉ có trên máy đã tải.

## 7. Từ điển dữ liệu

Sinh tự động từ `information_schema` của MySQL sau khi chạy migration, nên luôn khớp với CSDL thật. Cột "Khóa ngoại" ghi bảng được tham chiếu và hành động khi xóa.

### users

| Cột | Kiểu | NULL | Mặc định | Khóa | Khóa ngoại | Ghi chú |
|---|---|---|---|---|---|---|
| id | bigint unsigned | Không |  | PK |  |  |
| name | varchar(100) | Không |  |  |  |  |
| email | varchar(255) | Không |  | UNIQUE |  |  |
| phone | varchar(20) | Có |  |  |  |  |
| address | varchar(255) | Có |  |  |  |  |
| password | varchar(255) | Không |  |  |  |  |
| role | enum('customer','admin') | Không | customer |  |  |  |
| is_active | tinyint(1) | Không | 1 |  |  |  |
| remember_token | varchar(100) | Có |  |  |  |  |
| created_at | timestamp | Có |  |  |  |  |
| updated_at | timestamp | Có |  |  |  |  |

### categories

| Cột | Kiểu | NULL | Mặc định | Khóa | Khóa ngoại | Ghi chú |
|---|---|---|---|---|---|---|
| id | bigint unsigned | Không |  | PK |  |  |
| name | varchar(100) | Không |  |  |  |  |
| slug | varchar(120) | Không |  | UNIQUE |  |  |
| parent_id | bigint unsigned | Có |  | INDEX | categories.id (RESTRICT) |  |
| image | varchar(255) | Có |  |  |  |  |
| sort_order | int unsigned | Không | 0 |  |  |  |
| created_at | timestamp | Có |  |  |  |  |
| updated_at | timestamp | Có |  |  |  |  |

### products

| Cột | Kiểu | NULL | Mặc định | Khóa | Khóa ngoại | Ghi chú |
|---|---|---|---|---|---|---|
| id | bigint unsigned | Không |  | PK |  |  |
| category_id | bigint unsigned | Không |  | INDEX | categories.id (RESTRICT) |  |
| name | varchar(150) | Không |  |  |  |  |
| slug | varchar(180) | Không |  | UNIQUE |  |  |
| description | text | Có |  |  |  |  |
| material | text | Có |  |  |  | Chất liệu và hướng dẫn bảo quản |
| price | decimal(12,0) | Không |  |  |  | Giá gốc (đồng) |
| sale_price | decimal(12,0) | Có |  |  |  | Giá khuyến mãi, NULL = không giảm |
| thumbnail | varchar(255) | Có |  |  |  | Ảnh đại diện = ảnh đầu tiên, đọc nhanh ở trang danh sách |
| is_featured | tinyint(1) | Không | 0 |  |  |  |
| is_active | tinyint(1) | Không | 1 | INDEX |  |  |
| created_at | timestamp | Có |  |  |  |  |
| updated_at | timestamp | Có |  |  |  |  |

### product_images

| Cột | Kiểu | NULL | Mặc định | Khóa | Khóa ngoại | Ghi chú |
|---|---|---|---|---|---|---|
| id | bigint unsigned | Không |  | PK |  |  |
| product_id | bigint unsigned | Không |  | INDEX | products.id (CASCADE) |  |
| path | varchar(255) | Không |  |  |  | Link ảnh đầy đủ (ảnh mẫu picsum) hoặc đường dẫn trong public/, VD uploads/products/... |
| sort_order | int unsigned | Không | 0 |  |  |  |

### product_variants

| Cột | Kiểu | NULL | Mặc định | Khóa | Khóa ngoại | Ghi chú |
|---|---|---|---|---|---|---|
| id | bigint unsigned | Không |  | PK |  |  |
| product_id | bigint unsigned | Không |  | INDEX | products.id (CASCADE) |  |
| size | enum('S','M','L','XL','Free') | Không |  |  |  |  |
| color | varchar(50) | Không |  |  |  |  |
| color_hex | varchar(7) | Không | #CCCCCC |  |  |  |
| sku | varchar(50) | Không |  | UNIQUE |  | Mã kho, VD BL001-M-HONGPHAN |
| stock | int unsigned | Không | 0 |  |  |  |

### wishlists

| Cột | Kiểu | NULL | Mặc định | Khóa | Khóa ngoại | Ghi chú |
|---|---|---|---|---|---|---|
| user_id | bigint unsigned | Không |  | PK | users.id (CASCADE) |  |
| product_id | bigint unsigned | Không |  | PK | products.id (CASCADE) |  |
| created_at | timestamp | Không | CURRENT_TIMESTAMP |  |  |  |

### coupons

| Cột | Kiểu | NULL | Mặc định | Khóa | Khóa ngoại | Ghi chú |
|---|---|---|---|---|---|---|
| id | bigint unsigned | Không |  | PK |  |  |
| code | varchar(30) | Không |  | UNIQUE |  |  |
| type | enum('percent','fixed') | Không |  |  |  |  |
| value | decimal(12,0) | Không |  |  |  | percent: số phần trăm (10 = 10%); fixed: số tiền (50000) |
| max_discount | decimal(12,0) | Có |  |  |  | Trần số tiền giảm cho loại percent |
| min_order | decimal(12,0) | Không | 0 |  |  | Tạm tính tối thiểu để dùng mã |
| max_uses | int unsigned | Có |  |  |  | NULL = không giới hạn lượt dùng |
| used_count | int unsigned | Không | 0 |  |  |  |
| starts_at | datetime | Có |  |  |  |  |
| expires_at | datetime | Có |  |  |  |  |
| is_active | tinyint(1) | Không | 1 |  |  |  |

### orders

| Cột | Kiểu | NULL | Mặc định | Khóa | Khóa ngoại | Ghi chú |
|---|---|---|---|---|---|---|
| id | bigint unsigned | Không |  | PK |  |  |
| user_id | bigint unsigned | Không |  | INDEX | users.id (RESTRICT) |  |
| code | varchar(20) | Không |  | UNIQUE |  | Mã đơn hiển thị cho khách, VD BL261014K7Q2M |
| checkout_token | varchar(40) | Có |  | UNIQUE |  | Mã chống đặt trùng: form thanh toán gửi kèm, 2 request cùng mã chỉ tạo 1 đơn. Thêm bằng migration `2026_12_13_085522_add_checkout_token_to_orders_table` |
| receiver_name | varchar(100) | Không |  |  |  |  |
| phone | varchar(20) | Không |  |  |  |  |
| address | varchar(255) | Không |  |  |  |  |
| note | text | Có |  |  |  |  |
| subtotal | decimal(12,0) | Không |  |  |  | Tổng tiền hàng |
| discount | decimal(12,0) | Không | 0 |  |  |  |
| shipping_fee | decimal(12,0) | Không | 0 |  |  |  |
| total | decimal(12,0) | Không |  |  |  | subtotal - discount + shipping_fee |
| coupon_id | bigint unsigned | Có |  | INDEX | coupons.id (SET NULL) |  |
| payment_method | enum('cod','bank_transfer') | Không | cod |  |  |  |
| is_paid | tinyint(1) | Không | 0 |  |  |  |
| status | enum('pending','confirmed','shipping','completed','cancelled') | Không | pending | INDEX |  |  |
| cancelled_reason | varchar(255) | Có |  |  |  |  |
| created_at | timestamp | Có |  | INDEX |  |  |
| updated_at | timestamp | Có |  |  |  |  |

### order_items

| Cột | Kiểu | NULL | Mặc định | Khóa | Khóa ngoại | Ghi chú |
|---|---|---|---|---|---|---|
| id | bigint unsigned | Không |  | PK |  |  |
| order_id | bigint unsigned | Không |  | INDEX | orders.id (CASCADE) |  |
| product_variant_id | bigint unsigned | Có |  | INDEX | product_variants.id (SET NULL) |  |
| product_name | varchar(150) | Không |  |  |  |  |
| size | varchar(10) | Không |  |  |  |  |
| color | varchar(50) | Không |  |  |  |  |
| thumbnail | varchar(255) | Có |  |  |  |  |
| price | decimal(12,0) | Không |  |  |  | Đơn giá tại thời điểm đặt hàng |
| quantity | int unsigned | Không |  |  |  |  |

### reviews

| Cột | Kiểu | NULL | Mặc định | Khóa | Khóa ngoại | Ghi chú |
|---|---|---|---|---|---|---|
| id | bigint unsigned | Không |  | PK |  |  |
| user_id | bigint unsigned | Không |  | INDEX | users.id (CASCADE) |  |
| product_id | bigint unsigned | Không |  | INDEX | products.id (CASCADE) |  |
| rating | tinyint unsigned | Không |  |  |  | 1 đến 5 sao |
| comment | text | Có |  |  |  |  |
| is_visible | tinyint(1) | Không | 1 |  |  | Admin có thể ẩn đánh giá spam |
| created_at | timestamp | Có |  |  |  |  |
| updated_at | timestamp | Có |  |  |  |  |

### contacts

| Cột | Kiểu | NULL | Mặc định | Khóa | Khóa ngoại | Ghi chú |
|---|---|---|---|---|---|---|
| id | bigint unsigned | Không |  | PK |  |  |
| name | varchar(100) | Không |  |  |  |  |
| email | varchar(255) | Không |  |  |  |  |
| phone | varchar(20) | Có |  |  |  |  |
| message | text | Không |  |  |  |  |
| is_read | tinyint(1) | Không | 0 |  |  |  |
| created_at | timestamp | Có |  |  |  |  |
| updated_at | timestamp | Có |  |  |  |  |
