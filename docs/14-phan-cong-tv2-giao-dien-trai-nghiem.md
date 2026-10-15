# Phân công TV2 · Giao diện và trải nghiệm khách

> Tài liệu dành cho thành viên **TV2**: bạn phụ trách giao diện chung của Bloomie và các trang khách dùng để xem, lọc, tìm sản phẩm.
> File gom lại: bạn đã làm gì qua từng giai đoạn, code nằm ở file nào, chạy ra sao, tự kiểm tra thế nào và chuẩn bị vấn đáp.
> Code mô tả theo bản sau Giai đoạn 8, ngày 16/10/2026. Phần của 3 bạn còn lại: [TV1](13-phan-cong-tv1-nen-tang-bao-mat.md),
> [TV3](15-phan-cong-tv3-nghiep-vu-mua-hang.md), [TV4](16-phan-cong-tv4-quan-tri-thong-ke.md).
> Bức tranh chung của dự án, gồm kiến trúc và vòng đời một yêu cầu, xem [phần tổng quan](08-doc-hieu-tong-quan.md).

## 1. Tóm tắt phần việc

Bạn là người "vẽ" Bloomie: bảng màu hồng pastel, phông chữ, nút, thẻ sản phẩm, header, footer và menu điện thoại đều thuộc phần của bạn.
Bạn làm các trang khách mở nhiều nhất: trang chủ, danh sách và bộ lọc, chi tiết sản phẩm, gợi ý tìm kiếm, liên hệ, giới thiệu, hướng dẫn chọn size.
Phía server, 5 controller của bạn lấy dữ liệu bằng Eloquent và câu SQL `JOIN`, `GROUP BY` như Lab 5.
Phía trình duyệt chỉ có JavaScript thuần như Lab 3: file `search.js` và vài đoạn script ngắn viết thẳng trong trang.
Mọi trang phải hiển thị đúng ở khổ điện thoại 375px và máy tính 1440px.

| Mục | Số lượng |
|---|---|
| File của bạn | 29 file, thêm 3 file dùng chung với TV1: `routes/web.php`, `config/shop.php`, `resources/views/layouts/app.blade.php` |
| Route phụ trách | 9: `home`, `products.index`, `categories.show`, `products.show`, `api.search.suggest`, `contact.create`, `contact.store`, `pages.about`, `pages.size-guide` |
| Luồng trong `docs/09` | 5: [Luồng 1](09-doc-hieu-luong-hoat-dong.md#luong-1), [2](09-doc-hieu-luong-hoat-dong.md#luong-2), [3](09-doc-hieu-luong-hoat-dong.md#luong-3), [4](09-doc-hieu-luong-hoat-dong.md#luong-4), [11](09-doc-hieu-luong-hoat-dong.md#luong-11) |
| Test của đề bài thuộc phần bạn | 1: test số 1 "Trang chủ trả mã 200 và hiện sản phẩm mới" |
| Câu vấn đáp | 5: câu 6 tới 10 trong [`07-cau-hoi-van-dap.md`](07-cau-hoi-van-dap.md) |

## 2. Nhiệm vụ đã làm qua các giai đoạn

| Giai đoạn | Nhiệm vụ | Kết quả chính |
|---|---|---|
| GĐ0 Khởi động | Nhận mảng giao diện và trang khách | Bảng route ở [`docs/00`](00-giai-doan-0-khoi-dong.md) mục 7 ghi sẵn các trang khách của TV2; cây thư mục ghi `app.css`, `search.js` là file của bạn |
| GĐ2 Nền tảng | Dựng design system và khung giao diện | `public/css/app.css` với biến màu, chữ, nút, form; header, footer, menu điện thoại, thanh thông báo; component `price`, `empty-state`; trang chủ tạm; `public/favicon.svg` |
| GĐ3 Trang khách | Làm toàn bộ trang khách xem sản phẩm | 5 controller, `ContactRequest`, `config/home.php`; trang chủ đầy đủ, danh sách và bộ lọc, chi tiết, gợi ý tìm kiếm, liên hệ, giới thiệu, hướng dẫn chọn size; component `product-card`, `rating-stars`, `breadcrumb`; `app.css` mục 20 tới 27 |
| GĐ4 Mua hàng | Giữ đúng "hợp đồng" ghi ở [`docs/03`](03-giai-doan-3-trang-khach.md) mục 6 để TV3 nối giỏ hàng, yêu thích, đánh giá vào trang chi tiết | Form thêm vào giỏ và chỗ `@include` khung đánh giá trong trang chi tiết của bạn |
| GĐ5 Quản trị | Không đổi file | TV4 dùng lại `<x-price>`, `<x-rating-stars>` và token màu của `app.css` cho trang quản trị |
| GĐ6 Hoàn thiện | Kiểm thử và rà soát điện thoại | Viết test cho trang khách; sửa lỗi tràn ngang bằng `grid-template-columns: minmax(0, 1fr)` cho `.product-detail__layout`, `.size-guide`; thêm `app.css` mục 35 vùng bấm 44px |
| GĐ7 Bàn giao | Chuẩn bị trình bày | Viết câu vấn đáp 6 tới 10; nội dung slide 6, 7 và 3 cảnh video của mảng giao diện |
| GĐ8.2 | Thu gọn test | Chỉ giữ `HomeControllerTest`; các test trang khách khác bị xóa vì đề bài yêu cầu đúng 8 test |
| GĐ8.3 | Bỏ hiệu ứng ở giao diện chung và trang chủ | Bỏ GSAP, Lenis, Swiper, preloader, mega menu, xem nhanh, trang mẫu giao diện, chữ chạy, form bản tin, JSON-LD, Open Graph. Thay bằng: hero là carousel Bootstrap, header `sticky-top` với dropdown Bootstrap, đồng hồ flash sale dùng `setInterval`, lookbook thành lưới ảnh có link |
| GĐ8.4 | Đổi cách gọi dữ liệu trong view | View gọi hàm thường của model như `$product->finalPrice()`, `thumbnailUrl()`, `isOnSale()` thay cho thuộc tính accessor cũ |
| GĐ8.5 | Form thường thay cho AJAX | Bộ lọc là form GET có `onchange`; chọn biến thể bằng `<select>`; đổi ảnh bằng `onclick`; `search.js` viết lại còn 79 dòng; xóa `filters.js`, `product.js`, chip bộ lọc, nút đổi lưới. Cùng 8.3, `app.css` từ 6.119 dòng còn 4.260 dòng |
| GĐ8.6 | Logic lọc viết thẳng trong controller | Gộp `ProductCatalogService` vào `HomeController`, `ProductController`, `SearchController`; tìm kiếm `LIKE` thường; lọc và sắp theo cột `price`; bỏ API Resource của gợi ý tìm kiếm và ô bẫy chống robot ở form liên hệ |
| GĐ8.9 | Tài liệu | `docs/11` viết lại phần giao diện; sửa chú thích đầu `components/product-card` |

## 3. Giải thích từng nhiệm vụ

### 3.1 Design system và khung trang

- **Mục tiêu:** mọi trang có cùng màu, chữ, nút, khoảng cách; sửa một chỗ là đổi cả website.
- **File:** `public/css/app.css`, `resources/views/layouts/app.blade.php` (phần giao diện), các partial `header`, `footer`, `mobile-menu`, `announcement-bar` trong `resources/views/partials/`.
- **Cách làm:**
  1. Mục 01 Tokens của `app.css` khai báo biến CSS trong `:root`, VD `--rose-deep: #B85C80`, `--blush-50: #FFF8FA`, `--ink: #2B1E24`. Các mục sau chỉ dùng `var(--...)`, nên đổi màu thương hiệu chỉ cần sửa một dòng.
  2. CSS viết mobile-first: viết cho điện thoại trước, `@media (min-width: ...)` mở rộng cho màn hình lớn. Tên class theo khối và phần tử: `.product-card`, `.product-card__name`, `.btn-bloom--outline`.
  3. Khung trang dùng class có sẵn của Bootstrap 5 nạp qua CDN: carousel, dropdown, offcanvas, collapse, accordion. `app.css` chỉ thêm màu, chữ, khoảng cách; hiệu ứng duy nhất là `transition` khi rê chuột.
  4. `layouts/app` là khung chung. TV1 dựng khung và khối `@php` đầu file tính `$menuCategories = Category::menu()`, `$cartCount = array_sum(session('cart', []))`. Bạn lo phần hiển thị: `@include` thanh thông báo, header, menu điện thoại, footer; nạp `app.css` qua `versioned_asset()`; script đặt cuối `<body>`.
  5. Header dính đầu trang nhờ class `sticky-top`. "Sản phẩm" là dropdown Bootstrap liệt kê danh mục gốc và danh mục con từ `$menuCategories`; link "Về Bloomie" được tô đậm bằng `active_class('pages.about')`.
  6. Thanh thông báo đọc `config('shop.announcements')`, điện thoại chỉ hiện câu đầu nhờ class `d-none d-md-inline`. Footer đọc slogan, mạng xã hội, địa chỉ, hotline, email trong `config/shop.php` và 4 danh mục gốc đầu tiên. Menu điện thoại là offcanvas `#mobileMenu`, danh mục xếp gọn bằng collapse.
- **Kiến thức đã học:** layout `@extends`, `@section`, `@yield` và partial `@include` như Lab 6 và Lab 7 bài 3; `@push`, `@stack` ở Lab 7 bài 3; Bootstrap qua CDN như Lab 4.
- **Đọc thêm:** [layout](11-doc-hieu-file-giao-dien.md#fe-layouts), [partial](11-doc-hieu-file-giao-dien.md#fe-partials), [CSS](11-doc-hieu-file-giao-dien.md#fe-css), [Luồng 1](09-doc-hieu-luong-hoat-dong.md#luong-1).

### 3.2 Component dùng chung

- **Mục tiêu:** thẻ sản phẩm, giá, sao đánh giá, đường dẫn trang, khối "chưa có gì" viết một lần, mọi trang gọi lại nên luôn giống nhau.
- **File:** `resources/views/components/product-card.blade.php`, `price.blade.php`, `rating-stars.blade.php`, `breadcrumb.blade.php`, `empty-state.blade.php`.
- **Cách làm:**
  1. Component là file Blade trong thư mục `components/`, gọi bằng thẻ `<x-ten>`, nhận tham số khai báo trong `@props`. VD `<x-product-card :product="$product" />`; dấu `:` nghĩa là truyền biến PHP chứ không phải chữ.
  2. `product-card`: ảnh `thumbnailUrl()`; nhãn "Hết hàng" theo `isInStock()`, "-30%" theo `isOnSale()` và `discountPercent()`, "New" theo `isNew()`; tên; `<x-price>`; chấm màu của các biến thể lấy bằng `$product->variants->unique('color')`. Controller phải nạp sẵn `with('variants')`, nếu không mỗi thẻ tự chạy thêm một câu truy vấn, gọi là lỗi N+1.
  3. `price`: đang giảm giá thì in giá sale và giá gốc gạch ngang; thêm thuộc tính `show-percent` thì có nhãn "-30%". Số tiền định dạng bằng `format_vnd()` thành dạng `350.000₫`.
  4. `rating-stars`: đổi điểm trung bình thành sao đầy, nửa sao, sao rỗng, làm tròn tới nửa sao; trình đọc màn hình đọc "4,5 trên 5 sao".
  5. `breadcrumb` tự thêm "Trang chủ" ở đầu, mục cuối là trang hiện tại không có link. `empty-state` là khối có biểu tượng, lời nhắn đặt trong `$slot` và nút hành động.
- **Kiến thức đã học:** Blade Component `<x-...>`, `@props`, `$slot` ở Lab 7 bài 4 và slide chương 4; đây là component ẩn danh, chỉ cần file Blade, không cần class.
- **Đọc thêm:** [component](11-doc-hieu-file-giao-dien.md#fe-components), [thẻ sản phẩm](11-doc-hieu-file-giao-dien.md#fe-product-card).

### 3.3 Trang chủ

- **Mục tiêu:** 7 khối nội dung theo đúng thứ tự đề bài: hero, danh mục nổi bật, 01 Hàng mới về, 02 Shop the look, Flash sale, 03 Bán chạy nhất, #BloomieGirls.
- **File:** `app/Http/Controllers/Client/HomeController.php`, `resources/views/client/home.blade.php`, `config/home.php`.
- **Cách làm:**
  1. Route `home` (`GET /`) gọi `HomeController::index`. Mọi dữ liệu lấy trong hàm này rồi truyền sang view `client.home`.
  2. Danh mục nổi bật: `Category::menu()->take(5)`. Số sản phẩm đếm bằng một câu `DB::table('products')` có `COUNT(*)`, `groupBy('category_id')`, `pluck('total', 'category_id')`; vòng `foreach` cộng số của danh mục con vào danh mục gốc.
  3. Hàng mới về: `Product::where('is_active', true)->with('variants')->latest()->take(8)`. Flash sale: sản phẩm có `sale_price` nhỏ hơn `price` nhờ `whereColumn`, sắp theo phần trăm giảm bằng `orderByRaw`, lấy 4.
  4. Bán chạy nhất: `DB::table('order_items')` JOIN `orders`, `product_variants`, `products`; chỉ đơn `completed`; `SUM(order_items.quantity) AS sold`, `groupBy`, `orderByDesc('sold')`, `limit(8)`, `pluck('product_id')`. `Product::findInOrder($ids)` lấy sản phẩm và giữ đúng thứ tự bán chạy.
  5. Shop the look: hàm riêng `lookbook()` đổi danh sách slug trong `config('home.lookbook')` thành sản phẩm thật bằng một câu `whereIn('slug', ...)`; sản phẩm đã ẩn hoặc đã xóa bị bỏ qua.
  6. View: hero là `carousel slide carousel-fade` của Bootstrap, tự chuyển sau 5 giây nhờ `data-bs-ride="carousel"`, không viết JS. Ảnh hero, lookbook, Instagram lấy qua `brand_image()`: có file thật trong `public/images/...` thì dùng, chưa có thì lấy ảnh picsum.
  7. Đồng hồ flash sale: controller tính `$flashSaleSecondsLeft`, số giây từ bây giờ tới 23:59:59 hôm nay. View in sẵn giờ, phút, giây; đoạn script trong `@push('scripts')` gọi `setInterval(updateCountdown, 1000)` trừ 1 giây mỗi lần; hết giờ thì `clearInterval` và hiện câu "Flash sale hôm nay đã kết thúc".
- **Kiến thức đã học:** đếm sản phẩm theo nhóm như Lab 5 bài 1; tìm sản phẩm bán chạy như Lab 5 bài 9; đồng hồ `setInterval` như Lab 3 bài 3; carousel dùng class của Bootstrap như Lab 4.
- **Đọc thêm:** [Luồng 1](09-doc-hieu-luong-hoat-dong.md#luong-1), [HomeController](10-doc-hieu-file-backend.md#be-home-controller), [`config/home.php`](10-doc-hieu-file-backend.md#be-config-home), [trang chủ](11-doc-hieu-file-giao-dien.md#fe-client), [script trong trang](11-doc-hieu-file-giao-dien.md#fe-inline-js).

### 3.4 Danh sách, danh mục và bộ lọc

- **Mục tiêu:** khách lọc theo danh mục, khoảng giá, size, màu, đang giảm giá; sắp xếp; 12 sản phẩm mỗi trang; F5 hay gửi link vẫn giữ bộ lọc.
- **File:** `app/Http/Controllers/Client/ProductController.php` với hàm `index()`, `category()`, `listing()`; `resources/views/client/products/index.blade.php`, `_filters.blade.php`.
- **Cách làm:**
  1. Route `products.index` (`GET /san-pham`) gọi `index()`; route `categories.show` (`GET /danh-muc/{category:slug}`) gọi `category()`. Route model binding tìm danh mục theo slug, không có thì trả 404. Cả hai cùng gọi hàm riêng `listing()`.
  2. Form `#filterForm` trong `_filters` gửi bằng GET và có `onchange="this.submit()"`: đổi ô nào là form gửi ngay, tham số nằm trên URL, VD `/san-pham?price=300-500&sizes[]=M&sort=price_asc`. Ô "Sắp xếp" nằm ngoài thẻ form nhưng có thuộc tính `form="filterForm"` và `onchange="this.form.submit()"`.
  3. Chọn danh mục trong form gửi `?category=slug`; `index()` chuyển sang `/danh-muc/slug`, giữ các tham số còn lại, để mỗi danh mục chỉ có một địa chỉ.
  4. `listing()` đọc từng tham số bằng `$request->query()` và kiểm bằng `if`: `price` phải là khóa của hằng `PRICE_RANGES`, `sort` thuộc hằng `SORTS` (mặc định `newest`), size thuộc `ProductVariant::SIZES`, `sale` phải là `'1'`. Giá trị lạ do sửa tay URL bị bỏ qua, không báo lỗi.
  5. Truy vấn bắt đầu từ `Product::where('is_active', true)->with('variants')` rồi thêm điều kiện bằng `if`: danh mục dùng `whereIn('category_id', $category->selfAndChildrenIds())` nên danh mục gốc gồm cả con; từ khóa `where('name', 'like', ...)`; khoảng giá `whereBetween('price', ...)`; size và màu lấy `pluck('product_id')` của các biến thể còn hàng rồi `whereIn('id', ...)`.
  6. Sắp xếp: giá tăng, giá giảm theo cột `price`; "Bán chạy" dùng `orderByRaw` với một câu `SELECT` con cộng số lượng đã bán trong đơn hoàn thành, `COALESCE` đổi `NULL` thành 0; mặc định là mới nhất. `paginate(config('shop.per_page'))` lấy 12 sản phẩm, `withQueryString()` giữ bộ lọc ở link trang 2, 3.
  7. Danh sách màu cho cột lọc: `DB::table('product_variants')` JOIN bảng `products`, `MIN(color_hex)`, nhóm theo màu. Trên điện thoại, cột lọc là `offcanvas-lg`, mở bằng nút "Bộ lọc".
- **Kiến thức đã học:** form lọc GET kèm `onchange="this.form.submit()"`, thêm điều kiện bằng `if` và phân trang giữ tham số như Lab 6 bài 6 (Lab dùng `appends()`, dự án dùng `withQueryString()` cùng tác dụng); `LIKE` như Lab 4 bài 7; "sản phẩm chưa bán thì tính là 0" như Lab 5 bài 12.
- **Đọc thêm:** [Luồng 2](09-doc-hieu-luong-hoat-dong.md#luong-2), [ProductController](10-doc-hieu-file-backend.md#be-client-product-controller), [trang danh sách](11-doc-hieu-file-giao-dien.md#fe-client).

### 3.5 Trang chi tiết sản phẩm

- **Mục tiêu:** xem ảnh, chọn màu và size theo tồn kho từng biến thể, đọc đánh giá, xem sản phẩm liên quan và sản phẩm đã xem gần đây.
- **File:** hàm `show()` của `ProductController`; `resources/views/client/products/show.blade.php`, `_variant-picker.blade.php`; `resources/views/partials/size-table.blade.php`.
- **Cách làm:**
  1. Route `products.show` (`GET /san-pham/{product:slug}`). `abort_unless($product->is_active, 404)` chặn sản phẩm đã ẩn; `load(['category.parent', 'images', 'variants'])` nạp sẵn các quan hệ cần dùng.
  2. Đánh giá: 6 đánh giá mới nhất qua `visibleReviews()`; số đánh giá từng mức sao bằng `DB::table('reviews')` nhóm theo `rating`; điểm trung bình bằng `avg('rating')`. Kết quả gom vào mảng `$reviewSummary` có khóa `average`, `total`, `distribution`.
  3. Liên quan: 4 sản phẩm cùng `category_id`. Đã xem gần đây: mảng id lưu trong `session('recently_viewed')`; lấy tối đa 4 id đã xem trước, rồi mới ghi sản phẩm đang xem lên đầu mảng, giữ tối đa 8 id.
  4. Khách đã đăng nhập: `$isWishlisted` hỏi bảng `wishlists` bằng `exists()`; `$canReview` gọi `ReviewPolicy::create` của TV3 qua `$user->can('create', [Review::class, $product])`.
  5. View: ảnh lớn `#mainImage`; mỗi ảnh nhỏ là nút có `onclick="document.getElementById('mainImage').src = '...'"`. Accordion Bootstrap gồm Mô tả, Chất liệu, Bảng size (`@include('partials.size-table')`), Giao hàng và đổi trả.
  6. `_variant-picker`: `<select id="variantSelect" name="product_variant_id">`, mỗi biến thể một dòng "màu · Size M". Hết hàng thì `@disabled` và ghi "Hết hàng"; còn 1 tới 4 cái thì ghi "Chỉ còn N" theo `isRunningLow()`. Ô số lượng có `min="1"`, `max` lấy từ `config('shop.max_quantity_per_item')`. Form gửi tới route `cart.store` của TV3; nút yêu thích là form riêng tới `wishlist.toggle`.
- **Kiến thức đã học:** đổi `src` của ảnh trong sự kiện như Lab 3 bài 3; route model binding như Lab 7 bài 6, dự án đổi cột tìm thành `slug`; nhóm và tính trung bình bằng `GROUP BY`, `AVG` như Lab 5; `@selected`, `@class` như Lab 6 bài 6, `@disabled`, `@checked` có trong slide chương 4.
- **Đọc thêm:** [Luồng 4](09-doc-hieu-luong-hoat-dong.md#luong-4), [ProductController](10-doc-hieu-file-backend.md#be-client-product-controller), [trang chi tiết](11-doc-hieu-file-giao-dien.md#fe-client).

### 3.6 Gợi ý tìm kiếm

- **Mục tiêu:** gõ vào ô tìm kiếm trên header là thấy tối đa 6 gợi ý có ảnh, tên, giá; bấm Enter thì sang trang danh sách.
- **File:** `resources/views/partials/header.blade.php`, `public/js/search.js`, `app/Http/Controllers/Client/SearchController.php`.
- **Cách làm:**
  1. Kính lúp trên header mở dropdown Bootstrap có `data-bs-auto-close="outside"`. Bên trong là form GET tới `/san-pham` với ô `#headerSearch` tên `q`, ô này mang thuộc tính `data-suggest-url` chứa địa chỉ API; danh sách `#searchResults`; các chip "Tìm kiếm phổ biến" lấy từ `config('home.popular_searches')`.
  2. `search.js` nạp ở cuối mọi trang khách, lắng nghe sự kiện `input`. Dưới 2 ký tự thì xóa danh sách; đủ 2 ký tự thì gọi `fetch(searchInput.getAttribute('data-suggest-url') + '?q=' + encodeURIComponent(keyword))` rồi `.then(res => res.json())`.
  3. Route `api.search.suggest` (`GET /api/tim-kiem/goi-y`) có middleware `throttle:60,1,tim-kiem`: mỗi máy gọi tối đa 60 lần mỗi phút, bộ đếm riêng tên `tim-kiem`.
  4. `SearchController::suggest` tìm bằng `where('name', 'like', '%'.$keyword.'%')`, lấy 6 sản phẩm và đếm tổng. Mỗi item chỉ có `name`, `url`, `image`, `price` đã định dạng bằng `format_vnd()`; trả `response()->json()` với 3 khóa `items`, `total`, `all_url`.
  5. JS dựng từng dòng bằng `createElement` và gán chữ bằng `textContent`, không ghép chuỗi HTML, nên tên sản phẩm không chèn được mã độc vào trang (chống XSS). Dòng cuối là link "Xem tất cả N kết quả".
- **Kiến thức đã học:** form tìm kiếm gửi từ khóa bằng `fetch`, PHP trả JSON như Lab 3 bài 7; `createElement` như Lab 3 bài 2; `LIKE '%từ khóa%'` như Lab 4 bài 7.
- **Đọc thêm:** [Luồng 3](09-doc-hieu-luong-hoat-dong.md#luong-3), [SearchController](10-doc-hieu-file-backend.md#be-search-controller), [`search.js`](11-doc-hieu-file-giao-dien.md#fe-search-js).

### 3.7 Liên hệ và trang tĩnh

- **Mục tiêu:** khách gửi lời nhắn cho cửa hàng; có trang giới thiệu và trang hướng dẫn chọn size.
- **File:** `app/Http/Controllers/Client/ContactController.php`, `app/Http/Requests/Client/ContactRequest.php`, `app/Http/Controllers/Client/PageController.php`; `resources/views/client/contact.blade.php`, `resources/views/client/pages/about.blade.php`, `resources/views/client/pages/size-guide.blade.php`.
- **Cách làm:**
  1. `contact.create` (`GET /lien-he`) hiện form. Khách đã đăng nhập được điền sẵn tên, email, số điện thoại bằng `$customer->name ?? null`, khách vãng lai thì ô để trống.
  2. `contact.store` (`POST /lien-he`) có `throttle:5,1,lien-he`: mỗi máy gửi tối đa 5 lần mỗi phút, lần thứ 6 nhận trang 429.
  3. `ContactRequest` là Form Request, tức lớp kiểm tra dữ liệu form trước khi vào controller. Hàm `rules()` yêu cầu họ tên tối đa 100 ký tự, email hợp lệ, số điện thoại không bắt buộc nhưng phải đủ 10 số bắt đầu bằng 0, nội dung từ 10 tới 2000 ký tự. Câu lỗi tiếng Việt lấy từ `lang/vi/validation.php` của TV1.
  4. `ContactController::store` gọi `Contact::create($request->validated())` rồi chuyển về trang liên hệ kèm `with('success', ...)`; partial `flash` của TV1 hiện câu "Cảm ơn bạn! Bloomie sẽ phản hồi trong vòng 24 giờ làm việc." TV4 đọc tin ở `/admin/contacts`.
  5. `PageController::about` truyền `config('shop.team')` cho phần "Nhóm thực hiện". `PageController::sizeGuide` mở trang bảng số đo dùng chung `partials/size-table`, bảng đọc `config('shop.size_chart')`, kèm 3 bước tự đo tại nhà.
- **Kiến thức đã học:** Form Request với `rules()` ở slide chương 4 mục Validation; `create()` của Eloquent; thông báo flash `with('success', ...)` và `session('success')` như Lab 7 bài 3; middleware `throttle` ở slide chương 4 mục Middleware.
- **Đọc thêm:** [Luồng 11](09-doc-hieu-luong-hoat-dong.md#luong-11), [ContactController](10-doc-hieu-file-backend.md#be-contact-controller), [PageController](10-doc-hieu-file-backend.md#be-page-controller), [Form Request](10-doc-hieu-file-backend.md#be-requests).

### 3.8 Giao diện điện thoại

- **Mục tiêu:** website dùng tốt ở khổ 375px: không tràn ngang, chữ dễ đọc, vùng bấm đủ lớn cho ngón tay.
- **File:** `public/css/app.css` mục 22 Lưới, mục 23 Chi tiết sản phẩm, mục 35 Rà soát điện thoại; `partials/mobile-menu`; `client/products/index`.
- **Cách làm:**
  1. Lưới `.product-grid` có 2 cột trên điện thoại, 3 cột từ 768px; lưới `.product-grid--4` lên 4 cột từ 992px. Ảnh luôn có `width`, `height` để trang không giật khi ảnh tải xong; ảnh ở phần dưới trang có `loading="lazy"`.
  2. Menu điện thoại và cột bộ lọc dùng offcanvas của Bootstrap, trượt ra từ bên trái.
  3. Lỗi tràn ngang tìm thấy ở GĐ6: khung `display: grid` không khai báo cột nên cột nở theo phần tử rộng nhất bên trong. Sửa bằng `grid-template-columns: minmax(0, 1fr)` cho `.product-detail__layout`, `.size-guide`.
  4. Mục 35: trong `@media (pointer: coarse)`, tức màn hình bấm bằng ngón tay, link và nút nhỏ được nới cao tối thiểu 44px. Máy dùng chuột giữ giao diện gọn như cũ.
- **Kiến thức đã học:** CSS thường và class có sẵn của Bootstrap 5 như Lab 4.
- **Đọc thêm:** [CSS](11-doc-hieu-file-giao-dien.md#fe-css), [`docs/06` mục 4](06-giai-doan-6-hoan-thien.md#4-rà-soát-giao-diện-điện-thoại-và-giảm-chuyển-động) (tài liệu lịch sử; phần sửa lưới và vùng bấm vẫn đúng với code hiện tại).

### 3.9 Test trang chủ

- **Mục tiêu:** chứng minh bằng code rằng trang chủ chạy, đúng yêu cầu số 1 trong 8 test của đề bài.
- **File:** `tests/Feature/Http/Controllers/Client/HomeControllerTest.php`.
- **Cách làm:**
  1. `RefreshDatabase` tạo CSDL SQLite trong bộ nhớ cho riêng lượt test, không đụng dữ liệu MySQL.
  2. Factory tạo một sản phẩm tên "Đầm lụa hai dây dáng suông" kèm một biến thể.
  3. `$this->get(route('home'))` mở trang chủ; `assertStatus(200)`; `assertSee` tên sản phẩm và link `route('products.show', $product)`.
- **Kiến thức đã học:** test tự động như Lab 6 bài 11.
- **Đọc thêm:** [Luồng 21](09-doc-hieu-luong-hoat-dong.md#luong-21), [tests](10-doc-hieu-file-backend.md#be-tests), [README mục Kiểm thử](../README.md#kiểm-thử).

## 4. Danh sách file phụ trách

**Route và cấu hình**

| File | Vai trò | Đọc chi tiết |
|---|---|---|
| `routes/web.php` | Dùng chung với TV1. Phần của bạn là 9 route trang khách ở mục 1 | [route](10-doc-hieu-file-backend.md#be-routes-web) |
| `config/home.php` | Nội dung trang chủ: ảnh hero, lookbook kèm danh sách slug sản phẩm, ảnh Instagram, từ khóa tìm kiếm phổ biến | [config/home](10-doc-hieu-file-backend.md#be-config-home) |
| `config/shop.php` | Dùng chung với TV1. Phần của bạn: `announcements`, `size_chart`, `team`; bạn đọc thêm `per_page`, `slogan`, `socials` | [config/shop](10-doc-hieu-file-backend.md#be-config-shop) |

**Controller và Form Request**

| File | Vai trò | Đọc chi tiết |
|---|---|---|
| `app/Http/Controllers/Client/HomeController.php` | Trang chủ: `index()`, hàm riêng `lookbook()` | [HomeController](10-doc-hieu-file-backend.md#be-home-controller) |
| `app/Http/Controllers/Client/ProductController.php` | Danh sách, danh mục, chi tiết: `index()`, `category()`, `show()`, hàm riêng `listing()`; hằng `SORTS`, `PRICE_RANGES` | [ProductController](10-doc-hieu-file-backend.md#be-client-product-controller) |
| `app/Http/Controllers/Client/SearchController.php` | API gợi ý tìm kiếm `suggest()` trả JSON | [SearchController](10-doc-hieu-file-backend.md#be-search-controller) |
| `app/Http/Controllers/Client/PageController.php` | Trang giới thiệu `about()`, hướng dẫn chọn size `sizeGuide()` | [PageController](10-doc-hieu-file-backend.md#be-page-controller) |
| `app/Http/Controllers/Client/ContactController.php` | Form liên hệ `create()`, lưu tin nhắn `store()` | [ContactController](10-doc-hieu-file-backend.md#be-contact-controller) |
| `app/Http/Requests/Client/ContactRequest.php` | Kiểm tra dữ liệu form liên hệ | [Form Request](10-doc-hieu-file-backend.md#be-requests) |

Model là file của TV1. Các hàm trong model bạn dùng: `Product::findInOrder()`, `Product::isInStock()`, `Product::isOnSale()`, `Product::finalPrice()`, `Product::discountPercent()`, `Product::isNew()`, `Product::thumbnailUrl()`, `Product::visibleReviews()`, `Category::menu()`, `Category::selfAndChildrenIds()`, `Category::imageUrl()`, `ProductVariant::isOutOfStock()`, `ProductVariant::isRunningLow()`, hằng `ProductVariant::SIZES`, `ProductImage::url()` ([model](10-doc-hieu-file-backend.md#be-models)). Hàm dùng chung của TV1 bạn gọi trong view: `format_vnd()`, `discount_percent()`, `brand_image()`, `versioned_asset()`, `active_class()` ([helpers](10-doc-hieu-file-backend.md#be-helpers)).

**View**

| File | Vai trò | Đọc chi tiết |
|---|---|---|
| `resources/views/layouts/app.blade.php` | Dùng chung với TV1: TV1 dựng khung và khối `@php`, bạn lo phần giao diện | [layout](11-doc-hieu-file-giao-dien.md#fe-layouts) |
| `resources/views/client/home.blade.php` | Trang chủ 7 khối, script đồng hồ flash sale | [trang chủ](11-doc-hieu-file-giao-dien.md#fe-client) |
| `resources/views/client/products/index.blade.php` | Trang danh sách dùng chung cho `/san-pham` và `/danh-muc/{slug}` | [sản phẩm](11-doc-hieu-file-giao-dien.md#fe-client) |
| `resources/views/client/products/_filters.blade.php` | Form lọc `#filterForm` gửi bằng GET | [sản phẩm](11-doc-hieu-file-giao-dien.md#fe-client) |
| `resources/views/client/products/show.blade.php` | Trang chi tiết sản phẩm | [sản phẩm](11-doc-hieu-file-giao-dien.md#fe-client) |
| `resources/views/client/products/_variant-picker.blade.php` | Chọn biến thể, số lượng, form thêm vào giỏ, nút yêu thích | [sản phẩm](11-doc-hieu-file-giao-dien.md#fe-client) |
| `resources/views/client/pages/about.blade.php` | Trang giới thiệu | [trang tĩnh](11-doc-hieu-file-giao-dien.md#fe-client) |
| `resources/views/client/pages/size-guide.blade.php` | Trang hướng dẫn chọn size | [trang tĩnh](11-doc-hieu-file-giao-dien.md#fe-client) |
| `resources/views/client/contact.blade.php` | Trang liên hệ | [trang tĩnh](11-doc-hieu-file-giao-dien.md#fe-client) |
| `resources/views/partials/header.blade.php` | Header, menu danh mục, ô tìm kiếm, tài khoản, biểu tượng giỏ | [partial](11-doc-hieu-file-giao-dien.md#fe-partials) |
| `resources/views/partials/footer.blade.php` | Footer | [partial](11-doc-hieu-file-giao-dien.md#fe-partials) |
| `resources/views/partials/mobile-menu.blade.php` | Menu điện thoại `#mobileMenu` | [partial](11-doc-hieu-file-giao-dien.md#fe-partials) |
| `resources/views/partials/announcement-bar.blade.php` | Thanh ưu đãi trên cùng | [partial](11-doc-hieu-file-giao-dien.md#fe-partials) |
| `resources/views/partials/size-table.blade.php` | Bảng số đo S tới XL | [partial](11-doc-hieu-file-giao-dien.md#fe-partials) |
| `resources/views/components/product-card.blade.php` | Thẻ sản phẩm | [thẻ sản phẩm](11-doc-hieu-file-giao-dien.md#fe-product-card) |
| `resources/views/components/price.blade.php` | Hiển thị giá | [component](11-doc-hieu-file-giao-dien.md#fe-components) |
| `resources/views/components/rating-stars.blade.php` | Sao đánh giá | [component](11-doc-hieu-file-giao-dien.md#fe-components) |
| `resources/views/components/breadcrumb.blade.php` | Đường dẫn "Trang chủ / ..." | [component](11-doc-hieu-file-giao-dien.md#fe-components) |
| `resources/views/components/empty-state.blade.php` | Khối "chưa có gì" | [component](11-doc-hieu-file-giao-dien.md#fe-components) |

**CSS, JavaScript và file khác**

| File | Vai trò | Đọc chi tiết |
|---|---|---|
| `public/css/app.css` | Dùng chung với TV3. Phần của bạn: mục 01 tới 10, 12 tới 16, 20 tới 23, 25 tới 27 và 35; TV3 viết mục 29 tới 33 | [CSS](11-doc-hieu-file-giao-dien.md#fe-css) |
| `public/js/search.js` | Gợi ý tìm kiếm bằng `fetch` | [`search.js`](11-doc-hieu-file-giao-dien.md#fe-search-js) |
| `public/favicon.svg` | Biểu tượng tab: chữ B nghiêng trên nền hồng | [public](11-doc-hieu-file-giao-dien.md#fe-public) |
| `tests/Feature/Http/Controllers/Client/HomeControllerTest.php` | Test số 1 của đề bài | [tests](10-doc-hieu-file-backend.md#be-tests) |

**Tài liệu:** [`docs/03`](03-giai-doan-3-trang-khach.md) là tài liệu lịch sử của giai đoạn trang khách; phần trang khách, CSS, `search.js` của [`docs/11`](11-doc-hieu-file-giao-dien.md); và file này.

## 5. Phối hợp với thành viên khác

| Phần của bạn | Thành viên liên quan | Điều cần giữ nguyên |
|---|---|---|
| `_variant-picker`: form `#addToCartForm` gửi tới route `cart.store`, ô `product_variant_id`, `quantity`, đoạn `#addToCartMessage` | TV3: `cart.js`, `CartController::store`, `AddToCartRequest` | Giữ id form, tên ô, id đoạn thông báo; lỗi trả về dưới khóa `product_variant_id`, `quantity` nên giữ 2 khối `@error` |
| Nút yêu thích trong `_variant-picker`, biến `$isWishlisted` | TV3: `WishlistController::toggle` | Form POST tới `route('wishlist.toggle', $product)` có `@csrf` |
| `show.blade.php` gọi `@include('client.products._review-form')`; `ProductController::show` gửi `$userReview`, `$canReview` | TV3: khung đánh giá, `ReviewPolicy::create` | Giữ tên 2 biến và chỗ `@include` trong khối `#reviews` |
| Header: số trên biểu tượng giỏ `.cart-count` có thuộc tính `data-cart-count` | TV3: `cart.js` cập nhật số này; TV1: `layouts/app` tính `$cartCount` từ `session('cart')` | Giữ class `.cart-count` và thuộc tính `data-cart-count` |
| Header, footer, menu điện thoại dùng `$menuCategories` | TV1: khối `@php` trong `layouts/app` gọi `Category::menu()` | Không tự truy vấn danh mục trong partial, dùng biến có sẵn |
| `<x-product-card>`, `<x-price>`, `<x-empty-state>`, `<x-breadcrumb>`, `<x-rating-stars>` | TV3 dùng ở giỏ hàng, đơn của tôi, yêu thích; TV4 dùng `<x-price>` ở danh sách sản phẩm và `<x-rating-stars>` ở trang đánh giá quản trị | Giữ tên tham số `product`, `eager`, `price`, `sale-price`, `show-percent`, `value`, `size`, `items`, `icon`, `title`, `action-url`, `action-label`; `<x-product-card>` cần controller nạp sẵn `with('variants')` |
| `app.css` mục 01 Tokens, mục 05 Nút, mục 06 Form, mục 07 Nhãn và trạng thái | TV3 viết mục 29 tới 33 dựa trên token; TV4: `admin.css` nạp sau `app.css` | Đổi tên biến màu hay class `.btn-bloom`, `.field` là vỡ giao diện giỏ hàng và trang quản trị |
| Bảng `contacts` nhận tin từ form liên hệ | TV4: `/admin/contacts`, `Contact::unreadCount()` | Giữ các ô `name`, `email`, `phone`, `message` đúng tên cột |
| Route `api.search.suggest`, `contact.store` có `throttle` với tên bộ đếm riêng | TV1: `routes/web.php` | Giữ tham số thứ ba `tim-kiem`, `lien-he`; thiếu tên riêng thì các route dùng chung một bộ đếm và khóa nhầm form đăng nhập |
| Tên route `products.show`, `categories.show`, `products.index` | Cả nhóm: giỏ hàng, đơn hàng, trang quản trị đều link sang trang sản phẩm | Không đổi tên route, URL có thể đổi vì code luôn gọi `route()` |

## 6. Tự kiểm tra trên máy

Trước khi thử, bật Laragon và mở **http://websitethoitrang.test:8080**. Tài khoản: `admin@bloomie.test` / `12345678`, `khach@bloomie.test` / `12345678`.
Thao tác có ghi dữ liệu, như gửi form liên hệ, thì nên tạo bản sao lưu trước ở `/admin/sao-luu`, hoặc Import lại `database/bloomie.sql` sau khi thử ([README mục Sao lưu và phục hồi](../README.md#sao-lưu-và-phục-hồi)).

| Mở hoặc chạy | Thao tác | Kết quả mong đợi |
|---|---|---|
| Terminal tại thư mục dự án | `php artisan test --filter=HomeControllerTest` | `1 passed` |
| Terminal | `php artisan test` | `Tests: 8 passed` |
| `/` | Chờ 5 giây, cuộn hết trang | Hero tự chuyển ảnh; 5 danh mục nổi bật có số sản phẩm; đồng hồ flash sale giảm từng giây; khối "Bán chạy nhất" có sản phẩm |
| `/san-pham` | Tick size M, chọn "300.000₫ đến 500.000₫", rồi bấm F5 | URL có `sizes[]=M` và `price=300-500`; sau F5 bộ lọc vẫn được chọn sẵn |
| `/san-pham` đang lọc | Bấm sang trang 2 | Link trang 2 vẫn giữ các tham số lọc |
| `/san-pham?price=abc&sort=xyz` | Mở thẳng địa chỉ này | Trang mở bình thường, sắp theo "Mới nhất", không báo lỗi |
| `/san-pham?category=ao` | Mở thẳng địa chỉ này | Chuyển sang `/danh-muc/ao`, hiện cả sản phẩm của danh mục con |
| Kính lúp trên header | Gõ "đầm", rồi xóa còn 1 ký tự | Tối đa 6 gợi ý có ảnh và giá dạng `350.000₫`, dòng "Xem tất cả N kết quả"; còn 1 ký tự thì danh sách trống |
| Một trang chi tiết sản phẩm | Bấm ảnh nhỏ, mở ô "Màu sắc và size" | Ảnh lớn đổi theo; biến thể hết hàng có chữ "Hết hàng" và không chọn được |
| Hai trang chi tiết khác nhau | Xem sản phẩm A, sang sản phẩm B | Trang B có khối "Bạn đã xem gần đây" chứa A |
| `/lien-he` | Gửi form trống, rồi gửi đúng | Lỗi tiếng Việt dưới từng ô; gửi đúng thì hiện "Cảm ơn bạn! Bloomie sẽ phản hồi trong vòng 24 giờ làm việc." |
| Chrome DevTools, chọn khổ iPhone hoặc 375px | Mở trang chủ, `/san-pham`, một trang chi tiết | Không có thanh cuộn ngang; nút "Bộ lọc" mở bảng trượt; biểu tượng 3 gạch mở menu điện thoại |

| Lỗi hay gặp | Cách sửa |
|---|---|
| Sửa `app.css` mà trình duyệt không đổi | `versioned_asset()` đã thêm `?v=` theo giờ sửa file; nếu vẫn thấy bản cũ thì bấm Ctrl+F5 |
| Không thấy ảnh, dropdown hay carousel không chạy | Máy không có mạng nên không tải được Bootstrap qua CDN và ảnh picsum |
| Gõ "dam" không ra "Đầm" | Đúng thiết kế: `LIKE` bỏ qua dấu thanh nhưng coi "d" và "đ" là 2 chữ khác nhau; gõ "đam" hoặc "đầm" |
| Gợi ý tìm kiếm không hiện | Mở Console xem lỗi; gõ quá 60 lần trong 1 phút thì bị chặn 429, chờ 1 phút rồi thử lại |
| Gửi liên hệ báo lỗi 429 | Đúng thiết kế: quá 5 lần trong 1 phút, chờ 1 phút |
| Trang chi tiết bị tràn ngang trên điện thoại | Khung grid mới thêm thiếu `minmax(0, 1fr)`, xem mục 3.8 |

## 7. Chuẩn bị vấn đáp

**[Câu 6. Bộ lọc sản phẩm hoạt động thế nào? Vì sao F5 vẫn giữ bộ lọc?](07-cau-hoi-van-dap.md#câu-6-bộ-lọc-sản-phẩm-hoạt-động-thế-nào-vì-sao-f5-vẫn-giữ-bộ-lọc)**

- Bộ lọc là form gửi bằng GET như bài lọc của Lab 6; `onchange="this.submit()"` gửi form ngay khi đổi ô, tham số nằm trên URL nên F5 hay gửi link đều giữ nguyên.
- `listing()` đọc tham số bằng `$request->query()`, bỏ qua giá trị lạ, thêm điều kiện bằng `if`: `whereBetween` cho giá, `whereIn` cho danh mục và cho size, màu.
- `withQueryString()` giữ bộ lọc ở link phân trang. Hỏi thêm về "Bán chạy": câu `SELECT` con cộng số lượng đã bán, `COALESCE` đổi thành 0 cho sản phẩm chưa bán.

**[Câu 7. Gợi ý khi gõ ô tìm kiếm chạy thế nào?](07-cau-hoi-van-dap.md#câu-7-gợi-ý-khi-gõ-ô-tìm-kiếm-chạy-thế-nào)**

- `search.js` nghe sự kiện `input`, từ 2 ký tự thì `fetch` tới `/api/tim-kiem/goi-y?q=...` như bài tìm kiếm AJAX của Lab 3.
- `SearchController::suggest()` tìm bằng `LIKE`, lấy 6 sản phẩm và tổng số, trả JSON `{items, total, all_url}`, chỉ gồm các trường JS cần.
- JS dựng danh sách bằng `createElement`, `textContent` để chống XSS; route giới hạn 60 lần mỗi phút. Gõ "dam" không ra "Đầm" vì "d" khác "đ".

**[Câu 8. Trang chủ có những khối nào, lấy dữ liệu ra sao?](07-cau-hoi-van-dap.md#câu-8-trang-chủ-có-những-khối-nào-lấy-dữ-liệu-ra-sao)**

- Hero là carousel Bootstrap tự chuyển nhờ `data-bs-ride="carousel"`, không viết JS.
- Danh mục nổi bật đếm bằng `GROUP BY category_id` rồi cộng số danh mục con; bán chạy dùng JOIN 4 bảng, `GROUP BY`, `ORDER BY SUM(quantity) DESC LIMIT 8`.
- Đồng hồ flash sale: server in sẵn số giây còn lại, `setInterval` mỗi giây trừ 1. `Product::findInOrder()` xếp sản phẩm đúng thứ tự mảng id vì `whereIn` trả theo thứ tự trong bảng.

**[Câu 9. Trang chi tiết sản phẩm: chọn biến thể, đổi ảnh, đã xem gần đây làm thế nào?](07-cau-hoi-van-dap.md#câu-9-trang-chi-tiết-sản-phẩm-chọn-biến-thể-đổi-ảnh-đã-xem-gần-đây-làm-thế-nào)**

- Màu và size chọn trong một `<select>`; biến thể hết hàng có `disabled`.
- Ảnh nhỏ có `onclick` gán `src` cho ảnh lớn `#mainImage`, giống bài đổi ảnh của Lab 3.
- Điểm đánh giá: `GROUP BY rating` và `AVG(rating)`. "Đã xem gần đây" là mảng id trong session, tối đa 8 id. Biến thể ra S, M, L, XL vì cột `size` kiểu ENUM được MySQL sắp theo thứ tự khai báo.

**[Câu 10. Giao diện responsive và thân thiện điện thoại được bảo đảm thế nào?](07-cau-hoi-van-dap.md#câu-10-giao-diện-responsive-và-thân-thiện-điện-thoại-được-bảo-đảm-thế-nào)**

- CSS mobile-first, lưới 2, 3, 4 cột theo màn hình; ảnh có `width`, `height`, `loading="lazy"`; menu và bộ lọc dùng offcanvas.
- Lỗi tràn ngang 375px do lưới không khai báo cột; sửa bằng `minmax(0, 1fr)` vì `1fr` có bề rộng tối thiểu bằng nội dung rộng nhất.
- Vùng bấm 44px đặt trong `@media (pointer: coarse)`, chỉ áp dụng cho màn hình bấm bằng ngón tay.

**Câu hỏi thêm nên chuẩn bị,** lấy từ mục [Ngoài 21 câu](07-cau-hoi-van-dap.md#ngoài-21-câu-ai-trong-nhóm-cũng-nên-trả-lời-được):

- *Phần bạn làm khó nhất là gì?* Kể lỗi trang chi tiết và trang hướng dẫn chọn size bị tràn ngang ở khổ 375px: tìm ra bằng cách so bề rộng trang với bề rộng màn hình, nguyên nhân là lưới CSS không khai báo cột, sửa bằng `minmax(0, 1fr)`.
- *Một request đi qua những bước nào?* Lấy ví dụ `/san-pham?sizes[]=M`: route `products.index`, `ProductController::index`, `listing()` truy vấn qua model, view `client.products.index` trả HTML. Đọc [Luồng 0](08-doc-hieu-tong-quan.md#3-luồng-0-một-yêu-cầu-đi-từ-trình-duyệt-tới-csdl-rồi-quay-về).
- *Vì sao đồ án được đơn giản hóa ở Giai đoạn 8?* Phần của bạn bỏ nhiều nhất: thư viện chuyển động, slider, lọc AJAX. Đọc [`docs/12` mục 6](12-giai-doan-8-don-gian-hoa.md#6-chức-năng-điều-chỉnh-so-với-đề-bài-nhóm).

## 8. Việc còn lại khi bàn giao

Ảnh trong `docs/screenshots` chụp trước Giai đoạn 8 nên phần giao diện của bạn cần chụp lại trước khi đưa vào báo cáo, slide.

| Việc | Nằm ở đâu | Ghi chú |
|---|---|---|
| Chụp lại ảnh 01 tới 07, ảnh 09, ảnh 23 | [`07-giai-doan-7-ban-giao.md` mục 1](07-giai-doan-7-ban-giao.md#1-danh-sách-file-theo-thành-viên) | Trang chủ, danh mục nổi bật, hàng mới về, Shop the look, flash sale, gợi ý tìm kiếm, danh sách đang lọc, chi tiết sản phẩm; ảnh 23 ghép 3 màn hình điện thoại, làm cùng TV3 vì có trang giỏ. Chụp trên dữ liệu `database/bloomie.sql`, khổ 1440px |
| Báo cáo chương 2: mục 2.5 Blade; mục 2.8 Giao diện, JavaScript cùng TV3 | [Dàn ý chương 2](07-giai-doan-7-ban-giao.md#chương-2-cơ-sở-lý-thuyết--10-đến-12-trang--mỗi-người-viết-phần-gắn-với-mảng-mình) | Ví dụ lấy từ `<x-product-card>`, `@push('scripts')`, carousel, offcanvas, `fetch`, `setInterval` |
| Báo cáo chương 3: đặc tả 2 use case lọc sản phẩm, tìm kiếm; mục 3.8 Thiết kế giao diện | [Dàn ý chương 3](07-giai-doan-7-ban-giao.md#chương-3-phân-tích-và-thiết-kế--12-đến-15-trang) | Mục 3.8 lấy biến màu, phông chữ ở `app.css` mục 01 tới 03 và ảnh 01 tới 06 |
| Báo cáo chương 4: 2 đoạn code tiêu biểu; mục 4.6 Giao diện điện thoại | [Dàn ý chương 4](07-giai-doan-7-ban-giao.md#chương-4-cài-đặt-và-kết-quả--12-đến-15-trang) | Đoạn 1: hàm `listing()`. Đoạn 2: `search.js` cùng `SearchController`. Mục 4.6 lấy `app.css` mục 35 |
| Slide 6 "Thiết kế Soft Editorial", slide 7 "Trải nghiệm mua sắm" | [Dàn ý slide](07-giai-doan-7-ban-giao.md#4-dàn-ý-slide) | Mỗi slide khoảng 1 phút, dùng ảnh 01, 02, 04 và 06, 07, 09 |
| Thuyết minh 3 cảnh video: trang chủ, danh sách và tìm kiếm, giao diện điện thoại | [Kịch bản video](07-giai-doan-7-ban-giao.md#5-kịch-bản-video-demo) | Mốc 0:20 tới 1:20 và 4:05 tới 4:20 |
| 5 câu vấn đáp 6 tới 10 | [`07-cau-hoi-van-dap.md`](07-cau-hoi-van-dap.md) | Tập nói to, chỉ được vào đúng file và hàm |
| Dòng TV2 trong bảng tự đánh giá đóng góp | `07-giai-doan-7-ban-giao.md` mục 6 | Số commit lấy bằng `git shortlog -sn --all` |

## 9. Lộ trình đọc hiểu

1. Đọc [`docs/08` mục 3 Luồng 0](08-doc-hieu-tong-quan.md#3-luồng-0-một-yêu-cầu-đi-từ-trình-duyệt-tới-csdl-rồi-quay-về) và [mục 7](08-doc-hieu-tong-quan.md#7-chỉ-mục-theo-thành-viên): hiểu một request đi qua route, controller, model, view ra sao.
2. Mở `routes/web.php`, tìm 9 route của bạn; đối chiếu bảng route ở [`docs/00`](00-giai-doan-0-khoi-dong.md) mục 7.1: biết URL nào gọi hàm nào.
3. Đọc `layouts/app` rồi 4 partial `announcement-bar`, `header`, `mobile-menu`, `footer`: hiểu khung trang và 2 biến `$menuCategories`, `$cartCount` từ đâu ra.
4. Đọc `app.css` phần mục lục ở đầu file, mục 01 Tokens, 05 Nút, 21 Thẻ sản phẩm, 22 Lưới: hiểu cách đặt tên class và biến màu.
5. Đọc 5 component, bắt đầu từ `product-card`: hiểu `@props`, `$slot` và vì sao phải `with('variants')`.
6. Đọc `HomeController::index`, `client/home` và [Luồng 1](09-doc-hieu-luong-hoat-dong.md#luong-1): tự viết lại câu SQL bán chạy ra giấy.
7. Đọc `ProductController::index`, `category()`, `listing()`, `_filters`, `products/index` và [Luồng 2](09-doc-hieu-luong-hoat-dong.md#luong-2): thử sửa tay URL để thấy giá trị lạ bị bỏ qua.
8. Đọc `ProductController::show`, `products/show`, `_variant-picker` và [Luồng 4](09-doc-hieu-luong-hoat-dong.md#luong-4): giải thích được session `recently_viewed`.
9. Đọc dropdown tìm kiếm trong `header`, `search.js`, `SearchController` và [Luồng 3](09-doc-hieu-luong-hoat-dong.md#luong-3): mở DevTools thẻ Network xem JSON trả về.
10. Đọc `ContactController`, `ContactRequest`, `PageController`, 3 trang tĩnh và [Luồng 11](09-doc-hieu-luong-hoat-dong.md#luong-11).
11. Đọc `app.css` mục 35 và mục 3.8 ở trên: giải thích được `minmax(0, 1fr)` và `@media (pointer: coarse)`.
12. Chạy `php artisan test`, làm hết bảng tự kiểm tra ở mục 6, rồi tập trả lời to câu 6 tới 10 trong [`07-cau-hoi-van-dap.md`](07-cau-hoi-van-dap.md).
