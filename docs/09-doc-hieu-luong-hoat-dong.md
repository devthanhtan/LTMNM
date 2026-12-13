# Đọc hiểu mã nguồn Bloomie · Phần 2: Luồng hoạt động

> Phần này đi theo **từng chức năng**: khách hoặc quản trị bấm gì, yêu cầu chạy qua những file, hàm nào, theo thứ tự nào.
> Đọc [phần 1](08-doc-hieu-tong-quan.md) trước để nắm Luồng 0 (vòng đời chung của một yêu cầu). Muốn biết chi tiết một file
> được nhắc tới, tra ở [phần 3](10-doc-hieu-file-backend.md) (server) hoặc [phần 4](11-doc-hieu-file-giao-dien.md) (giao diện).
>
> Mỗi luồng gồm: mục tiêu, bảng các bước (File · hàm, Làm gì, TV), test chứng minh, câu vấn đáp liên quan trong
> [`07-cau-hoi-van-dap.md`](07-cau-hoi-van-dap.md). Luồng có dấu ★ kèm sơ đồ.
>
> Nội dung viết theo code sau Giai đoạn 8 ([`12-giai-doan-8-don-gian-hoa.md`](12-giai-doan-8-don-gian-hoa.md)): mỗi thao tác
> là một form gửi lên server rồi chuyển trang kèm thông báo; chỉ 2 chỗ gọi `fetch` là gợi ý tìm kiếm (`search.js`) và nút
> "Thêm vào giỏ" (`cart.js`). Bảng ghi tên file, tên hàm, không ghi số dòng: trong VS Code bấm `Ctrl+P` mở file,
> `Ctrl+Shift+O` nhảy tới hàm. Dự án chỉ giữ 8 test của đề bài; luồng chưa có test tự động thì ghi cách kiểm tra tay.

| Nhóm | Luồng |
|---|---|
| Khách hàng | [1. Trang chủ](#luong-1) · [2. Danh sách, danh mục, lọc bằng form GET ★](#luong-2) · [3. Gợi ý tìm kiếm](#luong-3) · [4. Chi tiết sản phẩm, chọn biến thể, đổi ảnh](#luong-4) · [5. Thêm vào giỏ ★](#luong-5) · [6. Sửa giỏ, mã giảm giá](#luong-6) · [7. Thanh toán, đặt hàng, VietQR ★](#luong-7) · [8. Đơn của tôi, hủy đơn](#luong-8) · [9. Yêu thích](#luong-9) · [10. Đánh giá](#luong-10) · [11. Liên hệ, trang tĩnh](#luong-11) |
| Tài khoản | [12. Đăng ký, đăng nhập, đăng xuất ★](#luong-12) · [13. Hồ sơ, đổi mật khẩu](#luong-13) |
| Quản trị | [14. Vào trang quản trị, Tổng quan](#luong-14) · [15. Sản phẩm, ảnh, biến thể ★](#luong-15) · [16. Mẫu CRUD chung](#luong-16) · [17. Đơn hàng: đổi trạng thái, thanh toán, in ★](#luong-17) · [18. Khóa tài khoản ★](#luong-18) |
| Xuyên suốt | [19. Xử lý lỗi và thông báo](#luong-19) · [20. Dữ liệu mẫu, sao lưu, phục hồi ★](#luong-20) · [21. Kiểm thử](#luong-21) |

---

<a id="luong-1"></a>
## Luồng 1. Trang chủ

**Mục tiêu:** hiện trang chủ 10 khối: thanh thông báo, header, hero, danh mục nổi bật, hàng mới về, Shop the look, flash sale, bán chạy, #BloomieGirls, footer. Mọi dữ liệu lấy trong một hàm controller; JavaScript tự viết duy nhất là đồng hồ đếm ngược.

| Bước | File · hàm | Làm gì | TV |
|---|---|---|---|
| 1 | `routes/web.php` · route `home` | `GET /` gọi `Client\HomeController::index` | TV2 |
| 2 | `HomeController::index` · danh mục nổi bật | `Category::menu()->take(5)`: danh mục gốc kèm danh mục con. Số sản phẩm đang bán của từng danh mục đếm bằng **một** câu `DB::table('products')` + `GROUP BY category_id`, rồi vòng lặp PHP cộng số của danh mục con vào danh mục gốc | TV2 |
| 3 | `HomeController::index` · hàng mới về, flash sale | Hàng mới về: `Product::where('is_active', true)->with('variants')->latest()->take(8)`. Flash sale: có `sale_price` và `whereColumn('sale_price', '<', 'price')`, sắp theo phần trăm giảm bằng `orderByRaw`, lấy 4 | TV2 |
| 4 | `HomeController::index` · bán chạy | `DB::table('order_items')` JOIN `orders`, `product_variants`, `products`; chỉ đơn **hoàn thành** và sản phẩm đang bán; `SUM(quantity) AS sold`, `GROUP BY product_id`, sắp giảm dần, `limit(8)`, `pluck()` ra mảng id. `Product::findInOrder($ids)` lấy sản phẩm rồi xếp lại đúng thứ tự bán chạy | TV2 |
| 5 | `HomeController` hàm riêng `lookbook()` | Đổi các slug trong `config('home.lookbook')` thành model bằng **một** câu `whereIn('slug', ...)`, `keyBy('slug')` để tra nhanh; sản phẩm đã ẩn hoặc đã xóa bị bỏ qua | TV2 |
| 6 | `HomeController::index` · nội dung tĩnh | Ảnh hero `config('home.hero_slides')`, ảnh Instagram `config('home.instagram')`; số giây từ bây giờ tới 23:59:59 hôm nay cho đồng hồ flash sale | TV2 |
| 7 | `layouts/app.blade.php` | Khối `@php` đầu file tính `$menuCategories = Category::menu()` và `$cartCount = array_sum(session('cart', []))` cho `partials/header`, `mobile-menu`, `footer` (file được `@include` tự nhận biến); `partials/announcement-bar` đọc `config('shop.announcements')`; `partials/flash` hiện thông báo; cuối `<body>` nạp Bootstrap, `search.js` rồi `@stack('scripts')` | TV1, TV2 |
| 8 | `resources/views/client/home.blade.php` | Hero là `carousel slide carousel-fade` của Bootstrap, tự chuyển sau 5 giây nhờ `data-bs-ride="carousel"`, không viết JS. Sản phẩm vẽ bằng `<x-product-card>`; Shop the look là lưới ảnh kèm link tên sản phẩm và `<x-price>`; nút "Xem tất cả" của khối bán chạy dẫn tới `/san-pham?sort=best_selling` ([Luồng 2](#luong-2)) | TV2 |
| 9 | `client/home.blade.php` · script trong `@push('scripts')` của khối flash sale | Đọc `data-seconds` của `#flashCountdown`; `setInterval(updateCountdown, 1000)` mỗi giây trừ 1 rồi in lại giờ, phút, giây; hết giờ thì `clearInterval` và hiện câu đã kết thúc | TV2 |

**Test:** `Client/HomeControllerTest::test_home_page_returns_200_and_lists_new_arrivals` (tạo một sản phẩm có biến thể, mở trang chủ: mã 200, có tên và link sản phẩm).
**Vấn đáp:** [câu 8](07-cau-hoi-van-dap.md).
**Dễ nhầm:** số trên icon giỏ là tổng **số lượng** (2 chiếc cùng loại tính 2) và chỉ đọc session, nên món vừa ngừng bán vẫn được đếm cho tới khi khách mở trang giỏ, lúc đó `CartService::summary()` dọn giỏ ([Luồng 6](#luong-6)).

---

<a id="luong-2"></a>
## Luồng 2. Danh sách, danh mục, lọc bằng form GET ★

**Mục tiêu:** lọc, sắp xếp, phân trang bằng một form gửi bằng GET như bài lọc của Lab 6. Bộ lọc nằm hết trên URL nên F5, gửi link cho bạn, nút Back đều giữ đúng kết quả.

```mermaid
sequenceDiagram
    actor K as Khách
    participant F as Form filterForm
    participant C as ProductController
    participant DB as MySQL
    K->>F: Tick size M
    F->>F: onchange gọi this.submit(), gửi form ngay
    F->>C: GET /san-pham?price=300-500&sizes[]=M&sort=newest
    opt Có tham số category
        C-->>K: index() chuyển tới /danh-muc/slug, giữ các tham số khác
    end
    C->>C: listing(): đọc từng tham số, giá trị lạ bị bỏ qua
    C->>DB: Lấy product_id của các biến thể còn hàng có size M
    C->>DB: SELECT sản phẩm đang bán, giá trong khoảng, id IN (...) LIMIT 12
    DB-->>C: 12 sản phẩm và tổng số
    C-->>K: Trang client/products/index, ô lọc chọn sẵn, link phân trang giữ bộ lọc
```

| Bước | File · hàm | Làm gì | TV |
|---|---|---|---|
| 1 | `routes/web.php` · `products.index`, `categories.show` | `GET /san-pham` gọi `ProductController::index`; `GET /danh-muc/{category:slug}` gọi `category()`: route model binding tìm danh mục theo slug, không có thì 404 | TV2 |
| 2 | `client/products/_filters.blade.php` | Form `#filterForm` gửi bằng GET tới `/san-pham`, có `onchange="this.submit()"`: sự kiện `change` của mọi ô bên trong nổi lên tới thẻ form nên đổi ô nào là gửi ngay. Các ô: danh mục (radio gửi slug), khoảng giá (radio), `sizes[]`, `colors[]` (checkbox), "Đang giảm giá" `sale=1`, ô ẩn giữ `q` khi đang tìm kiếm | TV2 |
| 3 | `client/products/index.blade.php` | Ô sắp xếp `<select name="sort" form="filterForm" onchange="this.form.submit()">` nằm ngoài thẻ form nhưng vẫn thuộc form nhờ thuộc tính `form`. Cột lọc dùng `offcanvas-lg` của Bootstrap (điện thoại thành bảng trượt, mở bằng nút "Bộ lọc"); chip danh mục con; `$products->onEachSide(1)->links()` in phân trang Bootstrap 5 | TV2 |
| 4 | `ProductController::index` | Có `?category=slug` thì tìm danh mục rồi chuyển sang `/danh-muc/{slug}`, mang theo các tham số còn lại (bỏ `page`), để mỗi danh mục có một địa chỉ riêng; không có thì gọi `listing(null)`. `category()` gọi `listing($category)` | TV2 |
| 5 | `ProductController` hàm riêng `listing()` · đọc tham số | Đọc từng tham số bằng `$request->query()` và kiểm tra bằng `if`: `price` phải là khóa của hằng `PRICE_RANGES`, `sort` thuộc `SORTS` (mặc định `newest`), size phải thuộc `ProductVariant::SIZES`, `sale` phải là `'1'`. Giá trị lạ do sửa tay URL bị bỏ qua chứ không báo lỗi | TV2 |
| 6 | `listing()` · dựng truy vấn | `Product::where('is_active', true)->with('variants')`; danh mục: `whereIn('category_id', $category->selfAndChildrenIds())` nên gồm cả danh mục con; từ khóa `where('name', 'like', ...)`; giảm giá `whereColumn('sale_price', '<', 'price')`; khoảng giá `whereBetween('price', ...)`; size, màu: lấy `product_id` của các biến thể còn hàng (`stock > 0`) đúng size, màu đã chọn rồi `whereIn('id', ...)` | TV2 |
| 7 | `listing()` · sắp xếp, phân trang | Giá tăng, giá giảm theo cột `price`; bán chạy: `orderByRaw` với một câu `SELECT` con cộng số lượng đã bán trong các đơn hoàn thành (`COALESCE` thành 0 nếu chưa bán); mới nhất theo `created_at`; thêm `orderByDesc('id')` cho thứ tự ổn định. `paginate(config('shop.per_page'))` 12 sản phẩm mỗi trang, `withQueryString()` giữ bộ lọc ở link trang 2, 3 | TV2 |
| 8 | `listing()` · dữ liệu cho cột lọc | Danh mục `Category::menu()`; danh sách màu bằng `DB::table('product_variants')` JOIN `products`, `MIN(color_hex)`, `GROUP BY color`; trả view `client.products.index` kèm mảng `$filters` để form chọn sẵn đúng các ô đang lọc | TV2 |

**Test:** không có test tự động (dự án chỉ giữ 8 test của đề bài). Kiểm tra tay: tick size M rồi F5 vẫn giữ bộ lọc; sang trang 2 vẫn giữ; sửa tay `?price=abc` trang vẫn mở bình thường.
**Vấn đáp:** [câu 6](07-cau-hoi-van-dap.md).
**Dễ nhầm:** khoảng giá lọc theo cột `price` (giá gốc), không theo giá sau giảm: sản phẩm giá gốc 550.000₫ đang sale 450.000₫ nằm trong khoảng 500.000₫ đến 800.000₫. Size và màu phải thuộc **cùng một** biến thể còn hàng, vì cả hai điều kiện đặt trên cùng một câu truy vấn biến thể.

---

<a id="luong-3"></a>
## Luồng 3. Gợi ý tìm kiếm

**Mục tiêu:** gõ vào ô tìm kiếm trên header là thấy tối đa 6 gợi ý có ảnh, tên, giá; bấm Enter thì sang trang danh sách với `?q=`.

| Bước | File · hàm | Làm gì | TV |
|---|---|---|---|
| 1 | `partials/header.blade.php` | Nút kính lúp mở dropdown của Bootstrap (`data-bs-toggle="dropdown"`, `data-bs-auto-close="outside"` để bấm vào ô nhập không làm dropdown đóng). Bên trong: form GET tới `/san-pham` với ô `#headerSearch name="q"` mang `data-suggest-url="{{ route('api.search.suggest') }}"`, danh sách `#searchResults`, chip "Tìm kiếm phổ biến" từ `config('home.popular_searches')` | TV2 |
| 2 | `public/js/search.js` | Nạp ở mọi trang khách (cuối `layouts/app`). Lắng nghe sự kiện `input`: từ khóa sau `trim()` dưới 2 ký tự thì xóa danh sách; đủ thì `fetch(data-suggest-url + '?q=' + encodeURIComponent(từ khóa)).then(res => res.json())` | TV2 |
| 3 | `routes/web.php` · `api.search.suggest` | `GET /api/tim-kiem/goi-y`, middleware `throttle:60,1,tim-kiem`: mỗi IP 60 lần mỗi phút, bộ đếm riêng tên `tim-kiem` | TV1, TV2 |
| 4 | `SearchController::suggest` | `q` không phải chuỗi hoặc dưới 2 ký tự thì trả danh sách rỗng. Ngược lại: sản phẩm đang bán có tên `LIKE '%từ khóa%'`, mới nhất trước, lấy 6; đếm tổng bằng cùng điều kiện. Mỗi item chỉ gồm `name`, `url`, `image` (`thumbnailUrl()`), `price` (`format_vnd(finalPrice())`), không trả nguyên model. Trả JSON `{items, total, all_url}` với `all_url` là `/san-pham?q=...` | TV2 |
| 5 | `search.js` · `.then(data => ...)` | Không có kết quả thì một dòng "Không tìm thấy sản phẩm phù hợp."; có thì dựng từng dòng bằng `createElement` và `textContent` (không ghép chuỗi HTML, chống XSS), dòng cuối là link "Xem tất cả N kết quả"; lỗi thì `catch` xóa danh sách | TV2 |
| 6 | Bấm Enter | Form gửi `GET /san-pham?q=...`, [Luồng 2](#luong-2) lọc theo tên bằng cùng kiểu `LIKE` | TV2 |

**Test:** không có test tự động (dự án chỉ giữ 8 test của đề bài). Kiểm tra tay: gõ "đầm" thấy gợi ý kèm ảnh, giá; gõ 1 ký tự thì danh sách trống; bấm "Xem tất cả" sang trang danh sách.
**Vấn đáp:** [câu 5, 7](07-cau-hoi-van-dap.md).
**Dễ nhầm:** gõ "dam" không ra "Đầm": collation `utf8mb4_unicode_ci` bỏ qua dấu thanh nên "đam" khớp "Đầm", nhưng coi "d" và "đ" là 2 chữ khác nhau. Mỗi lần gõ là một request (không chờ khách ngừng gõ), nên route có giới hạn 60 lần mỗi phút; `search.js` không gửi header `Accept: application/json`, bị chặn 429 thì nhận trang HTML, `res.json()` lỗi và `catch` chỉ xóa danh sách gợi ý.

---

<a id="luong-4"></a>
## Luồng 4. Chi tiết sản phẩm, chọn biến thể, đổi ảnh

**Mục tiêu:** xem ảnh, chọn màu và size theo tồn kho từng biến thể, đọc đánh giá, xem sản phẩm liên quan và sản phẩm đã xem gần đây.

| Bước | File · hàm | Làm gì | TV |
|---|---|---|---|
| 1 | `GET /san-pham/{product:slug}` · `ProductController::show` | Route model binding tìm theo slug; `abort_unless($product->is_active, 404)`: sản phẩm bị ẩn thì 404. `load()` danh mục cha, ảnh, biến thể (quan hệ `variants()` sắp theo size rồi màu; cột `size` kiểu ENUM nên ra S, M, L, XL, Free) | TV2 |
| 2 | `show()` · đánh giá | `visibleReviews()->with('user')->latest()->take(6)`: 6 đánh giá đang hiện kèm người viết. Số đánh giá từng mức sao bằng `DB::table('reviews')` `GROUP BY rating`, điểm trung bình bằng `avg('rating')`, chỉ tính đánh giá đang hiện | TV2 |
| 3 | `show()` · liên quan, đã xem gần đây | Liên quan: cùng `category_id`, khác sản phẩm đang xem, 4 sản phẩm mới nhất. Đã xem gần đây: đọc `session('recently_viewed')` lấy tối đa 4 id **trước**, rồi mới ghi id đang xem lên đầu mảng (giữ tối đa 8 id); `Product::findInOrder()` lấy sản phẩm đúng thứ tự đã xem | TV2 |
| 4 | `show()` · khách đã đăng nhập | `$isWishlisted`: `DB::table('wishlists')->where(...)->exists()`; `$userReview`: đánh giá khách đã viết cho sản phẩm này; `$canReview = $user->can('create', [Review::class, $product])` gọi `ReviewPolicy::create` ([Luồng 10](#luong-10)) | TV2, TV3 |
| 5 | `client/products/show.blade.php` | Ảnh lớn `#mainImage`; mỗi ảnh nhỏ là nút `onclick="document.getElementById('mainImage').src = '...'"` như bài đổi ảnh của Lab 3. Cột phải: tên, giá, `_variant-picker`, accordion Bootstrap (Mô tả, Chất liệu, Bảng size từ `partials/size-table`, Giao hàng và đổi trả). Bên dưới: khối `#reviews` kèm `_review-form`, sản phẩm liên quan, đã xem gần đây. `@push('scripts')` nạp `cart.js` ([Luồng 5](#luong-5)) | TV2 |
| 6 | `client/products/_variant-picker.blade.php` | Form POST tới `cart.store` (`#addToCartForm`, `@csrf`). `<select id="variantSelect" name="product_variant_id" required>`: mỗi biến thể một `<option>` dạng "Hồng phấn · Size M"; hết hàng thì `@disabled` kèm chữ "Hết hàng", còn 1 đến 4 chiếc thì "Chỉ còn N" (`isRunningLow()`). Ô số lượng `type="number"` `min="1"`, `max` lấy từ `config('shop.max_quantity_per_item')`; `@error` dưới ô; link "Hướng dẫn chọn size"; dưới cùng là form yêu thích ([Luồng 9](#luong-9)) | TV2 |

**Test:** không có test tự động (dự án chỉ giữ 8 test của đề bài). Kiểm tra tay: biến thể hết hàng không chọn được; bấm ảnh nhỏ thì ảnh lớn đổi theo; mở sản phẩm đã ẩn nhận 404; xem 2 sản phẩm rồi quay lại thấy khối "Bạn đã xem gần đây".
**Vấn đáp:** [câu 9](07-cau-hoi-van-dap.md).
**Dễ nhầm:** trình duyệt chỉ chặn được biến thể hết hàng (`disabled`); số lượng vượt tồn kho vẫn gửi được và bị server từ chối ở [Luồng 5](#luong-5). Thẻ sản phẩm ở các lưới chỉ là link sang trang này, không có nút thêm nhanh hay xem nhanh.

---

<a id="luong-5"></a>
## Luồng 5. Thêm vào giỏ ★

**Mục tiêu:** bấm "Thêm vào giỏ" ở trang chi tiết. Có JavaScript: trang không tải lại, câu thông báo hiện ngay dưới nút, số trên icon giỏ tăng. Tắt JavaScript: form gửi như form thường, quay lại trang kèm thông báo flash.

```mermaid
sequenceDiagram
    actor K as Khách
    participant J as cart.js
    participant C as CartController::store
    participant Q as AddToCartRequest
    participant S as CartService
    K->>J: Chọn biến thể, bấm Thêm vào giỏ
    J->>J: preventDefault, gom dữ liệu bằng new FormData(form), đã có ô _token
    J->>C: fetch POST /gio-hang, header Accept: application/json
    C->>Q: product_variant_id tồn tại, số lượng 1 tới 10
    C->>S: add(variant, quantity) trong try
    S->>S: ensureCanBuy: còn bán, còn hàng, không vượt tồn kho và giới hạn 10
    S->>S: Ghi session cart [id biến thể => số lượng]
    alt Thành công
        C-->>J: JSON {message, count}
        J->>J: In câu thông báo, đổi số trên .cart-count
    else catch Exception
        C-->>J: JSON 422 {message}
        J->>J: In câu lỗi màu đỏ (class is-error)
    end
```

| Bước | File · hàm | Làm gì | TV |
|---|---|---|---|
| 1 | `client/products/_variant-picker.blade.php` | Form `#addToCartForm` `method="POST"` `action="{{ route('cart.store') }}"` có `@csrf`; nút submit "Thêm vào giỏ" (sản phẩm hết sạch hàng thì nút bị `disabled`); `<p id="addToCartMessage" role="status">` chờ câu thông báo | TV2 |
| 2 | `public/js/cart.js` (chỉ nạp ở trang chi tiết) | Bắt sự kiện `submit`, `preventDefault()`, gửi `fetch(form.action, {method: 'POST', headers: {'Accept': 'application/json'}, body: new FormData(form)})`. `FormData` đã chứa ô `_token` do `@csrf` tạo nên Laravel vẫn kiểm tra CSRF như form thường | TV3 |
| 3 | `routes/web.php` · `cart.store` | `POST /gio-hang`, không cần đăng nhập: giỏ của khách vãng lai nằm trong session | TV3 |
| 4 | `AddToCartRequest` | `product_variant_id`: `required`, `integer`, `exists:product_variants,id`; `quantity`: `required`, `integer`, `min:1`, `max:` + `config('shop.max_quantity_per_item')` (10). Sai thì Laravel tự trả JSON 422 `{message, errors}` vì request có `Accept: application/json`; không có JS thì quay lại form kèm `$errors` | TV3 |
| 5 | `CartController::store` › `CartService::add()` | `ProductVariant::with('product')->findOrFail(...)`; `add()` gọi hàm riêng `ensureCanBuy()`: sản phẩm ngừng bán, hết hàng, tổng trong giỏ vượt tồn kho hoặc vượt 10 chiếc thì `throw new Exception('câu tiếng Việt')`; hợp lệ thì cộng dồn vào session `cart` dạng `[id biến thể => số lượng]` | TV3 |
| 6 | `CartController::store` · `try/catch` | Lỗi: `$request->expectsJson()` thì `response()->json(['message' => ...], 422)`, không thì `back()->withErrors(['quantity' => ...])->withInput()`. Thành công: câu "Đã thêm {tên} ({size} / {màu}) vào giỏ." trả JSON `{message, count}` (`count` là `CartService::count()`) hoặc `back()->with('success', ...)` | TV3 |
| 7 | `cart.js` · `.then()` | Mã 419 (trang để mở quá lâu, token hết hạn) thì tự đặt câu "Phiên làm việc đã hết hạn, bạn tải lại trang rồi thêm vào giỏ lại nhé."; còn lại đọc `res.json()`. Có `count` thì in câu thông báo và đổi chữ số của `.cart-count`; không có `count` là lỗi, thêm class `is-error`; `catch` báo không kết nối được máy chủ | TV3 |
| 8 | Lần tải trang sau | Số trên icon giỏ do `layouts/app` tính lại bằng `array_sum(session('cart', []))` ([Luồng 1](#luong-1)) | TV1, TV3 |

**Test:** không có test tự động (dự án chỉ giữ 8 test của đề bài). Kiểm tra tay: thêm vượt tồn kho thấy câu lỗi đỏ dưới nút và số trên giỏ không đổi; tắt JavaScript trong DevTools vẫn thêm được, trang tải lại kèm hộp thông báo.
**Vấn đáp:** [câu 5, 11](07-cau-hoi-van-dap.md).
**Dễ nhầm:** `GET /gio-hang` (trang giỏ) và `POST /gio-hang` (thêm món) dùng chung URL, khác phương thức. Số 10 chỉ khai báo một chỗ trong `config/shop.php`; ô số lượng, `AddToCartRequest`, `CartService` cùng đọc từ đó.

---

<a id="luong-6"></a>
## Luồng 6. Sửa giỏ, xóa dòng, mã giảm giá

**Mục tiêu:** ở trang `/gio-hang`, sửa số lượng, xóa món, áp hoặc bỏ mã giảm giá. Mỗi thao tác là một form nhỏ, xử lý xong quay lại trang giỏ kèm thông báo; tổng tiền và phí giao hàng luôn tính lại từ CSDL.

| Bước | File · hàm | Làm gì | TV |
|---|---|---|---|
| 1 | `GET /gio-hang` · `CartController::index` › `CartService::summary()` | Đọc lại giá và tồn kho từ CSDL (`ProductVariant::with('product')->whereIn(...)`): món ngừng bán, hết hàng thì bỏ khỏi giỏ; vượt tồn kho thì giảm số lượng; mỗi thay đổi thêm một câu vào `notices` rồi ghi giỏ đã dọn vào session | TV3 |
| 2 | `summary()` · tiền | Kiểm tra lại mã đang áp bằng `Coupon::checkUsable()`, không còn dùng được thì tự bỏ kèm câu "Mã ... không còn áp dụng được."; giảm giá `calculateDiscount()`; phí giao hàng tính trên tiền **sau giảm** (`shippingFeeFor()`): từ 499.000₫ miễn phí, dưới mức đó 30.000₫; số tiền còn thiếu để được miễn phí giao hàng cho thanh tiến trình | TV3 |
| 3 | `client/cart/index.blade.php` › `client/cart/_content.blade.php` (bản `page`) | `notices` hiện bằng `<x-alert type="warning">`; thanh "miễn phí giao hàng"; mỗi dòng có form `PATCH` sửa số lượng (ô số và nút "Cập nhật") và form `DELETE` xóa (`@method`); khối mã giảm giá; các dòng tiền; nút "Thanh toán". `@error('quantity')` hiện lỗi số lượng | TV3 |
| 4 | `PATCH /gio-hang/{variant}` (`whereNumber`) · `UpdateCartItemRequest` › `CartController::update` › `CartService::update()` | Số lượng từ 1 tới 10. Biến thể vừa bị quản trị xóa thì bỏ khỏi giỏ kèm thông báo `warning`. `update()` dùng lại `ensureCanBuy()`, lỗi thì `back()->withErrors(['quantity' => ...])`; xong thì "Đã cập nhật số lượng." | TV3 |
| 5 | `DELETE /gio-hang/{variant}` · `CartController::destroy` › `CartService::remove()` | Route nhận số id chứ không nhận model, nên xóa được cả biến thể không còn trong CSDL | TV3 |
| 6 | `POST /gio-hang/ma-giam-gia` (`throttle:10,1,ma-giam-gia`) · `ApplyCouponRequest` › `CartController::applyCoupon` › `CartService::applyCoupon()` | Tối đa 10 lần mỗi phút để chặn dò mã. Giỏ trống thì báo lỗi; `Coupon::where('code', strtoupper($code))->first()` không có thì "Mã giảm giá không tồn tại."; `checkUsable($subtotal)` trả về câu lỗi (mã tắt, chưa tới ngày, hết hạn, hết lượt, chưa đủ giá trị tối thiểu) thì `throw new Exception`; hợp lệ thì lưu mã vào session `cart_coupon` | TV3 |
| 7 | Lỗi mã, bỏ mã | Controller bắt `Exception`, `back()->withErrors(['coupon_code' => ...])->withInput()`, `@error('coupon_code')` hiện ngay dưới ô nhập. Bỏ mã: form `DELETE /gio-hang/ma-giam-gia` (`coupon.remove`) | TV3 |

**Test:** không có test tự động (dự án chỉ giữ 8 test của đề bài). Kiểm tra tay: áp `BLOOMIE10`, gõ mã sai, đổi số lượng để tổng sau giảm qua lại mức 499.000₫ xem phí giao hàng đổi, sửa số lượng vượt tồn kho.
**Vấn đáp:** [câu 11, 13](07-cau-hoi-van-dap.md).

---

<a id="luong-7"></a>
## Luồng 7. Thanh toán, đặt hàng, trang thành công VietQR ★

**Mục tiêu:** khách điền thông tin nhận hàng, chọn COD hoặc chuyển khoản, bấm đặt hàng. Hệ thống tạo đơn an toàn kể cả khi 2 người cùng mua món cuối cùng, rồi hiện mã VietQR nếu chuyển khoản.

```mermaid
sequenceDiagram
    actor K as Khách
    participant C as CheckoutController
    participant Q as CheckoutRequest
    participant O as OrderService::place
    participant DB as MySQL
    K->>C: POST /thanh-toan (form checkoutForm, nút Đặt hàng tự khóa)
    C->>Q: Kiểm tra người nhận, số điện thoại, địa chỉ, phương thức
    C->>O: place(user, dữ liệu đã kiểm tra) trong try
    O->>DB: BEGIN
    O->>DB: SELECT biến thể ... ORDER BY id FOR UPDATE (khóa dòng)
    O->>O: buildLines: lỗi tồn kho đầu tiên thì throw Exception
    O->>DB: SELECT mã giảm giá ... FOR UPDATE, checkUsable lại
    O->>DB: INSERT orders, INSERT order_items
    O->>DB: UPDATE tồn kho, UPDATE lượt dùng mã
    O->>DB: COMMIT (có Exception thì ROLLBACK)
    O->>O: Xóa giỏ và mã trong session
    alt Thành công
        C-->>K: Chuyển tới /dat-hang-thanh-cong/{mã đơn}
    else catch Exception
        C-->>K: back() kèm lỗi cart và thông tin đã nhập
    end
```

| Bước | File · hàm | Làm gì | TV |
|---|---|---|---|
| 1 | `GET /thanh-toan` (nhóm middleware `auth`) | Chưa đăng nhập thì chuyển tới `/dang-nhap`, Laravel ghi nhớ trang định vào; đăng nhập xong `redirect()->intended()` đưa quay lại | TV1, TV3 |
| 2 | `CheckoutController::index` | Giỏ trống thì về `/gio-hang` kèm thông báo `info`; ngược lại hiện `client/checkout/index` với `CartService::summary()`, `$user`, `Order::PAYMENT_METHODS` và `$checkoutToken` = `Str::random(40)` (mã chống đặt trùng, mỗi lần mở trang một mã mới) | TV3 |
| 3 | `client/checkout/index.blade.php` | Form `#checkoutForm` `novalidate`: `<x-input>` họ tên, số điện thoại, địa chỉ điền sẵn từ hồ sơ ([Luồng 13](#luong-13)), ghi chú, radio phương thức thanh toán (mặc định COD). `onsubmit="document.getElementById('placeOrderButton').disabled = true"` khóa nút ngay lần bấm đầu. Ô ẩn `checkout_token` = `old('checkout_token', $checkoutToken)`: form bị trả về vì lỗi thì giữ mã cũ vì đơn chưa được tạo. `@error('cart')` hiện "Chưa đặt được hàng: ..." ở đầu trang | TV3 |
| 4 | `client/cart/_content.blade.php` (bản `checkout`) | Khối tóm tắt bên phải chứa nút "Đặt hàng" `#placeOrderButton`. Nút nằm **ngoài** thẻ form, gắn vào form bằng thuộc tính `form="checkoutForm"` | TV3 |
| 5 | `POST /thanh-toan` · `CheckoutRequest` | `receiver_name` bắt buộc, tối đa 100 ký tự; `phone` theo regex `/^0[2-9]\d{8}$/` (10 số bắt đầu bằng 0, không khoảng trắng); `address` 10 tới 255 ký tự; `note` tối đa 500; `payment_method` thuộc `in:cod,bank_transfer`; `checkout_token` là `nullable|alpha_num|size:40`. Form không gửi con số tiền nào | TV3 |
| 6 | `CheckoutController::store` › `OrderService::place()` | Gọi trong `try`. Trước tiên `findPlacedOrder()` tìm đơn của khách có cùng `checkout_token`: có rồi (khách bấm F5 sau khi đơn đã lưu) thì xóa giỏ và trả lại đơn đó. Giỏ trống thì `throw new Exception('Giỏ hàng của bạn đang trống.')`; lấy giỏ và mã đang áp từ `CartService` | TV3 |
| 7 | `OrderService::place()` · `DB::transaction()` | `ProductVariant::with('product')->whereIn(...)->orderBy('id')->lockForUpdate()`: khóa các dòng biến thể, theo thứ tự id để tránh deadlock. Ngay sau khi có khóa, `findPlacedOrder()` kiểm tra lại mã chống đặt trùng: 2 request cùng mã đến cùng lúc thì request sau chờ ở câu khóa, xong mới thấy đơn của request trước và trả đơn đó (không kiểm tra kho nữa, tránh báo nhầm "hết hàng"). `buildLines()`: gặp lỗi tồn kho đầu tiên thì `throw`, hợp lệ thì chụp lại tên, size, màu, ảnh, giá `finalPrice()`. Cộng tạm tính; `lockCoupon()` khóa dòng mã rồi `checkUsable()` lại; `calculateDiscount()`; `shippingFeeFor()`; `$user->orders()->create([...])` với `Order::generateCode()`, `checkout_token` và tiền do **server** tính; `items()->create()` từng dòng kèm `decrement('stock')`; `increment('used_count')` của mã | TV3 |
| 8 | Sau transaction | `catch (UniqueConstraintViolationException)`: lớp chặn cuối, cột `checkout_token` UNIQUE nên CSDL từ chối đơn thứ 2 cùng mã, transaction tự ROLLBACK, service trả lại đơn đã có. `CartService::clear()` xóa giỏ và mã. Có `Exception` trong transaction thì Laravel tự ROLLBACK; controller `catch` rồi `back()->withErrors(['cart' => ...])->withInput()`, khách thấy câu như "Đầm ... (M / Hồng phấn) chỉ còn 1 sản phẩm." | TV3 |
| 9 | `GET /dat-hang-thanh-cong/{order:code}` · `CheckoutController::success` | Tìm đơn theo **mã** chứ không theo id; `abort_unless($request->user()->can('view', $order), 403)`: `OrderPolicy::view` chỉ cho chủ đơn xem | TV1, TV3 |
| 10 | `client/checkout/success.blade.php` · `Order::needsTransfer()`, `Order::qrUrl()` | `needsTransfer()`: đơn chuyển khoản, chưa thanh toán, chưa hủy, chưa hoàn thành. `_vietqr` hiện ảnh `qrUrl()`: link `img.vietqr.io` ghép mã ngân hàng, số tài khoản (`config('shop.bank')`, lấy từ `.env`), số tiền, nội dung là mã đơn, tên chủ tài khoản. Kèm `client/account/orders/_items`, `_totals` | TV3 |

**Test:** `Client/CheckoutControllerTest`: `test_guest_is_redirected_to_login` (chưa đăng nhập mở `/thanh-toan` bị chuyển tới `/dang-nhap`), `test_places_order_decrements_stock_and_clears_cart` (đơn và dòng đơn đúng tiền, đúng dữ liệu chụp lại; tồn kho 5 còn 3; giỏ bị xóa), `test_rejects_quantity_above_stock_without_creating_order` (mua 2 khi kho còn 1: lỗi `cart`, không tạo đơn, kho vẫn 1) · phép thử khóa tồn kho bằng 2 tiến trình trên MySQL ghi ở [`docs/04`](04-giai-doan-4-mua-hang.md), mục 8.
**Vấn đáp:** [câu 12, 13, 14, 15](07-cau-hoi-van-dap.md).
**Dễ nhầm:** test PHPUnit chạy SQLite, không có khóa dòng, nên không chứng minh được `lockForUpdate()`; phần đó kiểm thủ công trên MySQL. Nút "Đặt hàng" tự khóa chỉ chặn bấm 2 lần trên cùng một trang; bấm F5, đặt ở tab khác hay 2 request tới cùng lúc thì `checkout_token` chặn ở server. Đã thử trên MySQL bằng 2 server chạy song song: 2 request cùng lúc và 1 lần F5 chỉ ra 1 đơn, kho trừ 1 lần (câu 12, phần hỏi thêm).

---

<a id="luong-8"></a>
## Luồng 8. Đơn của tôi, hủy đơn

**Mục tiêu:** khách xem lịch sử đơn, lọc theo trạng thái, xem chi tiết có timeline, tự hủy đơn còn chờ xác nhận và chưa thanh toán, được hoàn kho.

| Bước | File · hàm | Làm gì | TV |
|---|---|---|---|
| 1 | `GET /tai-khoan/don-hang` · `Client\OrderController::index` | `?status=` chỉ nhận khi là khóa của `Order::STATUSES` (giá trị lạ coi như xem tất cả); `Order::where('user_id', ...)->with('items')`, 8 đơn mỗi trang, `withQueryString()`; số đơn từng trạng thái cho các tab bằng **một** câu `DB::table('orders')` + `GROUP BY status` | TV3 |
| 2 | `GET /tai-khoan/don-hang/{order:code}` · `show()` | `abort_unless($request->user()->can('view', $order), 403)`; nạp dòng đơn kèm biến thể, sản phẩm, mã giảm giá; đơn hoàn thành thì lấy id các sản phẩm khách đã đánh giá | TV3 |
| 3 | `client/account/orders/show.blade.php` | `_timeline` (các bước của `Order::FLOW`, đơn hủy hiện riêng), `_items` (đơn hoàn thành có link "Viết đánh giá" hoặc "Đã đánh giá · Sửa" tới form đánh giá của sản phẩm), `_totals`, `_vietqr` nếu `needsTransfer()`. Câu nhắc dưới timeline: đơn đã xác nhận thì gọi hotline; đơn chờ xác nhận nhưng đã thanh toán thì "Bloomie đã nhận được tiền nên đơn không tự hủy được"; đơn đã hủy mà đã thanh toán (`needsRefund()`) thì "Bloomie sẽ hoàn lại tiền". `@can('cancel', $order)` mới hiện form hủy: một ô `<x-input name="cancelled_reason" type="textarea">` và `onsubmit="return confirm('Hủy đơn ...? Thao tác này không hoàn tác được.')"` | TV3 |
| 4 | `POST /tai-khoan/don-hang/{order:code}/huy` · `CancelOrderRequest` | `cancelled_reason` bắt buộc, tối đa 255 ký tự; bỏ trống thì "Bạn ghi lý do hủy đơn giúp Bloomie nhé." | TV3 |
| 5 | `Client\OrderController::cancel` | `abort_unless($request->user()->can('cancel', $order), 403)`: `OrderPolicy::cancel` trả `true` khi là chủ đơn, đơn đang `pending` **và** chưa thanh toán (`! $order->is_paid`). Gọi `OrderService::cancel($order, lý do, true)` trong `try`; lỗi thì `back()->withErrors(['cancelled_reason' => ...])`; xong thì về trang chi tiết đơn kèm "Đã hủy đơn ... Sản phẩm trong đơn đã được hoàn lại kho." | TV1, TV3 |
| 6 | `OrderService::cancel()` | Trong `DB::transaction()`: `Order::with('items')->lockForUpdate()->findOrFail()` đọc lại và khóa dòng đơn; khách tự hủy mà đơn không còn `pending` thì `throw` kèm lời nhắn gọi hotline; đơn đã thanh toán thì `throw` "Đơn đã được thanh toán nên không tự hủy được..." (kiểm tra lại sau khi khóa vì admin có thể vừa đánh dấu thanh toán); đổi `status` sang `cancelled`, lưu lý do; cộng lại tồn kho từng dòng (bỏ qua dòng có biến thể đã bị xóa); trả 1 lượt dùng mã (chỉ trừ khi `used_count > 0`) | TV3 |

**Test:** `Client/OrderControllerTest::test_cancelling_pending_order_restores_stock_and_coupon_usage` (đơn chờ xác nhận có 2 chiếc, kho còn 3: hủy xong đơn thành `cancelled` kèm lý do, kho thành 5, lượt dùng mã từ 1 về 0, quay về trang đơn kèm thông báo).
**Vấn đáp:** [câu 4, 15](07-cau-hoi-van-dap.md).
**Dễ nhầm:** `@can` chỉ ẩn form trên giao diện; lớp chặn thật là `abort_unless(..., 403)` trong controller và phép kiểm tra lại trạng thái trong `cancel()` sau khi khóa dòng (đơn có thể vừa được quản trị xác nhận).

---

<a id="luong-9"></a>
## Luồng 9. Yêu thích

**Mục tiêu:** khách đã đăng nhập bấm nút ở trang chi tiết để lưu hoặc bỏ sản phẩm yêu thích; danh sách xem ở `/yeu-thich`.

| Bước | File · hàm | Làm gì | TV |
|---|---|---|---|
| 1 | `client/products/_variant-picker.blade.php` | `@auth`: form POST tới `wishlist.toggle`, nút "Thêm vào yêu thích" hoặc "Bỏ khỏi yêu thích" theo `$isWishlisted` ([Luồng 4](#luong-4)). Khách vãng lai thấy link "Đăng nhập để lưu sản phẩm yêu thích" | TV2 |
| 2 | `POST /yeu-thich/{product}` (nhóm `auth`) | `{product}` là id sản phẩm; chưa đăng nhập mà gửi tới thì middleware `auth` chuyển về `/dang-nhap` | TV1, TV3 |
| 3 | `WishlistController::toggle` | `abort_unless($product->is_active, 404)`. `DB::table('wishlists')->where(user_id, product_id)->exists()`: có thì `delete()`, chưa có thì `insert()` kèm `created_at`; `back()->with('success', 'Đã thêm ...')` hoặc `'Đã bỏ ...'` | TV3 |
| 4 | `GET /yeu-thich` · `WishlistController::index` | `Product::join('wishlists', ...)` lấy sản phẩm khách đã lưu, chỉ sản phẩm đang bán, `select('products.*')`, `with('variants')`, mới lưu xếp trước, 12 sản phẩm mỗi trang | TV3 |
| 5 | `client/wishlist/index.blade.php` | Lưới `<x-product-card>`, mỗi thẻ có form "Bỏ yêu thích" gửi lại `wishlist.toggle`; danh sách trống thì `<x-empty-state>` mời đi mua sắm | TV3 |

**Test:** không có test tự động (dự án chỉ giữ 8 test của đề bài). Kiểm tra tay: thêm rồi bỏ một sản phẩm; mở `/yeu-thich`; quản trị ẩn sản phẩm thì sản phẩm biến khỏi danh sách.
**Dễ nhầm:** bảng `wishlists` không có model riêng, đọc ghi bằng `DB::table('wishlists')`. Khóa chính gồm 2 cột `user_id`, `product_id` nên mỗi khách lưu một sản phẩm đúng một lần.

---

<a id="luong-10"></a>
## Luồng 10. Đánh giá sản phẩm

**Mục tiêu:** chỉ khách đã nhận hàng mới viết được đánh giá, mỗi người một đánh giá cho mỗi sản phẩm và sửa được.

| Bước | File · hàm | Làm gì | TV |
|---|---|---|---|
| 1 | `ProductController::show` | Khách đã đăng nhập: gửi sang view `$userReview` (đánh giá đã viết, nếu có) và `$canReview = $user->can('create', [Review::class, $product])` ([Luồng 4](#luong-4)) | TV2, TV3 |
| 2 | `ReviewPolicy::create` | Đã đánh giá sản phẩm này thì `false`. Ngược lại `DB::table('orders')` JOIN `order_items` JOIN `product_variants`, điều kiện đơn của khách, `status = 'completed'`, `product_variants.product_id` là sản phẩm đang xem, `exists()`. `update`: chỉ chủ đánh giá | TV3 |
| 3 | `client/products/_review-form.blade.php` | `@guest`: link "Đăng nhập để viết đánh giá". Đã viết (`$userReview`) hoặc được viết (`$canReview`): form chọn sao (radio) và nhận xét; đã viết thì form gửi `PUT` để sửa, đánh giá đang bị ẩn thì kèm hộp nhắc; `onsubmit` khóa nút gửi. Còn lại: câu "Chỉ khách đã nhận hàng thành công mới đánh giá được sản phẩm này." | TV3 |
| 4 | `client/account/orders/_items.blade.php` | Đơn hoàn thành có link "Viết đánh giá" hoặc "Đã đánh giá · Sửa" tới form ([Luồng 8](#luong-8)) | TV3 |
| 5 | `POST /san-pham/{product:slug}/danh-gia` · `ReviewRequest` › `ReviewController::store` | `rating` số nguyên 1 tới 5, `comment` tối đa 1000 ký tự. `abort_unless($request->user()->can('create', [Review::class, $product]), 403)`; `Review::create([...])`; về trang sản phẩm neo `#reviews` kèm "Cảm ơn bạn đã đánh giá! ..." | TV3 |
| 6 | `PUT /danh-gia/{review}` · `ReviewController::update` | `abort_unless($request->user()->can('update', $review), 403)`; sửa số sao, nhận xét; về `#reviews` kèm "Đã cập nhật đánh giá của bạn." | TV3 |
| 7 | Trang chi tiết | Chỉ hiện và tính điểm các đánh giá `is_visible`; quản trị ẩn, hiện, xóa đánh giá ở [Luồng 16](#luong-16) | TV2, TV4 |

**Test:** không có test tự động (dự án chỉ giữ 8 test của đề bài). Kiểm tra tay: đăng nhập `khach@bloomie.test`, mở sản phẩm thuộc đơn đã hoàn thành để viết rồi sửa đánh giá; mở sản phẩm chưa mua thấy câu "Chỉ khách đã nhận hàng...".
**Vấn đáp:** [câu 4](07-cau-hoi-van-dap.md) (Policy kiểm tra quyền trên từng bản ghi).

---

<a id="luong-11"></a>
## Luồng 11. Liên hệ, trang tĩnh

| Bước | File · hàm | Làm gì | TV |
|---|---|---|---|
| 1 | `GET /lien-he` · `Client\ContactController::create` | Form liên hệ `client/contact`; khách đã đăng nhập được điền sẵn họ tên, email, số điện thoại | TV2 |
| 2 | `POST /lien-he` (`throttle:5,1,lien-he`) › `ContactRequest` | Mỗi IP tối đa 5 lần mỗi phút, lần thứ 6 nhận trang 429. Họ tên tối đa 100 ký tự, email hợp lệ, số điện thoại không bắt buộc nhưng phải đúng mẫu, nội dung 10 tới 2000 ký tự | TV2, TV1 |
| 3 | `ContactController::store` | `Contact::create($request->validated())`, về `/lien-he` kèm "Cảm ơn bạn! Bloomie sẽ phản hồi trong vòng 24 giờ làm việc."; quản trị đọc ở `/admin/contacts` ([Luồng 16](#luong-16)), số tin chưa đọc hiện cạnh menu "Liên hệ" | TV2 |
| 4 | `GET /gioi-thieu` · `PageController::about` | Trang `client/pages/about`, danh sách thành viên nhóm từ `config('shop.team')` | TV2 |
| 5 | `GET /huong-dan-chon-size` · `PageController::sizeGuide` | Trang `client/pages/size-guide`: bảng số đo từ `config('shop.size_chart')` qua `partials/size-table` (dùng chung với accordion ở trang chi tiết) và các bước tự đo tại nhà; trang không có script | TV2 |

**Test:** không có test tự động (dự án chỉ giữ 8 test của đề bài). Kiểm tra tay: gửi form thiếu nội dung thấy lỗi dưới ô; gửi 6 lần trong 1 phút thấy trang 429.

---

<a id="luong-12"></a>
## Luồng 12. Đăng ký, đăng nhập, đăng xuất ★

**Mục tiêu:** đăng nhập an toàn (chặn dò mật khẩu, chống chiếm phiên, chặn tài khoản bị khóa), xong thì đưa người dùng về đúng trang đang định vào.

```mermaid
sequenceDiagram
    actor K as Khách
    participant M as Middleware
    participant L as LoginController
    participant A as Auth
    participant DB as MySQL
    K->>M: GET /thanh-toan khi chưa đăng nhập
    M-->>K: auth ghi nhớ url.intended, chuyển tới /dang-nhap
    K->>M: POST /dang-nhap (email, mật khẩu, _token)
    M->>M: throttle:5,1,dang-nhap, quá 5 lần trong 1 phút thì trang 429
    M->>L: LoginRequest hợp lệ thì gọi store()
    L->>A: Auth::attempt(email, mật khẩu, ghi nhớ)
    A->>DB: SELECT * FROM users WHERE email = ?
    A->>A: So mật khẩu với chuỗi bcrypt
    alt Sai email hoặc mật khẩu
        L-->>K: back() kèm lỗi dưới ô email, giữ lại email đã nhập
    else Đúng nhưng is_active = false
        L->>A: Auth::logout()
        L-->>K: back() kèm lỗi tài khoản bị khóa
    else Hợp lệ
        L->>L: session()->regenerate()
        L-->>K: redirect()->intended(): về /thanh-toan, không có thì trang chủ hoặc /admin
    end
```

| Bước | File · hàm | Làm gì | TV |
|---|---|---|---|
| 1 | `partials/header.blade.php`, `partials/mobile-menu.blade.php` | `@auth`: menu tài khoản (quản trị viên có thêm "Trang quản trị") và nút đăng xuất là form POST; khách vãng lai thấy link tới `/dang-nhap` | TV2 |
| 2 | `GET /dang-nhap` (nhóm middleware `guest`) · `LoginController::create` | Người đã đăng nhập mở trang này bị đưa về trang chủ (`redirectUsersTo` trong `bootstrap/app.php`) | TV1 |
| 3 | `auth/login.blade.php` | Form `novalidate` để mọi lỗi là câu tiếng Việt từ server; `<x-input>` cho email, mật khẩu (giữ giá trị cũ bằng `old()`, riêng mật khẩu không bao giờ điền lại); ô "Ghi nhớ đăng nhập"; khi `app()->isLocal()` hiện sẵn 2 tài khoản demo | TV1 |
| 4 | `POST /dang-nhap` · middleware `throttle:5,1,dang-nhap` | Mỗi máy (theo IP) gửi form đăng nhập tối đa 5 lần mỗi phút, lần thứ 6 nhận trang `errors/429`. Tham số thứ 3 là tên bộ đếm riêng; thiếu tên thì mọi route có `throttle` dùng chung một bộ đếm theo IP | TV1 |
| 5 | `LoginRequest` | Chỉ có `rules()`: email bắt buộc, đúng dạng email; mật khẩu bắt buộc | TV1 |
| 6 | `LoginController::store` | `Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))`: sai thì `back()->withErrors(['email' => __('auth.failed')])->onlyInput('email', 'remember')`, câu "Email hoặc mật khẩu không đúng.". Đúng nhưng `is_active` là `false` thì `Auth::logout()` và báo `__('auth.inactive')`. Hợp lệ: `$request->session()->regenerate()` cấp mã phiên mới (chống session fixation), `redirect()->intended()` về trang định vào, không có thì quản trị viên vào `/admin`, khách về trang chủ, kèm "Chào mừng ... quay lại Bloomie!" | TV1 |
| 7 | `GET`, `POST /dang-ky` · `RegisterRequest` › `RegisterController::store` | Họ tên, email chưa có tài khoản (`unique:users,email`), số điện thoại không bắt buộc, mật khẩu tối thiểu 8 ký tự và khớp ô nhập lại (`confirmed`). `User::create($request->validated())`: `role`, `is_active` không nằm trong `$fillable` nên gửi lén `role=admin` cũng vô ích; cast `hashed` tự băm mật khẩu. Tạo xong `Auth::login()`, cấp mã phiên mới, về trang chủ kèm lời mời dùng mã BLOOMIE10 | TV1 |
| 8 | `POST /dang-xuat` (middleware `auth`) · `LoginController::destroy` | Nút đăng xuất là form POST có CSRF (link GET thì trang web khác có thể lừa trình duyệt đăng xuất). `Auth::logout()`, `invalidate()` xóa sạch session, `regenerateToken()` tạo CSRF token mới, về trang chủ kèm "Bạn đã đăng xuất. Hẹn gặp lại!" | TV1 |

**Test:** `Client/CheckoutControllerTest::test_guest_is_redirected_to_login` chứng minh bước chuyển tới `/dang-nhap`. Phần đăng nhập không có test tự động (các test của đề bài đăng nhập sẵn bằng `actingAs()`). Kiểm tra tay: sai mật khẩu 6 lần trong 1 phút thấy trang 429; vào `/thanh-toan` khi chưa đăng nhập, đăng nhập xong quay lại đúng trang thanh toán; đăng ký rồi xem cột `password` trong CSDL là chuỗi bcrypt.
**Vấn đáp:** [câu 2, 3, 5](07-cau-hoi-van-dap.md).
**Dễ nhầm:** `throttle` đếm **mọi** lần gửi form đăng nhập, cả đúng lẫn sai, theo máy chứ không theo email. Trước Giai đoạn 8 nhóm tự viết `RateLimiter` đếm theo email và IP, nay bỏ cho đúng mức đã học.

---

<a id="luong-13"></a>
## Luồng 13. Hồ sơ, đổi mật khẩu

| Bước | File · hàm | Làm gì | TV |
|---|---|---|---|
| 1 | `GET /tai-khoan` (nhóm `auth`) · `AccountController::edit` | Trang `client/account/edit` gồm menu tài khoản `partials/account-nav` và 2 form trên cùng một trang | TV1 |
| 2 | `PUT /tai-khoan` · `UpdateProfileRequest` › `AccountController::update` | Email phải chưa thuộc tài khoản **khác**: rule viết dạng chuỗi `'unique:users,email,'.$this->user()->id` bỏ qua chính mình nên giữ nguyên email vẫn hợp lệ; số điện thoại, địa chỉ không bắt buộc; `update($request->validated())` | TV1 |
| 3 | `PUT /tai-khoan/mat-khau` · `UpdatePasswordRequest` › `AccountController::updatePassword` | Rule `current_password` bắt nhập đúng mật khẩu cũ; mật khẩu mới tối thiểu 8 ký tự, `confirmed`, `different:current_password`. `update(['password' => ...])`, cast `hashed` của `User` tự băm | TV1 |
| 4 | Lỗi của 2 form | Hai form dùng tên ô khác nhau (`name`, `email`, `phone`, `address` và `current_password`, `password`, `password_confirmation`) nên `<x-input>` hiện lỗi đúng ô của form vừa gửi, không cần túi lỗi riêng | TV1 |

Họ tên, số điện thoại, địa chỉ lưu ở đây được điền sẵn vào form thanh toán ([Luồng 7](#luong-7)); họ tên, email, số điện thoại được điền sẵn vào form liên hệ ([Luồng 11](#luong-11)).

**Test:** không có test tự động (dự án chỉ giữ 8 test của đề bài). Kiểm tra tay: lưu hồ sơ với email của chính mình; đổi sang email tài khoản khác thấy lỗi; đổi mật khẩu với mật khẩu cũ sai.

---

<a id="luong-14"></a>
## Luồng 14. Vào trang quản trị, trang Tổng quan và biểu đồ

**Mục tiêu:** chỉ quản trị viên vào được `/admin`; trang Tổng quan hiện 4 thẻ số liệu, 2 biểu đồ, top 5 sản phẩm, top 5 khách thân thiết, 5 đơn mới nhất.

| Bước | File · hàm | Làm gì | TV |
|---|---|---|---|
| 1 | `routes/web.php` · nhóm `prefix('admin')` | Mọi route quản trị nằm trong một nhóm có `name('admin.')` và middleware `['auth', 'admin']` | TV4 |
| 2 | `auth` rồi `EnsureUserIsAdmin` (alias `admin` khai báo trong `bootstrap/app.php`) | Chưa đăng nhập thì về `/dang-nhap`. Đã đăng nhập mà `isAdmin()` sai thì `abort(403, 'Khu vực này chỉ dành cho quản trị viên.')`, trang `errors/403` hiện đúng câu đó | TV1 |
| 3 | `Admin\DashboardController::index` · 4 thẻ số liệu | Doanh thu từ ngày 1 tới hiện tại của tháng này so với **cả** tháng trước (`subMonthNoOverflow()`), phần trăm tăng giảm (tháng trước bằng 0 thì để trống); số đơn chờ xác nhận `Order::pendingCount()`; số khách `User::where('role', 'customer')->count()`; số biến thể sắp hết (tồn dưới 5) của sản phẩm đang bán bằng `DB::table` JOIN. Doanh thu chỉ tính đơn **hoàn thành** | TV4 |
| 4 | `index()` · biểu đồ đường | Vòng lặp `for` 6 tháng, mỗi tháng một câu `Order::where('status', 'completed')->whereBetween('created_at', [...])->sum('total')`; nhãn dạng `T10/2026` | TV4 |
| 5 | `index()` · biểu đồ tròn | Bước 1: JOIN `order_items`, `orders`, `product_variants`, `products`, `SUM(order_items.price * order_items.quantity)`, `GROUP BY products.category_id`. Bước 2: `foreach (Category::menu() ...)` cộng doanh thu danh mục con vào danh mục gốc, bỏ danh mục bằng 0 | TV4 |
| 6 | `index()` · bảng xếp hạng | Top 5 sản phẩm: JOIN 4 bảng, `GROUP BY products.id, products.name, products.thumbnail`, sắp theo số lượng bán. Top 5 khách thân thiết: JOIN `users`, `GROUP BY users.id, users.name, users.email`, `havingRaw('COUNT(orders.id) >= ?', [self::LOYAL_MIN_ORDERS])` (2 đơn), sắp theo tổng chi tiêu. 5 đơn mới nhất `Order::with('user')->latest()` | TV4 |
| 7 | `layouts/admin.blade.php` | Khung gồm `admin/partials/sidebar` (khối `@php` gọi `Order::pendingCount()`, `Contact::unreadCount()` cho số nhỏ cạnh "Đơn hàng", "Liên hệ"; nhóm "Hệ thống" có "Sao lưu dữ liệu") và `admin/partials/topbar`; `partials/flash`; cuối `<body>` nạp Bootstrap rồi `@stack('scripts')` | TV4 |
| 8 | `admin/dashboard.blade.php` | 4 thẻ số liệu, `<canvas id="revenueChart">`, `<canvas id="categoryChart">`, các bảng xếp hạng. `@push('scripts')` nạp Chart.js 4.5.1 từ CDN chỉ ở trang này, rồi đoạn script viết ngay cuối trang: `let monthLabels = @json($monthLabels)` và các mảng khác, hàm `formatVnd()` dùng `toLocaleString('vi-VN')`, `new Chart(...)` vẽ biểu đồ đường và biểu đồ tròn khuyết bằng màu thương hiệu | TV4 |

**Test:** `Admin/DashboardControllerTest::test_customer_gets_403_on_admin_dashboard` (khách hàng đã đăng nhập mở `/admin` nhận 403).
**Vấn đáp:** [câu 4, 16, 17, 18](07-cau-hoi-van-dap.md).
**Dễ nhầm:** "tháng này" chỉ tính từ ngày 1 tới hiện tại còn "tháng trước" tính cả tháng, nên những ngày đầu tháng phần trăm thường âm. Biểu đồ tính 6 câu `SUM` bằng vòng lặp thay cho `GROUP BY DATE_FORMAT(...)`, vì `DATE_FORMAT` chỉ MySQL có.

---

<a id="luong-15"></a>
## Luồng 15. Quản lý sản phẩm, ảnh, biến thể ★

**Mục tiêu:** thêm, sửa sản phẩm kèm nhiều ảnh bằng một form; biến thể (size, màu, tồn kho) quản lý ngay dưới trang sửa bằng 3 route nhỏ; xóa sản phẩm, xóa ảnh không để lại file rác.

```mermaid
sequenceDiagram
    actor A as Quản trị viên
    participant C as Admin ProductController
    participant R as ProductRequest
    participant H as app/helpers.php
    participant V as ProductVariantController
    participant DB as MySQL
    A->>C: POST /admin/products (multipart, CSRF, tối đa 8 ảnh)
    C->>R: rules(): tên không trùng, giá, ảnh jpg png webp tối đa 2MB
    C->>H: unique_slug(products, tên)
    C->>DB: INSERT products
    C->>H: upload_image(file, uploads/products)
    H->>H: Tên mới time() + 6 ký tự ngẫu nhiên, move() vào public/uploads/products
    C->>DB: INSERT product_images, UPDATE thumbnail
    C-->>A: Chuyển tới trang sửa, neo khung biến thể
    A->>V: POST /admin/products/{id}/variants (size, màu, mã màu, tồn kho)
    V->>DB: Sản phẩm đã có biến thể cùng size và màu chưa?
    V->>DB: INSERT product_variants, SKU tự sinh BL007-M-HONGPHAN
    V-->>A: Quay lại khung biến thể kèm thông báo
```

| Bước | File · hàm | Làm gì | TV |
|---|---|---|---|
| 1 | `GET /admin/products` · `Admin\ProductController::index` | Tìm theo tên **hoặc** SKU bằng `whereRaw('(name LIKE ? OR id IN (SELECT product_id FROM product_variants WHERE sku LIKE ?))', [...])`; lọc danh mục (gồm con), trạng thái (đang bán, đã ẩn, nổi bật), sắp hết hàng (`whereIn` id từ biến thể tồn dưới 5); `with(['category.parent', 'variants'])`, 15 sản phẩm mỗi trang, `withQueryString()`. Ô lọc có `onchange="this.form.submit()"` | TV4 |
| 2 | `admin/products/index.blade.php` · `toggle()` | Tổng tồn kho và số biến thể sắp hết tính từ `$product->variants` đã nạp sẵn. Hai form nhỏ `PATCH /admin/products/{product}/toggle` gửi `field=is_active` hoặc `field=is_featured`; `toggle()` dùng `$request->validate()` chỉ nhận 2 giá trị đó (rule `in:is_active,is_featured`), rồi `if`, `else` đảo đúng cột | TV4 |
| 3 | `create()`, `edit()` › `admin/products/create`, `edit` › `_form` | Form `enctype="multipart/form-data"` dùng chung cho thêm và sửa: tên, danh mục, giá, giá khuyến mãi, mô tả, chất liệu, ô chọn nhiều ảnh `images[]`, công tắc đang bán, nổi bật. Trang sửa có lưới ảnh hiện tại; nút xóa ảnh nằm trong form sản phẩm nhưng thuộc form riêng `delete-image-{id}` đặt **sau** form chính, liên kết qua thuộc tính `form="..."` (HTML không cho form lồng nhau) | TV4 |
| 4 | `ProductRequest` | Tên không trùng (`unique:products,name` thêm id khi sửa), danh mục tồn tại, giá số nguyên từ 1.000₫, giá sale không bắt buộc và nhỏ hơn giá gốc (`lt:price`), tối đa 8 ảnh, mỗi ảnh `image`, `mimes:jpg,jpeg,png,webp` (xét nội dung file chứ không tin đuôi), tối đa 2MB | TV4 |
| 5 | `store()`, `update()` › hàm riêng `productData()`, `saveImages()` | `productData()`: `unique_slug('products', tên, id)` tạo slug không trùng, `$request->boolean()` cho 2 công tắc. `Product::create()` hoặc `update()`; `saveImages()`: mỗi file `upload_image($file, 'uploads/products')`, `images()->create()` nối sau ảnh cũ (`sort_order`), rồi `refreshThumbnail()` lấy ảnh đầu làm ảnh đại diện. Thêm mới xong chuyển tới trang sửa, neo `#variants` để nhập biến thể | TV4 |
| 6 | `app/helpers.php` · `upload_image()`, `delete_uploaded_image()`, `image_url()` | Như bài tải file của Lab 1: tên mới gồm `time()`, 6 ký tự ngẫu nhiên và đuôi theo nội dung file; `$file->move(public_path('uploads/products'), $tenFile)`; CSDL lưu đường dẫn `uploads/products/...`, `image_url()` đổi thành link đầy đủ. Xóa file chỉ khi đường dẫn bắt đầu bằng `uploads/` và file tồn tại, nên link ảnh mẫu không bị đụng | TV4 |
| 7 | `admin/products/_variants.blade.php` › `Admin\ProductVariantController` | Bảng biến thể: mỗi dòng một form `PATCH /admin/variants/{variant}` sửa tồn kho và một form `DELETE` có `confirm()`; dưới bảng là form thêm (size, tên màu, `<input type="color">`, tồn kho). `store()`: `validate()` size thuộc `ProductVariant::SIZES`, mã màu `#RRGGBB`, tồn kho 0 tới 100.000; trùng size và màu thì báo lỗi ở ô `color`; SKU tự sinh gồm `BL`, id sản phẩm đủ 3 chữ số, size và tên màu viết liền không dấu | TV4 |
| 8 | `DELETE /admin/products/{product}` · `destroy()` | Lấy danh sách đường dẫn ảnh **trước**, xóa sản phẩm (khóa ngoại tự xóa ảnh, biến thể, đánh giá, yêu thích; dòng đơn cũ chỉ mất liên kết biến thể nhờ `SET NULL`), xóa CSDL xong mới xóa file | TV4 |
| 9 | `DELETE /admin/products/images/{image}` · `destroyImage()` | Xóa dòng ảnh, xóa file, `refreshThumbnail()`: xóa đúng ảnh đại diện thì ảnh kế tiếp lên thay | TV4 |

**Test:** không có test tự động (dự án chỉ giữ 8 test của đề bài). Kiểm tra tay: thêm sản phẩm kèm 2 ảnh rồi xem `public/uploads/products`; thử file `.txt` đổi đuôi thành `.jpg`; thêm biến thể trùng size và màu; xóa sản phẩm thấy file ảnh bị xóa theo.
**Vấn đáp:** [câu 20](07-cau-hoi-van-dap.md).
**Dễ nhầm:** ảnh tải lên nằm thẳng trong `public/uploads` nên không cần lệnh `php artisan storage:link`; thư mục này có trong `.gitignore`, ảnh tải lên ở máy nào chỉ nằm ở máy đó. Sản phẩm mới chưa có biến thể thì khách chưa mua được, vì vậy trang sửa mở sẵn khung biến thể.

---

<a id="luong-16"></a>
## Luồng 16. Mẫu CRUD chung của trang quản trị

Danh mục và mã giảm giá đi theo **cùng một mẫu**; đánh giá, liên hệ, khách hàng là bản rút gọn của mẫu đó. Hiểu mẫu này là đọc được mọi controller còn lại trong `app/Http/Controllers/Admin`.

| Bước | File · hàm | Làm gì | TV |
|---|---|---|---|
| 1 | `routes/web.php` · `Route::resource(...)` | Sinh sẵn các route `index`, `create`, `store`, `edit`, `update`, `destroy`; `except('show')` hoặc `only([...])` bỏ route không dùng. Route riêng như `toggle`, `read` khai báo **trước** `resource` | TV4 |
| 2 | `index()` | Đọc bộ lọc bằng `$request->query()` và `if`: giá trị lạ bị bỏ qua, mảng `$filters` chỉ giữ giá trị hợp lệ để form chọn sẵn. Tìm trên nhiều cột bằng `whereRaw('(... LIKE ? OR ... LIKE ?)', [...])` với dấu `?` như Lab 4; số liệu kèm theo bằng `DB::table()` + `GROUP BY`; `paginate(15)->withQueryString()`. Ô lọc có `onchange="this.form.submit()"` | TV4 |
| 3 | `create()`, `edit()` › `_form.blade.php` | Một form dùng cho cả thêm và sửa, trang sửa thêm `@method('PUT')` | TV4 |
| 4 | `store()`, `update()` › Form Request | `CategoryRequest`, `CouponRequest` chỉ gồm `authorize()`, `rules()`, `messages()`, rule viết dạng chuỗi. Điều kiện phải so nhiều ô hoặc tra CSDL viết bằng hàm riêng trong controller (`checkParent()`, `checkValue()`), sai thì `back()->withErrors([...])->withInput()`. Lưu bằng `Model::create()`, `update()`, về danh sách kèm flash `success` | TV4 |
| 5 | `destroy()` › `admin/partials/delete-button` | Nút xóa là form `DELETE` có `onsubmit="return confirm('...')"`; câu hỏi đi qua `addslashes()` để tên có dấu nháy đơn không làm vỡ chuỗi JavaScript | TV4 |
| 6 | Lỗi | Validation sai: quay lại form kèm lỗi dưới từng ô (`<x-input>`, `@error`). Lỗi nghiệp vụ (VD xóa danh mục còn sản phẩm): `back()->with('error', ...)` hiện hộp đỏ của `partials/flash` | TV4 |

| Màn hình | Route | Điểm khác mẫu chung |
|---|---|---|
| Danh mục `Admin\CategoryController` | `resource` trừ `show` | Danh sách `Category::menu()` kèm số sản phẩm (`GROUP BY category_id`). Chỉ 2 cấp, `checkParent()` kiểm tra: cha phải là danh mục gốc, không chọn chính nó, danh mục đang có con không được làm con. Slug tạo bằng `unique_slug()`. Ảnh `upload_image(..., 'uploads/categories')`, thay ảnh hoặc tick "xóa ảnh" (`remove_image`) thì xóa file cũ. Chặn xóa khi còn danh mục con hoặc sản phẩm, báo rõ lý do (khóa ngoại `RESTRICT` vẫn là lớp chặn cuối) |
| Mã giảm giá `Admin\CouponController` | `resource` trừ `show` | Danh sách kèm số đơn đã dùng mỗi mã (`GROUP BY coupon_id`). `checkValue()`: phần trăm không quá 100, số tiền từ 1.000₫. `couponData()`: mã viết hoa, loại số tiền thì bỏ "giảm tối đa", ngày bắt đầu từ 00:00:00 và hết hạn tới 23:59:59. Số lượt tối đa không nhỏ hơn số lượt đã dùng (`min:` + `used_count` trong `CouponRequest`). Ô "Giảm tối đa" ẩn hiện bằng `onchange="document.getElementById('maxDiscountField').hidden = this.value !== 'percent'"`. `used_count` không có trong form, chỉ `OrderService` được đổi |
| Đánh giá `Admin\ReviewController` | `index`, `destroy` + `toggle` | JOIN `products`, `users`, `select('reviews.*')` để tìm theo tên sản phẩm, tên khách, nội dung; lọc đang hiện, đã ẩn, số sao. `toggle` đảo `is_visible` bằng gán trực tiếp rồi `save()` vì cột này không nằm trong `$fillable` |
| Liên hệ `Admin\ContactController` | `index`, `show`, `destroy` + `read` | Lọc chưa đọc, đã đọc; tin chưa đọc lên đầu (`orderBy('is_read')`); nút "Đánh dấu đã đọc" gọi `markRead()`; trang chi tiết in nội dung bằng `{!! nl2br(e($contact->message)) !!}`: `e()` escape trước rồi `nl2br()` mới đổi xuống dòng thành `<br>`, nên khách không chèn được mã HTML |
| Khách hàng `Admin\UserController` | `index`, `show` + `toggle` | Xem [Luồng 18](#luong-18) |

**Test:** không có test tự động (dự án chỉ giữ 8 test của đề bài). Kiểm tra tay: chọn danh mục con làm cha; xóa danh mục còn sản phẩm; sửa mã giảm giá đã dùng 3 lượt với số lượt tối đa 2.
**Vấn đáp:** [câu 5](07-cau-hoi-van-dap.md).

---

<a id="luong-17"></a>
## Luồng 17. Quản lý đơn hàng: lọc, đổi trạng thái, xác nhận thanh toán, in ★

**Mục tiêu:** đơn chỉ đi đúng luồng Chờ xác nhận › Đã xác nhận › Đang giao › Hoàn thành, hoặc bị hủy khi hàng chưa rời kho. Luồng được kiểm tra ở **server**, ẩn nút trên giao diện chỉ để dễ dùng.

```mermaid
sequenceDiagram
    actor A as Quản trị viên
    participant V as admin/orders/show
    participant C as Admin OrderController
    participant R as UpdateOrderStatusRequest
    participant S as OrderService
    participant DB as MySQL
    V->>V: Chỉ hiện nút cho các trạng thái trong Order::NEXT_STATUSES
    A->>V: Bấm Đang giao, confirm() hỏi lại
    V->>C: PATCH /admin/orders/{id}/status (status=shipping)
    C->>R: status thuộc 5 trạng thái, chọn hủy thì bắt buộc ghi lý do
    C->>S: changeStatus(order, next, reason) trong try
    alt Chuyển sang Đã hủy
        S->>DB: cancel(): khóa đơn, cộng lại tồn kho, trả lượt mã giảm giá
    else Trạng thái khác
        S->>DB: transaction: đọc lại đơn FOR UPDATE (khóa dòng)
        S->>S: canChangeTo(next), sai luồng thì throw Exception
        S->>S: chuyển khoản chưa nhận tiền (waitingForTransfer) thì throw Exception
        S->>DB: UPDATE orders SET status (đơn COD Hoàn thành thì is_paid = 1)
    end
    C-->>A: back() kèm thông báo, lỗi hiện ở hộp x-alert đầu trang
```

| Bước | File · hàm | Làm gì | TV |
|---|---|---|---|
| 1 | `GET /admin/orders` · `Admin\OrderController::index` | Lọc theo trạng thái, phương thức thanh toán (phải là khóa của `Order::STATUSES`, `Order::PAYMENT_METHODS`), mã đơn `LIKE`, khoảng ngày (`preg_match` đúng dạng `YYYY-MM-DD`, so với `00:00:00` của ngày đầu và `23:59:59` của ngày cuối); số đơn từng tab bằng **một** câu `GROUP BY status`; 15 đơn mỗi trang. Bấm tab trạng thái vẫn giữ các bộ lọc khác | TV4 |
| 2 | `GET /admin/orders/{order}` · `show()` | Route tìm đơn theo **id** (phía khách tìm theo mã đơn). View dùng lại `client/account/orders/_timeline` và `_totals` của TV3; chỉ hiện nút cho các bước trong `Order::NEXT_STATUSES[$order->status]`, riêng đơn chuyển khoản chưa nhận tiền thì thay các nút bằng câu nhắc đối chiếu sao kê; form hủy có ô lý do, hộp `confirm()` nhắc hoàn tiền nếu khách đã thanh toán; khung Thanh toán hiện cảnh báo "cần hoàn tiền" khi `needsRefund()`; `$errors->first()` hiện ở `<x-alert>` đầu trang | TV4 |
| 3 | `PATCH /admin/orders/{order}/status` · `UpdateOrderStatusRequest` | Chỉ kiểm tra giá trị: `status` thuộc `in:pending,confirmed,shipping,completed,cancelled`; `cancelled_reason` có rule `required_if:status,cancelled`, thiếu thì "Hủy đơn cần ghi lý do để khách nắm được." | TV4 |
| 4 | `Admin\OrderController::updateStatus` › `OrderService::changeStatus()` | Hủy thì gọi `cancel()` của [Luồng 8](#luong-8) với tham số thứ 3 là `false`: quản trị hủy được cả đơn đã xác nhận, `canChangeTo('cancelled')` vẫn chặn đơn đang giao; có hoàn kho và trả lượt mã. Trạng thái khác: trong `DB::transaction()` đọc lại đơn bằng `lockForUpdate()`; `canChangeTo()` sai thì `throw new Exception('Không thể chuyển đơn từ “...” sang “...”.')`; đơn chuyển khoản chưa nhận tiền thì `throw` "Đơn ... chọn chuyển khoản nhưng Bloomie chưa nhận được tiền..."; controller `catch` rồi `back()->withErrors(['status' => ...])`. Chỉ đơn **COD** chuyển sang Hoàn thành mới đặt `is_paid = true` vì shipper đã thu tiền. Hủy đơn đã thanh toán thì câu thông báo thêm "nhớ hoàn tiền cho khách" | TV4 bổ sung vào file của TV3 |
| 5 | `PATCH /admin/orders/{order}/paid` · `markPaid()` › `OrderService::markPaid()` | Quản trị đối chiếu sao kê (nội dung chuyển khoản là mã đơn) rồi xác nhận. Trong transaction đọc lại đơn bằng `lockForUpdate()`, từ chối đơn đã hủy hoặc đã đánh dấu từ trước; lỗi hiện qua `withErrors(['is_paid' => ...])` | TV4 |
| 6 | Hỏi lại trước khi gửi | Các form đổi trạng thái, hủy, xác nhận thanh toán đều có `onsubmit="return confirm('...')"` | TV4 |
| 7 | `GET /admin/orders/{order}/in` · `print()` › `admin/orders/print` | Trang hóa đơn riêng, không dùng `layouts.admin`; nút "In hóa đơn" `onclick="window.print()"`, khối `@media print` trong `admin.css` ẩn nút, bỏ màu nền, vừa khổ A4 | TV4 |

**Test:** `Admin/OrderControllerTest`: `test_rejects_skipping_a_step_in_the_flow` (đơn chờ xác nhận gửi `status=shipping`: lỗi "Không thể chuyển đơn từ “Chờ xác nhận” sang “Đang giao”.", đơn vẫn `pending`), `test_rejects_moving_completed_order_backwards` (đơn hoàn thành gửi `status=pending` bị từ chối, vẫn `completed`).
**Vấn đáp:** [câu 15, 19](07-cau-hoi-van-dap.md).
**Dễ nhầm:** đổi trạng thái và xác nhận thanh toán cũng khóa dòng đơn như hủy đơn, để khách hủy đúng lúc admin bấm xác nhận thì bên đến sau kiểm tra trên trạng thái mới nhất (câu 19, phần hỏi thêm). Đơn chuyển khoản phải "Đánh dấu đã thanh toán" trước rồi mới xác nhận được. Luồng trạng thái khai báo một chỗ trong hằng `Order::NEXT_STATUSES`; view và service cùng đọc hằng này.

---

<a id="luong-18"></a>
## Luồng 18. Khóa tài khoản khách ★

**Mục tiêu:** quản trị viên bấm khóa thì khách đang đăng nhập bị đăng xuất ngay ở lần tải trang kế tiếp, kể cả khi đang dùng "Ghi nhớ đăng nhập", và không đăng nhập lại được.

```mermaid
sequenceDiagram
    actor A as Quản trị viên
    actor K as Khách đang đăng nhập
    participant U as Admin UserController
    participant M as EnsureUserIsActive
    participant L as LoginController
    participant DB as MySQL
    A->>U: PATCH /admin/users/{id}/toggle (sau confirm)
    U->>U: Là quản trị viên thì từ chối
    U->>DB: UPDATE users SET is_active = 0
    K->>M: Request kế tiếp, trang bất kỳ
    M->>DB: Đọc lại user của phiên, thấy is_active = 0
    M->>M: Auth::logout, xóa session, đổi CSRF token
    alt Request gửi bằng fetch của cart.js
        M-->>K: 401 JSON kèm câu tài khoản đã bị khóa
    else Trang thường
        M-->>K: Chuyển tới /dang-nhap kèm thông báo lỗi
    end
    K->>L: Thử đăng nhập lại
    L-->>K: Auth::attempt đúng nhưng is_active = 0, đăng xuất ngay, báo lỗi
```

| Bước | File · hàm | Làm gì | TV |
|---|---|---|---|
| 1 | `GET /admin/users` · `Admin\UserController::index` | Chỉ liệt kê `role = 'customer'`; tìm theo họ tên, email, số điện thoại bằng `whereRaw` với dấu `?`; lọc đang hoạt động, đã khóa. Số đơn và tổng chi tiêu (đơn hoàn thành) của các khách trên trang bằng 2 câu `DB::table('orders')`, `whereIn('user_id', ...)`, `GROUP BY user_id` | TV4 |
| 2 | `GET /admin/users/{user}` · `show()` | Lịch sử mua 10 đơn mỗi trang, số đơn theo từng trạng thái (một câu `GROUP BY`), tổng chi tiêu đơn hoàn thành | TV4 |
| 3 | `admin/users/_toggle.blade.php` | Form `PATCH` có `onsubmit="return confirm('...')"` nói rõ hậu quả "Khách sẽ bị đăng xuất và không đăng nhập lại được."; câu hỏi đi qua `addslashes()` | TV4 |
| 4 | `PATCH /admin/users/{user}/toggle` · `toggle()` | Từ chối khóa tài khoản quản trị viên (tránh tự khóa mình); đảo `is_active` bằng gán trực tiếp rồi `save()` vì cột này không nằm trong `$fillable`; thông báo "Khách sẽ bị đăng xuất ở lần tải trang kế tiếp." | TV4 |
| 5 | `bootstrap/app.php` | `$middleware->web(append: [EnsureUserIsActive::class])`: middleware chạy ở **mọi** request của nhóm web, sau khi session đã khởi động | TV1 |
| 6 | `EnsureUserIsActive::handle()` | Mỗi request Laravel đọc lại user từ CSDL. User bị khóa: `Auth::logout()`, `invalidate()`, `regenerateToken()`; request có `expectsJson()` (fetch của `cart.js`) nhận JSON 401 `{message}` và `cart.js` in câu này dưới nút; trang thường chuyển về `/dang-nhap` kèm flash `error` là `__('auth.inactive')` trong `lang/vi/auth.php` | TV1 |
| 7 | `LoginController::store` | Đăng nhập lại: `Auth::attempt()` đúng mật khẩu nhưng `is_active` là `false` thì `Auth::logout()` ngay và báo lỗi dưới ô email ([Luồng 12](#luong-12)) | TV1 |

**Test:** không có test tự động (dự án chỉ giữ 8 test của đề bài). Kiểm tra tay bằng 2 trình duyệt: một bên đăng nhập `khach@bloomie.test`, bên kia quản trị khóa tài khoản đó, rồi bên khách tải lại trang; nhớ mở khóa lại sau khi thử.
**Vấn đáp:** [câu 3, 4](07-cau-hoi-van-dap.md) và mục "Ngoài 21 câu" (khóa tài khoản khách thì khách đang đăng nhập bị gì).

---

<a id="luong-19"></a>
## Luồng 19. Xử lý lỗi và thông báo

Request thường nhận trang lỗi thiết kế riêng trong `resources/views/errors`; request gửi bằng `fetch` có header `Accept: application/json` (của `cart.js`) được Laravel tự trả lỗi dạng JSON. `bootstrap/app.php` không cần cấu hình thêm, phần `withExceptions` để trống.

| Tình huống | Trang thường | Request `fetch` kèm `Accept: application/json` | Nơi phát sinh |
|---|---|---|---|
| Dữ liệu sai (422) | Quay lại form kèm `$errors` và giá trị cũ; `<x-input>`, `@error` hiện lỗi dưới từng ô | JSON `{message, errors}`, `cart.js` in `message` | Form Request, `$request->validate()` |
| Lỗi nghiệp vụ | Controller `catch (Exception $e)` rồi `back()->withErrors([...])` hoặc `back()->with('error', ...)` | JSON 422 `{message}` (riêng `CartController::store`) | `CartService`, `OrderService` báo bằng `throw new Exception('...')` |
| Chưa đăng nhập | Chuyển tới `/dang-nhap`, ghi nhớ trang định vào | JSON 401 | Middleware `auth`, `redirectGuestsTo()` trong `bootstrap/app.php` |
| Tài khoản bị khóa | Chuyển tới `/dang-nhap` kèm flash `error` | JSON 401 `{message}` | `EnsureUserIsActive` ([Luồng 18](#luong-18)) |
| Không có quyền (403) | `errors/403`: hiện lý do truyền vào `abort(403, '...')`; câu mặc định tiếng Anh hoặc rỗng thì thay bằng câu tiếng Việt | JSON 403 | `EnsureUserIsAdmin`, `abort_unless($request->user()->can(...), 403)` |
| Không tìm thấy (404) | `errors/404` | JSON 404 | Route model binding, `findOrFail()`, `abort_unless($product->is_active, 404)` |
| Form hết hạn (419) | `errors/419` có nút quay lại trang trước | `cart.js` tự đổi thành câu "Phiên làm việc đã hết hạn..." | Thiếu hoặc sai CSRF token |
| Gửi quá nhiều (429) | `errors/429` đọc header `Retry-After` để nói số giây phải chờ | JSON 429 | Middleware `throttle` |
| Lỗi server (500) | `errors/500`, chỉ khi `APP_DEBUG=false`; lúc phát triển Laravel hiện trang báo lỗi chi tiết | JSON 500 | Lỗi chưa lường trước |

| Bước | File · hàm | Làm gì | TV |
|---|---|---|---|
| 1 | `errors/layout.blade.php` | Khung chung của 5 trang lỗi. **Không** kế thừa `layouts.app` vì layout đó truy vấn CSDL (menu danh mục): trang 500 phải hiện được cả khi CSDL đang hỏng | TV1 |
| 2 | Controller · `->with('success', '...')` | Thông báo một lần (flash) lưu trong session cho request kế tiếp; ngoài `success` còn có `error`, `warning`, `info` | Cả nhóm |
| 3 | `partials/flash.blade.php` (được `@include` trong `layouts/app` và `layouts/admin`) | Duyệt mảng loại thông báo › màu Bootstrap (`error` thành `danger`); có `session($type)` thì in hộp `alert alert-{màu} alert-dismissible fade show`, nút X đóng nhờ `data-bs-dismiss="alert"`; `{{ }}` tự escape nội dung. Giống bài flash của Lab 7 | TV1 |
| 4 | `components/alert.blade.php` · `<x-alert>` | Hộp thông báo đặt trong trang, VD lỗi `cart` ở trang thanh toán, `notices` của giỏ, lỗi đổi trạng thái đơn, cảnh báo ở trang Sao lưu; cùng 4 loại `success`, `error`, `warning`, `info` | TV1 |
| 5 | Hỏi lại trước thao tác khó hoàn tác | Form xóa, hủy, khóa, phục hồi dùng `onsubmit="return confirm('...')"` của trình duyệt; không có hộp xác nhận hay toast tự dựng | Cả nhóm |

**Test:** `Admin/DashboardControllerTest::test_customer_gets_403_on_admin_dashboard` (403) · các test có `assertSessionHasErrors` trong `Client/CheckoutControllerTest`, `Admin/OrderControllerTest` chứng minh lỗi nghiệp vụ quay lại kèm `$errors`. Trang lỗi xem tay: mở `/san-pham/khong-co` (404), gửi form liên hệ 6 lần trong 1 phút (429).
**Vấn đáp:** [câu 3, 4, 5](07-cau-hoi-van-dap.md).

---

<a id="luong-20"></a>
## Luồng 20. Dữ liệu mẫu, sao lưu và phục hồi ★

**Mục tiêu:** mọi máy trong nhóm có **cùng** một bộ dữ liệu bằng cách Import file `database/bloomie.sql`; quản trị viên tự sao lưu, tải về, phục hồi dữ liệu ngay trên trang quản trị (đề cương mục 3.1.4); migration và seeder kiểu Lab 6 vẫn chạy được trên CSDL thử.

```mermaid
sequenceDiagram
    actor A as Quản trị viên
    participant B as BackupController
    participant F as storage/app/private/backups
    participant DB as MySQL
    A->>B: POST /admin/sao-luu (Tạo bản sao lưu ngay)
    B->>DB: SHOW TABLES
    loop Mỗi bảng
        B->>DB: SHOW CREATE TABLE, SELECT *
        B->>F: Ghi DROP TABLE IF EXISTS, CREATE TABLE, INSERT từng dòng
    end
    B-->>A: Thông báo đã tạo bloomie-ngày-giờ.sql
    A->>B: POST /admin/sao-luu/{file}/phuc-hoi (sau confirm)
    B->>B: File không có CREATE TABLE thì từ chối
    B->>F: Tự sao lưu dữ liệu hiện tại thành truoc-phuc-hoi-ngày-giờ.sql
    loop Mỗi câu lệnh, dòng kết thúc bằng dấu chấm phẩy
        B->>DB: DB::unprepared(câu lệnh)
    end
    B-->>A: Đã phục hồi N câu lệnh, hoặc báo câu lệnh lỗi đầu tiên
```

| Bước | File · hàm | Làm gì | TV |
|---|---|---|---|
| 1 | `database/bloomie.sql` | Dữ liệu mẫu chính thức, xuất bằng `mysqldump`: 19 bảng, kể cả bảng `migrations` nên không cần chạy `php artisan migrate`; chỉ có `DROP TABLE IF EXISTS`, `CREATE TABLE`, `INSERT`, không có `CREATE DATABASE`, `USE`. Cách nạp: tạo CSDL `websitethoitrang` bảng mã `utf8mb4_unicode_ci`, chọn CSDL đó rồi Import bằng phpMyAdmin, HeidiSQL, hoặc chạy `mysql -u root --default-character-set=utf8mb4 websitethoitrang -e "source database/bloomie.sql"` tại thư mục dự án | TV1 |
| 2 | Nội dung `bloomie.sql` | Tài khoản `admin@bloomie.test`, `khach@bloomie.test` (mật khẩu `12345678`) và 9 khách khác; 8 danh mục gốc, 23 danh mục con; 40 sản phẩm, 286 biến thể, 128 ảnh; 49 đơn đủ mọi trạng thái; 30 đánh giá; mã `BLOOMIE10`, `FREESHIP`, `SUMMER50K`. Ngày tháng cố định theo ngày xuất file (16/10/2026); câu SQL dời ngày cho khớp hôm nay nằm ở mục "Tài khoản và dữ liệu mẫu" của `README.md` | TV1 |
| 3 | `database/migrations/*` | Dùng cho `php artisan migrate:fresh --seed` trên CSDL **thử** (không chạy vào CSDL nhóm đang dùng khi chưa hỏi): 3 file mặc định của Laravel (users, cache, jobs) rồi 10 file bảng nghiệp vụ theo thứ tự khóa ngoại. Cột và khóa ngoại từng bảng xem ở [`docs/01`](01-giai-doan-1-csdl.md) | TV1 |
| 4 | `DatabaseSeeder::run()` | `$this->call([...])` 8 seeder theo thứ tự bảng được tham chiếu trước: `UserSeeder`, `CategorySeeder`, `ProductSeeder`, `CouponSeeder`, `OrderSeeder`, `ReviewSeeder`, `WishlistSeeder`, `ContactSeeder`. Dữ liệu sinh ngẫu nhiên nên mỗi lần chạy số đơn, số đánh giá hơi khác `bloomie.sql` | TV1 |
| 5 | Các seeder | Viết kiểu Lab 6 bằng `Model::create()`, `factory()`, `DB::table('wishlists')->insert()`; cột không nằm trong `$fillable` (`role`, `status`, `is_paid`, `is_visible`, `created_at`...) gán trực tiếp rồi `save()`. Slug danh mục viết tay; ảnh sản phẩm dùng link picsum; đơn rải đều 6 tháng cho biểu đồ, khách demo có đơn đủ trạng thái; đánh giá chỉ tạo cho sản phẩm thuộc đơn hoàn thành, đúng quy tắc của `ReviewPolicy` | TV1 |
| 6 | Menu "Sao lưu dữ liệu" · `GET /admin/sao-luu` · `Admin\BackupController::index` | `glob()` các file `.sql` trong `storage/app/private/backups` (không mở được từ trình duyệt, không đưa lên Git), lấy tên, dung lượng, thời gian, `usort` mới nhất trước; view `admin/backups/index` gồm form tạo bản sao lưu, form tải file lên, hộp cảnh báo và bảng file có nút Tải về, Phục hồi, Xóa | TV4 |
| 7 | `POST /admin/sao-luu` · `store()` › hàm riêng `createBackup('bloomie')` | Như bài ghi file của Lab 1: `fopen`; `SET time_zone = '+00:00'` để giờ không lệch khi phục hồi ở máy khác; ghi `SET NAMES utf8mb4`, `SET FOREIGN_KEY_CHECKS = 0`; với mỗi bảng của `SHOW TABLES`: `DROP TABLE IF EXISTS`, kết quả `SHOW CREATE TABLE`, một câu `INSERT` có đủ tên cột cho mỗi dòng, giá trị qua `DB::getPdo()->quote()`, rỗng thì `NULL`; cuối file bật lại khóa ngoại; `fclose` | TV4 |
| 8 | `POST /admin/sao-luu/tai-len` · `upload()` | `$request->validate()`: bắt buộc, `file`, `extensions:sql`, tối đa 20MB, câu báo lỗi tiếng Việt; lưu bằng `move()` với tên mới `tai-len-ngày-giờ.sql`. File chỉ được thêm vào danh sách, chưa thay dữ liệu | TV4 |
| 9 | `GET /admin/sao-luu/{file}` · `download()`; `DELETE` · `destroy()` | Route ràng buộc `where('file', '[A-Za-z0-9_-]+\.sql')` nên tên file không chứa được `../`; hàm riêng `backupPath()` còn `abort_unless(file_exists(...), 404)`. Tải về bằng `response()->download()`, xóa bằng `unlink()` | TV4 |
| 10 | `POST /admin/sao-luu/{file}/phuc-hoi` · `restore()` | Form có `confirm()`. File không có `CREATE TABLE` thì từ chối. Tự tạo bản `truoc-phuc-hoi-...` trước, vì `DROP TABLE` không hoàn tác được bằng transaction. Đọc `file()` từng dòng, bỏ dòng trống và chú thích `--` nằm giữa các câu, gom tới khi dòng kết thúc bằng `;` thì chạy `DB::unprepared()`; câu nào lỗi thì dừng, báo số thứ tự câu lệnh và tên file `truoc-phuc-hoi-...` để quay lại | TV4 |

**Test:** không có test tự động: dự án chỉ giữ 8 test của đề bài, và test chạy SQLite nên không có `SHOW TABLES`, `SHOW CREATE TABLE`. Lượt thử sao lưu, phục hồi trên CSDL MySQL tạm ghi ở [`docs/12`](12-giai-doan-8-don-gian-hoa.md), mục 8. Kiểm tra tay: Import `bloomie.sql` vào CSDL trống rồi đăng nhập 2 tài khoản demo; trên trang Sao lưu: tạo bản sao lưu, tải về, mở file xem đủ `CREATE TABLE`, `INSERT`.
**Vấn đáp:** [câu 1, 21](07-cau-hoi-van-dap.md).
**Dễ nhầm:** Phục hồi thay **toàn bộ** dữ liệu hiện tại, kể cả bảng `users`; nếu file không có tài khoản quản trị đang dùng thì bị đăng xuất ở lần tải trang kế tiếp (trang Sao lưu có ghi cảnh báo này). Bản sao lưu chỉ nằm trên máy chạy web, muốn giữ lâu thì bấm Tải về cất ra ngoài.

---

<a id="luong-21"></a>
## Luồng 21. Kiểm thử tự động: 8 test của đề bài

| Bước | File · hàm | Làm gì | TV |
|---|---|---|---|
| 1 | `php artisan test --compact` › `phpunit.xml` | Chỉ một bộ test `Feature`. Test chạy trên SQLite trong bộ nhớ (`DB_CONNECTION=sqlite`, `DB_DATABASE=:memory:`), session và cache dạng mảng, `BCRYPT_ROUNDS=4` cho nhanh. Ba biến `APP_CONFIG_CACHE`, `APP_ROUTES_CACHE`, `APP_EVENTS_CACHE` trỏ tới file không tồn tại: nếu test đọc cấu hình đã cache thì sẽ dùng MySQL thật và xóa sạch dữ liệu | TV1 |
| 2 | Trait `RefreshDatabase` trong từng lớp test | Tạo bảng một lần cho cả lượt chạy, mỗi test chạy trong transaction rồi hoàn tác, nên các test không ảnh hưởng nhau; `tests/TestCase.php` để trống | TV1 |
| 3 | Mẫu một test | Factory tạo dữ liệu (`User::factory()->admin()`, `Order::factory()->completed()`, `OrderItem::factory()->forVariant()`) › `actingAs($user)`, `withSession(['cart' => [...]])` › gửi `get()`, `post()`, `patch()` › kiểm tra `assertRedirect`, `assertStatus`, `assertSessionHasErrors`, `assertDatabaseHas`, `fresh()` đọc lại tồn kho | Cả nhóm |

8 test nằm trong `tests/Feature/Http/Controllers`, mỗi file trùng tên controller được kiểm tra:

| # | File · test | Chứng minh | Luồng |
|---|---|---|---|
| 1 | `Client/HomeControllerTest` · `test_home_page_returns_200_and_lists_new_arrivals` | Trang chủ mã 200, có tên và link sản phẩm mới | [1](#luong-1) |
| 2 | `Client/CheckoutControllerTest` · `test_guest_is_redirected_to_login` | Chưa đăng nhập mở `/thanh-toan` bị chuyển tới `/dang-nhap` | [7](#luong-7), [12](#luong-12) |
| 3 | `Client/CheckoutControllerTest` · `test_places_order_decrements_stock_and_clears_cart` | Tạo đơn và dòng đơn đúng tiền, đúng dữ liệu chụp lại; tồn kho 5 còn 3; giỏ bị xóa | [7](#luong-7) |
| 4 | `Client/CheckoutControllerTest` · `test_rejects_quantity_above_stock_without_creating_order` | Mua 2 khi kho còn 1: báo lỗi `cart`, không tạo đơn, kho giữ nguyên | [7](#luong-7) |
| 5 | `Client/OrderControllerTest` · `test_cancelling_pending_order_restores_stock_and_coupon_usage` | Hủy đơn chờ xác nhận: hoàn kho, trả lượt dùng mã | [8](#luong-8) |
| 6 | `Admin/OrderControllerTest` · `test_rejects_skipping_a_step_in_the_flow` | Chờ xác nhận không nhảy thẳng sang Đang giao | [17](#luong-17) |
| 7 | `Admin/OrderControllerTest` · `test_rejects_moving_completed_order_backwards` | Đơn hoàn thành không quay lùi | [17](#luong-17) |
| 8 | `Admin/DashboardControllerTest` · `test_customer_gets_403_on_admin_dashboard` | Khách hàng vào `/admin` nhận 403 | [14](#luong-14) |

**Giới hạn cần nói rõ khi vấn đáp:** SQLite không có khóa dòng nên `lockForUpdate()` của [Luồng 7](#luong-7) được kiểm thủ công bằng 2 tiến trình trên MySQL ([`docs/04`](04-giai-doan-4-mua-hang.md), mục 8). JavaScript (`search.js`, `cart.js`, đồng hồ đếm ngược, Chart.js) không có test tự động, được kiểm tra tay trên trình duyệt. Các luồng chính còn được chạy thử trên CSDL MySQL tạm ở Giai đoạn 8 ([`docs/12`](12-giai-doan-8-don-gian-hoa.md), mục 8).

Lệnh hay dùng:

```bash
php artisan test --compact                                   # chạy cả 8 test
php artisan test --compact tests/Feature/Http/Controllers/Client/CheckoutControllerTest.php
php artisan test --compact --filter=test_places_order_decrements_stock_and_clears_cart
```

**Vấn đáp:** mục "Ngoài 21 câu" của [`07-cau-hoi-van-dap.md`](07-cau-hoi-van-dap.md) (làm sao biết dự án không lỗi).
