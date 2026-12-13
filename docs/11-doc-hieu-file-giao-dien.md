# Đọc hiểu mã nguồn Bloomie · Phần 4: Từng file giao diện

> Phần này đi qua mọi file Blade trong `resources/views`, file CSS, JS và các file khác trong `public/`.
> Ý nghĩa các trường xem [phần 1, mục 6](08-doc-hieu-tong-quan.md); "Luồng N" là luồng thứ N trong [phần 2](09-doc-hieu-luong-hoat-dong.md).
> Controller nào render view nào, xem thêm ở [phần 3](10-doc-hieu-file-backend.md). Dữ liệu lấy theo mã nguồn ngày 16/10/2026, **sau Giai đoạn 8**.
> Giai đoạn 8 đã đơn giản giao diện về mức đã học: bỏ thư viện chuyển động, drawer giỏ hàng, xem nhanh, toast, lọc AJAX; mọi thao tác là form thường, JavaScript chỉ còn 2 file nhỏ và vài đoạn viết thẳng trong trang.

## Đọc Blade trong 1 phút

| Cú pháp | Ý nghĩa | Ví dụ trong dự án |
|---|---|---|
| `@extends('layouts.app')` + `@section('content')` | Trang con điền nội dung vào chỗ trống `@yield('content')` của layout | Mọi trang khách |
| `@include('partials.header')` | Chèn một mảnh giao diện; mảnh đó thấy được **mọi biến** của trang gọi nó, kể cả biến tính trong khối `@php` của layout | Header, footer, `_form` |
| `@php ... @endphp` | Khối PHP ngắn ngay trong view, dùng để tính sẵn vài biến cho phần HTML bên dưới | `layouts/app` tính `$menuCategories`, `$cartCount`; sidebar quản trị đếm đơn chờ |
| `<x-product-card :product="$product" />` | Component: mảnh giao diện có tham số riêng (`@props`), file ở `components/` | Thẻ sản phẩm, ô nhập |
| `@push('scripts')` ... `@stack('scripts')` | Trang con đẩy thêm thẻ `<script>` vào chỗ layout chừa sẵn ở **cuối body** | `cart.js` ở trang chi tiết, đồng hồ flash sale, Chart.js ở trang Tổng quan |
| `{{ $x }}` và `{!! $x !!}` | `{{ }}` tự escape ký tự HTML (chống XSS); `{!! !!}` in nguyên văn nên chỉ dùng **một** chỗ, sau khi đã escape bằng `e()`: `{!! nl2br(e($contact->message)) !!}` để giữ xuống dòng | Tên, ghi chú của khách; nội dung tin liên hệ ở trang quản trị |
| `@csrf`, `@method('PATCH')` | Ô ẩn chứa CSRF token; giả lập phương thức PATCH, DELETE vì form HTML chỉ gửi GET, POST | Mọi form |
| `@error('quantity')` ... `@enderror` | Hiện câu lỗi `$message` của một ô sau khi form bị trả về | Giỏ hàng, thanh toán, form tải file sao lưu |
| `@json($data)` | In mảng PHP thành mảng JavaScript (bên trong là `json_encode()`) | Số liệu biểu đồ ở `admin/dashboard` |
| `@can('cancel', $order)` | Chỉ hiện khi policy cho phép | Form hủy đơn |
| `onsubmit`, `onchange`, `onclick` | JavaScript viết thẳng vào thuộc tính thẻ HTML như bài thực hành Lab 3, Lab 4 | Hỏi lại trước khi xóa, lọc tự gửi, đổi ảnh lớn |

Tên view là đường dẫn file đổi `/` thành `.` và bỏ `.blade.php`: `client.products.show` là `resources/views/client/products/show.blade.php`. File bắt đầu bằng `_` là mảnh ghép, không phải trang hoàn chỉnh.

> **Bẫy hay gặp:** với Blade, chú thích JavaScript `// ...` chỉ là chữ thường, nên viết `@json` hay `@php` trong đó vẫn bị Blade dịch và trang báo lỗi cú pháp. `@php` còn nên tránh cả trong chú thích Blade `{{-- --}}`, vì Blade tách các khối `@php` trước khi bỏ chú thích. Chú thích trong `admin/dashboard` vì vậy chỉ ghi "lệnh json của Blade".

| # | Nhóm | Thư mục |
|---|---|---|
| 1 | [Layout](#fe-layouts) | `resources/views/layouts/` |
| 2 | [Partial dùng chung](#fe-partials) | `resources/views/partials/` |
| 3 | [Component](#fe-components) | `resources/views/components/` |
| 4 | [Trang khách hàng](#fe-client) | `resources/views/client/` |
| 5 | [Đăng nhập, đăng ký](#fe-auth) | `resources/views/auth/` |
| 6 | [Trang quản trị](#fe-admin) | `resources/views/admin/` |
| 7 | [Trang lỗi](#fe-errors) | `resources/views/errors/` |
| 8 | [CSS](#fe-css) | `public/css/` |
| 9 | [JavaScript](#fe-js) | `public/js/` và script viết trong trang |
| 10 | [File khác trong `public/`](#fe-public) | `public/` |

Về test: sau Giai đoạn 8 dự án chỉ còn 8 test của đề bài, nằm trong `tests/Feature/Http/Controllers/` (bên dưới ghi gọn như `Client/HomeControllerTest`). Chỉ test trang chủ mở một trang rồi kiểm nội dung; các test khác gửi form rồi kiểm việc chuyển trang hoặc mã lỗi. Vì vậy phần lớn view **không có test riêng**, được kiểm bằng tay theo mục ✅ KIỂM TRA của từng giai đoạn.

---

<a id="fe-layouts"></a>
## 1. Layout: `resources/views/layouts/`

Layout là khung HTML chung, trang con chỉ điền phần ruột. Phần TV1 phụ trách còn có [trang lỗi](#fe-errors) (khung riêng, không dùng layout này), partial `flash` và component [`input`, `alert`](#fe-components).

### `layouts/app.blade.php`

- **Vai trò:** khung của **mọi trang khách hàng** và trang đăng nhập, đăng ký.
- **Thành phần chính:**
  - Khối `@php` ở đầu file tính sẵn 2 biến cho header, footer, menu điện thoại: `$menuCategories = Category::menu()` (danh mục gốc kèm danh mục con, 2 câu truy vấn) và `$cartCount = array_sum(session('cart', []))` (cộng số lượng trong giỏ, không truy vấn CSDL). Các file `@include` bên dưới tự nhận 2 biến này.
  - `<head>`: thẻ `csrf-token`; `<title>` ghép tiêu đề trang với tên cửa hàng (`@hasSection('title')`); `meta description` riêng từng trang; `@stack('meta')` (các trang tài khoản, giỏ, thanh toán đẩy `noindex` vào đây); favicon; `partials/vendor-styles`; `css/app.css` nạp qua `versioned_asset()`; `@stack('styles')`.
  - `<body>`: link `.skip-link` cho người dùng bàn phím, `announcement-bar`, `header`, `mobile-menu`, `partials/flash` (bọc trong `.container-bloom`), `<main id="main-content">` chứa `@yield('content')`, `footer`.
  - Thẻ script đặt **cuối body, không `defer`**, như bài thực hành JavaScript: lúc script chạy, HTML phía trên đã dựng xong nên `getElementById` tìm được mọi phần tử. Thứ tự: `partials/vendor-scripts` (Bootstrap) › `js/search.js` (ô tìm kiếm có ở mọi trang) › `@stack('scripts')` (script riêng từng trang). Các script trang con đẩy vào stack cũng không dùng `defer`.
- **Được dùng bởi:** 15 view `@extends('layouts.app')`: mọi trang trong `client/` (trừ các mảnh `_...`), `auth/login`, `auth/register`.
- **Dữ liệu:** `@section` `title`, `meta_description`, `content`; `@stack` `meta`, `styles`, `scripts`; biến tự tính `$menuCategories`, `$cartCount`.
- **Test:** `Client/HomeControllerTest` (trang chủ dùng layout này).
- **Luồng:** 0 (xem [phần 1](08-doc-hieu-tong-quan.md)), mọi luồng phía khách.
- **TV:** TV1 dựng khung; TV2 phụ trách giao diện.

### `layouts/admin.blade.php`

- **Vai trò:** khung của trang quản trị: gọn, không hiệu ứng.
- **Thành phần chính:** `<meta name="robots" content="noindex, nofollow">`; `vendor-styles`, `app.css` rồi `admin.css` (dùng chung token, nút, form với trang khách), `@stack('styles')`; thân trang `.admin-shell` gồm `admin/partials/sidebar` và khối `.admin-main` có `admin/partials/topbar`, `<main class="admin-content">` chứa `partials/flash` rồi `@yield('content')`; cuối body là `vendor-scripts` và `@stack('scripts')`. Trang quản trị **không có file JS riêng**: trang Tổng quan tự đẩy Chart.js và đoạn vẽ biểu đồ vào stack.
- **Được dùng bởi:** 18 view trong `admin/`; riêng `admin/orders/print` là trang HTML riêng, không dùng layout này.
- **Dữ liệu:** `@section` `title`, `page_title`, `page_actions` (nút bên phải tiêu đề), `content`. Số nhỏ cạnh menu do `admin/partials/sidebar` tự đếm.
- **Test:** không có test mở trang quản trị; `Admin/DashboardControllerTest` chỉ kiểm khách hàng bị chặn 403 trước khi tới layout.
- **Luồng:** [14](09-doc-hieu-luong-hoat-dong.md#luong-14) tới [18](09-doc-hieu-luong-hoat-dong.md#luong-18), [20](09-doc-hieu-luong-hoat-dong.md#luong-20).
- **TV:** TV4.

---

<a id="fe-partials"></a>
## 2. Partial dùng chung: `resources/views/partials/`

Partial là mảnh giao diện được `@include`. Hầu hết nằm trong `layouts/app`, nên có mặt ở mọi trang khách.

| File | Vai trò | Dùng ở | Dữ liệu, id, class | Luồng | TV |
|---|---|---|---|---|---|
| `vendor-styles` | Phông chữ Google Fonts (Be Vietnam Pro, Playfair Display), Bootstrap 5.3.8 và Bootstrap Icons 1.13.1 qua CDN, **ghim đúng phiên bản** để giao diện không tự đổi khi thư viện ra bản mới | Hai layout, `errors/layout`, `admin/orders/print` | | 0 | TV1 |
| `vendor-scripts` | Chỉ còn Bootstrap bản bundle (đã gồm Popper) cho dropdown, carousel, offcanvas, collapse, nút đóng alert; đặt cuối body | Hai layout | | 0 | TV1 |
| `announcement-bar` | Thanh ưu đãi trên cùng, chữ **đứng yên**; điện thoại chỉ hiện câu đầu, các câu sau có class `d-none d-md-inline` | `layouts/app` | `config('shop.announcements')` | 1 | TV2 |
| `header` | Dính trên đầu trang nhờ class `sticky-top` của Bootstrap. Dropdown "Sản phẩm" (`.category-menu`, mỗi cột một danh mục gốc); link Hàng mới, Sale, Về Bloomie; kính lúp mở dropdown `.header-search` có form GET tới `/san-pham?q=` (ô nhập `#headerSearch`) và danh sách gợi ý `#searchResults`; nút yêu thích; menu tài khoản khác nhau giữa khách vãng lai, khách, quản trị viên; nút giỏ có số `.cart-count` | `layouts/app` | `$menuCategories`, `$cartCount`; `data-suggest-url` (địa chỉ API gợi ý cho `search.js`), `data-cart-count` (CSS ẩn số 0), `data-bs-auto-close="outside"` để bấm vào ô nhập không đóng dropdown; `config('home.popular_searches')` | 1, 3, 5, 12 | TV2 |
| `mobile-menu` | Menu điện thoại: offcanvas `#mobileMenu` trượt từ trái; ô tìm kiếm; danh mục xếp gọn bằng collapse; link nhanh; khu tài khoản | `layouts/app` | `$menuCategories` | 1, 12 | TV2 |
| `footer` | Logo, mạng xã hội, liên kết mua sắm (4 danh mục gốc đầu), hỗ trợ, địa chỉ, chữ Bloomie cỡ lớn `.footer-wordmark` | `layouts/app` | `$menuCategories`, `config('shop.*')` | 11 | TV2 |
| `flash` | Thông báo sau mỗi thao tác: controller gọi `->with('success', '...')` (hoặc `error`, `warning`, `info`) rồi chuyển trang; partial đọc `session(...)` và vẽ hộp alert của Bootstrap `alert-dismissible fade show`, nút X đóng bằng `data-bs-dismiss="alert"`. Giống bài flash của Lab 7 | Hai layout | Mảng `$flashTypes` đổi `error` thành màu `danger` của Bootstrap | 19 | TV1 |
| `account-nav` | Menu bên trái các trang tài khoản (hồ sơ, đơn hàng, yêu thích, đăng xuất), tô đậm mục đang mở bằng `active_class()` | `client/account/edit`, `orders/index`, `orders/show`, `client/wishlist/index` | | 8, 9, 13 | TV1 |
| `size-table` | Bảng số đo S tới XL | `client/pages/size-guide`, mục "Bảng size" trong accordion của `client/products/show` | `config('shop.size_chart')` | 4, 11 | TV2 |

---

<a id="fe-components"></a>
## 3. Component: `resources/views/components/`

Component gọi bằng thẻ `<x-ten>`, nhận tham số khai báo trong `@props`. Thuộc tính không khai báo (`class`, `required`...) được chuyển thẳng xuống thẻ HTML qua `$attributes`.

| Component | Cách gọi | Vai trò | Dùng ở | TV |
|---|---|---|---|---|
| [`product-card`](#fe-product-card) | `<x-product-card :product="$product" />` | Thẻ sản phẩm | Trang chủ, danh sách, chi tiết (liên quan, đã xem), yêu thích | TV2 |
| [`input`](#fe-input) | `<x-input name="email" type="email" label="Email" />` | Ô nhập có nhãn, giữ giá trị cũ, hiện lỗi | Mọi form | TV1 |
| `alert` | `<x-alert type="error">...</x-alert>` | Hộp thông báo nằm cố định trong trang (khác thông báo flash hiện một lần sau thao tác); `type` là `success`, `error`, `warning`, `info`, biểu tượng chọn bằng `if/elseif` | Lỗi số lượng ở trang giỏ, lỗi đặt hàng, câu thông báo khi giỏ tự thay đổi, đánh giá đang bị ẩn, lỗi đổi trạng thái đơn, cảnh báo ở trang sao lưu | TV1 |
| `price` | `<x-price :price="..." :sale-price="..." show-percent />` | Giá sale màu hồng đậm và giá gốc gạch ngang, có thể kèm nhãn "-30%"; định dạng bằng `format_vnd()` | Thẻ sản phẩm, chi tiết, lookbook, giỏ, bảng sản phẩm quản trị | TV2 |
| `breadcrumb` | `<x-breadcrumb :items="['Sản phẩm' => route('products.index'), 'Đầm' => null]" />` | Đường dẫn "Trang chủ / ..."; mục cuối là trang hiện tại, không có link | Danh sách, chi tiết, giỏ, liên hệ, trang tĩnh | TV2 |
| `empty-state` | `<x-empty-state icon="bi-heart" title="..." :action-url="..." action-label="...">` | Khối "chưa có gì" có biểu tượng, lời nhắn, nút | Giỏ trống, chưa có đơn, chưa có yêu thích, không tìm thấy sản phẩm, chưa có đánh giá | TV2 |
| `rating-stars` | `<x-rating-stars :value="4.5" size="sm" />` | 5 ngôi sao đầy, nửa, rỗng (làm tròn tới nửa sao); trình đọc màn hình đọc "4,5 trên 5 sao" | Chi tiết sản phẩm, quản trị đánh giá | TV2 |
| `status-badge` | `<x-status-badge :status="$order->status" />` | Nhãn trạng thái đơn: chữ và class màu lấy từ mảng `Order::STATUSES` (màu ở CSS mục 07) | Đơn của tôi, các trang đơn hàng và khách hàng quản trị, Tổng quan | TV3 |

<a id="fe-product-card"></a>
### `components/product-card.blade.php`

- **Vai trò:** **bản mẫu duy nhất** của thẻ sản phẩm, dùng ở mọi lưới sản phẩm nên các thẻ luôn giống nhau.
- **Thành phần chính:** ảnh tỉ lệ 3:4 (rê chuột thì ảnh phóng nhẹ bằng CSS); nhãn "Hết hàng", "-30%", "New" (từ `isInStock()`, `isOnSale()`, `discountPercent()`, `isNew()` của model `Product`); tên; `<x-price>`; chấm màu của các biến thể (`unique('color')`). Bấm ảnh hoặc tên để sang trang chi tiết; chọn size và thêm vào giỏ nằm ở trang chi tiết. Link ảnh có `tabindex="-1"`, `aria-hidden` để bàn phím và trình đọc màn hình không gặp 2 link giống nhau.
- **Được dùng bởi:** `client/home`, `client/products/index`, `client/products/show` (liên quan, đã xem gần đây), `client/wishlist/index`.
- **Dữ liệu:** `$product` cần nạp sẵn `variants` bằng `with('variants')` ở controller, nếu không mỗi thẻ tự truy vấn thêm biến thể (lỗi N+1 query); tham số `eager` bỏ `loading="lazy"` cho ảnh hiện ngay.
- **Test:** `Client/HomeControllerTest` (thấy tên và link sản phẩm mới).
- **Luồng:** [1](09-doc-hieu-luong-hoat-dong.md#luong-1), [2](09-doc-hieu-luong-hoat-dong.md#luong-2), [4](09-doc-hieu-luong-hoat-dong.md#luong-4), [9](09-doc-hieu-luong-hoat-dong.md#luong-9).
- **TV:** TV2.

<a id="fe-input"></a>
### `components/input.blade.php`

- **Vai trò:** ô nhập chuẩn của cả dự án: nhãn (kèm dấu `*` nếu có `required`), ô nhập hoặc `textarea`, chữ gợi ý, lỗi ngay dưới ô.
- **Thành phần chính:** đổi tên dạng mảng như `variants[0][size]` thành khóa chấm `variants.0.size` để lấy đúng lỗi và `old()`; câu lỗi lấy bằng `$errors->first(...)`, chuỗi rỗng là ô không lỗi; **không bao giờ** điền lại mật khẩu; gắn `aria-invalid`, `aria-describedby` cho trình đọc màn hình; ô mật khẩu có nút con mắt đổi `type` giữa `password` và `text` bằng `onclick` viết thẳng trong thẻ.
- **Được dùng bởi:** form đăng nhập, đăng ký, hồ sơ, đổi mật khẩu, thanh toán, liên hệ, hủy đơn, đánh giá; form danh mục, sản phẩm, biến thể, mã giảm giá, hủy đơn ở trang quản trị.
- **Dữ liệu:** `@props`: `name`, `label`, `type`, `value`, `help`. Hai form trên cùng một trang (hồ sơ và đổi mật khẩu) dùng tên ô khác nhau nên không cần túi lỗi riêng.
- **Test:** không có test riêng.
- **Luồng:** [12](09-doc-hieu-luong-hoat-dong.md#luong-12), [13](09-doc-hieu-luong-hoat-dong.md#luong-13), [19](09-doc-hieu-luong-hoat-dong.md#luong-19).
- **TV:** TV1.

---

<a id="fe-client"></a>
## 4. Trang khách hàng: `resources/views/client/`

Mọi trang ở đây `@extends('layouts.app')`, trừ các mảnh `_...` được trang khác `@include`.

### 4.1 Trang chủ: `client/home.blade.php`

- **Vai trò:** trang chủ, các khối theo đúng thứ tự đề bài yêu cầu: hero slideshow › danh mục nổi bật › 01 Hàng mới về › 02 Shop the look › Flash sale › 03 Bán chạy nhất › #BloomieGirls (Instagram). Thanh thông báo, header, footer nằm trong layout.
- **Thành phần chính:**
  - Hero là **carousel của Bootstrap** `#heroCarousel` (`carousel slide carousel-fade`, `data-bs-ride="carousel"`, tự chuyển sau 5 giây), không viết JS.
  - Danh mục nổi bật: lưới `.category-mosaic` 1 ô lớn và 4 ô nhỏ, mỗi ô ghi số sản phẩm của danh mục gốc cộng cả danh mục con.
  - Hàng mới về, Flash sale, Bán chạy: lưới `<x-product-card>`.
  - Shop the look: lưới `.lookbook-grid`, mỗi bộ phối là ảnh kèm danh sách link tới từng món và giá.
  - Đồng hồ flash sale: server in sẵn giờ, phút, giây còn lại tới 23:59:59; đoạn script viết thẳng trong trang (đẩy vào `@push('scripts')`) giảm 1 giây mỗi lần bằng `setInterval`, hết giờ thì ẩn đồng hồ, hiện câu `#countdownEnded`. Xem [mục 9](#fe-inline-js).
  - Ảnh trang trí (hero, lookbook, Instagram) qua `brand_image()`: có file thật trong `public/images/...` thì dùng, chưa có thì lấy ảnh picsum.
- **Được dùng bởi:** `HomeController::index`.
- **Dữ liệu:** `$heroSlides`, `$featuredCategories`, `$categoryProductCounts` (mảng id danh mục => số sản phẩm), `$newArrivals`, `$looks`, `$flashSaleProducts`, `$flashSaleSecondsLeft`, `$bestSellers`, `$instagramPosts`; id `#flashCountdown` (thuộc tính `data-seconds`), `#countdownHours`, `#countdownMinutes`, `#countdownSeconds`, `#countdownEnded`.
- **Test:** `Client/HomeControllerTest`.
- **Luồng:** [1](09-doc-hieu-luong-hoat-dong.md#luong-1).
- **TV:** TV2.

### 4.2 Sản phẩm: `client/products/`

#### `index.blade.php`

- **Vai trò:** trang danh sách dùng chung cho `/san-pham` và `/danh-muc/{slug}`.
- **Thành phần chính:** breadcrumb, tiêu đề, tổng số sản phẩm; dãy chip `.chip-nav` khi đang xem một danh mục (danh mục gốc thì hiện các danh mục con, danh mục con thì hiện các danh mục cùng cấp); cột lọc `_filters` (trên điện thoại là offcanvas `#filterPanel` mở bằng nút "Bộ lọc"); ô "Sắp xếp" là `<select name="sort">` nằm **ngoài** thẻ form nhưng thuộc form lọc nhờ `form="filterForm"`, đổi lựa chọn là gửi form ngay bằng `onchange="this.form.submit()"` như bài lọc của Lab 6; lưới `<x-product-card>`; phân trang `$products->onEachSide(1)->links()` giữ nguyên bộ lọc nhờ `withQueryString()` ở controller; khối trống khi không có kết quả.
- **Được dùng bởi:** `Client\ProductController::index`, `category` (cùng hàm riêng `listing()`).
- **Dữ liệu:** `$products`, `$category`, `$title`, `$pageUrl`, `$filters` (các khóa `q`, `price`, `sizes`, `colors`, `sale`, `sort`), `$categories`, `$colors`, `$sizes`, `$priceRanges`, `$sorts`.
- **Test:** không có test riêng.
- **Luồng:** [2](09-doc-hieu-luong-hoat-dong.md#luong-2).
- **TV:** TV2.

#### `show.blade.php`

- **Vai trò:** trang chi tiết sản phẩm. Cột trái: ảnh lớn và dãy ảnh nhỏ; cột phải: tên, giá, form chọn phân loại và thêm vào giỏ, thông tin thêm (máy tính thì cột phải dính lại khi cuộn).
- **Thành phần chính:** `<x-breadcrumb>`; ảnh lớn `#mainImage`, bấm ảnh nhỏ thì `onclick="document.getElementById('mainImage').src = '...'"` đổi ảnh lớn, giống bài đổi ảnh của Lab 3; điểm đánh giá `<x-rating-stars>`; `<x-price show-percent>`; `_variant-picker`; 3 dòng chính sách giao hàng, đổi size, thanh toán; accordion của Bootstrap 4 mục "Mô tả", "Chất liệu & bảo quản", "Bảng size" (`partials/size-table`), "Giao hàng & đổi trả"; khối đánh giá `#reviews` (điểm trung bình, thanh phân bố số sao, 6 đánh giá mới nhất); `_review-form`; sản phẩm liên quan; đã xem gần đây. `@push('scripts')` nạp `cart.js` chỉ ở trang này.
- **Được dùng bởi:** `Client\ProductController::show`.
- **Dữ liệu:** `$product` (nạp `category.parent`, `images`, `variants`), `$reviews`, `$reviewSummary` (`average`, `total`, `distribution`), `$related`, `$recentlyViewed`, `$isWishlisted`, `$userReview`, `$canReview`; `config('shop.free_ship_threshold')`, `shipping_fee`.
- **Test:** không có test riêng.
- **Luồng:** [4](09-doc-hieu-luong-hoat-dong.md#luong-4), [5](09-doc-hieu-luong-hoat-dong.md#luong-5), [10](09-doc-hieu-luong-hoat-dong.md#luong-10).
- **TV:** TV2; TV3 gắn `_review-form` vào chỗ TV2 chừa sẵn.

| Mảnh ghép | Vai trò | Dùng ở | Dữ liệu, id, class | TV |
|---|---|---|---|---|
| `_filters` | Form lọc `#filterForm` gửi bằng **GET** tới `/san-pham`: danh mục (radio, chỉ mở danh sách con của nhánh đang xem), mức giá, size (`sizes[]`), màu (`colors[]`), "đang giảm giá". `onchange="this.submit()"` đặt trên thẻ form: sự kiện change của mọi ô bên trong nổi lên tới form nên đổi ô nào là gửi form ngay. Có nút "Xem kết quả" cho máy tắt JavaScript và link "Xóa bộ lọc". Chọn danh mục thì controller chuyển sang `/danh-muc/{slug}` | `index` | `$filters`, `$categories`, `$colors`, `$sizes`, `$priceRanges`, `$category`, `$pageUrl`; ô ẩn `q` giữ từ khóa tìm kiếm | TV2 |
| `_variant-picker` | Form POST `#addToCartForm` tới `/gio-hang` (route `cart.store`): `<select id="variantSelect" name="product_variant_id">` liệt kê "màu · size", biến thể hết hàng có `disabled`, sắp hết ghi "Chỉ còn N"; ô số lượng `#quantityInput` có `min` 1 và `max` bằng `shop.max_quantity_per_item`; nút "Thêm vào giỏ" (`disabled` khi cả sản phẩm hết hàng); `@error('quantity')`; đoạn `#addToCartMessage` để `cart.js` ghi câu thông báo. Form yêu thích là **form riêng** đặt sau (HTML không cho form lồng nhau): đã đăng nhập thì nút POST `wishlist.toggle` đổi chữ theo `$isWishlisted`, khách vãng lai thấy link đăng nhập. Tắt JavaScript vẫn mua được vì đây là form thường | `show` | `$product` (đã nạp `variants`), `$isWishlisted` | TV2 |
| `_review-form` | Khung đánh giá `#review-form` 4 trạng thái: khách vãng lai thấy link đăng nhập; đã viết thì form sửa (`PUT reviews.update`, báo nếu đang bị ẩn); được viết thì form mới (`POST reviews.store`); chưa đủ điều kiện thì câu "Chỉ khách đã nhận hàng thành công...". Chọn sao bằng 5 ô radio, CSS đảo thứ tự để rê chuột sáng các sao bên trái. `onsubmit` khóa nút `#reviewSubmitButton` để lỡ bấm 2 lần cũng chỉ gửi 1 lần | `show` | `$userReview`, `$canReview` (kết quả `ReviewPolicy::create`) do `ProductController::show` gửi sang | TV3 |

### 4.3 Giỏ hàng và thanh toán: `client/cart/`, `client/checkout/`

#### `cart/_content.blade.php`

- **Vai trò:** **một** file nội dung giỏ dùng cho 2 nơi, chọn bằng biến `$view`: `page` (trang `/gio-hang`: sửa số lượng, xóa, áp mã, nút "Thanh toán") và `checkout` (cột tóm tắt trang thanh toán: không sửa số lượng, có ô mã giảm giá và nút "Đặt hàng"). Mọi nút là **form thường** gửi lên `CartController` rồi quay lại trang này kèm thông báo.
- **Thành phần chính:**
  - Câu thông báo khi giỏ tự thay đổi (`$cart['notices']`, hiện bằng `<x-alert type="warning">`), khối trống `<x-empty-state>`.
  - Bản `page`: thanh "Mua thêm X₫ để được miễn phí giao hàng" (`.free-ship`, độ dài phần tô theo biến CSS `--progress`).
  - Từng dòng `.cart-line`: ảnh, tên, màu và size, giá; form `PATCH cart.update` có ô số lượng (`max` = `max_quantity` của dòng) và nút "Cập nhật"; form `DELETE cart.destroy` nút X; dòng "Chỉ còn N sản phẩm" khi sắp hết.
  - Khung mã giảm giá: đã áp mã thì hiện mã, mô tả và form `DELETE coupon.remove`; chưa áp thì form `POST coupon.apply` riêng (không lồng trong form thanh toán), lỗi hiện bằng `@error('coupon_code')`.
  - Bảng tiền: tạm tính, giảm giá, phí giao hàng, tổng cộng.
  - Bản `checkout`: nút "Đặt hàng" `#placeOrderButton` nằm **ngoài** thẻ form nhưng vẫn gửi form thanh toán nhờ `form="checkoutForm"`.
- **Được dùng bởi:** `client/cart/index`, `client/checkout/index` (`@include`).
- **Dữ liệu:** `$cart` (kết quả `CartService::summary()`: `lines`, `count`, `subtotal`, `coupon`, `coupon_label`, `discount`, `shipping_fee`, `total`, `free_shipping_remaining`, `free_shipping_progress`, `notices`), `$view`.
- **Test:** không có test riêng.
- **Luồng:** [6](09-doc-hieu-luong-hoat-dong.md#luong-6), [7](09-doc-hieu-luong-hoat-dong.md#luong-7).
- **TV:** TV3.

| File | Vai trò | Được dùng bởi | Dữ liệu, id, class | Luồng | TV |
|---|---|---|---|---|---|
| `cart/index` | Trang `/gio-hang`: breadcrumb, thanh bước, lỗi số lượng (`@error('quantity')` hiện bằng `<x-alert>`), `_content` bản `page` | `CartController::index` | `$cart` | 6 | TV3 |
| `checkout/index` | Trang `/thanh-toan`: cột trái là form `#checkoutForm` (người nhận điền sẵn từ hồ sơ, 2 phương thức thanh toán dạng radio có biểu tượng và câu giải thích); cột phải `_content` bản `checkout`. Lỗi lúc đặt hàng hiện bằng `@error('cart')`. `onsubmit` khóa nút `#placeOrderButton` ngay khi gửi để khách không bấm 2 lần tạo 2 đơn; ô ẩn `checkout_token` chặn tiếp ở server khi khách bấm F5 hay đặt ở tab khác. Form **không** gửi giá | `CheckoutController::index` | `$cart`, `$user`, `$paymentMethods` (mảng `Order::PAYMENT_METHODS`), `$checkoutToken` | 7 | TV3 |
| `checkout/success` | Trang đặt hàng thành công: mã đơn, câu hướng dẫn theo cách thanh toán, khối VietQR khi `$order->needsTransfer()`, sản phẩm đã đặt, bảng tiền, địa chỉ giao, nút theo dõi đơn | `CheckoutController::success` | `$order` | 7 | TV3 |
| `checkout/_steps` | Thanh 3 bước Giỏ hàng › Thanh toán › Hoàn tất | `cart/index`, `checkout/index`, `checkout/success` | `$current` (1, 2, 3) | 6, 7 | TV3 |
| `checkout/_vietqr` | Ảnh QR `$order->qrUrl()` (ảnh của img.vietqr.io đã điền sẵn số tiền và nội dung chuyển khoản là mã đơn), ngân hàng, số tài khoản, chủ tài khoản lấy từ `config('shop.bank.*')`, số tiền, nội dung chuyển khoản | `checkout/success`, `account/orders/show` | `$order` | 7, 8 | TV3 |

### 4.4 Tài khoản và yêu thích: `client/account/`, `client/wishlist/`

| File | Vai trò | Được dùng bởi | Dữ liệu, id, class | Luồng | TV |
|---|---|---|---|---|---|
| `account/edit` | Hồ sơ và đổi mật khẩu trên một trang, 2 form riêng (`PUT account.update`, `PUT account.password`); tên ô của 2 form khác nhau nên lỗi form nào hiện đúng dưới ô của form đó | `AccountController::edit` | `$user` | 13 | TV1 |
| `account/orders/index` | "Đơn hàng của tôi": tab theo trạng thái kèm số đơn, thẻ đơn (3 ảnh đầu, số sản phẩm, cách thanh toán, tổng tiền), phân trang, khối trống | `Client\OrderController::index` | `$orders`, `$counts` (số đơn theo trạng thái, đếm bằng GROUP BY), `$currentStatus` | 8 | TV3 |
| `account/orders/show` | Chi tiết đơn: `_timeline`, câu nhắc gọi hotline khi đơn đã xác nhận hoặc đơn chờ xác nhận đã thanh toán, câu báo hoàn tiền khi `$order->needsRefund()`, khối VietQR nếu `$order->needsTransfer()`, `_items`, `_totals`, người nhận, cách thanh toán. Form hủy chỉ hiện khi `@can('cancel', $order)`, có **một** ô lý do (`<x-input name="cancelled_reason" type="textarea">`) và `onsubmit="return confirm(...)"` hỏi lại | `Client\OrderController::show` | `$order`, `$reviewedProductIds` | 8 | TV3 |
| `account/orders/_timeline` | 4 bước lấy từ mảng `Order::FLOW`, nhãn và icon từ `Order::STATUSES`; đơn đã hủy thì thay bằng khối "Đơn hàng đã hủy" kèm giờ hủy và lý do. CSDL không lưu lịch sử từng lần đổi trạng thái nên chỉ có giờ đặt và giờ cập nhật gần nhất | `account/orders/show`, `admin/orders/show` | `$order` | 8, 17 | TV3 |
| `account/orders/_items` | Dòng hàng hiện bằng **dữ liệu chụp lại** trong `order_items` (tên, size, màu, ảnh, giá lúc đặt); sản phẩm còn bán thì tên có link; đơn hoàn thành có nút "Viết đánh giá" hoặc "Đã đánh giá · Sửa" dẫn tới `#review-form` | `account/orders/show`, `checkout/success` | `$order`, tùy chọn `$reviewedProductIds` | 7, 8, 10 | TV3 |
| `account/orders/_totals` | Bảng tiền đọc đúng số đã chốt trong bảng `orders`, không tính lại theo giá hiện tại | `account/orders/show`, `checkout/success`, `admin/orders/show` | `$order` (nạp `coupon`) | 7, 8, 17 | TV3 |
| `wishlist/index` | Lưới `<x-product-card>` các sản phẩm yêu thích, dưới mỗi thẻ là form POST "Bỏ yêu thích" (`.wishlist__remove`) gửi tới `wishlist.toggle`; phân trang | `WishlistController::index` | `$products` | 9 | TV3 |

### 4.5 Trang tĩnh, liên hệ

| File | Vai trò | Được dùng bởi | Dữ liệu | Luồng | TV |
|---|---|---|---|---|---|
| `pages/about` | Giới thiệu thương hiệu, 3 cam kết (`.pillars`), nhóm thực hiện | `PageController::about` | `$team` (từ `config('shop.team')`) | 11 | TV2 |
| `pages/size-guide` | Bảng số đo (`partials/size-table`) và 3 bước tự đo tại nhà | `PageController::sizeGuide` | | 11 | TV2 |
| `contact` | Thông tin cửa hàng và form liên hệ; đã đăng nhập thì điền sẵn họ tên, email, số điện thoại (viết `$customer->name ?? null` nên khách vãng lai để trống). Chống gửi spam bằng middleware `throttle` ở route, không còn ô bẫy | `Client\ContactController::create` | `auth()->user()`, `config('shop.address')`, `hotline`, `email` | 11 | TV2 |

---

<a id="fe-auth"></a>
## 5. Đăng nhập, đăng ký: `resources/views/auth/`

| File | Vai trò | Được dùng bởi | Dữ liệu | Luồng | TV |
|---|---|---|---|---|---|
| `login` | Trang chia đôi ảnh và form; form `novalidate` để mọi lỗi là câu tiếng Việt từ server; ô "Ghi nhớ đăng nhập"; khi `APP_ENV=local` hiện 2 tài khoản demo. Gửi form quá 5 lần trong 1 phút thì gặp trang 429 do middleware `throttle` | `LoginController::create` | `config('shop.slogan')`, `brand_image()` | 12 | TV1 |
| `register` | Trang chia đôi giống đăng nhập: form họ tên, email, số điện thoại (không bắt buộc, giúp liên hệ khi giao hàng), mật khẩu (tối thiểu 8 ký tự), nhập lại mật khẩu | `RegisterController::create` | `brand_image()` | 12 | TV1 |

---

<a id="fe-admin"></a>
## 6. Trang quản trị: `resources/views/admin/`

Mọi trang (trừ `orders/print` và các mảnh `_...`, `partials/`) `@extends('layouts.admin')`. Quy ước chung sau Giai đoạn 8:

- Thanh lọc là form GET; ô chọn có `onchange="this.form.submit()"` nên đổi lựa chọn là lọc ngay, ô chữ thì bấm nút "Lọc".
- Nút xóa, khóa, đổi trạng thái, phục hồi là form có `onsubmit="return confirm('...')"`: trình duyệt hỏi lại, bấm Cancel thì `confirm()` trả về `false` và form không được gửi. Câu hỏi có tên do người dùng nhập (tên sản phẩm, tên khách, tên màu) đi qua `addslashes()` để dấu nháy không làm vỡ chuỗi JavaScript.
- Không có file JavaScript riêng cho trang quản trị.

| File | Vai trò | Được dùng bởi | Dữ liệu, id, class | Luồng | TV |
|---|---|---|---|---|---|
| `dashboard` | 4 thẻ số liệu (doanh thu tháng này so với tháng trước, đơn chờ xác nhận, số khách hàng, biến thể sắp hết hàng); biểu đồ đường doanh thu 6 tháng (`#revenueChart`) và biểu đồ tròn khuyết doanh thu theo danh mục (`#categoryChart`), mỗi biểu đồ kèm bảng ẩn cho trình đọc màn hình; top 5 sản phẩm bán chạy; top 5 khách thân thiết (từ 2 đơn hoàn thành); 5 đơn mới nhất. Cuối trang `@push('scripts')` nạp Chart.js 4.5.1 và đoạn vẽ biểu đồ viết thẳng trong trang, xem [mục 9](#fe-inline-js) | `DashboardController::index` | `$revenueThisMonth`, `$revenueChange`, `$pendingOrders`, `$customers`, `$lowStockVariants`, `$monthLabels`, `$monthRevenues`, `$categoryLabels`, `$categoryRevenues`, `$topProducts`, `$topCustomers`, `$loyalMinOrders`, `$latestOrders` | 14 | TV4 |
| `partials/sidebar` | Menu trái; màn hình lớn cố định, màn hình nhỏ thành menu trượt (`offcanvas-lg`); 4 nhóm Bán hàng, Sản phẩm, Khách hàng, Hệ thống (mục "Sao lưu dữ liệu"). Khối `@php` đầu file tự đếm số đơn chờ (`Order::pendingCount()`) và tin chưa đọc (`Contact::unreadCount()`) để hiện cạnh menu | `layouts/admin` | `active_class()` tô đậm mục đang mở | 14 | TV4 |
| `partials/topbar` | Nút mở menu trên điện thoại, tiêu đề trang, nút thao tác, menu tài khoản gồm hồ sơ, xem cửa hàng, đăng xuất | `layouts/admin` | `@yield('page_title')`, `@yield('page_actions')` | 14 | TV4 |
| `partials/delete-button` | Nút xóa dùng chung: form `POST` + `@method('DELETE')` + `onsubmit="return confirm('{{ addslashes($confirm) }}')"` | Các trang danh sách, `products/edit`, `contacts/show`, `backups/index` | `$action`, `$confirm`, tùy chọn `$label` | 16 | TV4 |
| `products/index` | Thanh lọc (tìm theo tên hoặc SKU, danh mục, trạng thái, ô "Sắp hết hàng"); bảng sản phẩm: ảnh, danh mục, giá, tổng tồn kho và số biến thể sắp hết (tính trong khối `@php` từ `$product->variants` đã nạp sẵn), 2 nút bật tắt "Đang bán", "Nổi bật" (mỗi nút là một form `PATCH` nhỏ có ô ẩn `field`), nút xem, sửa, xóa | `Admin\ProductController::index` | `$products`, `$categories`, `$filters` | 15 | TV4 |
| `products/create`, `products/edit` | Trang thêm chỉ có `_form`; trang sửa có `_form`, bên dưới là `_variants`, nút xóa sản phẩm ở `page_actions` | `create()`, `edit()` | `$product`, `$categories` | 15 | TV4 |
| `products/_form` | Form `multipart/form-data`: tên (đường dẫn tự tạo từ tên), danh mục (`<optgroup>` theo danh mục gốc), giá gốc và giá khuyến mãi `type="number"`, mô tả, chất liệu; khung ảnh hiện có `.image-manager` với nút xóa từng ảnh (ảnh nào cũng có nhãn "Ảnh đại diện" nhưng CSS chỉ hiện nhãn ở ảnh đứng đầu); ô chọn nhiều ảnh `images[]`; công tắc "Đang bán", "Nổi bật". Nút xóa ảnh nằm trong form sản phẩm nhưng gửi **form riêng** đặt sau nó nhờ thuộc tính `form="delete-image-{id}"`, vì HTML không cho form lồng nhau. Trang thêm có câu nhắc "lưu xong mới thêm biến thể" | `products/create`, `products/edit` | `$product`, `$categories`; giới hạn `ProductRequest::MAX_IMAGES` | 15 | TV4 |
| `products/_variants` | Khung `#variants` ở trang sửa: bảng biến thể (size, chấm màu và tên màu, SKU); mỗi dòng có form `PATCH admin.variants.update` sửa tồn kho kèm nút "Lưu" và form `DELETE admin.variants.destroy` có `confirm()`; cuối khung là form `POST admin.products.variants.store` thêm biến thể (size, tên màu, ô `<input type="color">` mã màu, tồn kho). SKU tự ghép, không có ô nhập | `products/edit` | `$product` (đã nạp `variants` sắp theo size) | 15 | TV4 |
| `orders/index` | Tab trạng thái kèm số đơn (link tab giữ bộ lọc khác nhờ `array_merge`), lọc mã đơn, từ ngày, đến ngày, cách thanh toán; bảng đơn có số sản phẩm (`$order->items->count()`) | `Admin\OrderController::index` | `$orders`, `$counts`, `$filters` | 17 | TV4 |
| `orders/show` | Chi tiết đơn: bảng sản phẩm, `_totals`, người nhận; khung trạng thái dùng `_timeline` và chỉ hiện nút cho các trạng thái kế tiếp hợp lệ trong `Order::NEXT_STATUSES` (server vẫn kiểm tra lại); đơn chuyển khoản chưa nhận tiền (`waitingForTransfer()`) thì thay nút bằng câu nhắc đối chiếu sao kê; form hủy có ô lý do, `confirm()` nhắc hoàn tiền nếu đã thanh toán; form xác nhận đã nhận tiền; `<x-alert type="warning">` "cần hoàn tiền cho khách" khi `needsRefund()`; lỗi từ server hiện bằng `<x-alert>` với `$errors->first()`; nút mở trang in | `Admin\OrderController::show` | `$order` | 17 | TV4 |
| `orders/print` | Hóa đơn in khổ A4, trang HTML riêng không dùng layout quản trị; nút "In hóa đơn" gọi `window.print()` bằng `onclick` | `Admin\OrderController::print` | `$order`, `config('shop.*')` | 17 | TV4 |
| `users/index` | Thanh lọc (tìm theo tên, email, số điện thoại; trạng thái); bảng khách: số đơn, tổng chi tiêu, trạng thái, nút khóa nhỏ | `UserController::index` | `$users`, `$orderCounts`, `$totalSpent` (mảng id khách => số liệu, đếm bằng GROUP BY), `$filters` | 18 | TV4 |
| `users/show` | Lịch sử đơn của khách, thông tin, số đơn theo trạng thái, tổng chi tiêu, nút khóa | `UserController::show` | `$user`, `$orders`, `$countsByStatus`, `$totalSpent` | 18 | TV4 |
| `users/_toggle` | Form `PATCH` khóa, mở khóa kèm câu hỏi xác nhận nói rõ hậu quả; bản `compact` là nút biểu tượng trong bảng | `users/index`, `users/show` | `$user`, tùy chọn `$compact` | 18 | TV4 |
| `categories/index` | Cây danh mục 2 cấp: khối `@php` xếp danh mục gốc rồi tới các danh mục con của nó; cột số sản phẩm; nút xóa chỉ hiện khi danh mục không còn sản phẩm và không còn danh mục con | `CategoryController::index` | `$categories`, `$productCounts` | 16 | TV4 |
| `categories/create`, `categories/edit`, `categories/_form` | Form danh mục: tên (đường dẫn tự tạo từ tên), danh mục cha (chỉ danh mục gốc), thứ tự, ảnh tải lên vào `public/uploads/categories` (ảnh đang dùng hiện bằng `.admin-preview`), ô "Gỡ ảnh hiện tại" | `CategoryController::create`, `edit` | `$category`, `$parents` | 16 | TV4 |
| `coupons/index` | Bảng mã: mức giảm, điều kiện, lượt dùng, thời hạn; cột "Tình trạng" tính bằng `if/elseif` trong khối `@php` (đã tắt, chưa bắt đầu, hết hạn, hết lượt, đang áp dụng); câu hỏi khi xóa nói rõ số đơn cũ đã dùng mã | `CouponController::index` | `$coupons`, `$orderCounts` | 16 | TV4 |
| `coupons/create`, `coupons/edit`, `coupons/_form` | Form mã: mức giảm, giảm tối đa, đơn tối thiểu, số lượt là ô `type="number"`; chọn loại "Giảm số tiền cố định" thì `onchange` trên ô loại ẩn khung "Giảm tối đa" `#maxDiscountField`; ngày bắt đầu, hết hạn là ô `type="date"` | `CouponController::create`, `edit` | `$coupon` | 16 | TV4 |
| `reviews/index` | Thanh lọc (từ khóa, hiện hoặc ẩn, số sao); bảng đánh giá có sao, nút ẩn hiện (form `PATCH`), nút xóa | `Admin\ReviewController::index` | `$reviews`, `$filters` | 16 | TV4 |
| `contacts/index`, `contacts/show` | Danh sách tin (chưa đọc lên đầu, có lọc); trang đọc tin giữ xuống dòng bằng `{!! nl2br(e(...)) !!}`, trả lời bằng link `mailto:`, đánh dấu đã đọc, xóa | `Admin\ContactController::index`, `show` | `$contacts`, `$filters`, `$contact` | 16 | TV4 |
| `backups/index` | Trang "Sao lưu dữ liệu" `/admin/sao-luu`: khung tạo bản sao lưu (form `POST admin.backups.store`), khung tải file `.sql` lên (form `multipart/form-data`, ô `backup_file` có `accept=".sql"`, lỗi hiện bằng `@error`), cảnh báo phục hồi thay toàn bộ dữ liệu, bảng file với tên, dung lượng (KB), giờ tạo và 3 thao tác: tải về (link GET), phục hồi (form `POST` có `confirm()`), xóa (`partials/delete-button`) | `Admin\BackupController::index` | `$backups` (mảng các file, mỗi file có `name`, `size`, `time`) | [20](09-doc-hieu-luong-hoat-dong.md#luong-20); cách tạo và phục hồi xem [phần 3](10-doc-hieu-file-backend.md#be-admin-backup-controller) | TV4 |

---

<a id="fe-errors"></a>
## 7. Trang lỗi: `resources/views/errors/`

Laravel tự tìm view trùng mã HTTP (`errors/404.blade.php` cho lỗi 404) khi request gặp lỗi; request gửi bằng `fetch` có header `Accept: application/json` thì nhận JSON thay vì trang này (xem [Luồng 19](09-doc-hieu-luong-hoat-dong.md#luong-19)). Trang xem trước `/xem-trang-loi/{mã}` đã bỏ ở Giai đoạn 8; muốn xem thì tạo đúng tình huống, VD mở `/san-pham/khong-co` (404) hay đăng nhập tài khoản khách rồi mở `/admin` (403). Toàn bộ do TV1 làm.

| File | Khi nào | Điểm riêng |
|---|---|---|
| `layout` | Khung chung | **Không** kế thừa `layouts.app` vì layout đó truy vấn CSDL (menu danh mục): trang 500 phải hiện được cả khi CSDL hỏng. Có logo, mã lỗi lớn, tiêu đề, lời nhắn, nút về trang chủ, xem sản phẩm, hotline |
| `403` | Đã đăng nhập nhưng không đủ quyền | Hiện lý do truyền vào `abort(403, '...')`; câu mặc định tiếng Anh của Laravel được thay bằng câu tiếng Việt |
| `404` | Không tìm thấy trang, sản phẩm (kể cả sản phẩm đã ẩn) | |
| `419` | CSRF token hết hạn (form để quá lâu) | Nút quay lại trang trước |
| `429` | Gửi quá nhiều lần (`throttle` ở đăng nhập, liên hệ, áp mã, gợi ý tìm kiếm) | Đọc header `Retry-After` để nói số giây phải chờ |
| `500` | Lỗi server | Chỉ hiện khi `APP_DEBUG=false` |

**Test:** `Admin/DashboardControllerTest` mở trang Tổng quan bằng tài khoản khách và kiểm mã 403; Laravel có dựng trang `403` nhưng test không kiểm nội dung trang.

---

<a id="fe-css"></a>
## 8. CSS: `public/css/`

Không dùng Tailwind, không bước build: 2 file CSS viết tay, nạp thẳng qua `versioned_asset()` (thêm `?v=<giờ sửa file>` để trình duyệt tải bản mới sau mỗi lần sửa). Tìm một mục trong VS Code bằng `Ctrl+F` gõ `---------- 23.` (dấu mục của `app.css`).

### `public/css/app.css`

- **Vai trò:** design system "Soft Editorial" của toàn website, dùng cả ở trang quản trị (nút, form, badge, token).
- **Nguyên tắc ghi ở đầu file:** viết cho điện thoại trước rồi mở rộng bằng `@media (min-width)`; khung trang dùng class có sẵn của Bootstrap 5 (carousel, dropdown, offcanvas, collapse), file này chỉ thêm màu, chữ, khoảng cách; hiệu ứng chỉ là `transition` khi rê chuột (đổi màu, phóng nhẹ ảnh), không dùng thư viện chuyển động.
- **Cách viết:** màu, phông chữ, bo góc lấy từ biến CSS ở mục 01 nên đổi một chỗ là đổi toàn trang; tên class kiểu BEM: khối `.product-card`, phần tử `.product-card__name`, biến thể `.btn-bloom--outline`.
- **Đánh số mục:** Giai đoạn 8 đã bỏ các mục 11 Preloader, 17 Khung xương chờ tải, 18 Trang mẫu giao diện, 19, 28, 34 Giảm chuyển động, 24 Xem nhanh; số các mục còn lại **giữ nguyên** để khớp tài liệu cũ.
- **Được nạp bởi:** `layouts/app`, `layouts/admin`, `errors/layout`, `admin/orders/print`.
- **TV:** TV2 viết mục 01 tới 27 và 35; TV3 viết mục 29 tới 33.

| Mục | Nội dung, khối class chính | Dùng ở | TV |
|---|---|---|---|
| 01 Tokens | Biến màu (`--rose-deep`, `--blush-*`, `--ink`, `--sage`...), phông chữ, bo góc, bóng, khoảng cách | Mọi file CSS | TV2 |
| 02 Nền tảng | `body`, link, `.skip-link` (bỏ qua menu bằng bàn phím) | Hai layout | TV2 |
| 03 Chữ | Tiêu đề, `.display-hero`, `.page-title`, `.eyebrow`, `.lead-text`, `.section-head`, `.link-underline` | Mọi trang | TV2 |
| 04 Bố cục | `.container-bloom`, `.section`, `.page-section`, `.page-header`, `.bloom-card`, `.form-grid` | Mọi trang | TV2 |
| 05 Nút & link | `.btn-bloom` và các biến thể `--outline`, `--ghost`, `--light`, `--sm`, `--block`; `.icon-btn` | Mọi trang, cả quản trị | TV2 |
| 06 Form | `.field`, `.form-control`, `.form-select`, `.choice-chip`, `.color-dot` | Mọi form | TV2 |
| 07 Nhãn & trạng thái | `.badge-tag`, `.stock-note`, `.status-badge` và màu `.status-pending`... | Thẻ sản phẩm, đơn hàng | TV2 |
| 08 Thanh thông báo | `.announcement-bar` | `announcement-bar` | TV2 |
| 09 Header & menu | `.site-header`, `.site-logo`, `.main-nav`, `.category-menu`, `.header-search`, `.search-form`, `.bloom-dropdown`, `.cart-count`, `.mobile-menu` | `header`, `mobile-menu`, `topbar` | TV2 |
| 10 Footer | `.site-footer`, `.footer-grid`, `.footer-links`, `.footer-contact`, `.footer-wordmark` | `footer` | TV2 |
| 12 Thông báo flash | `.flash-stack .alert`: đổi biến màu của Bootstrap (`--bs-alert-bg`...) cho hợp bảng màu Bloomie | `partials/flash` | TV2 |
| 13 Component | `.bloom-alert`, `.empty-state`, `.price` | `components/*` | TV2 |
| 14 Xác thực & tài khoản | `.auth-split`, `.auth-card`, `.auth-demo`, `.account-layout`, `.account-nav` | `auth/*`, `client/account/*`, `wishlist` | TV2 |
| 15 Trang lỗi | `.error-page`, `.error-shell` | `errors/layout` | TV2 |
| 16 Hero trang chủ, khối cam kết | `.hero` (chỉnh carousel của Bootstrap), `.pillars` | `client/home`, `pages/about` | TV2 |
| 20 Breadcrumb & chip | `.breadcrumb-bloom`, `.chip-nav`, `.chip` | `breadcrumb`, danh sách, ô tìm kiếm | TV2 |
| 21 Thẻ sản phẩm | `.product-card` | `product-card` | TV2 |
| 22 Lưới & trang danh sách | `.product-grid` (2 cột trên điện thoại, 3 cột từ máy tính bảng, `--4` cho lưới 4 cột), `.listing`, `.filters`, `.swatch-option`, `.pagination` | `client/products/index`, `_filters` | TV2 |
| 23 Chi tiết sản phẩm | `.product-detail`, `.product-gallery` (`__main`, `__thumbs`, `__thumb`), `.product-info`, `.variant-picker` (`__qty`, `__message`, `__wish-form`), `.product-accordion`, `.size-table`, `.product-reviews`, `.review-summary`, `.rating-stars` | `client/products/show`, `_variant-picker` | TV2 |
| 25 Kết quả gợi ý tìm kiếm | `.search-results`, `.search-result` (các phần tử do `search.js` tạo) | `header` | TV2 |
| 26 Các khối trang chủ | `.category-mosaic`, `.category-tile`, `.lookbook-grid`, `.look-card`, `.flash-sale`, `.countdown`, `.instagram` | `client/home` | TV2 |
| 27 Trang tĩnh | `.about-*`, `.team-grid`, `.size-guide`, `.measure-steps`, `.contact` | `pages/*`, `contact` | TV2 |
| 29 Giỏ hàng | `.cart` (`--page`, `--checkout`), `.free-ship`, `.cart-line` (`__qty-form`), `.cart-summary`, `.coupon-*` | `cart/*` | TV3 |
| 30 Thanh toán & đặt hàng thành công | `.checkout-steps`, `.checkout`, `.payment-option`, `.order-success`, `.vietqr`, `.order-items` | `checkout/*`, `_items` | TV3 |
| 31 Đơn hàng của tôi | `.order-tabs`, `.order-card`, `.order-detail`, `.order-timeline`, `.order-cancelled`, `.cancel-form` | `account/orders/*` | TV3 |
| 32 Đánh giá sản phẩm | `.review-form-box`, `.review-form`, `.star-input` (chọn sao bằng radio) | `_review-form` | TV3 |
| 33 Yêu thích | `.wishlist__item`, `.wishlist__remove` | `wishlist/index` | TV3 |
| 35 Rà soát điện thoại | Vùng bấm tối thiểu 44px trên màn hình cảm ứng (`@media (pointer: coarse)`) | Nhiều trang | TV2 (GĐ6) |

### `public/css/admin.css`

- **Vai trò:** giao diện quản trị: gọn, rõ; dùng lại token, nút, form, badge của `app.css` (layout quản trị nạp `app.css` trước).
- **Được nạp bởi:** `layouts/admin`, `admin/orders/print`.
- **TV:** TV4.

| Phần | Khối class chính | Dùng ở |
|---|---|---|
| Sidebar | `.admin-sidebar`, `.admin-nav` | `admin/partials/sidebar` |
| Khung nội dung | `.admin-main`, `.admin-topbar`, `.admin-user`, `.admin-content`, `.admin-card` | `layouts/admin`, mọi trang |
| Bảng, thẻ thống kê dùng ở GĐ5 | `.admin-table`, `.stat-card` | Mọi trang danh sách, Tổng quan |
| Thẻ, chữ phụ, mã | `.admin-form`, `.admin-muted`, `.admin-code` | Nhiều trang |
| Trang Tổng quan | `.stat-grid`, `.dashboard-charts`, `.chart-card`, `.dashboard-tables`, `.rank-list` | `dashboard`, `users/show` |
| Bảng dữ liệu | `.admin-thumb`, `.admin-entity`, `.admin-actions`, `.admin-icon-btn`, `.admin-badge`, `.admin-toggles`, `.admin-pill`, `.admin-pagination` | Các trang danh sách |
| Thanh lọc và tab | `.admin-toolbar`, `.admin-tabs` | Đơn hàng, sản phẩm, khách, đánh giá, liên hệ |
| Form thêm, sửa | `.admin-switch`, `.admin-preview`, `.admin-meta`, `.image-manager`, khung biến thể `.variant-manager`, `.variant-table`, `.variant-stock-form`, `.variant-add-form` | `products/_form`, `products/_variants`, `categories/_form`, `coupons/_form` |
| Sao lưu dữ liệu (GĐ8) | `.backup-actions`, `.backup-upload`, `.backup-warning` | `backups/index` |
| Đơn hàng, khách, liên hệ | `.order-admin`, `.status-actions`, `.status-cancel`, `.admin-status-counts`, `.contact-message` | `orders/show`, `users/show`, `contacts/show` |
| Hóa đơn in | `.invoice`, `.invoice-toolbar`, `.no-print`, khối `@media print` khổ A4 | `orders/print` |
| Rà soát điện thoại (GĐ6) | Sửa lưới đơn hàng, bảng, thanh lọc trên màn hình hẹp; vùng bấm 44px | Nhiều trang |

---

<a id="fe-js"></a>
## 9. JavaScript: `public/js/`

JavaScript thuần như bài thực hành Lab 3: `getElementById`, `addEventListener`, `fetch().then()`, `createElement`, `textContent`. Không jQuery, không bước build, không đối tượng toàn cục dùng chung; mỗi file tự chạy độc lập và tự kiểm tra phần tử của mình có trên trang không. Sau Giai đoạn 8 chỉ còn **2 file** và vài đoạn viết thẳng trong trang. JS không có test tự động, được kiểm bằng tay trên trình duyệt.

| File | Nạp ở | Việc làm | Gọi tới | TV |
|---|---|---|---|---|
| [`search.js`](#fe-search-js) | `layouts/app` (mọi trang khách) | Gợi ý sản phẩm khi gõ vào ô tìm kiếm trên header | API `api.search.suggest` | TV2 |
| [`cart.js`](#fe-cart-js) | `client/products/show` qua `@push('scripts')` | Gửi form "Thêm vào giỏ" bằng `fetch`, trang không tải lại | Route `cart.store` | TV3 |
| [Script viết trong trang](#fe-inline-js) | Từng trang | Đồng hồ flash sale, biểu đồ Tổng quan, các thuộc tính `onclick`, `onsubmit`, `onchange` | | TV2, TV3, TV4 |

<a id="fe-search-js"></a>
### `search.js`

- **Vai trò:** gợi ý sản phẩm ngay khi khách gõ vào ô `#headerSearch` trong dropdown tìm kiếm của header. Không có JavaScript thì ô tìm kiếm vẫn là form GET bình thường tới `/san-pham?q=`.
- **Cách chạy:** lắng nghe sự kiện `input` của ô; dưới 2 ký tự thì xóa danh sách, không gọi API; từ 2 ký tự gọi `fetch(địa chỉ trong data-suggest-url + '?q=' + encodeURIComponent(từ khóa))`, đọc JSON `{items, total, all_url}` (tối đa 6 sản phẩm) rồi dựng lại danh sách `#searchResults`: mỗi sản phẩm là một `<li>` chứa link `.search-result` gồm ảnh, tên, giá (giá đã định dạng sẵn ở server); không có kết quả thì hiện câu `.search-results__empty`; dòng cuối là link "Xem tất cả N kết quả" tới `all_url`. Lỗi mạng thì `.catch()` xóa danh sách.
- **VÌ SAO dùng `createElement` và `textContent`:** tên sản phẩm được gán như chữ thường, không ghép thành chuỗi HTML, nên dữ liệu không thể chèn mã HTML hay JavaScript vào trang (chống XSS).
- **Được nạp bởi:** `layouts/app`, sau `vendor-scripts`. **Gọi tới:** `SearchController::suggest` qua route `api.search.suggest` (có `throttle:60,1,tim-kiem`).
- **Dữ liệu:** `#headerSearch` (thuộc tính `data-suggest-url`), `#searchResults`.
- **Luồng:** [3](09-doc-hieu-luong-hoat-dong.md#luong-3).
- **TV:** TV2.

<a id="fe-cart-js"></a>
### `cart.js`

- **Vai trò:** cho nút "Thêm vào giỏ" ở trang chi tiết thêm hàng mà **không tải lại trang**. Form `#addToCartForm` vẫn là form POST bình thường: tắt JavaScript thì form gửi như cũ và trang quay lại kèm thông báo flash.
- **Cách chạy:**
  - Bắt sự kiện `submit` của form, gọi `event.preventDefault()` để chặn việc gửi form kiểu cũ.
  - Gửi chính dữ liệu form bằng `fetch(addToCartForm.action, {method: 'POST', headers: {'Accept': 'application/json'}, body: new FormData(addToCartForm)})`. `FormData` đã có sẵn ô `_token` do `@csrf` tạo nên Laravel vẫn kiểm tra được CSRF; header `Accept: application/json` làm `CartController::store` trả JSON thay vì chuyển trang.
  - Mã 419 (trang để mở quá lâu, mã `_token` hết hạn) thì tự tạo câu báo tiếng Việt, vì Laravel chỉ trả câu tiếng Anh.
  - Thành công nhận `{message, count}`: ghi `message` vào `#addToCartMessage`, cập nhật số trên `.cart-count` và thuộc tính `data-cart-count`. Lỗi (VD vượt tồn kho) nhận `{message}` mã 422: ghi câu lỗi và thêm class `is-error` để chữ thành màu đỏ. Không kết nối được máy chủ thì `.catch()` báo lỗi.
  - JS **không tự tính tiền**, không giữ giỏ: giỏ nằm trong session phía server.
- **Được nạp bởi:** `client/products/show` qua `@push('scripts')`. **Gọi tới:** route `cart.store` (`POST /gio-hang`).
- **Dữ liệu:** `#addToCartForm`, `#addToCartMessage`, `.cart-count`.
- **Luồng:** [5](09-doc-hieu-luong-hoat-dong.md#luong-5).
- **TV:** TV3.

<a id="fe-inline-js"></a>
### Script viết thẳng trong trang

| Ở đâu | Đoạn code | Việc làm | TV |
|---|---|---|---|
| `client/home`, cuối khối Flash sale, qua `@push('scripts')` | `let secondsLeft`, hàm `twoDigits()`, hàm `updateCountdown()`, `setInterval(updateCountdown, 1000)` | Đồng hồ đếm ngược như bài đồng hồ dùng `setInterval`: mỗi giây bớt 1 giây rồi in lại giờ, phút, giây (thêm số 0 phía trước); hết giờ thì `clearInterval`, ẩn đồng hồ, hiện câu kết thúc | TV2 |
| `admin/dashboard`, cuối trang qua `@push('scripts')` | Thẻ nạp Chart.js 4.5.1 từ CDN; `let monthLabels = @json(...)` và 3 mảng khác; hàm `formatVnd()`; 2 lần `new Chart(...)` | Vẽ biểu đồ đường doanh thu 6 tháng và biểu đồ tròn khuyết theo danh mục; số trên trục và chú thích định dạng `350.000₫`; chưa có doanh thu theo danh mục thì trang không in thẻ `#categoryChart`, script kiểm tra `if (categoryCanvas)` rồi bỏ qua biểu đồ tròn | TV4 |
| `client/products/show` | `onclick="document.getElementById('mainImage').src = '...'"` trên mỗi ảnh nhỏ | Đổi ảnh lớn | TV2 |
| `components/input` | `onclick` trên nút con mắt | Đổi `type` của ô mật khẩu giữa `password` và `text` | TV1 |
| `client/products/_filters`, `client/products/index`, các thanh lọc quản trị | `onchange="this.submit()"` (trên thẻ form) hoặc `onchange="this.form.submit()"` (trên ô chọn) | Đổi lựa chọn là gửi form lọc ngay | TV2, TV4 |
| `admin/coupons/_form` | `onchange` trên ô "Loại giảm" | Ẩn hoặc hiện khung `#maxDiscountField` | TV4 |
| `client/checkout/index`, `client/products/_review-form` | `onsubmit="document.getElementById('...').disabled = true"` | Khóa nút gửi ngay khi bấm để không tạo 2 đơn, 2 đánh giá (đơn hàng còn được server chặn bằng `checkout_token`) | TV3 |
| `client/account/orders/show`, `admin/partials/delete-button`, `admin/users/_toggle`, `admin/orders/show`, `admin/products/_form`, `admin/products/_variants`, `admin/backups/index` | `onsubmit="return confirm('...')"` | Hỏi lại trước khi hủy đơn, xóa, khóa tài khoản, đổi trạng thái, xác nhận thanh toán, phục hồi dữ liệu | TV3, TV4 |
| `admin/orders/print` | `onclick="window.print()"` | Mở hộp thoại in hóa đơn | TV4 |

---

<a id="fe-public"></a>
## 10. File khác trong `public/`

`public/` là thư mục gốc của website: Apache chỉ cho trình duyệt truy cập file trong thư mục này.

| File | Vai trò | Ai làm |
|---|---|---|
| `public/index.php` | Cửa vào duy nhất của mọi yêu cầu: nạp `vendor/autoload.php`, tạo ứng dụng từ `bootstrap/app.php`, xử lý request | Mặc định |
| `public/.htaccess` | Cấu hình Apache: mọi đường dẫn không phải file, thư mục có thật đều chuyển vào `index.php`; bỏ dấu `/` cuối URL | Mặc định |
| `public/robots.txt` | Cho phép công cụ tìm kiếm đọc mọi trang | Mặc định |
| `public/favicon.svg` | Biểu tượng tab: chữ B nghiêng trên nền hồng | TV2 |
| `public/favicon.ico` | File rỗng mặc định của Laravel, giữ làm dự phòng cho trình duyệt cũ | Mặc định |
| `public/images/placeholder.svg` | Ảnh thay thế khi sản phẩm, danh mục chưa có ảnh (helper `image_url()`) | TV1 |
| `public/images/...` (chưa có file) | Chỗ để ảnh trang trí thật: `brand_image()` tìm `images/hero/hero-1.jpg`, `images/lookbook/...`, `images/instagram/...`, `images/about/...`, `images/auth/...`, `images/errors/...`; có file thì dùng, chưa có thì lấy ảnh picsum theo "hạt giống" cố định | TV2 |
| `public/uploads/` | Ảnh quản trị viên tải lên (`uploads/products`, `uploads/categories`), lưu bằng `move()` trong helper `upload_image()`; thư mục tự tạo ở lần tải ảnh đầu tiên và không đưa lên Git | Tự sinh |
| `public/storage` | Liên kết cũ tới `storage/app/public`, chỉ có trên máy đã từng chạy `php artisan storage:link` trước Giai đoạn 8; không đưa lên Git và không còn dùng | Lệnh artisan cũ |
| `public/css/*`, `public/js/*` | Xem [mục 8](#fe-css), [mục 9](#fe-js) | |
