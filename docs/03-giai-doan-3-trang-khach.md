# Giai đoạn 3 – Trang khách hàng

> **Tài liệu lịch sử.** File này ghi lại cách làm ở giai đoạn trên, trước khi đồ án được đơn giản hóa ở Giai đoạn 8 (16/10/2026).
> Nhiều kỹ thuật nhắc tới bên dưới đã bỏ hoặc được viết lại ở mức kiến thức đã học (Lab 1 đến Lab 7). Code hiện tại xem
> [docs/08](08-doc-hieu-tong-quan.md) tới [docs/11](11-doc-hieu-file-giao-dien.md); danh sách thay đổi và lý do xem
> [docs/12](12-giai-doan-8-don-gian-hoa.md).

> Trang chủ đầy đủ, danh sách sản phẩm lọc bằng AJAX, trang danh mục, chi tiết sản phẩm, xem nhanh,
> tìm kiếm gợi ý, giới thiệu, hướng dẫn chọn size, liên hệ. Người phụ trách chính: **TV2**.
> Kiểm tra bằng request HTTP thật, Chrome headless và đếm truy vấn CSDL từng trang.

## 1. Danh sách file theo thành viên

| Thành viên | File |
|---|---|
| **TV2** (tạo mới) | `app/Services/ProductCatalogService.php` · `app/Http/Controllers/Client/HomeController.php`, `ProductController.php`, `SearchController.php`, `ContactController.php`, `PageController.php` · `app/Http/Requests/Client/ProductFilterRequest.php`, `ContactRequest.php` · `app/Http/Resources/ProductSuggestionResource.php` · `config/home.php` · `resources/views/client/home.blade.php` (thay trang chủ tạm) · `client/products/index`, `_filters`, `_results`, `show`, `_variant-picker`, `_quick-view` · `client/pages/about`, `size-guide` · `client/contact` · `partials/search-overlay`, `quick-view-modal`, `size-table` · `components/product-card`, `rating-stars`, `breadcrumb` · `public/js/product.js`, `filters.js`, `search.js`, `home.js` |
| **TV2** (bổ sung vào file có sẵn) | `app/Models/Product.php` (hằng `FINAL_PRICE_SQL`, scope `withSoldQuantity`, `defaultColor()`, `quickAddVariants()`, `isInStock()`) · `app/Models/Category.php` (quan hệ `childProducts`) · `app/helpers.php` (`wishlist_product_ids`) · `config/shop.php` (`size_chart`, `team`) · `layouts/app.blade.php` (nạp ô tìm kiếm, modal xem nhanh, 3 file JS) · `partials/motion-boot` (class `has-js`) · `public/css/app.css` (mục 20 đến 28) · `public/js/app.js` (`fetchJson` nhận `signal`), `motion.js` |
| **TV1** (duyệt) | `routes/web.php`: TV2 thêm 11 route của giai đoạn này trong nhánh `feature/tv2-trang-khach`, TV1 duyệt Pull Request vì file dùng chung |
| **TV3** | Chưa có file. Nhận các "hợp đồng" ở mục 6 để nối giỏ hàng, yêu thích, đánh giá ở GĐ4 |
| **TV4** | Chưa có file. Bảng `contacts` đã có dữ liệu thật từ form liên hệ cho trang quản trị GĐ5 |

## 2. Luồng lọc sản phẩm bằng AJAX

```mermaid
sequenceDiagram
    actor K as Khách
    participant F as filters.js
    participant API as GET /api/san-pham/loc
    participant RQ as ProductFilterRequest
    participant S as ProductCatalogService
    K->>F: Tick size M, chọn giá 300.000₫ đến 500.000₫
    F->>F: Chờ 200 ms gom các thao tác liên tiếp, hủy request cũ (AbortController)
    F->>F: Hiện 8 khung xương tông hồng, aria-busy="true"
    F->>API: ?price=300-500&sizes[]=M (kèm X-Requested-With)
    API->>RQ: Làm sạch tham số: giá trị lạ bị bỏ, không báo lỗi
    RQ->>S: paginate(filters, category)
    S->>S: whereHas variants: CÙNG một biến thể còn hàng thỏa size và màu
    S-->>API: 12 sản phẩm + tổng số
    API-->>F: JSON { html, total, title }
    F->>F: Thay lưới, history.pushState đổi URL, chạy hiệu ứng hiện lần lượt
    K->>F: Bấm Back
    F->>API: Tải lại theo URL cũ (sự kiện popstate)
```

**Đổi danh mục** thì chuyển hẳn sang `/danh-muc/{slug}` vì tiêu đề, breadcrumb và thẻ meta đều khác. Đường dẫn cũ `/san-pham?category=ao` được chuyển hướng về `/danh-muc/ao`, giữ các tham số còn lại, bỏ `page`.

## 3. Tham số trên URL

| Tham số | Giá trị hợp lệ | Ghi chú |
|---|---|---|
| `q` | Chuỗi tối đa 100 ký tự | Tìm theo tên, gõ không dấu vẫn ra (mục 4) |
| `category` | Slug danh mục | Chỉ dùng cho API; trang thường chuyển hướng về `/danh-muc/{slug}` |
| `price` | `under-300`, `300-500`, `500-800`, `over-800` | So với giá khách thực trả (giá sale nếu đang giảm) |
| `sizes[]` | `S`, `M`, `L`, `XL`, `Free` | Chọn nhiều |
| `colors[]` | Tên màu, VD `Hồng phấn` | Chọn nhiều, tối đa 20 |
| `sale` | `1` | Chỉ sản phẩm đang giảm giá |
| `sort` | `newest` (mặc định), `best_selling`, `price_asc`, `price_desc` | Sắp xếp phụ theo id để sản phẩm cùng giá không đổi chỗ giữa các trang |
| `page` | Số trang | 12 sản phẩm mỗi trang (`config/shop.php`) |

Giá trị sai như `?sort=abc&price=xyz` bị bỏ qua và trang vẫn mở bình thường. **VÌ SAO:** nếu báo lỗi validation, Laravel chuyển hướng về trang trước, mà trang trước lại chính là URL đó nên có thể lặp chuyển hướng mãi.

## 4. Tìm kiếm

- **Gợi ý khi gõ:** chờ 300 ms sau phím cuối, từ 2 ký tự trở lên mới gọi `/api/tim-kiem/goi-y`, tối đa 6 gợi ý. Tên **bắt đầu** bằng từ khóa xếp trước tên chỉ **chứa** từ khóa. Kết quả được dựng bằng DOM (`textContent`), không ghép chuỗi HTML, nên tên sản phẩm có ký tự lạ cũng không chèn được mã.
- **Gõ không dấu:** collation `utf8mb4_unicode_ci` đã coi `a = á = â = ạ`, nhưng lại coi `d` và `đ` là hai chữ khác nhau, nên "dam lua" không ra "Đầm lụa". `ProductCatalogService` thử thêm các cách viết đổi `d` thành `đ`, tối đa 3 chữ `d` đầu tiên, tức nhiều nhất 8 điều kiện `LIKE` nối bằng `OR`.

  ```sql
  WHERE is_active = 1 AND (products.name LIKE '%dam lua%' OR products.name LIKE '%đam lua%')
  ```

  **VÌ SAO không đổi collation sang `utf8mb4_0900_ai_ci`:** MariaDB (một số bản Laragon và XAMPP dùng) không có collation này, máy thành viên khác sẽ lỗi khi chạy migrate.
- **Ký tự đại diện:** `%` và `_` trong từ khóa được escape, gõ "50%" là tìm đúng chuỗi "50%".

## 5. Trang chủ: khối nội dung và nơi sửa

| Khối | Nguồn dữ liệu | Sửa ở đâu |
|---|---|---|
| Hero 3 slide, chuyển mờ, ảnh zoom chậm | `config/home.php` → `hero_slides` | Đổi chữ, link, ảnh trong config |
| Danh mục nổi bật | 5 danh mục gốc, đếm cả sản phẩm của danh mục con | Thứ tự theo cột `sort_order` (GĐ5 sửa trong admin) |
| Hàng mới về (carousel) | 10 sản phẩm mới nhất | Tự động |
| Shop the look | `config/home.php` → `lookbook`: 4 bộ phối, chấm hotspot gắn **slug** sản phẩm và tọa độ `x`, `y` theo % | Thêm chấm: `['product' => 'slug', 'x' => 40, 'y' => 30]`. Sản phẩm bị ẩn thì chấm tự biến mất |
| Flash sale | 4 sản phẩm giảm sâu nhất, đồng hồ đếm tới 23:59:59 hôm nay | Đặt `sale_price` trong admin (GĐ5) |
| Bán chạy nhất | Tổng số lượng trong các đơn **Hoàn thành** | Tự động |
| #BloomieGirls | `config/home.php` → `instagram` (6 ảnh) | Đổi ảnh, tên tài khoản trong config |

**Lookbook trên máy tính:** section được ghim, cuộn dọc kéo dải ảnh chạy ngang (GSAP ScrollTrigger, `scrub: 1`). Điện thoại và chế độ giảm chuyển động dùng thanh cuộn ngang thông thường có `scroll-snap`.

## 6. Hợp đồng cho TV3 (Giai đoạn 4)

Các nút đã có sẵn trên giao diện. TV3 chỉ cần định nghĩa hàm trong `cart.js` / `wishlist.js`, **không sửa** `product.js`. Khi chưa có hàm, bấm nút chỉ hiện toast "đang được hoàn thiện".

| Hàm TV3 cần viết | Được gọi khi | Dữ liệu nhận |
|---|---|---|
| `Bloomie.cart.add({ variantId, quantity, image, button })` | Bấm nút có `data-add-to-cart` (thẻ sản phẩm, xem nhanh, trang chi tiết) | Id biến thể đã chọn, số lượng, ảnh để bay vào giỏ, nút để bật trạng thái đang xử lý. Trả về Promise, ném lỗi kèm câu tiếng Việt |
| `Bloomie.wishlist.toggle({ productId, button })` | Bấm trái tim `data-wishlist-toggle` | Trả về Promise |

| Hàm đã có sẵn | Dùng để |
|---|---|
| `Bloomie.setWishlistState(productId, true/false)` | Tô hoặc bỏ tô **mọi** trái tim của sản phẩm trên trang |
| `Bloomie.setCartCount(n)` | Cập nhật số trên biểu tượng giỏ hàng, có hiệu ứng nảy |
| `Bloomie.initPickers(element)` | Gắn lại khung chọn màu/size cho HTML vừa chèn bằng AJAX |

Form viết đánh giá đặt ở chỗ comment `GĐ4 · TV3` cuối section `#reviews` trong `client/products/show.blade.php`. Route `POST /san-pham/{product:slug}/danh-gia` đã có trong bảng route của GĐ0.

## 7. Ảnh thật nên chuẩn bị

Chưa có file thì giao diện tự dùng ảnh picsum, có file là tự đổi, không cần sửa code.

| File | Vị trí hiển thị |
|---|---|
| `public/images/hero/hero-1.jpg`, `hero-2.jpg`, `hero-3.jpg` | 3 slide hero (ngang, khoảng 1920 × 1200) |
| `public/images/lookbook/look-1.jpg` đến `look-4.jpg` | 4 bộ phối Shop the look (dọc 4 : 5) |
| `public/images/instagram/ig-1.jpg` đến `ig-6.jpg` | Lưới #BloomieGirls (vuông) |
| `public/images/about/about-1.jpg` | Trang Giới thiệu (dọc 4 : 5) |
| `public/images/seed/...` | Ảnh sản phẩm, xem `docs/01-giai-doan-1-csdl.md` |

Hai ảnh `images/hero/editorial-1.jpg`, `editorial-2.jpg` của trang chủ tạm GĐ2 không còn dùng ở trang chủ. Riêng `editorial-2.jpg` vẫn minh họa hiệu ứng ở `/design-system`.

## 8. Hiệu năng

Số truy vấn CSDL mỗi trang, đo trên dữ liệu mẫu. Số này không tăng theo số sản phẩm vì mọi quan hệ đều được nạp sẵn (`with`), và `preventLazyLoading` báo lỗi ngay nếu ai lỡ gây N+1.

| Trang | Truy vấn |
|---|---|
| Trang chủ `/` | 15 |
| Danh sách `/san-pham`, kể cả khi tìm kiếm | 9 |
| Danh mục `/danh-muc/vay-dam` | 11 |
| Chi tiết sản phẩm | 17 |
| API lọc, xem nhanh, gợi ý tìm kiếm | 3 đến 4 |
| Giới thiệu, hướng dẫn size, liên hệ | 2 |

**Máy chạy chậm (mỗi trang hơn 1 giây):** PHP của Laragon chưa bật OPcache nên mỗi request phải biên dịch lại toàn bộ Laravel. Đo trên máy nhóm: route `/up` mất khoảng 1,1 giây khi tắt và 0,05 giây khi bật; API lọc giảm từ 1,4 giây xuống khoảng 0,15 giây. Cách bật: Laragon → Menu → PHP → `php.ini`, thêm 3 dòng dưới đây rồi Reload Apache.

```ini
zend_extension=opcache
opcache.enable=1
opcache.revalidate_freq=0
```

`revalidate_freq=0` để PHP kiểm tra file thay đổi ở mọi request, sửa code là thấy ngay.

## 9. Đã kiểm tra

- **HTTP giai đoạn 3:** 52/52 trường hợp đạt. Gồm 10 trang khách, 404 cho slug sai và sản phẩm bị ẩn (cả trang chi tiết lẫn API xem nhanh), tham số lọc sai không lỗi, chuyển hướng `?category=`, tìm "dam lua" ra "Đầm lụa", escape từ khóa chứa `<script>`, API lọc trả đúng tổng số, link phân trang giữ `sort` và không mang `category`, khối "Đã xem gần đây", form liên hệ chặn thiếu CSRF (419), chặn ô bẫy, báo lỗi tiếng Việt, chuẩn hóa email và số điện thoại, lần gửi thứ 6 trong 1 phút bị chặn (429).
- **HTTP giai đoạn 2 chạy lại:** 49/49 đạt, không ảnh hưởng phần xác thực.
- **Chrome headless:** không lỗi JavaScript. Swiper hero và carousel chạy; lookbook được ghim và chạy ngang đúng theo cuộn; hotspot mở thẻ sản phẩm; rê chuột thẻ hiện ảnh thứ 2 và thanh size; lọc AJAX, nút Back, phân trang AJAX, đổi lưới 4 cột; xem nhanh chọn size cập nhật tồn kho; size hết hàng bị khóa; phóng to ảnh theo con trỏ; JSON-LD `Product` và `BreadcrumbList`; gợi ý size 160 cm 52 kg ra size M; điện thoại 390 px không cuộn ngang và lookbook không ghim.
- **PHPUnit:** 2/2 đạt. **Pint:** đạt.
- **Lưu ý cho GĐ6:** test chạy trên SQLite trong bộ nhớ (`phpunit.xml`). SQLite phân biệt dấu khi `LIKE`, nên test tìm kiếm không dấu phải chạy trên MySQL hoặc dùng tên sản phẩm không dấu.
