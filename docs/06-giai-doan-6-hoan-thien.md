# Giai đoạn 6 – Hoàn thiện

> **Tài liệu lịch sử.** File này ghi lại cách làm ở giai đoạn trên, trước khi đồ án được đơn giản hóa ở Giai đoạn 8 (16/10/2026).
> Nhiều kỹ thuật nhắc tới bên dưới đã bỏ hoặc được viết lại ở mức kiến thức đã học (Lab 1 đến Lab 7). Code hiện tại xem
> [docs/08](08-doc-hieu-tong-quan.md) tới [docs/11](11-doc-hieu-file-giao-dien.md); danh sách thay đổi và lý do xem
> [docs/12](12-giai-doan-8-don-gian-hoa.md).

> Bổ sung Feature test cho phần GĐ2, GĐ3 trước đây chỉ kiểm bằng script HTTP chạy trên máy, gom 7 test đề bài yêu cầu
> vào nhóm `de-bai`, thêm test chặn lỗi N+1 query; kiểm chứng cache cấu hình, route, view và chặn rủi ro test xóa nhầm
> CSDL thật; rà soát 34 trang ở khổ 375px (màn hình cảm ứng) và 1440px, sửa 5 trang bị tràn ngang và mọi vùng bấm dưới 44px;
> kiểm chế độ giảm chuyển động; checklist chạy thử toàn hệ thống (mục 5).
> Kết quả: **242/242 test PHPUnit đạt** (82 test mới), 66/68 lượt rà soát trình duyệt đạt trọn vẹn, 2 lượt còn lại là trang 404 cố ý không có meta description.

## 1. Danh sách file theo thành viên

| Thành viên | File |
|---|---|
| **TV1** (tạo mới) | `tests/Feature/Http/Controllers/Auth/RegisterControllerTest.php` · `tests/Feature/Http/Controllers/Client/AccountControllerTest.php` · `tests/Feature/Policies/OrderPolicyTest.php` · `tests/Feature/ErrorPagesTest.php` · `tests/Feature/QueryCountTest.php` · `tests/Unit/Enums/OrderStatusTest.php` · `tests/Unit/HelpersTest.php` |
| **TV1** (sửa) | `tests/Feature/Http/Controllers/Auth/LoginControllerTest.php` (thêm 8 test của GĐ2) · `phpunit.xml` (3 dòng chặn test đọc cache) · `app/Http/Controllers/Auth/LoginController.php` (chú thích `regenerate()`) · `database/factories/ProductFactory.php` (`onSale()` tính theo giá cuối cùng) · `routes/web.php` (chú thích đầu file) · gắn `#[Group('de-bai')]` vào test của TV3, TV4 · xóa `tests/Feature/ExampleTest.php`, `tests/Unit/ExampleTest.php` (test mẫu của Laravel, đã có test thật thay thế) |
| **TV2** (tạo mới) | `tests/Feature/Http/Controllers/Client/HomeControllerTest.php`, `ProductControllerTest.php`, `SearchControllerTest.php`, `ContactControllerTest.php`, `PageControllerTest.php` · `tests/Feature/Services/ProductCatalogServiceTest.php` |
| **TV2** (sửa) | `public/css/app.css`: cột lưới của `.product-detail__layout`, `.size-guide`; mục 35 mới "Rà soát điện thoại"; bỏ CSS `.coming-soon` · xóa `resources/views/client/coming-soon.blade.php` |
| **TV3** | Không đổi mã. 3 test của TV3 (thanh toán, hủy đơn) được gắn nhóm `de-bai` |
| **TV4** (sửa) | `public/css/admin.css`: cột lưới của `.order-admin__main`, `.order-admin__side`; mục "Rà soát điện thoại" trước khối giảm chuyển động; bỏ CSS `.admin-empty` · xóa `resources/views/admin/coming-soon.blade.php` |

## 2. Feature test

### 2.1 Bảy yêu cầu kiểm thử của đề bài

Mỗi test dưới đây mang thuộc tính `#[Group('de-bai')]`, chạy riêng bằng một lệnh để trình bày khi vấn đáp:

```bash
php artisan test --group=de-bai
```

| Yêu cầu của đề bài | Test | File |
|---|---|---|
| Trang chủ trả 200 | `test_home_page_returns_200_and_lists_new_arrivals` | `Client/HomeControllerTest` |
| Khách chưa đăng nhập vào `/thanh-toan` bị chuyển tới `/dang-nhap` | `test_guest_is_redirected_to_login` | `Client/CheckoutControllerTest` |
| Customer không vào được `/admin` (403) | `test_customer_gets_403_on_admin_pages`, chạy cho cả 8 trang quản trị | `Admin/DashboardControllerTest` |
| Đặt hàng trừ đúng tồn kho | `test_places_order_decrements_stock_and_clears_cart` | `Client/CheckoutControllerTest` |
| Không đặt được quá tồn kho | `test_rejects_quantity_above_stock_without_creating_order` | `Client/CheckoutControllerTest` |
| Hủy đơn hoàn kho | `test_cancelling_pending_order_restores_stock_and_coupon_usage` | `Client/OrderControllerTest` |
| Không chuyển trạng thái sai luồng | `test_rejects_skipping_a_step_in_the_flow`, `test_rejects_moving_completed_order_backwards` | `Admin/OrderControllerTest` |

Kết quả: 8 test, 15 trường hợp (test 403 lặp qua 8 trang), đều đạt.

### 2.2 Test mới cho phần trước đây chỉ kiểm bằng script

GĐ2 và GĐ3 được kiểm bằng script HTTP chạy trên một máy (`storage/app/private/qa`, git bỏ qua), nên máy khác trong nhóm không chạy lại được. Nay chuyển thành test PHPUnit nằm trong repo:

| File | Số test | Nội dung chính |
|---|---|---|
| `Auth/RegisterControllerTest` · TV1 | 8 | Đăng ký tự đăng nhập, mật khẩu băm bcrypt, email viết thường, số điện thoại bỏ khoảng trắng; bỏ qua `role=admin` gửi lén; 4 lỗi validation tiếng Việt; đã đăng nhập thì về trang chủ |
| `Auth/LoginControllerTest` · TV1, TV3 | 11 | Đăng nhập kèm lời chào; admin vào thẳng `/admin`; **session ID và CSRF token đổi sau đăng nhập** (chống session fixation); sai mật khẩu; **lần thứ 6 trong 1 phút bị chặn kể cả khi đúng mật khẩu**; tài khoản bị khóa; ghi nhớ đăng nhập tạo cookie; đăng xuất xóa sạch session; tham số `?redirect=` |
| `Client/AccountControllerTest` · TV1 | 7 | Sửa hồ sơ; giữ email của mình không bị báo trùng; email người khác bị chặn; đổi mật khẩu cần mật khẩu cũ đúng và khác mật khẩu mới (túi lỗi `updatePassword`) |
| `Policies/OrderPolicyTest` · TV1 | 7 | Ma trận quyền: chỉ chủ đơn được xem; chỉ hủy được đơn "Chờ xác nhận" (5 trạng thái) |
| `ErrorPagesTest` · TV1 | 3 | Trang 404, 403 thiết kế riêng có lý do; request `/api/*` nhận lỗi dạng JSON |
| `QueryCountTest` · TV1 | 3 | Chặn N+1 query, xem mục 2.3 |
| `Unit/Enums/OrderStatusTest` · TV1 | 4 | Đúng 5 bước chuyển hợp lệ trong 25 cặp trạng thái; trạng thái cuối; chỉ đơn chờ xác nhận được khách hủy |
| `Unit/HelpersTest` · TV1 | 10 | `format_vnd()` ra dạng 350.000₫; `discount_percent()` làm tròn, không âm |
| `Client/HomeControllerTest` · TV2 | 4 | Trang chủ 200, ẩn sản phẩm đã tắt, khối Flash sale chỉ hiện khi có hàng giảm giá |
| `Client/ProductControllerTest` · TV2 | 11 | Chỉ hiện sản phẩm đang bán; 12 sản phẩm mỗi trang, link phân trang giữ bộ lọc; danh mục gồm cả danh mục con; `?category=` chuyển sang `/danh-muc/...`; giá trị lọc lạ bị bỏ qua; tìm kiếm; API lọc; điểm trung bình chỉ tính đánh giá đang hiện; 404 với sản phẩm bị ẩn; "Bạn đã xem gần đây"; xem nhanh |
| `Client/SearchControllerTest` · TV2 | 2 | Dưới 2 ký tự không truy vấn; gợi ý kèm giá đã định dạng, bỏ sản phẩm bị ẩn |
| `Client/ContactControllerTest` · TV2 | 5 | Lưu tin nhắn; validation tiếng Việt; ô bẫy chặn robot; **tin thứ 6 trong 1 phút nhận 429** |
| `Client/PageControllerTest` · TV2 | 4 | Trang tĩnh có `<title>` riêng; bảng size in đúng số đo trong `config/shop.php` |
| `Services/ProductCatalogServiceTest` · TV2 | 6 | Lọc giá theo giá khách thực trả; lọc size và màu phải cùng 1 biến thể còn hàng; bán chạy chỉ tính đơn hoàn thành; Flash sale giảm sâu xếp trước; gợi ý tìm kiếm ưu tiên tên bắt đầu bằng từ khóa; thứ tự "đã xem gần đây" |

Hai phát hiện khi viết test:
- **`Auth::attempt()` của Laravel 13 đã tự gọi `regenerate(true)`** (trong `SessionGuard::updateSession`). Dòng `$request->session()->regenerate()` trong `LoginController` vẫn giữ vì đề bài yêu cầu và để người đọc thấy rõ biện pháp; test kiểm tra kết quả (ID và token đổi), không phụ thuộc dòng nào tạo ra nó. Đã kiểm chứng bằng cách tạm xóa dòng `invalidate()` khi đăng xuất: test đăng xuất báo lỗi đúng như mong đợi.
- **`ProductFactory::onSale()` tính giá sale từ giá ngẫu nhiên**, nên `onSale(20)->create(['price' => 500000])` có thể cho giá sale lớn hơn giá gốc. Đã sửa: giá sale là closure, Laravel tính sau khi gộp mọi tham số.

### 2.3 Test chặn N+1 query

Môi trường test bật `preventLazyLoading`, nhưng cơ chế đó chỉ bắt lỗi quên `with()` của quan hệ. Nếu view gọi một truy vấn trong vòng lặp, ví dụ `$product->reviews()->count()` cho từng thẻ sản phẩm, thì nó không bắt được. `QueryCountTest` mở 22 trang (6 trang khách, 5 trang tài khoản, 11 trang quản trị), đếm số câu SQL khi có ít bản ghi, thêm bản ghi rồi đếm lại; hai lần phải bằng nhau.

Kiểm chứng test có tác dụng: tạm thêm `{{ $product->reviews()->count() }}` vào `<x-product-card>`, test báo lỗi ngay và chỉ đúng trang bị ảnh hưởng (trang chủ từ 17 lên 27 câu SQL, danh sách từ 12 lên 17), sau đó hoàn tác.

Số câu SQL thật trên MySQL với dữ liệu mẫu đầy đủ đã ghi ở mục 8 của `docs/04` (trang khách, 2 đến 21 câu) và mục 7 của `docs/05` (trang quản trị, 3 đến 13 câu).

## 3. Tối ưu

### 3.1 Cache cấu hình, route, view

```bash
# Trước buổi demo, vấn đáp hoặc khi đưa lên máy chủ thật
php artisan optimize

# Sau khi sửa .env, sửa route hoặc kéo code mới về: xóa cache rồi mới chạy tiếp
php artisan optimize:clear
```

`optimize` gộp 4 việc: `config:cache` (gộp mọi file `config/` thành 1 file), `event:cache`, `route:cache` (dựng sẵn bảng route), `view:cache` (biên dịch sẵn toàn bộ Blade). Đã kiểm tra: lệnh chạy không lỗi; dự án không gọi `env()` ngoài thư mục `config/` (điều kiện bắt buộc của `config:cache`); route dạng closure `/xem-trang-loi/{code}` vẫn cache được.

Đo trên Apache của Laragon (OPcache đang tắt), trung vị của 5 lần sau 1 lần làm nóng:

| Trang | Chưa cache | Đã `optimize` |
|---|---|---|
| `/` | 0,78 giây | 0,66 giây |
| `/san-pham` | 0,73 giây | 0,71 giây |
| `/san-pham/dam-lua-hai-day-dang-suong` | 0,70 giây | 0,66 giây |
| `/gioi-thieu` | 0,64 giây | 0,54 giây |
| `/api/tim-kiem/goi-y?q=dam` | 0,63 giây | 0,62 giây |

VÌ SAO không để cache trong lúc làm: khi đã `config:cache`, sửa `.env` không có tác dụng; khi đã `route:cache`, route mới thêm báo 404. Cả nhóm dễ mất thời gian tìm lỗi không có thật, nên chỉ bật cache trước buổi demo.

### 3.2 Chặn test xóa nhầm CSDL thật

Phát hiện khi kiểm cache: nếu đã chạy `php artisan optimize` rồi chạy `php artisan test`, Laravel đọc file `bootstrap/cache/config.php` và **bỏ qua** `DB_CONNECTION=sqlite` trong `phpunit.xml`. Test sẽ chạy trên MySQL `websitethoitrang` và `RefreshDatabase` xóa sạch dữ liệu. Đã kiểm chứng an toàn bằng `config:show` (không chạy test nào trên MySQL): có cache thì `database.default` là `mysql`.

Cách sửa trong `phpunit.xml`: trỏ `APP_CONFIG_CACHE`, `APP_ROUTES_CACHE`, `APP_EVENTS_CACHE` tới file không tồn tại, nên test luôn đọc cấu hình gốc. Kiểm chứng: khi đang có cache, một test tạm (không đụng CSDL) xác nhận môi trường là `testing` với SQLite `:memory:`; ép test đọc lại file cache thì môi trường thành `local`.

### 3.3 Bật OPcache trên máy Laragon (khuyến nghị cho cả nhóm)

Nút thắt lớn nhất là OPcache đang tắt: mỗi request PHP phải đọc và biên dịch lại hàng trăm file của Laravel. Khi đo bằng server tạm có bật OPcache ở GĐ3, mỗi trang chỉ còn khoảng 0,05 giây so với khoảng 1,1 giây khi tắt. Đây là cấu hình của máy nên mỗi người tự bật:

1. Laragon, chuột phải, chọn **PHP › php.ini**.
2. Dòng `;zend_extension=opcache`: xóa dấu `;` ở đầu.
3. Trong mục `[opcache]`: xóa dấu `;` ở dòng `opcache.enable=1`, sửa `;opcache.revalidate_freq=2` thành `opcache.revalidate_freq=0` để sửa code là thấy ngay.
4. Laragon, bấm **Reload** (hoặc Stop rồi Start All).

## 4. Rà soát giao diện điện thoại và giảm chuyển động

### 4.1 Cách kiểm

Chrome headless điều khiển qua DevTools Protocol, chạy qua Apache của Laragon, mở 34 trang (12 trang khách, 6 trang tài khoản, 16 trang quản trị) ở 2 khổ:
- **375 x 812, bật giả lập cảm ứng**: để `@media (hover: none)` và `(pointer: coarse)` có hiệu lực như điện thoại thật.
- **1440 x 900**.

Mỗi trang kiểm: tràn ngang, vùng bấm dưới 44px (khổ 375), ảnh thiếu `alt` / `width` / `height` / `loading="lazy"`, `<title>`, meta description, số thẻ `h1`, lỗi console.

Bài học khi làm: chế độ điện thoại của Chrome (và điện thoại thật) **tự nới khung nhìn** cho vừa nội dung bị tràn, nên so `scrollWidth` với `window.innerWidth` sẽ không thấy lỗi. Phải so với bề rộng màn hình thiết bị (`screen.width`). Lượt kiểm đầu tiên bỏ sót cả 5 lỗi dưới đây vì lý do này.

### 4.2 Lỗi tràn ngang tìm thấy và đã sửa

Cả 5 trang cùng một nguyên nhân: khung `display: grid` không khai báo cột, nên cột mặc định nở theo phần tử rộng nhất bên trong (lỗi "grid blowout").

| Trang (khổ 375px) | Tràn | Phần tử làm nở cột | Cách sửa |
|---|---|---|---|
| Chi tiết sản phẩm | 6px | Hàng "số lượng + Thêm vào giỏ + tim" cần khoảng 385px | `grid-template-columns: minmax(0, 1fr)` cho `.product-detail__layout`; màn hình hẹp hơn 420px tách hàng mua thành 2 dòng |
| Hướng dẫn chọn size | 219px | Bảng size rộng 536px | `minmax(0, 1fr)` cho `.size-guide`: bảng tự cuộn trong khung `.table-responsive` |
| Quản trị: chi tiết đơn | 174px | Bảng sản phẩm trong đơn | `minmax(0, 1fr)` cho `.order-admin__main`, `.order-admin__side`; cột tên sản phẩm tối thiểu 11rem để không bị ép xuống 5 dòng |
| Quản trị: chi tiết khách | 281px | Bảng lịch sử mua hàng | Cùng cách sửa với dòng trên |
| Quản trị: in hóa đơn | 1px | Bảng hóa đơn 5 cột | Bớt đệm của hóa đơn trên màn hình hẹp; bản in A4 không đổi |

VÌ SAO `minmax(0, 1fr)` chứ không phải `1fr`: `1fr` có bề rộng tối thiểu là `auto`, tức bằng nội dung rộng nhất; `minmax(0, 1fr)` cho phép cột co về 0, phần tử con tự xuống dòng hoặc tự cuộn.

### 4.3 Vùng bấm tối thiểu 44px

Đề bài yêu cầu vùng bấm tối thiểu 44px trên điện thoại. CSS dùng `@media (pointer: coarse)`, tức màn hình bấm bằng ngón tay, thay cho điều kiện độ rộng: máy tính bảng lớn vẫn bấm bằng tay, còn cửa sổ máy tính thu nhỏ vẫn dùng chuột. Trên máy dùng chuột, giao diện giữ nguyên.

| Nhóm | Trước | Sau |
|---|---|---|
| Logo, breadcrumb, link footer, link điện thoại và email, link "Xem tất cả" | Cao 15 đến 30px | Cao 44px; link "Áo", "Quần" ở footer rộng tối thiểu 44px |
| Nút nhỏ `.btn-bloom--sm`, chip lọc, ô sắp xếp, ô nhập email bản tin, phân trang | Cao 36 đến 43px | 44px |
| Nút cộng trừ số lượng, chấm màu ở trang chi tiết, nút đóng thẻ hotspot | 32 đến 40px | 44 x 44px |
| Nhãn "Ghi nhớ đăng nhập" | Cao 24px | Thêm đệm dọc thành 44px, không đẩy các dòng xung quanh |
| Quản trị: menu tài khoản, ô lọc, công tắc, tab trạng thái, nút bật tắt trong bảng, link trong bảng | Cao 30 đến 42px | 44px |

Ngoại lệ hợp lệ theo WCAG 2.5.5 ("mục tiêu tương đương"): tên sản phẩm dưới thẻ sản phẩm và trong dòng giỏ hàng không nới, vì ảnh ngay cạnh là link tới cùng trang và lớn hơn 44px.

Kết quả lượt kiểm cuối: 68 lượt đo (34 trang x 2 khổ), không trang nào tràn ngang, không còn vùng bấm dưới 44px, 0 ảnh thiếu `alt` / `width` / `height` / lazy, mọi trang đúng 1 thẻ `h1`. Trang 404 không có meta description là đúng thiết kế: layout trang lỗi có `<meta name="robots" content="noindex">`.

### 4.4 Giảm chuyển động

So sánh trang chủ và thao tác thêm vào giỏ ở 2 chế độ (giả lập `prefers-reduced-motion` của Chrome):

| Hiệu ứng | Bình thường | Giảm chuyển động |
|---|---|---|
| Preloader lần đầu vào trang | Có | Không |
| Cuộn mượt Lenis | Có | Không |
| Lookbook ghim khi cuộn (ScrollTrigger pin) | Có | Không |
| Chữ chạy, Ken Burns ảnh hero, chấm hotspot nhấp nháy | Có | Tắt hẳn (`animation-name: none`) |
| Hero tự chuyển ảnh | Có | Không |
| Khối "hiện dần" khi cuộn | Trượt lên + mờ dần, hiện đủ sau khi cuộn | Chỉ mờ dần, không dịch chuyển, hiện đủ |
| Ảnh bay vào giỏ | Có | Không, drawer vẫn mở |
| Lỗi console | 0 | 0 |

## 5. Checklist chạy thử toàn hệ thống

Chạy trước buổi demo, trên máy sẽ dùng để trình bày. Mỗi dòng làm xong thì đánh dấu.

**Chuẩn bị** · TV1

| # | Thao tác | Kết quả mong đợi | ☐ |
|---|---|---|---|
| 1 | `composer install` (máy mới) | Không lỗi | ☐ |
| 2 | Kiểm tra `.env`: `DB_DATABASE`, `APP_URL`, `SHOP_BANK_ID`, `SHOP_BANK_ACCOUNT`, `SHOP_BANK_NAME` | `php artisan config:show shop.bank` in đúng thông tin | ☐ |
| 3 | `php artisan migrate:fresh --seed` | Khoảng 15 đến 30 giây, có dòng "Đã tạo 49 đơn hàng mẫu." | ☐ |
| 4 | `php artisan storage:link` | Có thư mục `public/storage` | ☐ |
| 5 | `php artisan test` | 242 test đạt | ☐ |
| 6 | `php artisan optimize` | 4 dòng DONE | ☐ |

**Khách vãng lai** · TV2

| # | Thao tác | Kết quả mong đợi | ☐ |
|---|---|---|---|
| 7 | Mở trang chủ lần đầu | Preloader, hero tự chuyển ảnh, chữ chạy, Flash sale đếm ngược, lookbook ghim khi cuộn (máy tính) | ☐ |
| 8 | Rê chuột vào "Sản phẩm" trên menu | Mega menu có ảnh danh mục | ☐ |
| 9 | Bấm kính lúp, gõ `dam` | Sau khoảng 300ms hiện gợi ý "Đầm ..." kèm ảnh và giá | ☐ |
| 10 | `/san-pham`: chọn size M, khoảng giá, sắp xếp | Danh sách đổi không tải lại trang, URL đổi theo, F5 vẫn giữ bộ lọc | ☐ |
| 11 | Trang chi tiết: đổi màu, size | Tồn kho cập nhật, size hết hàng bị khóa; rê chuột phóng to ảnh | ☐ |
| 12 | Bấm "Xem nhanh" trên thẻ sản phẩm | Modal mở, thêm vào giỏ được | ☐ |
| 13 | Giới thiệu, Hướng dẫn chọn size (nhập chiều cao, cân nặng), Liên hệ (gửi tin) | Có gợi ý size; gửi tin có toast cảm ơn | ☐ |
| 14 | Mở `/abc` | Trang 404 thiết kế riêng, nút về trang chủ | ☐ |

**Tài khoản và bảo mật** · TV1

| # | Thao tác | Kết quả mong đợi | ☐ |
|---|---|---|---|
| 15 | Đăng ký tài khoản mới | Tự đăng nhập, toast gợi ý mã BLOOMIE10 | ☐ |
| 16 | Đăng nhập sai 6 lần liền | Lần thứ 6 báo chờ khoảng 60 giây | ☐ |
| 17 | Đăng nhập `khach@bloomie.test`, tích "Ghi nhớ đăng nhập" | Đóng hẳn trình duyệt, mở lại vẫn đang đăng nhập | ☐ |
| 18 | Hồ sơ: sửa thông tin; đổi mật khẩu với mật khẩu cũ sai | Lưu được; mật khẩu cũ sai báo lỗi dưới ô | ☐ |
| 19 | Tài khoản khách mở `/admin` | Trang 403 "Khu vực này chỉ dành cho quản trị viên." | ☐ |

**Mua hàng** · TV3

| # | Thao tác | Kết quả mong đợi | ☐ |
|---|---|---|---|
| 20 | Máy tính: rê chuột vào thẻ, bấm một size | Ảnh bay vào giỏ, số trên giỏ tăng, drawer mở | ☐ |
| 21 | Trong drawer: bấm +, −, xóa | Tổng tiền và thanh "miễn phí giao hàng từ 499.000₫" cập nhật | ☐ |
| 22 | `/gio-hang`: thử mã `KHONGCO`, rồi `BLOOMIE10` | Mã sai báo "Mã giảm giá không tồn tại."; mã đúng giảm tối đa 100.000₫ | ☐ |
| 23 | Đăng xuất, bấm Thanh toán | Tới trang đăng nhập, đăng nhập xong quay lại thanh toán, giỏ còn nguyên | ☐ |
| 24 | Đặt 1 đơn COD và 1 đơn chuyển khoản | Trang thành công; đơn chuyển khoản có QR VietQR, nội dung là mã đơn | ☐ |
| 25 | Đơn hàng của tôi: lọc, xem chi tiết, hủy đơn chờ xác nhận | Timeline đúng; hủy xong tồn kho được hoàn | ☐ |
| 26 | Thả tim sản phẩm, mở `/yeu-thich` | Sản phẩm có trong danh sách, bỏ tim thì biến mất | ☐ |
| 27 | Đơn hoàn thành: bấm "Viết đánh giá" | Gửi 5 sao, đánh giá hiện ở trang sản phẩm | ☐ |

**Quản trị** · TV4

| # | Thao tác | Kết quả mong đợi | ☐ |
|---|---|---|---|
| 28 | Đăng nhập `admin@bloomie.test` | Vào thẳng `/admin`: 4 thẻ số đếm tăng dần, 2 biểu đồ | ☐ |
| 29 | Danh mục: thêm danh mục con; xóa danh mục còn sản phẩm | Thêm được; xóa bị chặn kèm lý do | ☐ |
| 30 | Sản phẩm: thêm có 2 ảnh và 2 biến thể, đổi thứ tự ảnh, bật tắt hiển thị, xóa | SKU tự sinh; ảnh đầu là ảnh đại diện; xóa thì file ảnh cũng bị xóa | ☐ |
| 31 | Đơn hàng: chuyển trạng thái, hủy đơn đã xác nhận, đánh dấu đã thanh toán, In hóa đơn rồi Ctrl+P | Chỉ hiện bước hợp lệ; hủy hoàn kho; bản in A4 không có nút | ☐ |
| 32 | Khách hàng: khóa một tài khoản đang đăng nhập ở trình duyệt khác | Tài khoản đó bị đăng xuất ở lần bấm tiếp theo | ☐ |
| 33 | Mã giảm giá: tạo mã phần trăm 150 | Báo "Mã giảm theo phần trăm chỉ được từ 1 đến 100." | ☐ |
| 34 | Đánh giá: ẩn một đánh giá; Liên hệ: đánh dấu đã đọc | Đánh giá biến mất ở trang sản phẩm; số tin chưa đọc trên menu giảm 1 | ☐ |

**Định nghĩa "hoàn thành" (mục 14 của đề bài)** · cả nhóm

| # | Thao tác | Kết quả mong đợi | ☐ |
|---|---|---|---|
| 35 | Chrome DevTools, chế độ thiết bị 375px, bật cảm ứng; mở lần lượt các trang | Không trang nào cuộn ngang; nút, link đủ lớn để bấm bằng ngón tay | ☐ |
| 36 | Windows: Cài đặt › Trợ năng › Hiệu ứng hình ảnh › tắt "Hiệu ứng hoạt ảnh" (hoặc DevTools › Rendering › `prefers-reduced-motion: reduce`) | Không preloader, không cuộn mượt, không ghim lookbook; nội dung vẫn hiện đủ | ☐ |
| 37 | Mở Console khi làm các bước trên | Không có lỗi đỏ, trừ 401, 404, 422 là phản hồi cố ý của API và trang lỗi | ☐ |
| 38 | Xem `storage/logs/laravel.log` | Không có lỗi mới trong lúc chạy thử | ☐ |
| 39 | Sau buổi demo, trước khi sửa code tiếp | Chạy `php artisan optimize:clear` | ☐ |

## 6. Đã kiểm tra

| Hạng mục | Kết quả |
|---|---|
| PHPUnit toàn dự án | 242/242 đạt, 715 assertion, cả khi chạy thứ tự ngẫu nhiên (`--order-by=random`) |
| Nhóm đề bài `--group=de-bai` | 8 test, 15 trường hợp, đạt |
| Pint | Đạt |
| Biên dịch toàn bộ view (`view:cache`) | Đạt, sau khi xóa 2 view trang tạm |
| `php artisan optimize` | Chạy được, trang vẫn đúng; đã `optimize:clear` để trả về chế độ phát triển |
| Rà soát trình duyệt (mục 4) | 66/68 lượt đạt trọn vẹn, 2 lượt còn lại là trang 404 cố ý `noindex` |
| Giảm chuyển động (mục 4.4) | Đạt mọi tiêu chí |
