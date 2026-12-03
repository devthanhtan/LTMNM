# Giai đoạn 2 – Nền tảng

> **Tài liệu lịch sử.** File này ghi lại cách làm ở giai đoạn trên, trước khi đồ án được đơn giản hóa ở Giai đoạn 8 (16/10/2026).
> Nhiều kỹ thuật nhắc tới bên dưới đã bỏ hoặc được viết lại ở mức kiến thức đã học (Lab 1 đến Lab 7). Code hiện tại xem
> [docs/08](08-doc-hieu-tong-quan.md) tới [docs/11](11-doc-hieu-file-giao-dien.md); danh sách thay đổi và lý do xem
> [docs/12](12-giai-doan-8-don-gian-hoa.md).

> Xác thực, middleware, policy, layout khách + quản trị, partials, Blade Components, design system,
> chuyển động nền tảng, trang lỗi. Kiểm tra bằng request HTTP thật và Chrome headless.

## 1. Danh sách file theo thành viên

| Thành viên | File |
|---|---|
| **TV1** | `app/Http/Controllers/Auth/LoginController.php`, `RegisterController.php` · `app/Http/Controllers/Client/AccountController.php` · `app/Http/Requests/Auth/LoginRequest.php`, `RegisterRequest.php` · `app/Http/Requests/Client/UpdateProfileRequest.php`, `UpdatePasswordRequest.php` · `app/Http/Middleware/EnsureUserIsAdmin.php`, `EnsureUserIsActive.php` · `app/Policies/OrderPolicy.php` · `bootstrap/app.php` · `routes/web.php` · `app/Providers/AppServiceProvider.php` (View Composer) · `app/helpers.php` (`brand_image`, `versioned_asset`) · `lang/vi/*.php`, `lang/vi.json` · `resources/views/layouts/app.blade.php` (khung) · `auth/login`, `auth/register`, `client/account/edit`, `client/coming-soon` · `errors/layout`, `403`, `404`, `419`, `429`, `500` · `partials/vendor-styles`, `vendor-scripts`, `toasts`, `account-nav` · `components/alert`, `input` · `public/js/app.js` · `tests/Feature/ExampleTest.php` |
| **TV2** | `public/css/app.css` · `public/js/motion.js` · `partials/motion-boot`, `preloader`, `announcement-bar`, `header`, `mega-menu`, `mobile-menu`, `footer` · `components/price`, `empty-state` · `client/home` (trang chủ tạm) · `client/design-system` · `public/favicon.svg` |
| **TV3** | `components/status-badge` |
| **TV4** | `resources/views/layouts/admin.blade.php` · `admin/partials/sidebar`, `topbar` · `admin/coming-soon` · `public/css/admin.css` |

## 2. Luồng đăng nhập

```mermaid
sequenceDiagram
    actor K as Khách
    participant R as Route POST /dang-nhap
    participant LR as LoginRequest
    participant RL as RateLimiter
    participant A as Auth
    participant DB as Bảng users
    K->>R: email, mật khẩu, _token
    R->>R: Kiểm tra CSRF token, middleware guest
    R->>LR: rules(): email đúng định dạng, có mật khẩu
    LR->>RL: Khóa "email|IP" đã sai 5 lần trong 1 phút?
    alt Đã sai 5 lần
        RL-->>K: "Thử lại sau N giây" (hiện dưới ô email)
    end
    LR->>A: attempt(email, mật khẩu, ghi nhớ)
    A->>DB: SELECT * FROM users WHERE email = ?
    A->>A: So mật khẩu với chuỗi bcrypt
    alt Sai mật khẩu
        LR->>RL: hit(): cộng 1 lần sai
        LR-->>K: "Email hoặc mật khẩu không đúng."
    else Đúng nhưng tài khoản bị khóa
        LR-->>K: "Tài khoản của bạn đã bị khóa."
    else Đúng
        LR->>RL: clear(): xóa bộ đếm
        R->>R: session()->regenerate() chống session fixation
        R-->>K: Về trang định vào trước đó, admin về /admin
    end
```

## 3. Middleware và policy

| Thành phần | Gắn ở đâu | Tác dụng |
|---|---|---|
| `auth` (có sẵn) | Route tài khoản, yêu thích, quản trị | Chưa đăng nhập → chuyển tới `/dang-nhap`; request fetch nhận JSON 401 |
| `guest` (có sẵn) | `/dang-nhap`, `/dang-ky` | Đã đăng nhập → về trang chủ |
| `admin` = `EnsureUserIsAdmin` | Nhóm `/admin`, sau `auth` | Không phải admin → trang 403 kèm lý do |
| `EnsureUserIsActive` | Cả nhóm `web` (`$middleware->web(append: ...)`) | Tài khoản bị khóa bị đăng xuất ngay ở request kế tiếp, kể cả khi đang "ghi nhớ đăng nhập" |
| `OrderPolicy::view`, `cancel` | Giai đoạn 4 gọi bằng `->can('view', 'order')` | Khách chỉ xem đơn của mình; chỉ hủy được đơn đang "Chờ xác nhận". Laravel tự tìm policy theo tên, không cần đăng ký |

## 4. Trang tạm cần thay ở các giai đoạn sau

| Tên route | Giai đoạn · người làm | Thay bằng |
|---|---|---|
| `home` | GĐ3 · TV2 | `Client\HomeController@index` (trang chủ đầy đủ mục 5.4) |
| `products.index`, `categories.show` | GĐ3 · TV2 | `Client\ProductController@index`, `@category` (giữ tham số `sort=newest`, `sale=1` mà header đang dùng) |
| `contact.create`, `pages.about`, `pages.size-guide` | GĐ3 · TV2 | `ContactController`, `PageController` |
| `cart.index`, `account.orders.index`, `wishlist.index` | GĐ4 · TV3 | `CartController`, `Client\OrderController`, `WishlistController` |
| `admin.*` (8 trang) | GĐ5 · TV4 | `Route::resource()` và các controller quản trị |

## 5. Design system

**Token màu** nằm trong `:root` của `app.css`. Ba màu bổ sung có đuôi `-strong`/`-ink` để chữ cỡ nhỏ đạt chuẩn tương phản AA (tối thiểu 4,5 : 1). Tỉ lệ tính trên nền `--blush-50`:

| Màu chữ | Tỉ lệ | Dùng cho |
|---|---|---|
| `--ink` #2B1E24 | 15,3 : 1 | Tiêu đề, nút chính |
| `--text` #4A3B42 | 10,1 : 1 | Nội dung |
| `--muted` #9C8890 | 3,2 : 1 | Chỉ chữ cỡ lớn, nét trang trí |
| `--muted-strong` #7A6670 *(bổ sung)* | 5,1 : 1 | Chữ phụ cỡ nhỏ, placeholder |
| `--rose-deep` #B85C80 | 4,1 : 1 | Giá sale (in đậm), trạng thái active |
| `--rose-ink` #9E4A6C *(bổ sung)* | 5,5 : 1 | Lỗi form, "Chỉ còn 3 sản phẩm" |
| `--sage-ink` #4E7353 *(bổ sung)* | 5,1 : 1 | Chữ "Còn hàng" |

Badge SALE dùng chữ `--ink` trên nền `--blush-400` (7,3 : 1); chữ trắng trên nền này chỉ đạt 2,2 : 1 nên không dùng.

**Class chính:** `btn-bloom` (+ `--outline`, `--light`, `--ghost-light`, `--sm`, `--block`), `link-underline`, `icon-btn`, `eyebrow`, `display-hero`, `section-head` (kiểu "01 — Tiêu đề"), `bloom-card`, `form-grid`, `badge-tag--new|--sale`, `stock-note--in|--low`, `choice-chip`, `color-dot`, `skeleton`. Xem trực quan tại `/design-system`.

**Blade Components:** `<x-alert>`, `<x-input>` (giữ `old()`, hiện lỗi, nút ẩn/hiện mật khẩu, túi lỗi riêng `bag`), `<x-price>`, `<x-status-badge>`, `<x-empty-state>`. `<x-product-card>` làm ở GĐ3 cùng trang danh sách.

## 6. Chuyển động và JavaScript dùng chung

| Thuộc tính HTML | Hiệu ứng (motion.js) |
|---|---|
| `data-reveal` | Trượt lên + hiện dần khi cuộn tới |
| `data-reveal="fade"` | Chỉ hiện dần |
| `data-reveal="image"` | Ảnh mở như tấm màn kéo lên (clip-path) |
| `data-reveal-stagger` | Các phần tử con hiện lần lượt, cách nhau 0,08 giây |
| `data-split` / `data-split="load"` | Chữ hiện từng dòng qua khung che (SplitText), khi cuộn tới / ngay khi vào trang |
| `data-parallax="10"` | Ảnh trôi chậm hơn trang |

| Hàm toàn cục (app.js) | Dùng ở |
|---|---|
| `Bloomie.fetchJson(url, { method, data, params })` | Mọi lời gọi AJAX: tự gửi `X-CSRF-TOKEN`, ném lỗi kèm câu tiếng Việt |
| `Bloomie.toast(message, type)` | Thông báo góc dưới, tự tắt sau 3 giây |
| `Bloomie.setLoading(button, true/false)` | Nút đang xử lý, chặn bấm 2 lần |
| `Bloomie.confirm({ title, message, confirmText })` | Hộp xác nhận; form chỉ cần thuộc tính `data-confirm="..."` |
| `Bloomie.setCartCount(n)` | GĐ4: cập nhật số trên biểu tượng giỏ + hiệu ứng nảy |
| `Bloomie.motion.revealStagger(container)` | GĐ3: chạy hiệu ứng cho lưới sản phẩm vừa chèn bằng AJAX |

Script riêng của trang đưa vào `@push('scripts')` và phải có `defer` để chạy sau thư viện.

**Thư viện CDN (ghim phiên bản, có mã SRI):** Bootstrap 5.3.8, Bootstrap Icons 1.13.1, GSAP 3.13.0 (+ ScrollTrigger, SplitText), Lenis 1.3.26. GĐ3 thêm Swiper 11.2.10, GĐ5 thêm Chart.js 4.5.1.

## 7. Ảnh trang trí

Hàm `brand_image('images/...', 'seed')` dùng ảnh thật nếu file có trong `public/`, chưa có thì lấy picsum. Đặt ảnh thật vào các đường dẫn sau là giao diện tự đổi, không cần sửa code:

| File | Vị trí hiển thị |
|---|---|
| `public/images/hero/hero-1.jpg` | Ảnh hero trang chủ (ngang, khoảng 1920 × 1200) |
| `public/images/hero/editorial-1.jpg`, `editorial-2.jpg` | Hai ảnh "Câu chuyện mùa mới" (dọc 4 : 5) |
| `public/images/auth/login.jpg`, `register.jpg` | Nửa trái trang đăng nhập, đăng ký (dọc 3 : 4) |
| `public/images/errors/error.jpg` | Nửa phải các trang lỗi |
| `public/images/og-default.jpg` | Ảnh khi chia sẻ link lên mạng xã hội (1200 × 630) |

## 8. Đã kiểm tra

- **HTTP:** 49/49 trường hợp đạt (trang công khai, chặn khách và khách hàng vào khu vực không được phép, đăng nhập sai 6 lần bị khóa tạm, ghi nhớ đăng nhập, lỗi validation tiếng Việt, khóa tài khoản đăng xuất ngay, admin, đăng ký chặn được `role=admin`). Log Laravel không có lỗi.
- **Chrome headless:** không lỗi JavaScript; thư viện tải đủ; preloader tắt sau 1,2 giây; header ẩn khi cuộn xuống, hiện khi cuộn lên; mọi phần tử hiệu ứng đều hiện sau khi cuộn; không cuộn ngang ở màn hình 390px.
- **PHPUnit:** 2/2 đạt. `ExampleTest` thêm `RefreshDatabase` vì layout giờ đọc bảng `categories`.
