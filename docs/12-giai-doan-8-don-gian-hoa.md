# Giai đoạn 8 – Đơn giản hóa về mức kiến thức đã học

> Thực hiện ngày 16/10/2026 từ mốc `14efdda` (đồ án hoàn chỉnh Giai đoạn 0 đến 7). Lúc đầu làm trên nhánh riêng `don-gian-hoa`;
> sau 8.9 nhánh này đã xóa, thay đổi của Giai đoạn 8 được commit thẳng vào `main`.
> Mục tiêu: giữ đủ chức năng đề bài nhóm, nhưng mọi dòng code chỉ dùng kiến thức của học phần Lập trình mã nguồn mở
> (Lab 1 đến Lab 7, slide chương 2 đến chương 4) cộng 4 ngoại lệ nhóm chọn giữ, để cả nhóm giải thích được từng dòng khi vấn đáp.
> Quy tắc viết code từ giai đoạn này nằm ở đầu `CLAUDE.md` và `AGENTS.md`, mục "Quy tắc Giai đoạn 8".

## 1. Vì sao làm

Khi đối chiếu đồ án với đề cương học phần và các bài lab, nhóm thấy phần lõi bám sát Lab 1 đến Lab 7 nhưng có nhiều kỹ thuật
lớp chưa dạy: enum, trait, accessor, scope, View Composer, API Resource, Service cho mọi thứ, GSAP, Swiper, JavaScript bất đồng bộ,
hơn 200 test. Ở buổi vấn đáp mỗi thành viên phải giải thích code của mình, nên phần vượt mức là rủi ro lớn nhất.

Giai đoạn 8 viết lại các phần đó theo cách đã học, đồng thời bổ sung phần đề cương yêu cầu mà đồ án còn thiếu:
**sao lưu và phục hồi dữ liệu** (đề cương mục 3.1.4).

## 2. Kết quả bằng số

| Hạng mục | Trước Giai đoạn 8 | Sau Giai đoạn 8 |
|---|---|---|
| File PHP trong `app/` | 69 file, 5.898 dòng | 57 file, 4.865 dòng |
| Service | 8: Cart, Coupon, Order, VietQr, ProductCatalog, Dashboard, ProductAdmin, ImageUpload | 2: `CartService`, `OrderService` |
| Enum, trait tự viết, scope, View Composer, API Resource | Có | Không còn |
| View Blade | 85 file, 5.126 dòng | 76 file, 4.670 dòng |
| JavaScript | 9 file, 2.417 dòng | 2 file, 127 dòng: `search.js`, `cart.js` |
| `public/css/app.css` | 6.119 dòng | 4.260 dòng |
| Test PHPUnit | 242 test trong 33 file | 8 test của đề bài trong 5 file |
| Dữ liệu mẫu | Chạy `migrate:fresh --seed` | Import `database/bloomie.sql`; seeder Lab 6 vẫn chạy được |
| Sao lưu, phục hồi | Chưa có | Trang `/admin/sao-luu` và hướng dẫn 3 cách trong README |

## 3. Các bước đã làm

| Bước | Thành viên | Nội dung chính |
|---|---|---|
| 8.0 | TV1 | Commit mốc `14efdda` lên `main`, tạo nhánh `don-gian-hoa`; thêm "Quy tắc Giai đoạn 8" vào `CLAUDE.md`, `AGENTS.md` |
| 8.1 | TV1 | Tạo `database/bloomie.sql` (19 bảng, dữ liệu tiếng Việt) để Import bằng HeidiSQL, phpMyAdmin hoặc lệnh `mysql`; README hướng dẫn Import và câu SQL dời ngày |
| 8.2 | TV1 | Chỉ giữ 8 test của đề bài, viết kiểu Lab 6 |
| 8.3 | TV2 | Bỏ GSAP, Lenis, Swiper, preloader, mega menu, xem nhanh, trang mẫu giao diện; hero dùng carousel Bootstrap, đồng hồ flash sale dùng `setInterval` như Lab 3 |
| 8.4 | TV1 | Enum thành mảng hằng `Order::STATUSES`, `Order::PAYMENT_METHODS`, `Coupon::TYPES`; accessor thành hàm thường `finalPrice()`, `thumbnailUrl()`...; seeder viết lại kiểu Lab 6 |
| 8.5 | TV2, TV3 | Giỏ hàng, yêu thích, bộ lọc dùng form thường; `cart.js` gửi form bằng `fetch` + `FormData`; `search.js` dựng gợi ý bằng `createElement`; thông báo bằng alert Bootstrap; hỏi lại bằng `confirm()` |
| 8.6 | TV1, TV2, TV3 | Form Request chỉ còn `rules()`, `messages()`; đăng nhập dùng `throttle`; Policy trả true/false; bỏ View Composer; gộp 3 service vào controller, model; service ném `Exception`, controller `try/catch` |
| 8.7 | TV4 | Ảnh tải lên bằng `move()` vào `public/uploads`; biến thể quản lý bằng 3 route; trang Tổng quan viết bằng JOIN, GROUP BY, HAVING; lọc danh sách bằng `$request->query()` + `if`; xóa 3 service quản trị và `admin.js` |
| 8.8 | TV4 | Trang Sao lưu dữ liệu: tạo bản sao lưu, tải về, tải lên, phục hồi, xóa |
| 8.9 | Cả nhóm | Xóa test tạm và thư mục `public/images/seed` không còn dùng; sửa chú thích cũ trong `product-card`, trang lỗi 500; chạy Pint và tìm từ khóa lần cuối; viết lại README, `docs/00`, `docs/01`, `docs/07`, `docs/08` tới `docs/11`, thêm tài liệu này |

## 4. Kỹ thuật được dùng và không dùng

| Nhóm | Được dùng (đã học) | Không dùng nữa |
|---|---|---|
| PHP | lớp, `static`, `if`, `switch`, `foreach`, toán tử `??`, hàm mũi tên `fn() =>`, khai báo kiểu tham số, kiểu trả về | `enum`, trait tự viết, `match`, `?->`, `readonly`, tham số đặt tên |
| Route | route có tên, `route()`, `prefix`, `middleware`, `Route::resource`, `whereNumber`, `where` với regex, route model binding kể cả `{product:slug}` | `->can()` gắn trên route, khóa session `->block()` |
| Kiểm tra dữ liệu | Form Request gồm `authorize()`, `rules()`, `messages()`; rule dạng chuỗi như `'required\|in:cod,bank_transfer'`; `$request->validate()` | `prepareForValidation()`, `after()`, `Rule::`, `Password::min()`, `ValidationException::withMessages()` |
| CSDL | `where`, `orderBy`, `with()`, `paginate()`, `withQueryString()`; `DB::table()`, `join`, `groupBy`, `having`, `DB::raw()`, `whereIn`, `pluck`; `whereRaw` với dấu `?` như prepared statement Lab 4 | accessor `Attribute`, scope, `when()`, `whereHas`, `withCount`, `withSum`, `hasManyThrough`, `toggle()`, `createOrFirst`, `preventLazyLoading` |
| Phân quyền | middleware `auth`, `admin`, `throttle`; Policy trả true/false, controller gọi `abort_unless(..., 403)`, Blade dùng `@can` | `Response::deny()`, `Gate::inspect()`, `RateLimiter` tự viết |
| Giao diện | Blade layout, partial, component ẩn danh; Bootstrap 5 với `data-bs-*` | View Composer, API Resource, GSAP, Lenis, Swiper, toast, hộp xác nhận tự dựng |
| JavaScript | `getElementById`, `querySelector`, `addEventListener`, `fetch().then()`, `FormData`, `createElement`, `textContent`, `setInterval`; thuộc tính `onclick`, `onsubmit="return confirm(...)"`, `onchange="this.form.submit()"` | `async`, `await`, `AbortController`, `history.pushState`, `localStorage`, `window.Bloomie` |
| Tệp tin | `$file->move()`, `fopen`, `fwrite`, `fclose`, `file()`, `glob()`, `unlink()` như Lab 1 | `Storage`, `storage:link` |

Toàn bộ code đã được kiểm lại bằng lệnh tìm kiếm các từ khóa ở cột "Không dùng nữa": không còn chỗ nào dùng.

## 5. Bốn ngoại lệ nhóm chọn giữ

| Ngoại lệ | Ở đâu | Câu giải thích khi vấn đáp |
|---|---|---|
| `DB::transaction` kèm `lockForUpdate` | `OrderService::place()`, `cancel()`, từ 13/12/2026 thêm `changeStatus()`, `markPaid()` | Đặt hàng đổi cùng lúc 4 bảng nên phải "được cả hoặc không được gì"; khóa dòng tồn kho để 2 khách không cùng mua món cuối cùng. Giao dịch đã học ở học phần Cơ sở dữ liệu |
| Chart.js | Cuối trang `admin/dashboard.blade.php` | Thư viện vẽ biểu đồ qua CDN; dữ liệu đưa sang JavaScript bằng `@json`, tức `json_encode` của slide chương 2 |
| Ảnh mã VietQR | `Order::qrUrl()` | Chỉ ghép chuỗi đường dẫn ảnh của img.vietqr.io, không cài thư viện |
| 8 test PHPUnit | `tests/Feature/Http/Controllers/` | Lab 6 bài 11 có phần kiểm thử; 8 test đúng các yêu cầu đề bài nhóm |

Các phần giữ có chủ đích khác: `CartService`, `OrderService` (slide chương 4 cho controller nhận Service qua tham số),
`OrderPolicy`, `ReviewPolicy` (slide chương 4 mục Authorization), route model binding theo `slug` và `code` (Lab 7 bài 6),
carousel, dropdown, offcanvas của Bootstrap (Lab 4 dùng Bootstrap).

## 6. Chức năng điều chỉnh so với đề bài nhóm

Một số yêu cầu trong đề bài nhóm cần kỹ thuật lớp chưa dạy. Nhóm điều chỉnh phạm vi theo mức đã học như sau:

| Đề bài nhóm | Hiện tại |
|---|---|
| Chuyển động GSAP, cuộn mượt Lenis, preloader, chuyển trang | Bỏ; chỉ còn hiệu ứng CSS khi rê chuột |
| Slider Swiper ở trang chủ | Carousel của Bootstrap |
| Lookbook ghim khi cuộn, điểm nóng trên ảnh | Lưới ảnh, mỗi bộ phối đồ có link tới từng món |
| Lọc sản phẩm bằng AJAX, cập nhật URL bằng `history.pushState` | Form lọc gửi bằng GET, đổi lựa chọn là gửi form; bộ lọc vẫn nằm trên URL |
| Xem nhanh sản phẩm trong hộp thoại | Bỏ; xem ở trang chi tiết |
| Giỏ hàng dạng drawer, ảnh bay vào giỏ | Trang giỏ hàng riêng; nút Thêm vào giỏ gửi bằng `fetch`, không tải lại trang |
| Tìm kiếm không dấu ("dam" ra "Đầm") | `LIKE '%từ khóa%'`; MySQL bỏ qua dấu thanh nên "đam" vẫn ra "Đầm", nhưng "d" khác "đ" |
| Thông báo toast, hộp xác nhận tự dựng | Alert của Bootstrap; `confirm()` của trình duyệt |
| Chọn lý do hủy đơn có sẵn | Một ô nhập lý do |
| Ô slug ở trang quản trị, sắp xếp thứ tự ảnh | Slug tự tạo từ tên; ảnh đứng đầu là ảnh đại diện |
| Chống spam liên hệ bằng ô bẫy | Chỉ còn giới hạn 5 lần gửi mỗi phút |

Mọi chức năng nghiệp vụ của đề bài vẫn đủ: danh mục 2 cấp, sản phẩm nhiều ảnh và biến thể, giỏ hàng, mã giảm giá,
thanh toán COD và chuyển khoản VietQR, đơn hàng theo luồng trạng thái, hủy đơn hoàn kho, yêu thích, đánh giá sau khi nhận hàng,
liên hệ, khóa tài khoản, in hóa đơn, thống kê doanh thu.

## 7. Phần thêm mới: sao lưu và phục hồi

- Trang `/admin/sao-luu` của TV4: tạo bản sao lưu, tải về, tải file .sql lên, phục hồi, xóa. Code ở `Admin\BackupController`.
- Bản sao lưu ghi bằng `fopen`, `fwrite`: mỗi bảng có `DROP TABLE`, `CREATE TABLE` (lấy từ `SHOW CREATE TABLE`) và một câu `INSERT` cho mỗi dòng,
  giá trị đi qua `quote()` của PDO. File cùng dạng với `database/bloomie.sql` nên Import được bằng phpMyAdmin, HeidiSQL, lệnh `mysql`.
- Phục hồi tự sao lưu dữ liệu hiện tại trước (file `truoc-phuc-hoi-...`), rồi chạy từng câu lệnh trong file; câu nào lỗi thì dừng và báo đúng câu đó.
- Tên file trên URL chỉ nhận chữ, số, `-`, `_` và đuôi `.sql`, nên không đọc được file nằm ngoài thư mục sao lưu.
- README mục "Sao lưu và phục hồi" hướng dẫn 3 cách: trang quản trị, công cụ có giao diện, lệnh `mysqldump` và `mysql`.

## 8. Đã kiểm chứng

| Kiểm tra | Kết quả |
|---|---|
| `php artisan test` | 8/8 test đạt |
| Test tạm mở 14 trang khách và 15 trang quản trị với dữ liệu seed, chạy sau mỗi bước 8.2 đến 8.8 | Đạt; đã xóa ở 8.9 |
| Lượt chạy thử toàn bộ luồng chính trên CSDL MySQL tạm: giỏ hàng, mã giảm giá, đặt hàng COD và chuyển khoản có QR, hủy đơn hoàn kho, yêu thích, đánh giá, đổi trạng thái đơn, trang quản trị, thêm sản phẩm có ảnh và biến thể | 67 phép kiểm tra đạt; CSDL tạm đã xóa |
| Sao lưu, phục hồi trên CSDL MySQL tạm; Import lại file sao lưu bằng lệnh `mysql` | 45 phép kiểm tra đạt; checksum 19 bảng trùng khớp |
| `php artisan migrate:fresh --seed` theo Lab 6 trên CSDL tạm | Chạy được: 40 sản phẩm, 286 biến thể, 39 đơn |
| Tìm từ khóa của mọi kỹ thuật ở cột "Không dùng nữa" | Không còn |
| Số liệu trang Tổng quan so với câu SQL chạy thẳng trên MySQL | Trùng khớp |

## 9. Ảnh chụp màn hình

Ảnh trong `docs/screenshots` đã chụp lại theo giao diện sau Giai đoạn 8. Hai ảnh của chức năng đã bỏ (`08-xem-nhanh.jpg`,
`10-gio-hang-drawer.jpg`) được thay bằng `08-yeu-thich.jpg` và `10-them-vao-gio.jpg`; danh sách đầy đủ ở [`docs/07` mục 1](07-giai-doan-7-ban-giao.md#1-danh-sách-file-theo-thành-viên).

## 10. Sửa lỗi nghiệp vụ sau buổi rà soát ngày 13/12/2026

Rà lại dự án theo các câu thầy hay hỏi khi vấn đáp (2 khách mua món cuối, khách chuyển khoản bị lag...). Tình huống 2 khách mua món cuối đã xử lý đúng từ trước. Bốn lỗi dưới đây được sửa, mỗi lỗi đều đã chạy thử trên bản sao CSDL MySQL; 8/8 test vẫn đạt.

| # | Lỗi | Tình huống | Cách sửa | File | TV |
|---|---|---|---|---|---|
| 1 | Đặt trùng đơn | Mạng lag, khách bấm F5 hoặc đặt ở tab khác: 2 request cùng đọc giỏ trước khi giỏ bị xóa nên tạo 2 đơn, trừ kho 2 lần. Nút tự khóa chỉ chặn được trên một trang | Form thanh toán có ô ẩn `checkout_token` (`Str::random(40)`, mỗi lần mở trang một mã); `OrderService::place()` gặp mã đã có đơn thì trả lại đơn đó, kiểm tra cả trước lẫn sau khi khóa tồn kho; cột `orders.checkout_token` UNIQUE là lớp chặn cuối | Migration `2026_12_13_085522_add_checkout_token_to_orders_table`, `OrderService`, `CheckoutController`, `CheckoutRequest`, `client/checkout/index` | TV3 |
| 2 | Giao đơn chuyển khoản chưa nhận tiền | Admin xác nhận, giao, hoàn thành được đơn chuyển khoản chưa trả tiền; bước Hoàn thành còn tự đánh dấu "Đã thanh toán" cho mọi đơn | `changeStatus()` chặn khi `Order::waitingForTransfer()`; chỉ đơn COD hoàn thành mới tự đánh dấu đã thanh toán; trang quản trị ẩn nút và nhắc đối chiếu sao kê | `OrderService`, `Order`, `admin/orders/show` | TV4 |
| 3 | Khách đã chuyển khoản tự hủy đơn | `OrderPolicy::cancel` không xét `is_paid`, hủy xong không ai nhớ hoàn tiền | Policy và `cancel()` chặn khách hủy đơn đã thanh toán, mời gọi hotline; admin hủy đơn đã thanh toán thì `Order::needsRefund()` bật cảnh báo "cần hoàn tiền" ở trang quản trị, câu báo hoàn tiền ở trang khách | `OrderPolicy`, `OrderService`, `Order`, `Admin\OrderController`, `admin/orders/show`, `client/account/orders/show` | TV3, TV4 |
| 4 | Khách hủy đúng lúc admin xác nhận | Chỉ `cancel()` khóa dòng; `changeStatus()` kiểm tra trên dữ liệu cũ nên có thể ghi "Đã xác nhận" đè lên đơn vừa hủy (kho đã hoàn) | `changeStatus()`, `markPaid()` chạy trong `DB::transaction()`, đọc lại đơn bằng `lockForUpdate()` | `OrderService` | TV4 |

Kết quả chạy thử: 2 request đặt hàng cùng lúc (2 server PHP chạy song song, cùng phiên) và 1 lần F5 chỉ ra 1 đơn, kho còn 1 về 0; bỏ ô mã đi thì ra 2 đơn, chứng tỏ lỗi có thật trước khi sửa. Admin gửi "Đã xác nhận" cho đơn chuyển khoản chưa trả tiền bị chặn; khách gửi form hủy đơn đã thanh toán nhận 403; admin hủy đơn đó thì hoàn kho và hiện nhắc hoàn tiền ở cả 2 phía; xác nhận hay đánh dấu thanh toán một đơn vừa bị khách hủy đều bị chặn.

Máy đã cài trước ngày này chạy `php artisan migrate` (chỉ thêm cột, không xóa dữ liệu) hoặc Import lại `database/bloomie.sql`.
