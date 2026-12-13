# Phân công TV4 · Quản trị và thống kê

> Tài liệu này dành cho thành viên **TV4**. Bạn phụ trách toàn bộ trang quản trị `/admin`: trang Tổng quan có biểu đồ, các trang quản lý dữ liệu và trang Sao lưu dữ liệu.
> File gom lại mọi việc bạn đã làm: nằm ở file nào, chạy ra sao, tự kiểm tra thế nào, cần ôn gì cho buổi vấn đáp, còn việc gì khi bàn giao.
> Code mô tả theo bản sau Giai đoạn 8, ngày 16/10/2026. Phần giải thích dài đã có trong bộ tài liệu đọc hiểu, ở đây chỉ tóm tắt rồi đặt link.
> Ba thành viên còn lại: [TV1 · Nền tảng và bảo mật](13-phan-cong-tv1-nen-tang-bao-mat.md), [TV2 · Giao diện và trải nghiệm khách](14-phan-cong-tv2-giao-dien-trai-nghiem.md), [TV3 · Nghiệp vụ mua hàng](15-phan-cong-tv3-nghiep-vu-mua-hang.md). Bức tranh chung của dự án xem [docs/08](08-doc-hieu-tong-quan.md).

## 1. Tóm tắt phần việc

Bạn làm phần "phía sau cửa hàng": nơi quản trị viên quản lý danh mục, sản phẩm, biến thể, đơn hàng, khách hàng, mã giảm giá, đánh giá và tin liên hệ.
Trang Tổng quan của bạn tính doanh thu bằng JOIN, GROUP BY, HAVING như Lab 5, rồi vẽ biểu đồ bằng Chart.js.
Ở Giai đoạn 8 bạn làm thêm trang Sao lưu dữ liệu, đúng mục 3.1.4 "Sao lưu và phục hồi dữ liệu" của đề cương.
Mọi trang của bạn nằm sau 2 lớp chặn `auth` và `admin` do TV1 dựng, nên chỉ tài khoản quản trị vào được.
Bạn không có file JavaScript riêng: biểu đồ và vài thao tác nhỏ viết thẳng trong trang.

| Mục | Số lượng |
|---|---|
| File chính của bạn | 45 file: 10 controller, 4 Form Request, 28 view, 1 file CSS, 2 file test |
| File của người khác có phần bạn viết thêm | 5 file: `routes/web.php`, `app/Services/OrderService.php`, `app/Models/Order.php`, `app/Models/Contact.php`, `app/helpers.php` |
| Route phụ trách | 45 route có tên bắt đầu bằng `admin.` |
| Luồng trong docs/09 | 6 luồng: 14, 15, 16, 17, 18, 20; Luồng 18 và 20 làm chung với TV1 |
| Test của đề bài thuộc phần bạn | 3 test: số 6, 7, 8 trong bảng Kiểm thử của README |
| Câu vấn đáp | 6 câu: câu 16 tới câu 21 |

## 2. Nhiệm vụ đã làm qua các giai đoạn

| Giai đoạn | Nhiệm vụ | Kết quả chính |
|---|---|---|
| GĐ0 Khởi động | Nhận mảng quản trị và thống kê trong bảng phân công | Danh sách route quản trị dự kiến ở [docs/00](00-giai-doan-0-khoi-dong.md), mục 7.4 |
| GĐ2 Nền tảng | Dựng khung trang quản trị | `layouts/admin`, `admin/partials/sidebar`, `admin/partials/topbar`, file `public/css/admin.css`; trang tạm `admin/coming-soon`, xóa ở GĐ6 |
| GĐ3, GĐ4 | Chưa có file | Nhận "Hợp đồng cho TV4" của TV3 ở [docs/04](04-giai-doan-4-mua-hang.md), mục 7: hủy đơn gọi `OrderService`, hạn mã giảm giá tính tới 23:59:59, ẩn đánh giá bằng cột `is_visible` |
| GĐ5 Quản trị | Làm toàn bộ trang quản trị | 8 controller, 4 Form Request, 24 view, 36 route quản trị; thêm `changeStatus()`, `markPaid()` vào `OrderService` của TV3. Lúc đó còn 3 service riêng và file `admin.js`, đã bỏ ở GĐ8. Lịch sử chi tiết: [docs/05](05-giai-doan-5-quan-tri.md) |
| GĐ6 Hoàn thiện | Rà soát trang quản trị trên điện thoại | `admin.css`: sửa cột lưới trang chi tiết đơn, thêm mục "Rà soát điện thoại" cho vùng bấm 44px; xóa `admin/coming-soon`; phần Quản trị, dòng 28 tới 34, của checklist chạy thử ở [docs/06](06-giai-doan-6-hoan-thien.md), mục 5 |
| GĐ7 Bàn giao | Chuẩn bị báo cáo, slide, vấn đáp | Câu hỏi vấn đáp phần quản trị, mục 2.10 của báo cáo, slide 11 và 12, cảnh "Quản trị" trong video |
| GĐ 8.3 | Đặt script cuối trang | `layouts/admin` đặt thẻ `<script>` cuối `<body>`, bỏ `defer` và mã SRI; thẻ Chart.js của trang Tổng quan cũng bỏ `defer` |
| GĐ 8.4 | Bỏ enum ở trang quản trị | View và Form Request quản trị đọc mảng hằng `Order::STATUSES`, `Order::PAYMENT_METHODS`, `Coupon::TYPES` thay cho enum; rule `in:` thay `Rule::enum` |
| GĐ 8.5 | Hỏi lại bằng hộp của trình duyệt | 7 form quản trị đổi từ hộp xác nhận tự dựng sang `onsubmit="return confirm('...')"` |
| GĐ 8.6 | Báo lỗi bằng Exception, bỏ View Composer | `changeStatus()`, `markPaid()` ném `Exception`; `Admin\OrderController` bắt bằng `try/catch` với khóa lỗi `status`, `is_paid`; số cạnh menu đọc bằng `Order::pendingCount()`, `Contact::unreadCount()`; `UpdateOrderStatusRequest` chỉ còn rule dạng chuỗi |
| GĐ 8.7 | Viết gọn trang quản trị | Ảnh tải lên bằng `move()` vào `public/uploads` thay cho `Storage` và `storage:link`; biến thể quản lý ở trang sửa sản phẩm bằng 3 route và `ProductVariantController` mới; trang Tổng quan viết thẳng trong controller bằng JOIN, GROUP BY, HAVING thay `DashboardService`; lọc danh sách bằng `$request->query()` + `if` thay `when()` và `Validator`; bỏ `withCount`, `withSum`, `whereHas`, scope; xóa `ProductAdminService`, `ImageUploadService`, `admin.js`, `_variant-row` |
| GĐ 8.8 | Thêm chức năng sao lưu và phục hồi | `Admin\BackupController`, 6 route `admin.backups.*`, view `admin/backups/index`, nhóm menu "Hệ thống", mục "Sao lưu và phục hồi" trong README |
| GĐ 8.9 | Tài liệu | Câu vấn đáp 21 về sao lưu; ảnh 24 "Quản trị: Sao lưu dữ liệu" vào danh sách ảnh cần chụp |
| 13/12/2026 | Sửa lỗi nghiệp vụ | Đơn chuyển khoản chưa nhận tiền không xác nhận, giao được; chỉ đơn COD hoàn thành mới tự đánh dấu đã thanh toán; `changeStatus()`, `markPaid()` khóa dòng đơn; nhắc hoàn tiền khi hủy đơn đã thanh toán ([`docs/12` mục 10](12-giai-doan-8-don-gian-hoa.md#10-sửa-lỗi-nghiệp-vụ-sau-buổi-rà-soát-ngày-13122026)) |

## 3. Giải thích từng nhiệm vụ

### 3.1 Khung trang quản trị: layout, menu, nút xóa dùng chung

- **Mục tiêu:** mọi trang quản trị có chung một khung gồm menu bên trái, thanh tiêu đề, vùng thông báo và phần nội dung. Trang con chỉ viết phần ruột.
- **File:** `resources/views/layouts/admin.blade.php`, `resources/views/admin/partials/sidebar.blade.php`, `resources/views/admin/partials/topbar.blade.php`, `resources/views/admin/partials/delete-button.blade.php`, `public/css/admin.css`.
- **Cách làm:**
  1. Trang con viết `@extends('layouts.admin')` rồi điền `@section('title')`, `@section('page_title')`, `@section('page_actions')` cho nút bên phải tiêu đề, và `@section('content')`.
  2. Layout nạp `partials/vendor-styles` (Bootstrap, Bootstrap Icons qua CDN), `app.css` của TV2 rồi `admin.css` của bạn. Nhờ vậy trang quản trị dùng lại màu, nút `btn-bloom`, ô nhập của trang khách.
  3. `sidebar` mở đầu bằng khối `@php` gọi `Order::pendingCount()` và `Contact::unreadCount()`: 2 câu `COUNT` cho số nhỏ cạnh mục "Đơn hàng", "Liên hệ". Mục đang mở được tô đậm nhờ helper `active_class('admin.orders.*')` của TV1. Nhóm "Hệ thống" có mục "Sao lưu dữ liệu".
  4. Trên màn hình nhỏ, menu là `offcanvas-lg` của Bootstrap; nút ba gạch ở `topbar` mở menu bằng `data-bs-toggle="offcanvas"`, không cần JavaScript tự viết.
  5. `delete-button` là form `POST` kèm `@method('DELETE')` và `onsubmit="return confirm('...')"`. Câu hỏi đi qua `addslashes()` để tên có dấu nháy đơn không làm vỡ chuỗi JavaScript. Trang gọi bằng `@include('admin.partials.delete-button', [...])` với 3 biến `action`, `confirm`, `label`.
  6. Cuối `<body>` là `partials/vendor-scripts` rồi `@stack('scripts')`, chỗ trang Tổng quan đẩy Chart.js vào.
- **Kiến thức đã học:** Blade layout, partial, stack (Lab 7 bài 3); component `<x-alert>`, `<x-input>` (Lab 7 bài 4, file do TV1 viết); form xóa có `confirm()` và `@method('DELETE')` (Lab 7 bài 7); Bootstrap (Lab 4).
- **Đọc thêm:** [Luồng 14](09-doc-hieu-luong-hoat-dong.md#luong-14), [layouts/admin](11-doc-hieu-file-giao-dien.md#fe-layouts), [các view quản trị](11-doc-hieu-file-giao-dien.md#fe-admin), [admin.css](11-doc-hieu-file-giao-dien.md#fe-css).

### 3.2 Trang Tổng quan: số liệu và biểu đồ

- **Mục tiêu:** quản trị viên mở `/admin` là thấy ngay tình hình kinh doanh: doanh thu, đơn cần xử lý, hàng sắp hết, sản phẩm bán chạy, khách thân thiết.
- **File:** `app/Http/Controllers/Admin/DashboardController.php`, hàm `index()`; `resources/views/admin/dashboard.blade.php`.
- **Cách làm:**
  1. Quy tắc chung: doanh thu chỉ tính đơn có `status = 'completed'`, vì đơn chờ hay đang giao vẫn có thể bị hủy.
  2. 4 thẻ số liệu: doanh thu từ ngày 1 tháng này tới hiện tại so với **cả** tháng trước (`subMonthNoOverflow()`; tháng trước bằng 0 thì không tính phần trăm); số đơn chờ xác nhận `Order::pendingCount()`; số khách `User::where('role', 'customer')->count()`; số biến thể của sản phẩm đang bán có tồn kho dưới `ProductVariant::LOW_STOCK_THRESHOLD`, tức 5 chiếc.
  3. Biểu đồ đường 6 tháng: vòng lặp `for` chạy 6 lần, mỗi tháng một câu `Order::where('status', 'completed')->whereBetween('created_at', [...])->sum('total')`; nhãn dạng `T10/2026`.
  4. Biểu đồ tròn theo danh mục, 2 bước. Bước 1: JOIN (nối bảng) 4 bảng `order_items`, `orders`, `product_variants`, `products`, tính `SUM(order_items.price * order_items.quantity)` rồi `GROUP BY products.category_id` (gom theo danh mục). Bước 2: `foreach` trên `Category::menu()` cộng doanh thu các danh mục con vào danh mục gốc, bỏ danh mục bằng 0.
  5. Top 5 sản phẩm bán chạy: JOIN 4 bảng như trên, `SUM(order_items.quantity) AS sold_quantity`, gom theo id, tên, ảnh sản phẩm, `orderByDesc('sold_quantity')`, `limit(5)`.
  6. Top 5 khách thân thiết: JOIN `orders` với `users`, `GROUP BY users.id, users.name, users.email`, rồi `havingRaw('COUNT(orders.id) >= ?', [self::LOYAL_MIN_ORDERS])` với hằng `LOYAL_MIN_ORDERS` bằng 2, sắp theo tổng chi tiêu. HAVING lọc **sau** khi gom nhóm, nên dùng được hàm `COUNT()` mà WHERE không dùng được.
  7. 5 đơn mới nhất: `Order::with('user')->latest()`; `with()` nạp sẵn người đặt để không phát sinh thêm truy vấn cho từng dòng.
  8. View đẩy Chart.js 4.5.1 từ CDN vào `@stack('scripts')`. Đoạn script cuối trang nhận dữ liệu bằng `let monthLabels = @json($monthLabels);` rồi `new Chart(...)` vẽ biểu đồ đường và biểu đồ tròn khuyết. Mỗi biểu đồ có bảng số liệu ẩn `visually-hidden` cho trình đọc màn hình.
- **Kiến thức đã học:** `SUM`, `COUNT`, JOIN, GROUP BY, HAVING, `ORDER BY ... LIMIT` của Lab 5: bài 2 doanh thu theo ngày, bài 4 khách và tổng tiền có HAVING, bài 8 doanh thu từng loại, bài 9 sản phẩm bán chạy, bài 10 khách chi tiêu nhiều nhất. Đưa mảng PHP sang JavaScript bằng `json_encode()` (slide chương 2); `@json` của Blade làm đúng việc này. Chart.js là 1 trong 4 ngoại lệ nhóm chọn giữ.
- **Đọc thêm:** [Luồng 14](09-doc-hieu-luong-hoat-dong.md#luong-14), [DashboardController](10-doc-hieu-file-backend.md#be-admin-dashboard-controller), [script viết thẳng trong trang](11-doc-hieu-file-giao-dien.md#fe-inline-js).

### 3.3 Danh mục 2 cấp

- **Mục tiêu:** thêm, sửa, xóa danh mục. Hệ thống chỉ có 2 cấp, ví dụ Áo > Áo sơ mi, để menu và bộ lọc đơn giản.
- **File:** `app/Http/Controllers/Admin/CategoryController.php`, `app/Http/Requests/Admin/CategoryRequest.php`, 4 view trong `resources/views/admin/categories/`.
- **Cách làm:**
  1. `Route::resource('categories', ...)->except('show')` sinh sẵn 6 route `admin.categories.*`.
  2. `index()` lấy danh sách bằng `Category::menu()`: danh mục gốc kèm danh mục con. Số sản phẩm mỗi danh mục là một câu `SELECT category_id, COUNT(*) ... GROUP BY category_id`, đổi thành mảng tra theo id bằng `pluck('total', 'category_id')`.
  3. Form Request là lớp kiểm tra dữ liệu form trước khi vào controller. `CategoryRequest` kiểm tra: tên bắt buộc, không trùng (`unique:categories,name`, khi sửa nối thêm id để bỏ qua chính nó), danh mục cha có thật, ảnh đúng loại jpg, jpeg, png, webp và tối đa 2MB.
  4. Hàm riêng `checkParent()` kiểm tra quy tắc 2 cấp bằng `if`: cha phải là danh mục gốc, không chọn chính nó làm cha, danh mục đang có con thì không được làm con. Sai thì `back()->withErrors(['parent_id' => ...])->withInput()`.
  5. Slug là phần đường dẫn viết không dấu, ví dụ `ao-so-mi`. Slug tạo tự động bằng `unique_slug('categories', tên, id)`. Ảnh lưu bằng `upload_image($file, 'uploads/categories')`; thay ảnh hoặc tích ô "xóa ảnh" (`remove_image`) thì `delete_uploaded_image()` xóa file cũ.
  6. `destroy()` chặn xóa khi còn danh mục con hoặc còn sản phẩm, báo rõ lý do bằng thông báo `error`. Khóa ngoại `RESTRICT` trong CSDL vẫn là lớp chặn cuối cùng.
- **Kiến thức đã học:** Resource route (Lab 7 bài 2); form, CSRF, validation (Lab 7 bài 5); đếm theo nhóm `COUNT ... GROUP BY` (Lab 5 bài 1); tải ảnh lên (Lab 1 bài 11).
- **Đọc thêm:** [Luồng 16](09-doc-hieu-luong-hoat-dong.md#luong-16), [CategoryController](10-doc-hieu-file-backend.md#be-admin-category-controller), [Form Request](10-doc-hieu-file-backend.md#be-requests).

### 3.4 Sản phẩm và ảnh

- **Mục tiêu:** thêm, sửa sản phẩm kèm nhiều ảnh bằng một form; bật tắt nhanh "Đang bán", "Nổi bật" ngay ở danh sách; xóa sản phẩm không để lại file rác.
- **File:** `app/Http/Controllers/Admin/ProductController.php`, `app/Http/Requests/Admin/ProductRequest.php`, 4 view `index`, `create`, `edit`, `_form` trong `resources/views/admin/products/`, cùng 3 hàm của bạn trong `app/helpers.php`: `upload_image()`, `unique_slug()`, `delete_uploaded_image()`.
- **Cách làm:**
  1. `index()` đọc bộ lọc trên URL bằng `$request->query()` và `if`. Giá trị lạ bị bỏ qua; mảng `$filters` chỉ giữ giá trị hợp lệ để form chọn sẵn.
  2. Ô tìm kiếm tìm theo tên **hoặc** mã SKU bằng `whereRaw('(name LIKE ? OR id IN (SELECT product_id FROM product_variants WHERE sku LIKE ?))', [...])`. Dấu `?` được thay bằng giá trị như câu lệnh chuẩn bị (prepared statement) của Lab 4, nên không ai chèn được SQL.
  3. Lọc danh mục bằng `whereIn('category_id', $category->selfAndChildrenIds())`, nên chọn "Áo" thấy cả "Áo sơ mi". Lọc sắp hết hàng lấy danh sách `product_id` của biến thể tồn dưới 5 rồi `whereIn`. Danh sách nạp sẵn `with(['category.parent', 'variants'])`, 15 sản phẩm mỗi trang, `withQueryString()` giữ bộ lọc khi sang trang.
  4. `ProductRequest`: tên không trùng, giá từ 1.000₫, giá khuyến mãi nhỏ hơn giá gốc (`lt:price`), mỗi lần tối đa `ProductRequest::MAX_IMAGES` tức 8 ảnh, mỗi ảnh phải là ảnh jpg, jpeg, png, webp tối đa 2MB. Rule `mimes` xét nội dung thật của file, không tin phần đuôi trong tên.
  5. `store()`, `update()` dùng 2 hàm riêng. `productData()` lấy các cột từ form, tạo slug bằng `unique_slug('products', tên, id)`, đọc 2 công tắc bằng `$request->boolean()` vì ô không tích thì trình duyệt không gửi gì. `saveImages()` lưu từng file bằng `upload_image($file, 'uploads/products')` rồi nối sau ảnh cũ. `refreshThumbnail()` lấy ảnh đứng đầu làm ảnh đại diện, ghi vào cột `thumbnail` của bảng `products`.
  6. `upload_image()` làm như bài tải file của Lab 1: tên mới gồm `time()`, 6 ký tự ngẫu nhiên và đuôi lấy theo nội dung file, rồi `$file->move(public_path($folder), $fileName)`. CSDL lưu đường dẫn dạng `uploads/products/1760600000_ab12cd.jpg`. Thư mục `public/uploads` không đưa lên Git.
  7. `toggle()` nhận ô ẩn `field` bằng `$request->validate()` với rule `in:is_active,is_featured`, rồi `if`, `else` đảo đúng cột. Lưu ý: trang khách không đọc cột `is_featured`, kể cả trước Giai đoạn 8; cột này dùng cho bộ lọc "Nổi bật" ở trang quản trị. Khi tạo dữ liệu mẫu `bloomie.sql`, sản phẩm nổi bật được chọn vào đơn nhiều hơn để mục "Bán chạy" ở trang chủ rõ ràng.
  8. `destroy()` lấy danh sách đường dẫn ảnh **trước**, xóa sản phẩm, xóa CSDL xong mới xóa file. `destroyImage()` xóa một ảnh rồi gọi `refreshThumbnail()` để ảnh kế tiếp lên làm ảnh đại diện. `delete_uploaded_image()` chỉ xóa đường dẫn bắt đầu bằng `uploads/` và file có thật, nên link ảnh mẫu picsum không bao giờ bị đụng.
- **Kiến thức đã học:** tải file lên (Lab 1 bài 11); prepared statement với dấu `?` (Lab 4); form lọc gửi bằng GET và phân trang giữ tham số (Lab 6 bài 6); Form Request (slide chương 4).
- **Đọc thêm:** [Luồng 15](09-doc-hieu-luong-hoat-dong.md#luong-15), [ProductController](10-doc-hieu-file-backend.md#be-admin-product-controller), [helpers](10-doc-hieu-file-backend.md#be-helpers).

### 3.5 Biến thể và mã SKU

- **Mục tiêu:** mỗi cặp size và màu là một biến thể có tồn kho riêng. Biến thể được thêm, sửa tồn kho, xóa ngay dưới trang sửa sản phẩm.
- **File:** `app/Http/Controllers/Admin/ProductVariantController.php`, `resources/views/admin/products/_variants.blade.php`.
- **Cách làm:**
  1. Trang sửa gọi `@include('admin.products._variants')` dưới form thông tin. Các form biến thể nằm ngoài form sản phẩm vì HTML không cho form lồng nhau.
  2. Thêm biến thể: form `POST` tới route `admin.products.variants.store`. `store()` dùng `$request->validate()`: size thuộc `ProductVariant::SIZES` (S, M, L, XL, Free), tên màu tối đa 50 ký tự, mã màu dạng `#RRGGBB` lấy từ ô `<input type="color">`, tồn kho từ 0 tới 100.000.
  3. Sản phẩm đã có biến thể cùng size và màu thì báo lỗi ở ô `color`, ví dụ "Sản phẩm đã có biến thể size M màu Hồng phấn.". Bảng `product_variants` cũng có ràng buộc unique làm lớp chặn cuối.
  4. SKU là mã kho của từng biến thể, ghép tự động: `BL` + id sản phẩm đủ 3 chữ số + size + tên màu viết liền không dấu, ví dụ `BL007-M-HONGPHAN`. Code dùng `str_pad()`, `strtoupper()`, `Str::slug($color, '')`. SKU trùng thì nối thêm số giây.
  5. Sửa tồn kho: mỗi dòng trong bảng là một form `PATCH` tới `admin.variants.update`; `update()` chỉ nhận ô `stock`.
  6. Xóa: form `DELETE` tới `admin.variants.destroy` có `confirm()`. Đơn cũ chứa biến thể này chỉ mất liên kết (khóa ngoại `SET NULL`), vẫn đủ tên, size, màu, giá nhờ dữ liệu chụp lại lúc đặt hàng.
  7. Xong mỗi thao tác, controller quay về `route('admin.products.edit', ...)` kèm `#variants` để màn hình nhảy đúng khung biến thể.
- **Kiến thức đã học:** `$request->validate()` với rule dạng chuỗi (Lab 7 bài 5); route có tham số và route model binding, tức Laravel tự tìm bản ghi theo id trên URL (Lab 7 bài 6); hàm xử lý chuỗi của PHP.
- **Đọc thêm:** [Luồng 15](09-doc-hieu-luong-hoat-dong.md#luong-15), [ProductVariantController](10-doc-hieu-file-backend.md#be-admin-variant-controller), [các view quản trị](11-doc-hieu-file-giao-dien.md#fe-admin).

### 3.6 Đơn hàng: lọc, đổi trạng thái, xác nhận thanh toán, in hóa đơn

- **Mục tiêu:** đơn chỉ đi đúng luồng Chờ xác nhận › Đã xác nhận › Đang giao › Hoàn thành, hoặc bị hủy khi hàng chưa rời kho. Luồng được kiểm tra ở **server**, ẩn nút trên giao diện chỉ để dễ dùng.
- **File:** `app/Http/Controllers/Admin/OrderController.php`, `app/Http/Requests/Admin/UpdateOrderStatusRequest.php`, 3 view `index`, `show`, `print` trong `resources/views/admin/orders/`; hàm `changeStatus()`, `markPaid()` bạn viết thêm trong `app/Services/OrderService.php` của TV3.
- **Cách làm:**
  1. `index()`: lọc theo trạng thái và phương thức thanh toán (chỉ nhận khóa có trong `Order::STATUSES`, `Order::PAYMENT_METHODS`), mã đơn `LIKE`, khoảng ngày (kiểm tra dạng `YYYY-MM-DD` bằng `preg_match`). Số đơn của từng tab là **một** câu `GROUP BY status`.
  2. `show()`: route quản trị tìm đơn theo id, còn trang khách tìm theo mã đơn. View dùng lại `client/account/orders/_timeline`, `_totals` và component `<x-status-badge>` của TV3. Chỉ hiện nút cho trạng thái kế tiếp trong `Order::NEXT_STATUSES[$order->status]`; đơn chuyển khoản chưa nhận tiền (`Order::waitingForTransfer()`) thì thay các nút bằng câu nhắc đối chiếu sao kê; nút hủy tách riêng vì cần ô lý do, hộp xác nhận nhắc hoàn tiền nếu khách đã thanh toán; khung Thanh toán hiện cảnh báo "cần hoàn tiền" khi `Order::needsRefund()`.
  3. Bấm nút là gửi form `PATCH` tới `admin.orders.status` với ô `status`. `UpdateOrderStatusRequest` chỉ kiểm tra giá trị thuộc 5 trạng thái; chọn hủy thì rule `required_if:status,cancelled` bắt ghi lý do: "Hủy đơn cần ghi lý do để khách nắm được.".
  4. `updateStatus()` gọi `OrderService::changeStatus()` trong `try`. Controller nhận `OrderService` qua hàm khởi tạo nhờ Laravel tự truyền vào.
  5. Trong `changeStatus()`: chuyển sang hủy thì gọi `OrderService::cancel()` của TV3 để hoàn kho và trả lượt mã giảm giá. Trạng thái khác thì chạy trong `DB::transaction()`: đọc lại đơn bằng `lockForUpdate()` (khách hủy đúng lúc bạn bấm xác nhận thì bên sau thấy trạng thái mới), `Order::canChangeTo()` kiểm tra; sai luồng thì `throw new Exception('Không thể chuyển đơn từ “...” sang “...”.')`; đơn chuyển khoản chưa nhận tiền thì `throw` câu nhắc đối chiếu sao kê. Controller `catch` rồi `back()->withErrors(['status' => ...])`. Chỉ đơn **COD** chuyển sang Hoàn thành mới tự đặt `is_paid = true`, vì lúc đó shipper đã thu tiền; đơn chuyển khoản đã được đánh dấu từ trước.
  6. `markPaid()` gọi `OrderService::markPaid()`: trong transaction đọc lại đơn bằng `lockForUpdate()`, từ chối đơn đã hủy hoặc đã thanh toán, lỗi trả về khóa `is_paid`. Đánh dấu xong thì mã VietQR ở trang khách tự ẩn, vì `Order::needsTransfer()` của TV3 thấy `is_paid` đã bật.
  7. `print()` mở trang `admin/orders/print` riêng, không dùng layout quản trị. Nút in gọi `onclick="window.print()"`; khối `@media print` trong `admin.css` ẩn nút, bỏ màu nền, vừa khổ A4.
  8. Mọi form đổi trạng thái, hủy, xác nhận thanh toán đều có `onsubmit="return confirm('...')"`.
- **Kiến thức đã học:** controller nhận Service qua tham số, Form Request (slide chương 4); `try/catch` bắt lỗi như bài PDO của Lab 4; mảng PHP và `in_array`; thuộc tính `onclick` (Lab 3).
- **Đọc thêm:** [Luồng 17](09-doc-hieu-luong-hoat-dong.md#luong-17), [Admin OrderController](10-doc-hieu-file-backend.md#be-admin-order-controller), [OrderService](10-doc-hieu-file-backend.md#be-order-service), [mảng hằng trong Order](10-doc-hieu-file-backend.md#be-model-constants).

### 3.7 Khách hàng và khóa tài khoản

- **Mục tiêu:** xem danh sách khách, lịch sử mua, tổng chi tiêu; khóa tài khoản vi phạm và mở khóa lại.
- **File:** `app/Http/Controllers/Admin/UserController.php`, 3 view `index`, `show`, `_toggle` trong `resources/views/admin/users/`.
- **Cách làm:**
  1. `index()` chỉ lấy tài khoản `role = 'customer'`; tìm theo họ tên, email, số điện thoại bằng `whereRaw('(name LIKE ? OR email LIKE ? OR phone LIKE ?)', [...])`; lọc đang hoạt động hoặc đã khóa.
  2. Số đơn và tổng chi tiêu của các khách trên trang: 2 câu `DB::table('orders')`, `whereIn('user_id', ...)`, `groupBy('user_id')`. Tổng chi tiêu chỉ cộng đơn hoàn thành.
  3. `show()`: lịch sử 10 đơn mỗi trang, số đơn theo từng trạng thái bằng một câu `GROUP BY status`, tổng chi tiêu.
  4. `_toggle` là form `PATCH` tới `admin.users.toggle`, có `confirm()` nói rõ hậu quả. Biến `$compact` chọn nút biểu tượng nhỏ trong bảng hay nút lớn ở trang chi tiết.
  5. `toggle()` không khóa tài khoản quản trị viên, tránh tự khóa chính mình. Cột `is_active` được đảo bằng cách gán trực tiếp rồi `save()`, vì cột này cố ý không nằm trong `$fillable` để chống gán hàng loạt từ form.
  6. Việc đăng xuất khách bị khóa do middleware `EnsureUserIsActive` của TV1 làm ở request kế tiếp; middleware là lớp lọc chạy trước controller. Khách đăng nhập lại cũng bị `LoginController` chặn.
- **Kiến thức đã học:** prepared statement với dấu `?` (Lab 4); `SUM`, `COUNT`, `GROUP BY` (Lab 5 bài 4); middleware (slide chương 4).
- **Đọc thêm:** [Luồng 18](09-doc-hieu-luong-hoat-dong.md#luong-18), [UserController](10-doc-hieu-file-backend.md#be-admin-user-controller), [middleware của TV1](10-doc-hieu-file-backend.md#be-middleware).

### 3.8 Mã giảm giá, đánh giá, liên hệ theo mẫu CRUD chung

- **Mục tiêu:** 3 màn hình quản lý đi theo cùng một mẫu thêm, xem, sửa, xóa (CRUD). Hiểu một màn hình là đọc được cả ba.
- **File:** `app/Http/Controllers/Admin/CouponController.php`, `app/Http/Requests/Admin/CouponRequest.php`, 4 view trong `resources/views/admin/coupons/`; `app/Http/Controllers/Admin/ReviewController.php`, `resources/views/admin/reviews/index.blade.php`; `app/Http/Controllers/Admin/ContactController.php`, 2 view trong `resources/views/admin/contacts/`.
- **Cách làm:**
  1. Mẫu chung: `Route::resource()` bỏ route thừa bằng `except` hoặc `only`; `index()` lọc bằng `$request->query()` + `if`; `paginate(15)->withQueryString()`. Ô chọn có `onchange="this.form.submit()"` nên đổi lựa chọn là lọc ngay.
  2. Mã giảm giá: `CouponRequest` dùng rule chuỗi `alpha_dash`, `unique:coupons,code`, `after_or_equal:starts_at`; số lượt tối đa không được nhỏ hơn số lượt đã dùng. Hàm riêng `checkValue()` kiểm theo loại mã: phần trăm không quá 100, số tiền từ 1.000₫. Hàm `couponData()` viết hoa mã, loại số tiền thì bỏ "giảm tối đa", ngày bắt đầu tính từ 00:00:00 và ngày hết hạn tới 23:59:59. Danh sách kèm số đơn đã dùng mỗi mã bằng `GROUP BY coupon_id`. Ô "Giảm tối đa" ẩn hiện bằng `onchange` gọi `document.getElementById('maxDiscountField')`.
  3. Đánh giá: JOIN `products`, `users` và `select('reviews.*')` để tìm theo tên sản phẩm, tên khách, nội dung; lọc đang hiện, đã ẩn, số sao. `toggle()` đảo cột `is_visible`; trang sản phẩm của khách chỉ hiện đánh giá có `is_visible` bật.
  4. Liên hệ: lọc chưa đọc, đã đọc; tin chưa đọc lên đầu nhờ `orderBy('is_read')`; nút "Đánh dấu đã đọc" gửi `PATCH` tới `admin.contacts.read`. Trang chi tiết in nội dung bằng `{!! nl2br(e($contact->message)) !!}`: `e()` thoát ký tự HTML trước, nên khách không chèn được mã độc (chống XSS).
  5. Nút xóa ở cả 3 màn hình dùng chung `admin/partials/delete-button`.
- **Kiến thức đã học:** Resource route (Lab 7 bài 2); JOIN (Lab 5); form lọc với `onchange="this.form.submit()"` và phân trang giữ tham số (Lab 6 bài 6); `getElementById` (Lab 3).
- **Đọc thêm:** [Luồng 16](09-doc-hieu-luong-hoat-dong.md#luong-16), [CouponController](10-doc-hieu-file-backend.md#be-admin-coupon-controller), [mẫu CRUD chung, ReviewController, ContactController](10-doc-hieu-file-backend.md#be-admin-crud).

### 3.9 Sao lưu và phục hồi dữ liệu

- **Mục tiêu:** đáp ứng mục 3.1.4 "Sao lưu và phục hồi dữ liệu" của đề cương: tạo bản sao lưu, tải về, tải file lên, phục hồi, xóa ngay trên trang quản trị `/admin/sao-luu`.
- **File:** `app/Http/Controllers/Admin/BackupController.php`, `resources/views/admin/backups/index.blade.php`, 6 route `admin.backups.*` trong `routes/web.php`, mục "Sao lưu và phục hồi" của README.
- **Cách làm:**
  1. `index()`: `glob()` lấy các file `.sql` trong thư mục `storage/app/private/backups`. Thư mục này không mở được từ trình duyệt và không đưa lên Git. Mỗi file lấy tên, dung lượng `filesize()`, thời gian `filemtime()`, rồi `usort` để bản mới nhất lên đầu.
  2. `store()` gọi hàm riêng `createBackup('bloomie')`: `fopen` file `bloomie-<ngày>-<giờ>.sql`; ghi `SET NAMES utf8mb4`, `SET time_zone = '+00:00'`, `SET FOREIGN_KEY_CHECKS = 0`; với mỗi bảng trong `SHOW TABLES` ghi `DROP TABLE IF EXISTS`, kết quả `SHOW CREATE TABLE`, rồi mỗi dòng dữ liệu một câu `INSERT` có đủ tên cột. Giá trị đi qua `DB::getPdo()->quote()` để thoát dấu nháy, giá trị rỗng ghi `NULL`. Cuối file bật lại kiểm tra khóa ngoại rồi `fclose`.
  3. `upload()`: `$request->validate()` bắt buộc có file, đuôi `.sql`, tối đa 20MB; lưu bằng `move()` với tên mới `tai-len-<ngày>-<giờ>.sql`, không dùng tên gốc. File tải lên chỉ vào danh sách, chưa thay dữ liệu.
  4. `download()`, `destroy()`, `restore()` cùng gọi hàm riêng `backupPath()`. Route đã ràng buộc `->where('file', '[A-Za-z0-9_-]+\.sql')` nên tên file không chứa được `../`; `abort_unless(file_exists($path), 404)` chặn file không có.
  5. `restore()`: file không có `CREATE TABLE` thì từ chối. Trước khi phục hồi, tự tạo bản `truoc-phuc-hoi-<ngày>-<giờ>.sql`, vì `DROP TABLE` không hoàn tác được bằng transaction. Sau đó đọc `file()` từng dòng, bỏ dòng trống và dòng chú thích `--`, gom tới khi dòng kết thúc bằng `;` thì chạy `DB::unprepared()`.
  6. Chạy từng câu để câu nào lỗi thì dừng ngay và báo số thứ tự câu lệnh cùng tên file `truoc-phuc-hoi-...` để quay lại. Chạy cả file một lần thì MySQL bỏ qua lỗi ở giữa mà không báo.
  7. File tạo ra cùng dạng với `database/bloomie.sql`, nên Import được bằng phpMyAdmin, HeidiSQL hay lệnh `mysql`.
- **Kiến thức đã học:** mục 3.1.4 của đề cương; đọc ghi file bằng `fopen()`, `fwrite()`, `fclose()` và tải file lên (Lab 1, bài 11); câu SQL qua PDO, `try/catch` (Lab 4); ràng buộc tham số route bằng regex `where()` (Lab 7 bài 1).
- **Đọc thêm:** [Luồng 20](09-doc-hieu-luong-hoat-dong.md#luong-20), [BackupController](10-doc-hieu-file-backend.md#be-admin-backup-controller), [README, mục Sao lưu và phục hồi](../README.md#sao-lưu-và-phục-hồi), [docs/12, mục 7](12-giai-doan-8-don-gian-hoa.md#7-phần-thêm-mới-sao-lưu-và-phục-hồi).

### 3.10 Ba test của đề bài

- **Mục tiêu:** chứng minh tự động 3 yêu cầu của đề bài: không nhảy cóc trạng thái, không quay lùi đơn đã hoàn thành, khách hàng không vào được trang quản trị.
- **File:** `tests/Feature/Http/Controllers/Admin/OrderControllerTest.php`, `tests/Feature/Http/Controllers/Admin/DashboardControllerTest.php`.
- **Cách làm:**
  1. `test_rejects_skipping_a_step_in_the_flow`: tạo quản trị viên bằng `User::factory()->admin()`, tạo đơn chờ xác nhận bằng `Order::factory()`, gửi `PATCH` tới `admin.orders.status` với `status=shipping`. Mong đợi lỗi "Không thể chuyển đơn từ “Chờ xác nhận” sang “Đang giao”." và đơn vẫn `pending`.
  2. `test_rejects_moving_completed_order_backwards`: đơn tạo bằng `Order::factory()->completed()` gửi `status=pending`. Mong đợi lỗi tương tự và đơn vẫn `completed`.
  3. `test_customer_gets_403_on_admin_dashboard`: tài khoản khách đã đăng nhập mở `admin.dashboard` phải nhận mã 403.
  4. `RefreshDatabase` tạo lại CSDL SQLite trong bộ nhớ cho mỗi test, nên chạy test không đụng dữ liệu MySQL.
  5. Câu lỗi ghép từ nhãn trong `Order::STATUSES`. Nếu đổi chữ "Chờ xác nhận" thì phải sửa cả test.
- **Kiến thức đã học:** kiểm thử bằng PHPUnit (Lab 6 bài 11); factory tạo dữ liệu thử (Lab 6).
- **Đọc thêm:** [Luồng 21](09-doc-hieu-luong-hoat-dong.md#luong-21), [thư mục tests](10-doc-hieu-file-backend.md#be-tests).

## 4. Danh sách file phụ trách

**Route**

| File | Vai trò | Đọc chi tiết |
|---|---|---|
| `routes/web.php` | Dùng chung với TV1, chủ file. Phần của bạn: 45 route trong nhóm `prefix('admin')`, `name('admin.')`, `middleware(['auth', 'admin'])`, gồm `Route::resource` cho 7 màn hình và các route riêng như `admin.products.toggle`, `admin.orders.status`, 6 route `admin.backups.*` | [Route](10-doc-hieu-file-backend.md#be-routes-web) |

**Controller**

| File | Vai trò | Đọc chi tiết |
|---|---|---|
| `app/Http/Controllers/Admin/DashboardController.php` | Trang Tổng quan: 4 thẻ số liệu, 2 biểu đồ, top 5 sản phẩm, top 5 khách, 5 đơn mới | [Xem](10-doc-hieu-file-backend.md#be-admin-dashboard-controller) |
| `app/Http/Controllers/Admin/CategoryController.php` | Danh mục 2 cấp, ảnh danh mục, `checkParent()` | [Xem](10-doc-hieu-file-backend.md#be-admin-category-controller) |
| `app/Http/Controllers/Admin/ProductController.php` | Sản phẩm, ảnh, bật tắt nhanh, xóa ảnh | [Xem](10-doc-hieu-file-backend.md#be-admin-product-controller) |
| `app/Http/Controllers/Admin/ProductVariantController.php` | Thêm biến thể, sửa tồn kho, xóa biến thể; SKU tự ghép | [Xem](10-doc-hieu-file-backend.md#be-admin-variant-controller) |
| `app/Http/Controllers/Admin/OrderController.php` | Lọc đơn, chi tiết, đổi trạng thái, xác nhận thanh toán, in hóa đơn | [Xem](10-doc-hieu-file-backend.md#be-admin-order-controller) |
| `app/Http/Controllers/Admin/UserController.php` | Danh sách khách, lịch sử mua, khóa và mở khóa | [Xem](10-doc-hieu-file-backend.md#be-admin-user-controller) |
| `app/Http/Controllers/Admin/CouponController.php` | Mã giảm giá, `checkValue()`, `couponData()` | [Xem](10-doc-hieu-file-backend.md#be-admin-coupon-controller) |
| `app/Http/Controllers/Admin/ReviewController.php` | Lọc, ẩn hiện, xóa đánh giá | [Xem](10-doc-hieu-file-backend.md#be-admin-crud) |
| `app/Http/Controllers/Admin/ContactController.php` | Tin liên hệ: lọc, xem, đánh dấu đã đọc, xóa | [Xem](10-doc-hieu-file-backend.md#be-admin-crud) |
| `app/Http/Controllers/Admin/BackupController.php` | Sao lưu, tải lên, tải về, phục hồi, xóa file `.sql` | [Xem](10-doc-hieu-file-backend.md#be-admin-backup-controller) |

**Form Request**

| File | Vai trò | Đọc chi tiết |
|---|---|---|
| `app/Http/Requests/Admin/CategoryRequest.php` | Tên không trùng, cha có thật, ảnh danh mục | [Form Request](10-doc-hieu-file-backend.md#be-requests) |
| `app/Http/Requests/Admin/ProductRequest.php` | Tên, giá, giá khuyến mãi, hằng `MAX_IMAGES`, rule ảnh | [Form Request](10-doc-hieu-file-backend.md#be-requests) |
| `app/Http/Requests/Admin/CouponRequest.php` | Mã, loại, mức giảm, số lượt, ngày bắt đầu và hết hạn | [Form Request](10-doc-hieu-file-backend.md#be-requests) |
| `app/Http/Requests/Admin/UpdateOrderStatusRequest.php` | Trạng thái thuộc 5 giá trị, hủy thì bắt buộc lý do | [Form Request](10-doc-hieu-file-backend.md#be-requests) |

**Phần bạn viết thêm trong file của người khác**

| File | Phần của bạn | Đọc chi tiết |
|---|---|---|
| `app/Services/OrderService.php` | File của TV3. Bạn viết `changeStatus()`, `markPaid()` | [OrderService](10-doc-hieu-file-backend.md#be-order-service) |
| `app/Models/Order.php` | File của TV1. Bạn viết thêm hàm static `pendingCount()` đếm đơn chờ xác nhận cho menu và trang Tổng quan | [Mảng hằng trong Order](10-doc-hieu-file-backend.md#be-model-constants) |
| `app/Models/Contact.php` | File của TV1. Bạn viết thêm hàm static `unreadCount()` đếm tin chưa đọc cho menu | [Model](10-doc-hieu-file-backend.md#be-models) |
| `app/helpers.php` | File của TV1. Bạn viết `upload_image()`, `unique_slug()`, `delete_uploaded_image()` ở GĐ8 | [Helpers](10-doc-hieu-file-backend.md#be-helpers) |

**View**

| File | Vai trò | Đọc chi tiết |
|---|---|---|
| `resources/views/layouts/admin.blade.php` | Khung chung mọi trang quản trị | [Layout](11-doc-hieu-file-giao-dien.md#fe-layouts) |
| `resources/views/admin/partials/sidebar.blade.php` | Menu trái, số đơn chờ, số tin chưa đọc | [Trang quản trị](11-doc-hieu-file-giao-dien.md#fe-admin) |
| `resources/views/admin/partials/topbar.blade.php` | Tiêu đề trang, nút thao tác, menu tài khoản | [Trang quản trị](11-doc-hieu-file-giao-dien.md#fe-admin) |
| `resources/views/admin/partials/delete-button.blade.php` | Nút xóa dùng chung có `confirm()` | [Trang quản trị](11-doc-hieu-file-giao-dien.md#fe-admin) |
| `resources/views/admin/dashboard.blade.php` | Trang Tổng quan, đoạn script Chart.js cuối trang | [Trang quản trị](11-doc-hieu-file-giao-dien.md#fe-admin) |
| `resources/views/admin/categories/index.blade.php` | Cây danh mục kèm số sản phẩm | [Trang quản trị](11-doc-hieu-file-giao-dien.md#fe-admin) |
| `resources/views/admin/categories/create.blade.php` | Trang thêm danh mục | [Trang quản trị](11-doc-hieu-file-giao-dien.md#fe-admin) |
| `resources/views/admin/categories/edit.blade.php` | Trang sửa danh mục | [Trang quản trị](11-doc-hieu-file-giao-dien.md#fe-admin) |
| `resources/views/admin/categories/_form.blade.php` | Form dùng chung thêm và sửa, có ảnh và ô "xóa ảnh" | [Trang quản trị](11-doc-hieu-file-giao-dien.md#fe-admin) |
| `resources/views/admin/products/index.blade.php` | Thanh lọc, bảng sản phẩm, 2 nút bật tắt nhanh | [Trang quản trị](11-doc-hieu-file-giao-dien.md#fe-admin) |
| `resources/views/admin/products/create.blade.php` | Trang thêm sản phẩm | [Trang quản trị](11-doc-hieu-file-giao-dien.md#fe-admin) |
| `resources/views/admin/products/edit.blade.php` | Trang sửa: form thông tin rồi khung biến thể | [Trang quản trị](11-doc-hieu-file-giao-dien.md#fe-admin) |
| `resources/views/admin/products/_form.blade.php` | Form thông tin và ảnh, `enctype="multipart/form-data"` | [Trang quản trị](11-doc-hieu-file-giao-dien.md#fe-admin) |
| `resources/views/admin/products/_variants.blade.php` | Bảng biến thể, form sửa tồn kho, form thêm biến thể | [Trang quản trị](11-doc-hieu-file-giao-dien.md#fe-admin) |
| `resources/views/admin/orders/index.blade.php` | Tab trạng thái kèm số đơn, thanh lọc, bảng đơn | [Trang quản trị](11-doc-hieu-file-giao-dien.md#fe-admin) |
| `resources/views/admin/orders/show.blade.php` | Chi tiết đơn, nút chuyển trạng thái, form hủy, xác nhận thanh toán | [Trang quản trị](11-doc-hieu-file-giao-dien.md#fe-admin) |
| `resources/views/admin/orders/print.blade.php` | Hóa đơn bản in khổ A4, không dùng layout quản trị | [Trang quản trị](11-doc-hieu-file-giao-dien.md#fe-admin) |
| `resources/views/admin/users/index.blade.php` | Danh sách khách, số đơn, tổng chi tiêu | [Trang quản trị](11-doc-hieu-file-giao-dien.md#fe-admin) |
| `resources/views/admin/users/show.blade.php` | Hồ sơ khách, lịch sử đơn | [Trang quản trị](11-doc-hieu-file-giao-dien.md#fe-admin) |
| `resources/views/admin/users/_toggle.blade.php` | Nút khóa và mở khóa có `confirm()` | [Trang quản trị](11-doc-hieu-file-giao-dien.md#fe-admin) |
| `resources/views/admin/coupons/index.blade.php` | Danh sách mã kèm số đơn đã dùng | [Trang quản trị](11-doc-hieu-file-giao-dien.md#fe-admin) |
| `resources/views/admin/coupons/create.blade.php` | Trang tạo mã | [Trang quản trị](11-doc-hieu-file-giao-dien.md#fe-admin) |
| `resources/views/admin/coupons/edit.blade.php` | Trang sửa mã | [Trang quản trị](11-doc-hieu-file-giao-dien.md#fe-admin) |
| `resources/views/admin/coupons/_form.blade.php` | Form mã giảm giá, ô "Giảm tối đa" ẩn hiện theo loại | [Trang quản trị](11-doc-hieu-file-giao-dien.md#fe-admin) |
| `resources/views/admin/reviews/index.blade.php` | Lọc, ẩn hiện, xóa đánh giá | [Trang quản trị](11-doc-hieu-file-giao-dien.md#fe-admin) |
| `resources/views/admin/contacts/index.blade.php` | Danh sách tin liên hệ, tin chưa đọc lên đầu | [Trang quản trị](11-doc-hieu-file-giao-dien.md#fe-admin) |
| `resources/views/admin/contacts/show.blade.php` | Nội dung tin, nút trả lời qua email, đánh dấu đã đọc | [Trang quản trị](11-doc-hieu-file-giao-dien.md#fe-admin) |
| `resources/views/admin/backups/index.blade.php` | Trang Sao lưu dữ liệu: tạo, tải lên, danh sách file | [Trang quản trị](11-doc-hieu-file-giao-dien.md#fe-admin) |

**CSS và JavaScript**

| File | Vai trò | Đọc chi tiết |
|---|---|---|
| `public/css/admin.css` | Giao diện quản trị dựa trên token của `app.css`: sidebar, bảng, thẻ thống kê, form, sao lưu, hóa đơn in (`@media print`), mục "Rà soát điện thoại" | [CSS](11-doc-hieu-file-giao-dien.md#fe-css) |
| Script viết thẳng trong trang | Chart.js ở `admin/dashboard`; `onchange` ở `admin/coupons/_form`; `onclick="window.print()"` ở `admin/orders/print`; các `onsubmit` có `confirm()` | [Script trong trang](11-doc-hieu-file-giao-dien.md#fe-inline-js) |

**Test và tài liệu**

| File | Vai trò | Đọc chi tiết |
|---|---|---|
| `tests/Feature/Http/Controllers/Admin/OrderControllerTest.php` | Test 6 và 7: không nhảy cóc, không quay lùi | [tests](10-doc-hieu-file-backend.md#be-tests) |
| `tests/Feature/Http/Controllers/Admin/DashboardControllerTest.php` | Test 8: khách hàng nhận 403 ở `/admin` | [tests](10-doc-hieu-file-backend.md#be-tests) |
| `docs/05-giai-doan-5-quan-tri.md` | Tài liệu lịch sử của Giai đoạn 5 | [Mở](05-giai-doan-5-quan-tri.md) |
| `README.md`, mục "Sao lưu và phục hồi" | Hướng dẫn 3 cách sao lưu và phục hồi | [Mở](../README.md#sao-lưu-và-phục-hồi) |

## 5. Phối hợp với thành viên khác

| Phần của bạn | Thành viên liên quan | Điều cần giữ nguyên |
|---|---|---|
| Nhóm route quản trị | TV1 (chủ `routes/web.php`, middleware `admin`) | Route quản trị mới phải nằm trong nhóm có `name('admin.')` và `middleware(['auth', 'admin'])`; giữ tên route `admin.*` vì menu, nút, test gọi bằng `route()` |
| Khóa tài khoản | TV1 (`EnsureUserIsActive`, `LoginController`) | Cột `is_active` là `false` nghĩa là bị khóa; middleware dựa vào đó để đăng xuất khách |
| Luồng trạng thái đơn | TV1 (model `Order`) | Đọc luồng từ `Order::NEXT_STATUSES`, kiểm bằng `Order::canChangeTo()`; giữ đúng nhãn "Chờ xác nhận", "Đang giao", "Hoàn thành" vì 2 test so khớp câu lỗi |
| Hủy đơn từ trang quản trị | TV3 (`OrderService::cancel()`) | `changeStatus()` gọi `cancel($order, $reason)` với tham số thứ 3 mặc định `false`; không tự trừ, cộng kho ở trang quản trị |
| Chi tiết đơn | TV3 (`_timeline`, `_totals`, `<x-status-badge>`) | Truyền đúng biến `$order` khi `@include` 2 partial của TV3 |
| Mã giảm giá | TV3 (`Coupon::checkUsable()`) | Lưu `expires_at` tới 23:59:59, mã viết hoa; không cho sửa `used_count` ở trang quản trị, chỉ `OrderService` được tăng giảm |
| Xác nhận thanh toán | TV3 (`Order::needsTransfer()`, `OrderPolicy::cancel`) | Đánh dấu `is_paid` thì mã VietQR ở trang khách tự ẩn và khách không tự hủy đơn được nữa; đơn chuyển khoản phải được đánh dấu trước khi xác nhận |
| Sản phẩm hiện ở cửa hàng | TV2 (trang khách) | Slug sinh lại từ tên mỗi lần lưu, nên đổi tên là đổi đường dẫn `/san-pham/{slug}`; `is_active` tắt thì trang khách không hiện; ảnh đứng đầu là ảnh của thẻ sản phẩm |
| Đánh giá, liên hệ | TV3 (form đánh giá), TV2 (form liên hệ) | Ẩn đánh giá bằng `is_visible`, trang sản phẩm chỉ đọc đánh giá đang hiện; tin liên hệ mới có `is_read` là `false` |
| Giao diện | TV2 (`app.css`), TV1 (`partials/flash`, `<x-input>`, `<x-alert>`, `active_class()`) | Layout quản trị nạp `app.css` trước `admin.css`; dùng lại token màu, nút `btn-bloom`, component có sẵn thay vì viết mới |
| Dữ liệu mẫu | TV1 (`database/bloomie.sql`) | Bản sao lưu cùng dạng với `bloomie.sql`; phục hồi thay toàn bộ dữ liệu, kể cả bảng `users` |

## 6. Tự kiểm tra trên máy

Các thao tác dưới đây ghi dữ liệu vào CSDL. Trước khi thử, bấm **Tạo bản sao lưu ngay** ở `/admin/sao-luu`; thử xong thì phục hồi bản đó, hoặc Import lại `database/bloomie.sql`.

| Mở hoặc chạy | Thao tác | Kết quả mong đợi |
|---|---|---|
| Terminal tại thư mục dự án | `php artisan test tests/Feature/Http/Controllers/Admin` | 3 test đạt |
| http://websitethoitrang.test:8080/admin | Đăng nhập `khach@bloomie.test` / `12345678` rồi mở địa chỉ này | Trang 403 "Khu vực này chỉ dành cho quản trị viên." |
| http://websitethoitrang.test:8080/admin | Đăng nhập `admin@bloomie.test` / `12345678` | 4 thẻ số liệu, biểu đồ đường 6 tháng, biểu đồ tròn, top 5 sản phẩm, top 5 khách, 5 đơn mới |
| Trang Tổng quan | Bấm thẻ "Biến thể sắp hết hàng" | Danh sách sản phẩm đã lọc sẵn `stock=low` |
| http://websitethoitrang.test:8080/admin/products/create | Thêm sản phẩm kèm 2 ảnh | Chuyển tới trang sửa, nhảy tới khung biến thể; 2 file mới trong `public/uploads/products` |
| Trang sửa sản phẩm vừa thêm | Thêm biến thể size M, màu "Hồng phấn", rồi thêm lại đúng biến thể đó | Lần 1 có SKU dạng `BL...-M-HONGPHAN`; lần 2 báo "Sản phẩm đã có biến thể size M màu Hồng phấn." |
| Trang sửa sản phẩm | Chọn tải lên một file `.txt` rồi Lưu | Dưới ô ảnh hiện "File tải lên phải là ảnh." |
| http://websitethoitrang.test:8080/admin/orders | Mở một đơn "Chờ xác nhận", bấm "Chuyển sang Đã xác nhận", rồi bấm hủy mà để trống lý do | Lần 1 chuyển được; lần 2 báo "Hủy đơn cần ghi lý do để khách nắm được." |
| Trang chi tiết đơn | Bấm "In hóa đơn", rồi Ctrl + P | Trang hóa đơn riêng; bản xem trước khi in không có nút, vừa khổ A4 |
| http://websitethoitrang.test:8080/admin/coupons/create | Tạo mã loại phần trăm với mức giảm 150 | Báo "Mã giảm theo phần trăm chỉ được từ 1 đến 100." |
| http://websitethoitrang.test:8080/admin/categories | Bấm xóa danh mục đang có sản phẩm | Báo lỗi "... còn sản phẩm, hãy chuyển sản phẩm sang danh mục khác trước." |
| http://websitethoitrang.test:8080/admin/users | Trình duyệt thứ hai đăng nhập `khach@bloomie.test`; trang quản trị khóa tài khoản đó; trình duyệt thứ hai tải lại trang | Khách bị đăng xuất, về trang đăng nhập kèm thông báo; nhớ mở khóa lại |
| http://websitethoitrang.test:8080/admin/sao-luu | Bấm **Tạo bản sao lưu ngay**, bấm biểu tượng tải về; mở thêm địa chỉ `/admin/sao-luu/abc.txt` | Có file `bloomie-<ngày>-<giờ>.sql` trong bảng và tải về được; địa chỉ `abc.txt` trả 404 |

| Lỗi hay gặp | Cách sửa |
|---|---|
| Mở `/admin` ra trang 403 | Đang đăng nhập tài khoản khách: đăng xuất rồi đăng nhập `admin@bloomie.test` |
| Biểu đồ trống, menu thả xuống không mở | Máy không có mạng nên không tải được Chart.js, Bootstrap từ CDN |
| Tải ảnh lên báo không ghi được file | Kiểm tra thư mục `public/uploads` có quyền ghi; thư mục tự tạo ở lần tải ảnh đầu tiên |
| Phục hồi báo "dừng ở câu lệnh thứ N" | File hỏng hoặc không phải bản sao lưu MySQL: bấm **Phục hồi** ở file `truoc-phuc-hoi-...` mới nhất |
| Phục hồi xong bị đưa về trang đăng nhập | File không có tài khoản quản trị đang dùng: đăng nhập lại bằng tài khoản có trong file, ví dụ `admin@bloomie.test` |
| Doanh thu tháng này nhỏ hơn hẳn tháng trước | Đúng thiết kế: tháng này chỉ tính từ ngày 1 tới hôm nay, tháng trước tính cả tháng |

## 7. Chuẩn bị vấn đáp

Đáp án đầy đủ nằm trong [07-cau-hoi-van-dap.md](07-cau-hoi-van-dap.md). Mỗi câu nên tập trả lời trong 1 phút, rồi mở đúng file, đúng hàm để chỉ cho giảng viên.

**[Câu 16. Biểu đồ doanh thu 6 tháng lấy số liệu bằng truy vấn nào?](07-cau-hoi-van-dap.md#câu-16-biểu-đồ-doanh-thu-6-tháng-lấy-số-liệu-bằng-truy-vấn-nào)**
- Vòng lặp PHP 6 lần, mỗi tháng một câu `SELECT SUM(total) ... WHERE status = 'completed' AND created_at BETWEEN ...`.
- Chỉ tính đơn hoàn thành; tháng không có đơn tự ra 0.
- Không dùng `DATE_FORMAT` vì hàm này chỉ MySQL có, còn test chạy SQLite.

**[Câu 17. Biểu đồ tròn doanh thu theo danh mục gom sản phẩm của danh mục con vào danh mục gốc thế nào?](07-cau-hoi-van-dap.md#câu-17-biểu-đồ-tròn-doanh-thu-theo-danh-mục-gom-sản-phẩm-của-danh-mục-con-vào-danh-mục-gốc-thế-nào)**
- Bước 1: JOIN 4 bảng, `GROUP BY products.category_id`, ra doanh thu từng danh mục.
- Bước 2: `foreach` trên `Category::menu()` cộng doanh thu danh mục con vào danh mục gốc.
- Tách 2 bước để giải thích được bằng kiến thức Lab 5, không cần nối bảng `categories` với chính nó.

**[Câu 18. "Top 5 khách thân thiết" dùng HAVING thế nào? WHERE khác HAVING ở đâu?](07-cau-hoi-van-dap.md#câu-18-top-5-khách-thân-thiết-dùng-having-thế-nào-where-khác-having-ở-đâu)**
- WHERE lọc từng dòng đơn **trước** khi gom: chỉ giữ đơn hoàn thành.
- HAVING lọc từng nhóm **sau** khi gom: chỉ giữ khách có từ 2 đơn, hằng `LOYAL_MIN_ORDERS`.
- `GROUP BY` ghi đủ `users.id, users.name, users.email` vì MySQL bật chế độ `ONLY_FULL_GROUP_BY`.

**[Câu 19. Đổi trạng thái đơn được kiểm tra ở đâu? Ẩn nút trên giao diện chưa đủ sao?](07-cau-hoi-van-dap.md#câu-19-đổi-trạng-thái-đơn-được-kiểm-tra-ở-đâu-ẩn-nút-trên-giao-diện-chưa-đủ-sao)**
- Luồng khai báo một chỗ trong `Order::NEXT_STATUSES`; server kiểm lại bằng `Order::canChangeTo()` trong `OrderService::changeStatus()`.
- Ai sửa HTML hay gửi request bằng công cụ vẫn bị chặn; 2 test số 6 và 7 chứng minh điều này.
- Đổi trạng thái, xác nhận thanh toán và hủy đơn đều khóa dòng đơn: khách hủy đúng lúc admin bấm xác nhận thì bên sau bị chặn, đơn đã hủy không bị ghi đè thành "Đã xác nhận".
- Đơn chuyển khoản chưa nhận tiền không xác nhận, giao được; chỉ đơn COD hoàn thành mới tự thành đã thanh toán.

**[Câu 20. Tải ảnh sản phẩm lên thế nào cho an toàn? Biến thể quản lý ra sao?](07-cau-hoi-van-dap.md#câu-20-tải-ảnh-sản-phẩm-lên-thế-nào-cho-an-toàn-biến-thể-quản-lý-ra-sao)**
- `ProductRequest` kiểm tra loại ảnh theo nội dung thật, tối đa 2MB, tối đa 8 ảnh mỗi lần.
- `upload_image()` đặt tên mới, `move()` vào `public/uploads/products`; `delete_uploaded_image()` chỉ xóa đường dẫn `uploads/`.
- Biến thể: 3 route thêm, sửa tồn kho, xóa; SKU dạng `BL042-M-HONGPHAN`; chặn trùng size và màu.

**[Câu 21. Sao lưu và phục hồi dữ liệu trên trang quản trị làm thế nào?](07-cau-hoi-van-dap.md#câu-21-sao-lưu-và-phục-hồi-dữ-liệu-trên-trang-quản-trị-làm-thế-nào)**
- Sao lưu: `SHOW TABLES`, `SHOW CREATE TABLE`, mỗi dòng một câu `INSERT`, giá trị qua `quote()` của PDO, ghi bằng `fopen`, `fwrite`.
- Phục hồi: tự tạo bản `truoc-phuc-hoi-...` trước, rồi chạy từng câu lệnh, lỗi thì dừng và báo đúng câu.
- An toàn: file nằm ngoài thư mục `public`, tham số `{file}` có regex chặn `../`, chỉ quản trị viên vào được.

**Câu hỏi thêm nên chuẩn bị**, lấy từ mục [Ngoài 21 câu](07-cau-hoi-van-dap.md#ngoài-21-câu-ai-trong-nhóm-cũng-nên-trả-lời-được):
- Khóa tài khoản khách thì khách đang đăng nhập bị gì? Bạn trả lời phần nút khóa, phần middleware đăng xuất xem [Luồng 18](09-doc-hieu-luong-hoat-dong.md#luong-18).
- Phần mình làm khó nhất là gì? Gợi ý: phục hồi phải chạy từng câu, vì chạy cả file một lần thì MySQL bỏ qua lỗi ở giữa.
- Một request đi qua những bước nào? Lấy ví dụ bấm "Chuyển sang Đã xác nhận": route, middleware `auth` và `admin`, Form Request, controller, service, model, `back()` kèm thông báo.

## 8. Việc còn lại khi bàn giao

| Việc | Nằm ở đâu | Ghi chú |
|---|---|---|
| Ôn 6 câu vấn đáp 16 tới 21 | [07-cau-hoi-van-dap.md](07-cau-hoi-van-dap.md) | Tập trả lời và chỉ vào code |
| Báo cáo chương 2: mục 2.10 "Thống kê và trực quan dữ liệu", mục 2.11 "Sao lưu và phục hồi dữ liệu"; viết cùng TV1 mục 2.2 MySQL và 2.4 Eloquent, Query Builder | [docs/07, mục 3](07-giai-doan-7-ban-giao.md#3-dàn-ý-báo-cáo-word) | Ví dụ lấy từ `DashboardController`, `BackupController` |
| Báo cáo chương 3, mục 3.2: đặc tả 2 use case "Thêm sản phẩm và biến thể", "Sao lưu và phục hồi" | [docs/07, mục 3](07-giai-doan-7-ban-giao.md#3-dàn-ý-báo-cáo-word) | Theo bảng mẫu đặc tả use case "Đặt hàng" của TV3 |
| Báo cáo chương 4: mục 4.3 giao diện quản trị, mục 4.4 hai đoạn code tiêu biểu | [docs/07, mục 3](07-giai-doan-7-ban-giao.md#3-dàn-ý-báo-cáo-word) | Đoạn code: top khách thân thiết trong `DashboardController::index()`; `BackupController::createBackup()` và `restore()` |
| Slide 11 "Trang quản trị và thống kê", 12 "Quản lý sản phẩm và đơn", 13 "Sao lưu và phục hồi" | [docs/07, mục 4](07-giai-doan-7-ban-giao.md#4-dàn-ý-slide) | Mỗi slide khoảng 1 phút, dùng ảnh 18, 20, 21, 22, 24 |
| Video demo: cảnh "Quản trị" từ 2:45 tới 3:25 và cảnh "Sao lưu" từ 3:25 tới 3:45 | [docs/07, mục 5](07-giai-doan-7-ban-giao.md#5-kịch-bản-video-demo) | Lời thoại gợi ý có sẵn trong kịch bản |
| Chụp lại ảnh 18 tới 22 và chụp mới ảnh 24 | `docs/screenshots` | Đã chụp lại, thêm ảnh 27 đến 34 cho các trang quản trị khác; danh sách ảnh ở [docs/07, mục 1](07-giai-doan-7-ban-giao.md#1-danh-sách-file-theo-thành-viên) |
| Checklist nộp bài, dòng 3: một bản sao lưu ngay trước khi nộp | [docs/07, mục 2](07-giai-doan-7-ban-giao.md#2-sản-phẩm-bàn-giao-và-checklist-nộp-bài) | Làm cùng TV1: Import lại `database/bloomie.sql`, tạo bản sao lưu ở trang Sao lưu dữ liệu, tải về |
| Bảng tự đánh giá đóng góp, dòng TV4 | [docs/07, mục 6](07-giai-doan-7-ban-giao.md#6-mẫu-bảng-tự-đánh-giá-đóng-góp-phụ-lục-b-của-báo-cáo) | Số commit lấy bằng `git shortlog -sn --all` |

## 9. Lộ trình đọc hiểu

1. Đọc [docs/08, mục 3](08-doc-hieu-tong-quan.md#3-luồng-0-một-yêu-cầu-đi-từ-trình-duyệt-tới-csdl-rồi-quay-về): biết một request đi qua route, middleware, controller, model, view thế nào.
2. Mở `routes/web.php`, đọc nhóm `prefix('admin')`, rồi chạy `php artisan route:list --name=admin`: thấy đủ 45 route của mình và controller tương ứng.
3. Mở `resources/views/layouts/admin.blade.php`, `sidebar`, `topbar`, phần đầu `public/css/admin.css`: hiểu khung chung và cách trang con điền `@section`.
4. Đọc [Luồng 16](09-doc-hieu-luong-hoat-dong.md#luong-16) rồi `CategoryController`, `CategoryRequest`, 4 view danh mục: nắm mẫu CRUD, phần còn lại đọc nhanh hơn.
5. Đọc [Luồng 15](09-doc-hieu-luong-hoat-dong.md#luong-15) rồi `ProductController`, `ProductRequest`, 3 helper ảnh trong `app/helpers.php`, `ProductVariantController`, `_variants`: hiểu tải ảnh và SKU.
6. Đọc [Luồng 17](09-doc-hieu-luong-hoat-dong.md#luong-17), mảng `NEXT_STATUSES` trong `app/Models/Order.php`, `changeStatus()`, `markPaid()` trong `app/Services/OrderService.php`, rồi `Admin\OrderController`, `admin/orders/show`: hiểu vì sao luồng phải kiểm ở server.
7. Đọc [Luồng 18](09-doc-hieu-luong-hoat-dong.md#luong-18), `UserController`, `_toggle`, rồi middleware `EnsureUserIsActive` của TV1: hiểu khóa tài khoản có hiệu lực ra sao.
8. Đọc [Luồng 14](09-doc-hieu-luong-hoat-dong.md#luong-14), `DashboardController`, `admin/dashboard`. Chép câu SQL trong chú thích của từng truy vấn, chạy trong HeidiSQL rồi so với số trên trang.
9. Đọc [Luồng 20](09-doc-hieu-luong-hoat-dong.md#luong-20), `BackupController`, `admin/backups/index`. Tạo một bản sao lưu, mở file `.sql` bằng VS Code để thấy `DROP TABLE`, `CREATE TABLE`, `INSERT`.
10. Đọc 2 file test, chạy `php artisan test tests/Feature/Http/Controllers/Admin`, rồi chạy `php artisan test` cho đủ 8 test của nhóm.
11. Làm hết bảng tự kiểm tra ở mục 6, rồi tập trả lời câu 16 tới 21 thành tiếng, mỗi câu chỉ được vào đúng file, đúng hàm.
