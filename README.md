# Bloomie · Website thời trang nữ

Đồ án học phần **Lập trình mã nguồn mở** (HUIT) — xây dựng trên **Laravel 13**, **PHP 8.3**, **MySQL 8.4**, **Bootstrap 5 (CDN)**, CSS/JS thuần (không dùng Node.js, npm, Vite).

## 1. Yêu cầu môi trường
- Laragon (Apache, PHP >= 8.3, MySQL 8.x, Composer 2).
- PHP extensions: `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`.

## 2. Cài đặt & chạy trên Laragon

Đặt mã nguồn tại `C:\laragon\www\WebsiteThoiTrang`, mở **Laragon Terminal** và chạy:

```bash
cd C:\laragon\www\WebsiteThoiTrang

# 1. Cài dependencies PHP
composer install

# 2. Tạo file cấu hình và APP_KEY
copy .env.example .env
php artisan key:generate

# 3. Tạo database utf8mb4
mysql -u root -e "CREATE DATABASE IF NOT EXISTS websitethoitrang CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 4. Nạp dữ liệu mẫu (chọn 1 trong 2 cách)
# Cách A: Import file SQL chính thức
mysql -u root --default-character-set=utf8mb4 websitethoitrang -e "source database/bloomie.sql"

# Cách B: Chạy migration + seeder mặc định
php artisan migrate:fresh --seed
```

> **Đã cài từ trước ngày 13/12/2026?** Sau khi `git pull`, chạy `php artisan migrate` để thêm cột `orders.checkout_token` (hoặc Import lại `database/bloomie.sql`). Thiếu cột này thì bấm "Đặt hàng" sẽ báo lỗi.

Khởi chạy:
- **Qua Apache (Laragon):** bấm **Reload** trong Laragon, truy cập `http://websitethoitrang.test` (hoặc `:8080` tùy cổng Apache; cập nhật lại `APP_URL` trong `.env` cho khớp).
- **Hoặc qua Artisan:** `php artisan serve` → `http://127.0.0.1:8000`.

## 3. Cấu hình `.env`

```env
APP_URL=http://websitethoitrang.test:8080

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=websitethoitrang
DB_USERNAME=root
DB_PASSWORD=

# VietQR
SHOP_BANK_ID=MB
SHOP_BANK_ACCOUNT=0000000000
SHOP_BANK_NAME="BLOOMIE FASHION"

# Cloudinary (để trống sẽ tự lưu ảnh cục bộ vào public/uploads)
CLOUDINARY_CLOUD_NAME=
CLOUDINARY_API_KEY=
CLOUDINARY_API_SECRET=
```

Sau khi sửa `.env`, chạy `php artisan optimize:clear`.

## 4. Tài khoản & dữ liệu mẫu

- **Admin (`/admin`):** `admin@bloomie.test` / `12345678`
- **Khách hàng:** `khach@bloomie.test` / `12345678`
- **Mã giảm giá:** `BLOOMIE10` (10%, tối đa 100.000₫, đơn từ 300.000₫), `FREESHIP` (30.000₫, đơn từ 199.000₫), `SUMMER50K` (50.000₫, đơn từ 599.000₫).
- **Dữ liệu mặc định:** 9 danh mục gốc (34 danh mục), 58 sản phẩm (174 ảnh Cloudinary), biến thể size `S, M, L, XL, Free, 36, 37, 38, 39`, đơn hàng mẫu 6 tháng, đánh giá, yêu thích, liên hệ.

## 5. Kiến trúc & tính năng kỹ thuật

- **Client:** lọc sản phẩm qua query string (`GET`), gợi ý tìm kiếm `/api/tim-kiem/goi-y` (`throttle:60,1`), giỏ hàng session (`CartService`), đặt/hủy đơn dùng `DB::transaction` + `lockForUpdate` (`OrderService`), chống đặt trùng đơn khi mạng lag bằng mã `checkout_token` (cột UNIQUE), thanh toán COD & VietQR (đơn chuyển khoản phải được admin xác nhận đã nhận tiền mới giao; khách đã thanh toán không tự hủy, admin hủy thì được nhắc hoàn tiền), phân quyền `OrderPolicy` / `ReviewPolicy`.
- **Admin (`/admin`, middleware `auth`, `admin`):** thống kê Chart.js (SQL `JOIN` / `GROUP BY` / `HAVING`), CRUD danh mục, sản phẩm & biến thể, đơn hàng (kiểm tra chuyển trạng thái + in hóa đơn), khách hàng, mã giảm giá, đánh giá, liên hệ, sao lưu & phục hồi `.sql` (`/admin/sao-luu`).
- **Lưu trữ ảnh ([app/helpers.php](app/helpers.php)):** `upload_image()` gọi Cloudinary REST API bằng `Http::attach()->post()` kèm chữ ký `sha1` (fallback `move()` vào `public/uploads`), `delete_uploaded_image()` xóa đồng bộ trên Cloudinary (bảo vệ thư mục `uploads/brand`). Controller bọc `try/catch` trả lỗi về form.

## 6. Tài liệu nộp kèm

- **Báo cáo:** [docs/bao-cao/BaoCao_DoAn_LTMNM_Bloomie.docx](docs/bao-cao/BaoCao_DoAn_LTMNM_Bloomie.docx) (bản PDF cùng thư mục).
- **Slide:** [docs/bao-cao/Slide_DoAn_LTMNM_Bloomie.pptx](docs/bao-cao/Slide_DoAn_LTMNM_Bloomie.pptx) (bản PDF dự phòng cùng thư mục).
- **Sơ đồ:** ERD, Use Case, kiến trúc MVC, trạng thái đơn trong [docs/diagrams](docs/diagrams).
- **Ảnh chụp màn hình:** [docs/screenshots](docs/screenshots).

## 7. Kiểm thử & bảo trì

```bash
php artisan test              # Chạy 8 Feature test PHPUnit (SQLite :memory:)
php vendor/bin/pint           # Chuẩn hóa code style PSR-12
php artisan optimize:clear    # Xóa cache config/route/view
php artisan route:list --except-vendor
```
