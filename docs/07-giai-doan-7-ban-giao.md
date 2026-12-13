# Giai đoạn 7 – Bàn giao

> README cho người cài đặt; dàn ý báo cáo Word 5 chương kèm phụ lục; dàn ý 15 slide; kịch bản video demo khoảng 4 phút 30 giây;
> mẫu bảng tự đánh giá đóng góp; checklist nộp bài. Câu hỏi vấn đáp nằm ở file riêng [`07-cau-hoi-van-dap.md`](07-cau-hoi-van-dap.md).
> Người tổng hợp: **TV1**. Mỗi thành viên viết phần báo cáo, slide và câu hỏi vấn đáp thuộc mảng của mình.
> File này đã cập nhật theo code sau Giai đoạn 8, khi đồ án được đơn giản hóa về mức đã học (xem [`docs/12`](12-giai-doan-8-don-gian-hoa.md)).
> Viết tắt trong tài liệu: `docs/09` là file [`09-doc-hieu-luong-hoat-dong.md`](09-doc-hieu-luong-hoat-dong.md); các số khác tương tự.

## 1. Danh sách file theo thành viên

| Thành viên | File |
|---|---|
| **TV1** (tạo mới, tổng hợp) | `README.md` · `docs/07-giai-doan-7-ban-giao.md` · `docs/07-cau-hoi-van-dap.md` |
| **Cả nhóm** | `docs/screenshots/` dùng chung cho README, báo cáo và slide · `docs/diagrams/` (ERD, use case, kiến trúc, trạng thái đơn) · `docs/bao-cao/` (báo cáo `.docx`, `.pdf`, slide `.pptx`, `.pdf`) |
| **TV1, TV2, TV3, TV4** | Mỗi người 5 câu vấn đáp thuộc phần mình trong `docs/07-cau-hoi-van-dap.md`, riêng TV4 có thêm câu 21 về sao lưu |

Bộ ảnh chụp trên dữ liệu mẫu `database/bloomie.sql` ở khổ 1440px, riêng ảnh 23 ghép 3 màn hình điện thoại khổ 390px.
Toàn bộ ảnh đã chụp lại theo giao diện sau Giai đoạn 8. Bảng dưới là 24 ảnh chính; ngoài ra có ảnh `07b` (trang 2 kết quả
tìm kiếm vẫn giữ từ khóa) và ảnh 25 đến 34 cho lỗi validation, chặn 403, các trang quản trị danh mục, đơn hàng, khách hàng,
đánh giá, liên hệ và thông báo flash sau khi thêm, xóa.

| Ảnh | Nội dung | Ảnh | Nội dung |
|---|---|---|---|
| 01 | Trang chủ, hero carousel | 13 | Đặt hàng thành công, VietQR |
| 02 | Danh mục nổi bật | 14 | Đơn hàng của tôi |
| 03 | Hàng mới về | 15 | Chi tiết đơn, timeline, form hủy đơn |
| 04 | Shop the look | 16 | Đăng nhập |
| 05 | Flash sale đếm ngược | 17 | Trang 404 |
| 06 | Gợi ý tìm kiếm trên header | 18 | Quản trị: Tổng quan |
| 07 | Danh sách đang lọc | 19 | Quản trị: danh sách sản phẩm |
| 08 | Sản phẩm yêu thích | 20 | Quản trị: sửa sản phẩm, khung biến thể |
| 09 | Chi tiết sản phẩm | 21 | Quản trị: chi tiết đơn |
| 10 | Thêm vào giỏ ở trang chi tiết, câu thông báo dưới nút | 22 | Hóa đơn bản in |
| 11 | Trang giỏ hàng có mã BLOOMIE10 | 23 | Điện thoại: trang chủ, chi tiết, giỏ |
| 12 | Thanh toán | 24 | Quản trị: Sao lưu dữ liệu |

## 2. Sản phẩm bàn giao và checklist nộp bài

| # | Sản phẩm | Nơi đặt | Phụ trách | ☐ |
|---|---|---|---|---|
| 1 | Mã nguồn, nhánh `main` luôn chạy được | GitHub | TV1 | ☐ |
| 2 | README: cài đặt trên Laragon, Import dữ liệu, tài khoản demo, sao lưu, ảnh chụp | `README.md` | TV1 | ☐ |
| 3 | File dữ liệu `database/bloomie.sql` và một bản sao lưu ngay trước khi nộp | Mã nguồn và thư mục nộp bài | TV1, TV4 | ☐ |
| 4 | Báo cáo Word theo mẫu của khoa | `docs/bao-cao/BaoCao_DoAn_LTMNM_Bloomie.docx` và `.pdf` | Cả nhóm, TV1 ghép | ☐ |
| 5 | Slide 16 trang, kèm bản PDF dự phòng | `docs/bao-cao/Slide_DoAn_LTMNM_Bloomie.pptx` và `.pdf` | Cả nhóm | ☐ |
| 6 | Video demo 3 đến 5 phút | Thư mục nộp bài hoặc link YouTube để chế độ không công khai | TV1 dựng, cả nhóm thuyết minh | ☐ |
| 7 | Bảng tự đánh giá đóng góp | Phụ lục B của báo cáo | Cả nhóm | ☐ |

**Xuất file SQL nộp kèm (ngay trước khi nộp):**

1. Nếu CSDL đang có đơn chạy thử, Import lại `database/bloomie.sql` để dữ liệu đúng bộ mẫu (README, mục Cài đặt).
2. Đăng nhập `admin@bloomie.test`, mở **Sao lưu dữ liệu** › **Tạo bản sao lưu ngay** › bấm biểu tượng tải về.
3. Cách thay thế: HeidiSQL chuột phải CSDL › **Export database as SQL**; phpMyAdmin chọn CSDL › **Export** › **Go**;
   hoặc dòng lệnh trong Terminal của Laragon:

```bash
mysqldump -u root --default-character-set=utf8mb4 --no-tablespaces --result-file=websitethoitrang.sql websitethoitrang
```

Giảng viên Import file này vào một CSDL trống là có đủ bảng và dữ liệu, giống bài sao lưu, phục hồi trên lớp.

## 3. Dàn ý báo cáo Word

Độ dài gợi ý 45 đến 60 trang, trình bày theo mẫu của khoa. Bảng dưới ghi rõ lấy nội dung, hình ở đâu trong dự án để không phải viết lại từ đầu.

Sơ đồ Mermaid trong `docs/` chuyển sang hình bằng cách dán mã vào [mermaid.live](https://mermaid.live), bấm **Actions › PNG** hoặc **SVG**, rồi chèn vào Word.

**Phần mở đầu:** trang bìa · lời cảm ơn · lời cam đoan (nếu học phần yêu cầu khai báo công cụ hỗ trợ đã dùng, ví dụ trợ lý AI, ghi rõ ở đây) · mục lục · danh mục hình, bảng · danh mục từ viết tắt (MVC, ORM, CSRF, XSS, ERD, SKU, COD, CLO...).

### Chương 1. Tổng quan đề tài · 5 đến 6 trang · TV1

| Mục | Nội dung | Lấy từ |
|---|---|---|
| 1.1 Lý do chọn đề tài | Thời trang nữ bán online cạnh tranh bằng trải nghiệm; nhóm muốn kết hợp nghiệp vụ thương mại điện tử với thiết kế giao diện | Mục 2 của đề bài |
| 1.2 Mục tiêu | Gắn với chuẩn đầu ra: CLO1.5 (PHP OOP và MySQL trên Laravel), CLO4 (thiết kế web cho ngành thời trang), CLO3 (làm việc nhóm) | Mục 1 của đề bài |
| 1.3 Phạm vi | Trong phạm vi: website khách và trang quản trị, sao lưu và phục hồi dữ liệu. Ngoài phạm vi: cổng thanh toán tự động, đơn vị vận chuyển, gửi email. Phạm vi đã điều chỉnh theo mức đã học | `README.md`, mục Tính năng · `docs/12`, mục 6 |
| 1.4 Đối tượng sử dụng | Khách nữ 18 đến 30 tuổi, quản trị viên cửa hàng | Mục 2 của đề bài |
| 1.5 Công cụ, môi trường | Laragon, PHP 8.3, Laravel 13, MySQL 8.4, HeidiSQL, VS Code, Git, Chrome DevTools | `README.md`, mục Công nghệ |
| 1.6 Bố cục báo cáo | Tóm tắt 5 chương | |

### Chương 2. Cơ sở lý thuyết · 10 đến 12 trang · mỗi người viết phần gắn với mảng mình

| Mục | Ý chính, kèm ví dụ trong dự án | Người viết |
|---|---|---|
| 2.1 PHP và lập trình hướng đối tượng | Class, thuộc tính, phương thức, `static`, hằng; ví dụ mảng hằng `Order::STATUSES`, hàm `Order::canChangeTo()`, `Product::finalPrice()` | TV1 |
| 2.2 MySQL | Khóa chính, khóa ngoại, index, JOIN, GROUP BY, HAVING, transaction, khóa dòng `SELECT ... FOR UPDATE` | TV1, TV4 |
| 2.3 Laravel và mô hình MVC | Vòng đời request: Route › Middleware › Form Request › Controller › Model › View; Service cho giỏ hàng và đặt hàng | TV1 |
| 2.4 Eloquent và Query Builder | Model, quan hệ `hasMany`, `belongsTo`, quan hệ tự tham chiếu của danh mục; nạp sẵn quan hệ bằng `with()`; `DB::table()`, `join`, `groupBy`, `having` | TV1, TV4 |
| 2.5 Blade | Layout, partial, component (`<x-product-card>`), `@push` và `@stack`, `@csrf`, `@error`, `@can`, thông báo flash | TV2 |
| 2.6 Middleware, Form Request, Policy | Chặn theo vai trò; kiểm tra dữ liệu bằng rule dạng chuỗi; quyền trên từng bản ghi trả về true, false | TV1 |
| 2.7 Bảo mật web | CSRF, XSS, SQL injection, mass assignment, session fixation, giới hạn số lần thử bằng `throttle` | TV1 |
| 2.8 Giao diện, JavaScript | Bootstrap 5 (carousel, dropdown, offcanvas), mobile-first; `fetch` với `FormData`, `createElement`, `setInterval`, `confirm()` | TV2, TV3 |
| 2.9 Nghiệp vụ bán hàng trực tuyến | Giỏ hàng trong session, mã giảm giá, VietQR, vòng đời đơn hàng | TV3 |
| 2.10 Thống kê và trực quan dữ liệu | Doanh thu theo tháng, theo danh mục, khách thân thiết; Chart.js | TV4 |
| 2.11 Sao lưu và phục hồi dữ liệu | Vì sao phải sao lưu; file `.sql` gồm `CREATE TABLE`, `INSERT`; Export, Import bằng phpMyAdmin, `mysqldump` | TV4 |
| 2.12 Kiểm thử tự động | PHPUnit, Feature test, `RefreshDatabase`, factory | TV1 |

### Chương 3. Phân tích và thiết kế · 12 đến 15 trang

| Mục | Nội dung | Lấy từ |
|---|---|---|
| 3.1 Tác nhân và use case | Khách vãng lai, khách hàng, quản trị viên; sơ đồ use case | `docs/00`, mục 6 |
| 3.2 Đặc tả chức năng | Mỗi người đặc tả 2 use case chính của mảng mình theo bảng mẫu bên dưới | Code và `docs/09` |
| 3.3 Sơ đồ ERD | 10 bảng nghiệp vụ và bảng `users` | `docs/00`, mục 5 |
| 3.4 Mô tả bảng | Từ điển dữ liệu từng cột, kiểu, ràng buộc | `docs/01`, mục 7 |
| 3.5 Quy tắc khóa ngoại | Vì sao chọn cascade, restrict hay set null cho từng khóa | `docs/00`, mục "Quy tắc khóa ngoại" |
| 3.6 Sơ đồ luồng | Đăng nhập, lọc sản phẩm, thêm vào giỏ, đặt hàng, trạng thái đơn | `docs/09`, các luồng có dấu ★ |
| 3.7 Kiến trúc và tổ chức mã nguồn | Sơ đồ tầng, cây thư mục | `docs/08`, mục 2 và 4 |
| 3.8 Thiết kế giao diện | Biến màu, phông chữ, bố cục trang chủ, giao diện điện thoại | Mục 5 của đề bài · `public/css/app.css` mục 01 tới 03 · ảnh 01 tới 06 |
| 3.9 Bảng route | Rút gọn theo nhóm khách, xác thực, quản trị, sao lưu | `docs/00`, mục 7 |

Bảng mẫu đặc tả use case, ví dụ use case **Đặt hàng** của TV3:

| Mục | Nội dung |
|---|---|
| Tác nhân | Khách hàng đã đăng nhập |
| Tiền điều kiện | Giỏ hàng có ít nhất 1 sản phẩm còn bán |
| Luồng chính | 1. Mở trang thanh toán, form điền sẵn từ hồ sơ · 2. Chọn COD hoặc chuyển khoản · 3. Bấm Đặt hàng, nút tự khóa · 4. Hệ thống khóa tồn kho, kiểm tra lại số lượng và mã giảm giá, tạo đơn, trừ kho, xóa giỏ · 5. Hiện trang thành công, có VietQR nếu chuyển khoản |
| Luồng phụ | 4a. Có món vừa hết hàng: không tạo đơn, báo tên món · 4b. Mã giảm giá vừa hết lượt: không tạo đơn, báo lý do · 1a. Chưa đăng nhập: chuyển tới đăng nhập, xong quay lại thanh toán |
| Hậu điều kiện | Đơn ở trạng thái "Chờ xác nhận", tồn kho đã trừ, lượt dùng mã tăng 1 |

Gợi ý use case để đặc tả: TV1 đăng ký, đăng nhập · TV2 lọc sản phẩm, tìm kiếm · TV3 đặt hàng, hủy đơn · TV4 thêm sản phẩm và biến thể, sao lưu và phục hồi.

### Chương 4. Cài đặt và kết quả · 12 đến 15 trang

| Mục | Nội dung | Lấy từ |
|---|---|---|
| 4.1 Cài đặt | Các bước trên Laragon, Import `database/bloomie.sql`, tài khoản demo | `README.md` |
| 4.2 Giao diện khách hàng | Hình 4.1 trở đi, mỗi hình một câu chú thích chức năng | Ảnh 01 tới 17, ảnh 23 |
| 4.3 Giao diện quản trị | Tổng quan, sản phẩm, đơn hàng, hóa đơn, sao lưu | Ảnh 18 tới 22, ảnh 24 |
| 4.4 Đoạn code tiêu biểu | Mỗi người chọn 2 đoạn ở bảng dưới, chụp code kèm giải thích ngắn | Code |
| 4.5 Kiểm thử | Bảng 8 test của đề bài; các lượt chạy thử trên CSDL MySQL tạm | `README.md`, mục Kiểm thử · `docs/12`, mục 8 |
| 4.6 Giao diện điện thoại | Mobile-first, vùng bấm 44px, rà soát khổ 375px | `docs/06` mục 4 · `public/css/app.css` mục 35 |

Đoạn code tiêu biểu nên đưa vào báo cáo:

| Người | Đoạn code | Vị trí |
|---|---|---|
| TV1 | Đăng nhập: `Auth::attempt`, chặn tài khoản bị khóa, đổi session ID; route giới hạn 5 lần mỗi phút | `app/Http/Controllers/Auth/LoginController.php`, hàm `store()` · `routes/web.php`, route `login.store` |
| TV1 | Luồng trạng thái đơn bằng mảng hằng | `app/Models/Order.php`, hằng `NEXT_STATUSES`, hàm `canChangeTo()` |
| TV2 | Lọc, sắp xếp sản phẩm bằng `if`, `whereBetween`, `whereIn`, câu SELECT con cho "Bán chạy" | `app/Http/Controllers/Client/ProductController.php`, hàm `listing()` |
| TV2 | Gợi ý tìm kiếm bằng `fetch` và `createElement` | `public/js/search.js` · `app/Http/Controllers/Client/SearchController.php` |
| TV3 | Đặt hàng trong transaction, khóa tồn kho | `app/Services/OrderService.php`, hàm `place()` |
| TV3 | Kiểm tra mã giảm giá bằng if | `app/Models/Coupon.php`, hàm `checkUsable()` |
| TV4 | Top khách thân thiết: JOIN, GROUP BY, HAVING | `app/Http/Controllers/Admin/DashboardController.php`, hàm `index()` |
| TV4 | Sao lưu bằng `SHOW TABLES`, `fopen`, `fwrite`; phục hồi từng câu lệnh | `app/Http/Controllers/Admin/BackupController.php`, hàm `createBackup()`, `restore()` |

### Chương 5. Kết luận · 3 đến 4 trang · TV1 tổng hợp

| Mục | Ý chính |
|---|---|
| 5.1 Kết quả đạt được | Đối chiếu từng mục tiêu ở 1.2 và từng mục "Định nghĩa hoàn thành" của đề bài: chạy được sau khi Import `database/bloomie.sql`, validation tiếng Việt, phân quyền, hiển thị đúng ở 375px và 1440px, không lỗi console, có thông báo phản hồi; code chỉ dùng kiến thức đã học cộng 4 ngoại lệ ghi ở `docs/12` |
| 5.2 Hạn chế | Chuyển khoản do quản trị xác nhận thủ công; chưa gửi email; chưa có chức năng quên mật khẩu; timeline đơn chỉ lưu thời điểm đặt và lần cập nhật gần nhất; tìm kiếm dùng LIKE nên phải gõ đúng chữ "đ"; hai request đặt hàng gửi đúng cùng lúc có thể tạo hai đơn vì không còn khóa session; ảnh sản phẩm mẫu là ảnh minh họa |
| 5.3 Hướng phát triển | Cổng thanh toán (VNPay, MoMo) tự xác nhận; email xác nhận đơn; bảng lịch sử trạng thái đơn; tìm kiếm toàn văn; gợi ý sản phẩm theo lịch sử xem; tự động sao lưu theo lịch; triển khai lên hosting thật |

**Tài liệu tham khảo:** tài liệu Laravel 13.x (laravel.com/docs) · PHP Manual · MySQL 8.4 Reference Manual, mục InnoDB Locking và mysqldump · MDN Web Docs (Fetch API, FormData) · tài liệu Bootstrap 5, Chart.js · tài liệu VietQR · đề cương và bài thực hành học phần Lập trình mã nguồn mở.

**Phụ lục:** A. Bảng phân công chi tiết theo file (lấy mục 1 của từng file `docs/0x` và bảng file ở `docs/12`) · B. Bảng tự đánh giá đóng góp (mục 6 bên dưới) · C. Hướng dẫn cài đặt (README) · D. Kết quả chạy `php artisan test`.

## 4. Dàn ý slide

15 slide, khoảng 14 phút. Mỗi slide tối đa 5 dòng chữ, ưu tiên ảnh thật trong `docs/screenshots`. Dùng màu và phông của dự án: nền `#FFF8FA`, chữ `#2B1E24`, nhấn `#B85C80`, tiêu đề Playfair Display, nội dung Be Vietnam Pro. Xuất thêm bản PDF phòng máy chiếu thiếu phông.

| # | Tiêu đề | Nội dung chính | Hình | Trình bày | Thời gian |
|---|---|---|---|---|---|
| 1 | Bloomie: Dịu dàng là một kiểu cá tính | Tên đề tài, học phần, nhóm, giảng viên hướng dẫn | Ảnh 01 | TV1 | 0:30 |
| 2 | Bài toán và mục tiêu | Cửa hàng thời trang nữ trực tuyến; 3 chuẩn đầu ra CLO1.5, CLO4, CLO3; phạm vi | | TV1 | 0:45 |
| 3 | Công nghệ và kiến trúc | Laravel MVC; Blade, Bootstrap, JavaScript thuần; không npm, Vite; code ở mức kiến thức đã học | Sơ đồ tầng `docs/08` | TV1 | 1:00 |
| 4 | Cơ sở dữ liệu | ERD 11 bảng; quy tắc khóa ngoại; dữ liệu mẫu `bloomie.sql`: 40 sản phẩm, 49 đơn | ERD | TV1 | 1:00 |
| 5 | Bảo mật | CSRF, XSS, mass assignment, giới hạn đăng nhập bằng `throttle`, đổi session ID, middleware, policy | | TV1 | 1:00 |
| 6 | Thiết kế "Soft Editorial" | Biến màu, phông chữ, bố cục trang chủ, mobile-first | Ảnh 01, 02, 04 | TV2 | 1:00 |
| 7 | Trải nghiệm mua sắm | Bộ lọc form GET giữ trên URL, gợi ý tìm kiếm, chi tiết sản phẩm | Ảnh 06, 07, 09 | TV2 | 1:00 |
| 8 | Giỏ hàng và mã giảm giá | Session chỉ lưu id và số lượng, giá luôn đọc lại từ CSDL; thêm vào giỏ bằng `fetch`; 5 điều kiện của mã | Ảnh 10, 11 | TV3 | 1:00 |
| 9 | Đặt hàng an toàn | Transaction và `lockForUpdate`; 2 người mua món cuối thì người sau phải chờ rồi bị từ chối, tồn kho không âm; mạng lag bấm F5 cũng chỉ ra 1 đơn nhờ `checkout_token` | Sơ đồ Luồng 7 `docs/09` | TV3 | 1:15 |
| 10 | VietQR và đơn hàng của khách | QR điền sẵn số tiền và mã đơn; timeline; tự hủy đơn chưa thanh toán và hoàn kho; đơn đã chuyển khoản thì gọi hotline để hoàn tiền | Ảnh 13, 15 | TV3 | 0:45 |
| 11 | Trang quản trị và thống kê | Doanh thu 6 tháng, theo danh mục; JOIN, GROUP BY, HAVING; biểu đồ Chart.js | Ảnh 18 | TV4 | 1:00 |
| 12 | Quản lý sản phẩm và đơn | Ảnh tải lên bằng `move()`, biến thể, SKU tự sinh; luồng trạng thái kiểm tra ở server; in hóa đơn | Ảnh 20, 21, 22 | TV4 | 1:00 |
| 13 | Sao lưu và phục hồi | Tạo bản sao lưu `.sql`, tải về, tải lên, phục hồi có tự sao lưu trước; đúng đề cương mục 3.1.4 | Ảnh 24 | TV4 | 1:00 |
| 14 | Kiểm thử và chất lượng | 8 test của đề bài; chạy thử toàn bộ luồng trên MySQL; rà soát khổ 375px, vùng bấm 44px | Ảnh 23 | TV1 | 1:00 |
| 15 | Kết luận và hướng phát triển | Đạt được, hạn chế, hướng phát triển; mời xem demo và đặt câu hỏi | | TV1 | 0:45 |

## 5. Kịch bản video demo

Khoảng 4 phút 30 giây, quay màn hình 1920 x 1080 bằng OBS Studio, 30 khung hình mỗi giây.

**Chuẩn bị trước khi quay:**

1. Import lại `database/bloomie.sql` để dữ liệu sạch, chạy đoạn SQL dời ngày trong README nếu quay sau ngày 16/10/2026, rồi `php artisan optimize`.
2. Bật OPcache theo mục 3.3 của `docs/06` để trang mở nhanh.
3. Chrome: thu phóng 100%, ẩn thanh dấu trang, tắt thông báo của Windows, mở sẵn 2 cửa sổ: một cửa sổ khách, một cửa sổ ẩn danh cho quản trị.
4. Quay thử một lần, bấm giờ từng cảnh.

| Thời gian | Cảnh | Thao tác | Lời thoại gợi ý | Người |
|---|---|---|---|---|
| 0:00 – 0:20 | Mở đầu | Mở trang chủ, hero tự chuyển ảnh | "Xin chào, nhóm [TÊN NHÓM] giới thiệu Bloomie, website thời trang nữ viết bằng Laravel." | TV1 |
| 0:20 – 0:50 | Trang chủ | Cuộn qua danh mục nổi bật, Shop the look, Flash sale đếm ngược, Bán chạy nhất | "Bán chạy nhất tính từ đơn hoàn thành bằng JOIN và GROUP BY." | TV2 |
| 0:50 – 1:20 | Danh sách, tìm kiếm | Lọc size M và khoảng giá, URL đổi theo, bấm F5 vẫn giữ bộ lọc; gõ "đầm" vào ô tìm kiếm | "Bộ lọc là form GET nên bộ lọc nằm trên URL; gợi ý tìm kiếm dùng fetch." | TV2 |
| 1:20 – 1:45 | Chi tiết, thêm vào giỏ | Bấm ảnh nhỏ đổi ảnh lớn; chọn màu, size; bấm Thêm vào giỏ: câu thông báo hiện dưới nút, số trên biểu tượng giỏ tăng | "Biến thể hết hàng không chọn được; thêm vào giỏ không tải lại trang." | TV3 |
| 1:45 – 2:25 | Giỏ hàng, thanh toán | Nhập BLOOMIE10; bấm Thanh toán khi chưa đăng nhập, đăng nhập `khach@bloomie.test`, quay lại đúng trang; chọn chuyển khoản, đặt hàng | "Giá luôn đọc lại từ CSDL. Đặt hàng chạy trong transaction có khóa tồn kho." | TV3 |
| 2:25 – 2:45 | VietQR, đơn của tôi | Trang thành công có QR; mở Đơn hàng của tôi, xem timeline | "Mã QR điền sẵn số tiền, nội dung chuyển khoản là mã đơn." | TV3 |
| 2:45 – 3:25 | Quản trị | Đăng nhập `admin@bloomie.test`: biểu đồ doanh thu; mở đơn vừa đặt, chuyển sang Đã xác nhận, đánh dấu đã thanh toán, in hóa đơn; thêm một biến thể cho sản phẩm | "Luồng trạng thái được kiểm tra ở server, không chỉ ẩn nút." | TV4 |
| 3:25 – 3:45 | Sao lưu | Mở Sao lưu dữ liệu, tạo bản sao lưu, tải về | "Bản sao lưu là file .sql, Import được bằng phpMyAdmin như bài trên lớp." | TV4 |
| 3:45 – 4:05 | Bảo mật | Dùng tài khoản khách mở `/admin` ra trang 403; quản trị khóa tài khoản khách, khách bấm tiếp thì bị đăng xuất | "Middleware chặn theo vai trò, tài khoản bị khóa bị đăng xuất ngay." | TV1 |
| 4:05 – 4:20 | Điện thoại | DevTools chọn iPhone: trang chủ, chi tiết, giỏ hàng | "Giao diện mobile-first, vùng bấm tối thiểu 44px." | TV2 |
| 4:20 – 4:30 | Kết thúc | Terminal chạy `php artisan test`: 8 test đạt | "Cảm ơn thầy cô và các bạn đã theo dõi." | TV1 |

## 6. Mẫu bảng tự đánh giá đóng góp (Phụ lục B của báo cáo)

Số commit lấy bằng lệnh `git shortlog -sn --all`. Cột phần trăm của cả nhóm cộng lại bằng 100%.

| Thành viên | MSSV | Phần việc chính | Số commit | Tự đánh giá | Nhóm đánh giá | Ghi chú |
|---|---|---|---|---|---|---|
| [TV1] | | Nền tảng, bảo mật, CSDL, kiểm thử, tích hợp | | % | % | |
| [TV2] | | Giao diện, trang khách, bộ lọc, tìm kiếm | | % | % | |
| [TV3] | | Giỏ hàng, mã giảm giá, đặt hàng, VietQR, đánh giá | | % | % | |
| [TV4] | | Quản trị, thống kê, biểu đồ, in hóa đơn, sao lưu dữ liệu | | % | % | |

## 7. Đã kiểm tra

| Hạng mục | Kết quả |
|---|---|
| Link trong README và tài liệu | Mọi đường dẫn trỏ tới file và mục có thật |
| Số liệu trong README, dàn ý | Lấy từ `database/bloomie.sql` (11 người dùng, 34 danh mục, 58 sản phẩm, 334 biến thể, 174 ảnh, 39 đơn, 25 đánh giá, 6 liên hệ) và từ lệnh đếm file, đếm test |
| Vị trí code trong dàn ý và câu hỏi vấn đáp | Ghi theo tên file, tên hàm của code sau Giai đoạn 8 |
| PHPUnit | 8/8 đạt |
| Ảnh chụp màn hình | Đã chụp lại 35 ảnh theo giao diện hiện tại |
