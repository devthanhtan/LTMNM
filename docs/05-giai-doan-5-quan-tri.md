# Giai đoạn 5 – Quản trị

> **Tài liệu lịch sử.** File này ghi lại cách làm ở giai đoạn trên, trước khi đồ án được đơn giản hóa ở Giai đoạn 8 (16/10/2026).
> Nhiều kỹ thuật nhắc tới bên dưới đã bỏ hoặc được viết lại ở mức kiến thức đã học (Lab 1 đến Lab 7). Code hiện tại xem
> [docs/08](08-doc-hieu-tong-quan.md) tới [docs/11](11-doc-hieu-file-giao-dien.md); danh sách thay đổi và lý do xem
> [docs/12](12-giai-doan-8-don-gian-hoa.md).

> Trang Tổng quan có thống kê và biểu đồ, CRUD danh mục, sản phẩm (ảnh, biến thể), mã giảm giá; quản lý đơn hàng
> theo đúng luồng trạng thái kèm in hóa đơn; khách hàng, đánh giá, liên hệ. Người phụ trách chính: **TV4**.
> Kiểm chứng bằng 87 test PHPUnit mới; toàn bộ dự án 162/162 test đạt; đã chạy thật trên Chrome và MySQL (mục 7).

## 1. Danh sách file theo thành viên

| Thành viên | File |
|---|---|
| **TV4** (tạo mới) | `app/Services/DashboardService.php`, `ProductAdminService.php`, `ImageUploadService.php` · `app/Http/Controllers/Admin/DashboardController.php`, `CategoryController.php`, `ProductController.php`, `OrderController.php`, `UserController.php`, `CouponController.php`, `ReviewController.php`, `ContactController.php` · `app/Http/Requests/Admin/CategoryRequest.php`, `ProductRequest.php`, `CouponRequest.php`, `UpdateOrderStatusRequest.php` · `resources/views/admin/dashboard` · `admin/categories/index`, `create`, `edit`, `_form` · `admin/products/index`, `create`, `edit`, `_form`, `_variant-row` · `admin/orders/index`, `show`, `print` · `admin/users/index`, `show`, `_toggle` · `admin/coupons/index`, `create`, `edit`, `_form` · `admin/reviews/index` · `admin/contacts/index`, `show` · `admin/partials/delete-button` · `public/js/admin.js` · phần "Giai đoạn 5" cuối `public/css/admin.css` · 12 file test (mục 7) |
| **TV4** (bổ sung vào file có sẵn) | `app/Services/OrderService.php` của TV3 (thêm `changeStatus()`, `markPaid()`) · `layouts/admin.blade.php` (nạp `admin.js`; sau lượt kiểm tra trình duyệt nạp thêm partial `view-transition-guard` của TV2) · `routes/web.php` (36 route quản trị, TV1 duyệt) |
| **TV1** (duyệt) | `routes/web.php`; test `Http/Middleware/EnsureUserIsActiveTest` kiểm chứng middleware khóa tài khoản của GĐ2 |
| **TV2, TV3** | Không đổi file trong giai đoạn này. Trang chi tiết đơn của admin dùng lại partial timeline và bảng tiền của TV3 |

## 2. Trang Tổng quan

Doanh thu chỉ tính đơn **hoàn thành** (đơn chờ, đang giao vẫn có thể bị hủy). Truy vấn viết bằng Query Builder với JOIN và GROUP BY, câu SQL thuần tương đương nằm ngay trên mỗi hàm của `DashboardService`.

| Số liệu | Cách tính |
|---|---|
| Doanh thu tháng này | Tổng `orders.total` từ ngày 1 tới hiện tại, so với **cùng kỳ** tháng trước (ngày 1 tới cùng ngày, cùng giờ) |
| Đơn chờ xác nhận | `COUNT(*)` đơn `pending`, bấm vào là tới danh sách đơn đã lọc sẵn |
| Khách hàng | Số tài khoản `customer` |
| Biến thể sắp hết hàng | Biến thể còn dưới 5 chiếc của sản phẩm đang bán, bấm vào là danh sách sản phẩm lọc sẵn |
| Biểu đồ đường | Doanh thu theo tháng trong 6 tháng, tháng không có đơn vẫn hiện số 0 |
| Biểu đồ tròn | Doanh thu theo danh mục **gốc**: `LEFT JOIN categories AS parents` rồi `COALESCE(parents.name, categories.name)` để cộng danh mục con vào danh mục cha |
| Top 5 sản phẩm, top 5 khách, 5 đơn mới nhất | `SUM(quantity)`, `SUM(total)` có `GROUP BY`, `ORDER BY ... DESC LIMIT 5` |

**VÌ SAO so cùng kỳ:** ngày 15 mà đem nửa tháng này so với cả tháng trước thì tháng nào cũng như đang giảm một nửa.

Hàm định dạng tháng đổi theo loại CSDL: MySQL dùng `DATE_FORMAT`, SQLite của PHPUnit dùng `strftime`. Chart.js 4.5.1 chỉ nạp ở trang này (ghim phiên bản, có mã SRI). Mỗi biểu đồ có kèm bảng số liệu ẩn để trình đọc màn hình đọc được. Số trên các thẻ đếm tăng dần khi tải trang, và giữ nguyên nếu người dùng bật giảm chuyển động.

## 3. Danh mục và sản phẩm

- **Danh mục 2 cấp:** danh mục cha phải là danh mục gốc. Danh mục đang có con thì không thể thành con của danh mục khác. Không xóa được danh mục còn sản phẩm hoặc còn danh mục con, và trang báo rõ lý do.
- **Slug tự sinh:** để trống ô slug thì trait `HasSlug` (GĐ1) tự tạo từ tên, trùng thì thêm `-2`, `-3`.
- **Ảnh tải lên:** kiểm tra định dạng JPG, PNG, WEBP theo nội dung thật của file, tối đa 2MB, tối đa 8 ảnh mỗi lần. File lưu ở `storage/app/public/products` với tên ngẫu nhiên 40 ký tự và hiển thị qua `public/storage` (lệnh `storage:link`).
- **Sắp xếp ảnh:** nút trái, phải đổi chỗ khối ảnh, các ô ẩn `image_order[]` đi theo thứ tự mới. Ảnh đứng đầu là ảnh đại diện (`products.thumbnail`).
- **Xóa:** chỉ xóa file admin từng tải lên. Ảnh picsum và ảnh mẫu trong `public/images/seed` không bao giờ bị xóa. Xóa sản phẩm thì CSDL xóa theo ảnh, biến thể, đánh giá, yêu thích; dòng hàng của đơn cũ chỉ mất liên kết nhưng vẫn đủ tên và giá nhờ dữ liệu chụp lại lúc đặt.
- **Biến thể:** thêm hoặc xóa dòng ngay trong form. Khi lưu, dòng bị bỏ được xóa TRƯỚC rồi mới sửa, thêm, để không vướng ràng buộc unique(size, màu). Hai dòng trùng size và màu bị báo lỗi theo số dòng. SKU để trống thì tự tạo theo mẫu dữ liệu mẫu, VD `BL007-M-HONGPHAN`.
- **Ô giá** nhận cả kiểu gõ "450.000". Giá khuyến mãi phải nhỏ hơn giá gốc.
- **Lưu nhiều bảng trong 1 transaction.** File ảnh được lưu trước; nếu CSDL lỗi thì file vừa lưu bị xóa để không còn file "mồ côi".

## 4. Đơn hàng

```mermaid
stateDiagram-v2
    [*] --> pending: Khách đặt hàng
    pending --> confirmed: Admin xác nhận
    confirmed --> shipping: Giao cho đơn vị vận chuyển
    shipping --> completed: Giao thành công (đơn COD tự thành đã thanh toán)
    pending --> cancelled: Khách hoặc admin hủy, hoàn kho
    confirmed --> cancelled: Admin hủy, hoàn kho
    completed --> [*]
    cancelled --> [*]
```

- Trang chi tiết chỉ hiện nút cho các bước kế tiếp hợp lệ (`OrderStatus::nextStatuses()`). `OrderService::changeStatus()` vẫn kiểm tra lại bằng `canTransitionTo()` sau khi khóa dòng đơn, nên gửi trạng thái sai luồng bằng cách sửa HTML cũng bị chặn.
- Hủy đơn bắt buộc ghi lý do và đi qua `OrderService::cancel()` của TV3: hoàn kho và trả lại lượt dùng mã giảm giá trong cùng transaction.
- **Đánh dấu đã thanh toán:** dùng cho đơn chuyển khoản sau khi đối chiếu sao kê, nội dung chuyển khoản là mã đơn. QR ở trang của khách tự biến mất.
- **In hóa đơn:** trang riêng mở ở tab mới, không có menu quản trị. Khi in, CSS `@media print` ẩn nút, bỏ nền và khung, vừa khổ A4.
- **Lọc:** tab trạng thái kèm số đơn (1 truy vấn GROUP BY), mã đơn, khoảng ngày, phương thức thanh toán. Khoảng ngày so sánh `created_at >= 00:00:00` và `<= 23:59:59` thay cho `whereDate()` để MySQL dùng được index. Giá trị lạ trên URL bị bỏ qua, không báo lỗi.

## 5. Khách hàng, mã giảm giá, đánh giá, liên hệ

- **Khách hàng:** tìm theo tên, email, số điện thoại; tổng chi tiêu chỉ tính đơn hoàn thành. Khóa tài khoản thì khách bị đăng xuất ở request kế tiếp (middleware GĐ2). Không khóa tài khoản quản trị ở trang này để admin không tự khóa mình.
- **Mã giảm giá:** mã tự viết hoa; loại phần trăm từ 1 đến 100 và có ô giảm tối đa; loại số tiền từ 1.000₫ và bỏ qua ô giảm tối đa. Ngày bắt đầu tính từ 00:00, ngày hết hạn tính tới hết 23:59:59. Số lượt tối đa không được nhỏ hơn số lượt đã dùng. Xóa mã thì đơn cũ vẫn giữ số tiền đã giảm.
- **Đánh giá:** ẩn/hiện bằng `is_visible` (cột không có trong `$fillable`, chỉ thao tác này của admin đổi được), xóa hẳn; lọc theo trạng thái, số sao, từ khóa.
- **Liên hệ:** tin chưa đọc lên đầu; nội dung hiển thị bằng `nl2br(e(...))` nên giữ được xuống dòng mà không chèn được mã HTML; trả lời qua link `mailto:`.
- **Xóa ở mọi trang:** form `@method('DELETE')` kèm hộp xác nhận của `app.js`, sau thao tác có thông báo toast.

## 6. Route

36 route, khớp bảng mục 7.4 của `docs/00-giai-doan-0-khoi-dong.md`. Nhóm CRUD dùng `Route::resource()` với `except` hoặc `only`; các route riêng (bật/tắt, in hóa đơn, đánh dấu thanh toán, đánh dấu đã đọc) khai báo trước resource tương ứng. Toàn bộ nằm trong nhóm `auth` + `admin`.

## 7. Đã kiểm tra

**PHPUnit: 162/162 đạt**, chạy cả theo thứ tự ngẫu nhiên (`--order-by=random`). 87 test mới của giai đoạn này:

| File test | Nội dung chính |
|---|---|
| `Services/DashboardServiceTest` | So cùng kỳ (500.000₫ so với 400.000₫ là +25%); 6 tháng có tháng 0; danh mục con cộng vào danh mục cha; top sản phẩm, top khách; chỉ đơn hoàn thành; biến thể sắp hết của sản phẩm đang bán |
| `Http/Controllers/Admin/DashboardControllerTest` | Khách vãng lai về đăng nhập; khách hàng nhận 403 ở cả 8 trang quản trị; admin mở được cả 8 trang |
| `.../CategoryControllerTest` | Slug tự sinh, ảnh lưu đúng; cấp 3 bị chặn; chặn xóa khi còn sản phẩm hoặc danh mục con; xóa kèm file ảnh |
| `.../ProductControllerTest` | Tạo kèm ảnh và SKU tự sinh; chặn file không phải ảnh và ảnh quá 2MB; trùng size và màu; SKU trùng sản phẩm khác; giá sale không hợp lệ; đồng bộ biến thể và thứ tự ảnh; xóa sản phẩm xóa file nhưng giữ lịch sử đơn; bật/tắt; lọc sắp hết hàng; tìm theo SKU |
| `.../OrderControllerTest` | Đúng luồng; chặn nhảy bước và đi lùi; COD hoàn thành thì đã thanh toán; hủy hoàn kho và trả lượt mã; hủy bắt buộc lý do; không hủy đơn đang giao; đánh dấu thanh toán; lọc mã đơn và khoảng ngày; in hóa đơn |
| `.../UserControllerTest`, `Http/Middleware/EnsureUserIsActiveTest` | Khóa, mở khóa; không khóa admin; tìm theo số điện thoại; chỉ liệt kê khách; khách bị khóa bị đăng xuất ngay, API nhận 401 |
| `.../CouponControllerTest`, `ReviewControllerTest`, `ContactControllerTest` | Mã viết hoa, hết hạn cuối ngày; phần trăm quá 100; ngày sai; mã trùng; lượt tối đa nhỏ hơn đã dùng; xóa mã giữ giảm giá đơn cũ; ẩn, xóa đánh giá; đánh dấu đã đọc; nội dung có `<script>` được escape |
| `Services/ImageUploadServiceTest` | Tên file ngẫu nhiên; chỉ xóa file admin tải lên, không xóa ảnh picsum hay ảnh mẫu |
| `SeedDataPagesTest` | Mở 14 trang quản trị và 14 trang khách với **toàn bộ dữ liệu mẫu** của seeder; môi trường test bật `preventLazyLoading` nên trang nào quên `with()` sẽ làm test thất bại |

**Pint:** đạt. **Biên dịch toàn bộ view Blade:** đạt. Đã chạy `php artisan storage:link`.

**Kiểm tra trên trình duyệt và MySQL thật** (cùng lượt, cùng cách làm với mục 8 của `docs/04-giai-doan-4-mua-hang.md`), không có lỗi console nào:

| Hạng mục | Kết quả |
|---|---|
| Tổng quan | 2 biểu đồ Chart.js vẽ đủ; nhãn T5/2026 đến T10/2026 do nhánh `DATE_FORMAT` của MySQL trả về đúng; biểu đồ tròn đủ 8 danh mục gốc; số đếm dừng đúng giá trị server (11.227.000₫); 5 sản phẩm bán chạy, 5 đơn mới nhất |
| Tạo sản phẩm | Thêm 2 dòng biến thể rồi xóa 1 dòng bằng JS, xem trước 2 ảnh; lưu xong vào trang sửa với SKU tự sinh `BL042-M-HONGPHAN`, `BL042-L-DEN`, ảnh đầu mang nhãn "Ảnh đại diện" |
| Ảnh tải lên | Apache (`websitethoitrang.test:8080`) trả 200 cho `/storage/products/...` |
| Đổi thứ tự ảnh | Bấm mũi tên rồi lưu: ảnh thứ hai thành ảnh đại diện |
| Xóa sản phẩm | Về danh sách kèm toast; file ảnh trong `storage/app/public` bị xóa theo |
| Đơn hàng | Đơn chờ xác nhận chỉ có nút sang "Đã xác nhận" và form hủy; bấm chuyển thì trạng thái đổi kèm toast |
| In hóa đơn | Ở chế độ in, thanh nút bị ẩn và hóa đơn bỏ khung |
| Khách, mã giảm giá, đánh giá, liên hệ | Khóa khách có toast, khách rời danh sách đang hoạt động; mã 150% báo "Mã giảm theo phần trăm chỉ được từ 1 đến 100."; ẩn đánh giá có toast; đánh dấu đã đọc làm số trên menu giảm 1 |
| Điện thoại 390px | Nút menu mở sidebar trượt; Tổng quan, Đơn hàng, Sản phẩm, Tạo sản phẩm không cuộn ngang cả trang |

**Số câu SQL mỗi trang quản trị** trên MySQL với toàn bộ dữ liệu mẫu (thực tế cộng thêm 1 câu đọc người dùng từ session). Không trang nào lazy loading, không câu SQL nào lặp từ 3 lần trở lên:

| Trang | SQL | Trang | SQL |
|---|---|---|---|
| Tổng quan | 13 | Khách hàng / chi tiết khách | 4 / 7 |
| Danh mục / sửa danh mục | 4 / 4 | Mã giảm giá / sửa mã | 4 / 3 |
| Sản phẩm / sửa sản phẩm | 8 / 7 | Đánh giá | 6 |
| Đơn hàng / chi tiết / in hóa đơn | 6 / 7 / 3 | Liên hệ / chi tiết liên hệ | 4 / 3 |

**Việc dọn ở GĐ6:** hai view `client/coming-soon` và `admin/coming-soon` không còn route nào dùng, có thể xóa.
