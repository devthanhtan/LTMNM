# Bloomie · Website thời trang nữ

Đồ án học phần **Lập trình mã nguồn mở** (Trường Đại học Công Thương TP.HCM – HUIT) — xây dựng trên **Laravel 13**, **PHP 8.3**, **MySQL 8.4**, **Bootstrap 5 (CDN)**, CSS/JS thuần (không dùng Node.js, npm, Vite).

---

## 1. Yêu cầu môi trường

- **Laragon** (Apache, PHP `>= 8.3`, MySQL `8.x`, Composer `2.x`).
- **PHP extensions:** `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `gd`, `curl`.

---

## 2. Hướng dẫn cài đặt & chạy dự án

Đặt mã nguồn tại `C:\laragon\www\WebsiteThoiTrang`, mở **Laragon Terminal** và thực hiện lần lượt:

```powershell
cd C:\laragon\www\WebsiteThoiTrang

# 1. Cài thư viện PHP
composer install

# 2. Tạo file cấu hình môi trường và khóa ứng dụng
copy .env.example .env
php artisan key:generate

# 3. Tạo cơ sở dữ liệu utf8mb4
mysql -u root -e "CREATE DATABASE IF NOT EXISTS websitethoitrang CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 4. Nạp dữ liệu mẫu (chọn 1 trong 2 cách)
# Cách A (khuyên dùng): Import file SQL chính thức của nhóm
mysql -u root --default-character-set=utf8mb4 websitethoitrang -e "source database/bloomie.sql"

# Cách B: Chạy toàn bộ 15 migration + 9 seeder
php artisan migrate:fresh --seed

# 5. Xóa cache cấu hình / route / view
php artisan optimize:clear
```

### Khởi chạy website
- **Cách 1 — Qua Apache (Laragon):** bấm **Start All** / **Reload** trong Laragon, mở trình duyệt truy cập `http://websitethoitrang.test` (hoặc `:8080` tùy cổng Apache; nhớ chỉnh `APP_URL` trong `.env` cho khớp).
- **Cách 2 — Qua Artisan:** chạy `php artisan serve` rồi mở `http://127.0.0.1:8000`.

---

## 3. Cấu hình file `.env`

Mở file `.env` ở thư mục gốc để cấu hình kết nối CSDL, gửi mã OTP qua Gmail thật, VietQR và Cloudinary:

```env
APP_NAME="Bloomie"
APP_URL=http://127.0.0.1:8000

# ---- Cơ sở dữ liệu MySQL ----
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=websitethoitrang
DB_USERNAME=root
DB_PASSWORD=

# ---- Gửi email mã OTP thật qua Gmail SMTP (Đăng ký & Quên mật khẩu) ----
# Dùng MAIL_MAILER=log nếu chỉ muốn ghi email ra storage/logs/laravel.log khi chạy offline
MAIL_MAILER=smtp
MAIL_SCHEME=
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=email_cua_ban@gmail.com
MAIL_PASSWORD=mat_khau_ung_dung_16_ky_tu
MAIL_FROM_ADDRESS="email_cua_ban@gmail.com"
MAIL_FROM_NAME="Bloomie Fashion"

# ---- Thông tin cửa hàng & chuyển khoản VietQR ----
SHOP_HOTLINE=0909000000
SHOP_EMAIL=hello@bloomie.test
SHOP_ADDRESS="140 Lê Trọng Tấn, Phường Tây Thạnh, TP. Hồ Chí Minh"
SHOP_FREE_SHIP_THRESHOLD=499000
SHOP_SHIPPING_FEE=30000

SHOP_BANK_ID=MB
SHOP_BANK_ACCOUNT=0000000000
SHOP_BANK_NAME="BLOOMIE FASHION"

# ---- Lưu trữ ảnh trên Cloudinary (để trống sẽ tự lưu cục bộ vào public/uploads) ----
CLOUDINARY_CLOUD_NAME=
CLOUDINARY_API_KEY=
CLOUDINARY_API_SECRET=
```

> **Cách lấy `MAIL_PASSWORD` (Gmail App Password):** Vào Tài khoản Google → **Bảo mật** → bật **Xác minh 2 bước** → vào **Mật khẩu ứng dụng** → tạo tên `Bloomie` → copy chuỗi **16 ký tự** (bỏ khoảng trắng) dán vào `MAIL_PASSWORD`. Sau khi sửa `.env`, chạy `php artisan optimize:clear`.

---

## 4. Cấu trúc thư mục dự án

```text
WebsiteThoiTrang/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/           # LoginController, RegisterController (OTP), PasswordResetController (OTP 3 bước)
│   │   │   ├── Client/         # Home, Product, Cart, Checkout (VietQR), Order, Account, Review, Wishlist, Page
│   │   │   └── Admin/          # Dashboard (Chart.js), Category, Product, ProductVariant, Order, Coupon, User, Review, Contact, Backup
│   │   ├── Middleware/         # EnsureUserIsAdmin, EnsureUserIsActive
│   │   └── Requests/           # 15 Form Request kiểm tra dữ liệu & thông báo lỗi tiếng Việt
│   ├── Models/                 # 10 Eloquent Model (User, Category, Product, ProductImage, ProductVariant, Coupon, Order, OrderItem, Review, Contact)
│   ├── Policies/               # OrderPolicy (xem/hủy đơn), ReviewPolicy (đánh giá sau khi nhận hàng)
│   ├── Services/               # CartService (giỏ hàng session), OrderService (transaction + lockForUpdate)
│   └── helpers.php             # format_vnd(), image_url(), upload_image() (Cloudinary / local), delete_uploaded_image(), unique_slug()
├── config/
│   ├── home.php                # Dữ liệu khối trang chủ (hero slides, lookbook, Instagram)
│   └── shop.php                # Cấu hình cửa hàng, phí ship, ngân hàng VietQR, thành viên nhóm
├── database/
│   ├── bloomie.sql             # File SQL dữ liệu mẫu chính thức (60 sản phẩm, 180 ảnh chụp thật riêng biệt)
│   ├── factories/              # 10 Factory phục vụ seeder và kiểm thử PHPUnit
│   ├── migrations/             # 15 Migration định nghĩa đầy đủ bảng, khóa ngoại, chỉ mục unique
│   └── seeders/                # 9 Seeder + seeders/data/catalog.php (bộ danh mục & 60 sản phẩm chuẩn)
├── public/
│   ├── css/                    # app.css (hệ thiết kế Soft Editorial), admin.css (giao diện quản trị)
│   └── js/                     # cart.js (chọn màu/size Shopee, đổi ảnh theo màu, nút chuyển ảnh), search.js, confirm.js (Modal), otp-input.js
├── resources/views/
│   ├── layouts/                # app.blade.php (khách hàng), admin.blade.php (quản trị)
│   ├── auth/                   # login, register, register-otp, forgot-password, forgot-password-otp, reset-password
│   ├── client/                 # Trang chủ, danh sách, chi tiết sản phẩm, giỏ hàng, thanh toán/VietQR, tài khoản, trang tĩnh
│   ├── admin/                  # Tổng quan, CRUD danh mục, sản phẩm & biến thể, đơn hàng & hóa đơn in, khách hàng, mã giảm giá, đánh giá, liên hệ, sao lưu
│   ├── emails/                 # otp.blade.php (mẫu email HTML gửi mã OTP 6 chữ số)
│   ├── partials/               # header, footer, flash, confirm-modal (Bootstrap 5 Modal), vendor-styles/scripts
│   └── components/             # Blade component ẩn danh (<x-input>, <x-alert>, <x-price>, <x-product-card>, <x-status-badge>...)
├── routes/web.php              # Toàn bộ định tuyến khách hàng, xác thực OTP, API gợi ý tìm kiếm và khu vực /admin
└── tests/Feature/              # 8 Feature Test PHPUnit kiểm tra các luồng cốt lõi
```

---

## 5. Thiết kế Cơ sở dữ liệu

CSDL `websitethoitrang` (`utf8mb4_unicode_ci`) gồm **12 bảng nghiệp vụ chính** (kèm các bảng hệ thống `cache`, `jobs`, `sessions`):

| Bảng | Vai trò chính | Khóa ngoại & Quy tắc xóa |
|---|---|---|
| `users` | Tài khoản khách hàng & quản trị (`role`, `is_active`, `password` bcrypt) | `email` UNIQUE |
| `password_reset_tokens` | Lưu mã OTP 6 chữ số đã băm (hiệu lực 5 phút) cho chức năng quên mật khẩu | Khóa chính `email` |
| `categories` | Danh mục sản phẩm 2 cấp (cha – con), có `sort_order` xếp thứ tự hiển thị | `parent_id → categories.id` (`RESTRICT`), `slug` UNIQUE |
| `products` | Thông tin sản phẩm, giá gốc `price`, giá sale `sale_price`, `is_featured`, `is_active` | `category_id → categories.id` (`RESTRICT`), `slug` UNIQUE |
| `product_images` | Ảnh chi tiết sản phẩm, gồm cột `color` gắn tên màu để tự đổi ảnh khi khách chọn màu | `product_id → products.id` (`CASCADE`) |
| `product_variants` | Biến thể `size`, `color`, `color_hex`, `sku` (UNIQUE), tồn kho `stock` | `product_id → products.id` (`CASCADE`), UNIQUE `(product_id, size, color)` |
| `wishlists` | Danh sách sản phẩm yêu thích của từng khách hàng | Khóa chính kép `(user_id, product_id)` (`CASCADE`) |
| `coupons` | Mã giảm giá theo phần trăm (`percent`) hoặc số tiền cố định (`fixed`), ngày hiệu lực, giới hạn lượt dùng | `code` UNIQUE |
| `orders` | Đơn hàng, mã `BL...`, `checkout_token` (chống đặt trùng), phương thức `cod` / `bank_transfer`, `status`, `is_paid` | `user_id → users.id` (`RESTRICT`), `coupon_id → coupons.id` (`SET NULL`) |
| `order_items` | Chi tiết dòng hàng, chụp snapshot tên, size, màu, ảnh, đơn giá tại thời điểm đặt | `order_id` (`CASCADE`), `product_variant_id` (`SET NULL`) |
| `reviews` | Đánh giá 1–5 sao của khách đã hoàn thành đơn mua sản phẩm | `user_id`, `product_id` (`CASCADE`), UNIQUE `(user_id, product_id)` |
| `contacts` | Tin nhắn liên hệ từ khách hàng và trạng thái đã đọc (`is_read`) | – |

### Các nghiệp vụ nổi bật
- **Xác thực OTP Gmail:** Đăng ký lưu tạm session, chỉ tạo bản ghi `users` khi xác minh đúng OTP 6 số trong 5 phút; Quên mật khẩu tách 3 bước (nhập email → nhập 6 ô OTP tự kiểm tra + hiệu ứng sóng → đặt mật khẩu mới và xoay `remember_token`), chặn gửi lại trong 30 giây ở cả client & server.
- **Đặt hàng & Hủy đơn an toàn:** `OrderService` dùng `DB::transaction` + `lockForUpdate()`, tính tiền hoàn toàn ở server, có `checkout_token` chống F5 đặt trùng; hủy đơn tự hoàn tồn kho và lượt dùng mã giảm giá.
- **Thanh toán VietQR:** Sau khi đặt đơn chuyển khoản, trang dừng ở bước **Chờ quét mã QR** (chưa hiện cảm ơn đặt hàng thành công) và tự động kiểm tra trạng thái mỗi 4 giây cho tới khi admin xác nhận đã nhận tiền.
- **Quản trị & UX:** Hộp thoại xác nhận Bootstrap 5 Modal đồng bộ giao diện Bloomie thay cho `confirm()`, bộ chọn màu/size dạng nút bấm kiểu Shopee tự đổi ảnh theo màu, bảng màu quản trị tự điền tên màu tiếng Việt, sao lưu & phục hồi `.sql` trực tiếp tại `/admin/sao-luu`.

---

## 6. Tài khoản, dữ liệu mẫu & kiểm thử

- **Quản trị viên (`/admin`):** `admin@bloomie.test` / `12345678`
- **Khách hàng mẫu:** `khach@bloomie.test` / `12345678`
- **Mã giảm giá mẫu:**
  - `BLOOMIE10` — Giảm 10%, tối đa `100.000₫`, đơn tối thiểu `300.000₫`
  - `FREESHIP` — Giảm `30.000₫`, đơn tối thiểu `199.000₫`
  - `SUMMER50K` — Giảm `50.000₫`, đơn tối thiểu `599.000₫`
- **Số liệu trong `database/bloomie.sql`:** `11` tài khoản, `34` danh mục (9 danh mục gốc), **`60` sản phẩm**, **`180` ảnh chụp thật riêng biệt** (3 ảnh/sản phẩm, 0% trùng lặp, đã gắn màu từng ảnh), `174` biến thể, `24` đơn hàng mẫu trong 6 tháng, `16` đánh giá, `15` yêu thích và `6` tin liên hệ.

### Lệnh kiểm thử & bảo trì

```powershell
php artisan test              # Chạy 8 Feature Test PHPUnit (SQLite :memory:)
php vendor/bin/pint           # Chuẩn hóa code style PSR-12
php artisan optimize:clear    # Xóa cache config, route, view
php artisan route:list --except-vendor
```

---

## 7. Dữ liệu mẫu chuẩn để copy-paste khi demo / báo cáo

Phần dưới đây viết sẵn nội dung chân thực như sản phẩm thời trang thực tế, giúp bạn copy dán nhanh khi demo chức năng **Thêm danh mục** và **Thêm sản phẩm / biến thể** trong trang quản trị `/admin`.

### 7.1. Danh mục mẫu (`/admin/danh-muc/tao`)

| Tên danh mục | Danh mục cha | Thứ tự hiển thị |
|---|---|---|
| `Bộ sưu tập Xuân Hè` | Không có (đây là danh mục gốc) | `0` |
| `Đầm lụa tiệc tối` | `Váy/Đầm` | `5` |
| `Áo khoác dạ tweed` | `Áo khoác` | `4` |

---

### 7.2. Sản phẩm mẫu 1 — Đầm dự tiệc (`/admin/san-pham/tao`)

- **Tên sản phẩm:** `Đầm lụa cổ đổ dự tiệc Bloomie Rosé`
- **Danh mục:** `Đầm dự tiệc`
- **Giá gốc:** `890000`
- **Giá khuyến mãi:** `740000`
- **Hiển thị:** Bật `Đang bán`, bật `Sản phẩm nổi bật`
- **Mô tả:**
  > Thiết kế đầm lụa dáng midi cổ đổ mềm mại lấy cảm hứng từ phong cách tiệc tối thanh lịch. Đường cắt chéo vải ôm nhẹ vòng eo giúp tôn dáng tự nhiên mà vẫn thoải mái khi di chuyển. Phần dây vai mảnh có tăng đơ điều chỉnh độ dài, dễ dàng phối cùng giày cao gót quai mảnh và túi kẹp nách tối giản cho những buổi tiệc tối, hẹn hò hoặc sự kiện cuối năm.
- **Chất liệu & bảo quản:**
  > Lụa satin cao cấp (95% lụa tơ nhân tạo, 5% spandex), bề mặt ánh ngọc trai nhẹ, rủ tự nhiên và thoáng mát trên da. Giặt tay nhẹ nhàng với nước lạnh, không vắt xoắn mạnh; phơi bằng móc gỗ trong bóng râm và ủi hơi nước ở nhiệt độ thấp mặt trái.
- **Biến thể gợi ý (thêm sau khi lưu sản phẩm):**
  - Size `S`, `M`, `L` · Tên màu: `Hồng phấn` · Mã màu: `#F6CFDD` · Tồn kho: `15`
  - Size `S`, `M`, `L` · Tên màu: `Đỏ rượu` · Mã màu: `#691626` · Tồn kho: `10`

---

### 7.3. Sản phẩm mẫu 2 — Áo sơ mi công sở (`/admin/san-pham/tao`)

- **Tên sản phẩm:** `Áo sơ mi tơ tay bồng thanh lịch Celina`
- **Danh mục:** `Áo sơ mi`
- **Giá gốc:** `540000`
- **Giá khuyến mãi:** `460000`
- **Hiển thị:** Bật `Đang bán`
- **Mô tả:**
  > Áo sơ mi dáng suông nhẹ với chi tiết cổ đức mềm và tay bồng bo cổ tay tạo nét nữ tính hiện đại cho nàng công sở. Hàng khuy ngọc trai cùng tông vải mang lại vẻ ngoài tinh tế, chỉn chu. Dễ dàng sơ vin cùng quần tây ống suông khi đi làm hoặc phối chân váy midi xếp ly cho buổi cà phê cuối tuần.
- **Chất liệu & bảo quản:**
  > Vải tơ tằm pha cotton (65% cotton, 35% tơ tằm nhân tạo) mỏng nhẹ, thấm hút tốt, ít nhăn hơn sơ mi truyền thống và có độ rủ vừa phải. Giặt máy chế độ nhẹ trong túi giặt, không dùng thuốc tẩy, phơi nơi thoáng gió tránh nắng gắt.
- **Biến thể gợi ý:**
  - Size `S`, `M`, `L`, `XL` · Tên màu: `Trắng ngà` · Mã màu: `#FAF7F0` · Tồn kho: `20`
  - Size `S`, `M`, `L` · Tên màu: `Xanh pastel` · Mã màu: `#B8D8E8` · Tồn kho: `12`

---

### 7.4. Sản phẩm mẫu 3 — Phụ kiện túi xách (`/admin/san-pham/tao`)

- **Tên sản phẩm:** `Túi đeo vai da mềm nắp gập tối giản Noémie`
- **Danh mục:** `Túi xách`
- **Giá gốc:** `620000`
- **Giá khuyến mãi:** `530000`
- **Hiển thị:** Bật `Đang bán`
- **Mô tả:**
  > Mẫu túi đeo vai phom chữ nhật bo góc mềm mại, thiết kế nắp gập khóa nam châm ẩn giúp thao tác đóng mở nhanh gọn. Bên trong lót vải nhung mịn gồm 1 ngăn lớn đựng vừa điện thoại màn hình lớn, ví dài, son và gương nhỏ cùng 1 ngăn phụ có khóa kéo. Đi kèm 2 dây đeo (dây ngắn kẹp nách và dây dài đeo chéo) linh hoạt theo nhiều phong cách.
- **Chất liệu & bảo quản:**
  > Da tổng hợp cao cấp bề mặt lì mịn, chống thấm nước nhẹ và hạn chế bong tróc; phụ kiện khoen khóa hợp kim mạ vàng nhạt chống xỉn màu. Lau sạch bằng khăn ẩm mềm sau khi sử dụng, bảo quản nơi khô ráo và nhồi giấy giữ phom khi không dùng.
- **Biến thể gợi ý (phụ kiện dùng size `Free` — trang khách tự ẩn mục chọn size):**
  - Size `Free` · Tên màu: `Kem` · Mã màu: `#F5ECD7` · Tồn kho: `18`
  - Size `Free` · Tên màu: `Đen` · Mã màu: `#1F1A1C` · Tồn kho: `14`
