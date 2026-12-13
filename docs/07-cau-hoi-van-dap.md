# 21 câu hỏi vấn đáp dự kiến

> Mỗi thành viên 5 câu thuộc mảng mình phụ trách, riêng TV4 thêm 1 câu về sao lưu, phục hồi dữ liệu. Mỗi câu có: gợi ý trả lời
> (nói trong khoảng 1 phút), chỗ mở code để chỉ cho giảng viên, và một câu hỏi nối tiếp hay gặp. Tập trả lời bằng lời của mình,
> vừa nói vừa mở đúng file.
> Câu hỏi viết theo code sau Giai đoạn 8, khi đồ án đã được đơn giản hóa về mức đã học (xem `docs/12`). "Chỉ vào code" ghi
> tên file và tên hàm, không ghi số dòng; trong VS Code bấm `Ctrl+P` mở file, `Ctrl+Shift+O` nhảy tới hàm.

## TV1 · Nền tảng và bảo mật

### Câu 1. Nhóm chia sẻ dữ liệu mẫu cho nhau bằng cách nào? Migration và file `.sql` khác nhau ra sao?

**Gợi ý trả lời:** Dữ liệu mẫu nằm trong một file `database/bloomie.sql`, xuất bằng `mysqldump`, tương đương thao tác Export của phpMyAdmin đã học ở phần sao lưu, phục hồi dữ liệu. Ai cài đặt chỉ cần tạo CSDL `websitethoitrang` với bảng mã `utf8mb4_unicode_ci`, chọn CSDL đó rồi Import, nên cả 4 máy có cùng sản phẩm, đơn hàng, tồn kho để demo. File chỉ gồm `DROP TABLE IF EXISTS`, `CREATE TABLE` và `INSERT`, không có `CREATE DATABASE` hay `USE`, nên dữ liệu vào đúng CSDL đang chọn. Migration thì khác: đó là code PHP mô tả từng bảng, cột, khóa ngoại như Lab 6, đọc vào là biết bảng được tạo thế nào. File `.sql` có sẵn bảng `migrations` nên Laravel biết mọi migration đã chạy rồi. Seeder và factory vẫn giữ, viết kiểu Lab 6, để sinh dữ liệu thử bằng `php artisan migrate:fresh --seed` trên CSDL thử.

**Chỉ vào code:** phần chú thích ở đầu file `database/bloomie.sql` · thư mục `database/migrations` · `database/seeders/DatabaseSeeder.php`.

**Hỏi thêm: khóa ngoại chọn cascade, restrict, set null theo nguyên tắc nào?** Ảnh, biến thể đi theo sản phẩm nên `cascade`. Danh mục còn sản phẩm hoặc còn danh mục con thì `restrict`, không cho xóa. `order_items.product_variant_id` dùng `set null`: xóa biến thể mà đơn cũ vẫn còn, nhờ dòng đơn đã lưu sẵn tên, size, màu, giá. `orders.user_id` dùng `restrict` để không mất lịch sử mua hàng.

### Câu 2. Session fixation là gì, dự án chống thế nào?

**Gợi ý trả lời:** Kẻ xấu cài sẵn một session ID cho nạn nhân, ví dụ gửi link có kèm ID. Nạn nhân đăng nhập bằng đúng ID đó thì kẻ xấu dùng chung phiên đã đăng nhập. Cách chống là cấp session ID mới ngay sau khi đăng nhập thành công: `$request->session()->regenerate()`. Khi đăng xuất thì `invalidate()` xóa sạch dữ liệu phiên và `regenerateToken()` cấp CSRF token mới. Đăng nhập dùng `Auth::attempt()`: hàm này tự băm mật khẩu vừa nhập rồi so với chuỗi bcrypt trong CSDL; tham số thứ hai là ô "Ghi nhớ đăng nhập".

**Chỉ vào code:** `app/Http/Controllers/Auth/LoginController.php`, hàm `store()` (đăng nhập) và `destroy()` (đăng xuất).

**Hỏi thêm: vì sao đăng xuất dùng POST chứ không dùng link?** Link GET có thể bị trang web khác gọi lén bằng một thẻ `<img src="/dang-xuat">`. Form POST bắt buộc có CSRF token nên trang khác không giả được.

### Câu 3. Giới hạn số lần đăng nhập làm thế nào?

**Gợi ý trả lời:** Route `POST /dang-nhap` gắn middleware `throttle:5,1,dang-nhap`: mỗi máy chỉ gửi form đăng nhập 5 lần trong 1 phút, lần thứ 6 nhận trang lỗi 429 tiếng Việt và phải chờ hết phút. Nhờ vậy kẻ xấu không thể thử mật khẩu liên tục. Tham số thứ ba `dang-nhap` là tên bộ đếm riêng. Thiếu tên này thì mọi route có `throttle` dùng chung một bộ đếm theo IP: nhóm từng gặp lỗi khách gõ vài chữ vào ô tìm kiếm là đã bị tính vào lượt đăng nhập. Vì vậy 4 route có `throttle` đều có tên riêng: `dang-nhap`, `lien-he`, `tim-kiem`, `ma-giam-gia`.

**Chỉ vào code:** `routes/web.php`, dòng khai báo `login.store` và chú thích ở route `contact.store` · trang lỗi `resources/views/errors/429.blade.php`.

**Hỏi thêm: tài khoản bị khóa đăng nhập thì sao?** `Auth::attempt()` vẫn đúng mật khẩu, nhưng `LoginController::store()` kiểm tra tiếp `is_active`; bị khóa thì `Auth::logout()` ngay và báo "Tài khoản của bạn đã bị khóa". Khách đang đăng nhập mà bị khóa thì middleware `EnsureUserIsActive` đăng xuất ở request kế tiếp.

### Câu 4. Middleware `admin` và `OrderPolicy` khác nhau thế nào?

**Gợi ý trả lời:** Middleware chặn theo **vai trò** cho cả một nhóm route: mọi route `/admin` đi qua `auth` (đã đăng nhập chưa) rồi `admin` (có phải quản trị viên không), khách hàng vào thì nhận 403. Policy kiểm tra quyền trên **từng bản ghi**: `OrderPolicy::view()` trả về true khi `user_id` của đơn bằng id người đang đăng nhập; `cancel()` thêm điều kiện đơn còn "Chờ xác nhận". Controller gọi `abort_unless($request->user()->can('view', $order), 403)`, nên đổi mã đơn trên URL thành đơn của người khác thì nhận 403. Trong Blade, `@can('cancel', $order)` chỉ hiện form hủy khi được phép.

**Chỉ vào code:** `bootstrap/app.php` (đặt tên `admin`, gắn `EnsureUserIsActive` vào nhóm web) · `app/Http/Middleware/EnsureUserIsAdmin.php` · `app/Policies/OrderPolicy.php` · `app/Http/Controllers/Client/OrderController.php`, hàm `show()`, `cancel()`.

**Hỏi thêm: 401 khác 403 ở đâu?** 401 là chưa xác thực, chưa biết bạn là ai. 403 là đã biết bạn là ai nhưng bạn không có quyền.

### Câu 5. Mass assignment là gì? Dự án chặn XSS, SQL injection, CSRF ra sao?

**Gợi ý trả lời:** Mass assignment là gán hàng loạt dữ liệu từ form vào model; nếu không giới hạn, người dùng sửa HTML gửi thêm `role=admin` là thành quản trị viên. Dự án chặn 2 lớp: Form Request chỉ trả về các trường khai báo trong `rules()` qua `validated()`, và model khai báo `$fillable` rõ ràng. Các cột trạng thái như `role`, `is_active`, `status`, `is_paid` cố ý không nằm trong `$fillable`, chỉ gán trực tiếp trong code. XSS: Blade `{{ }}` tự escape ký tự HTML; `search.js` gán tên sản phẩm bằng `textContent` chứ không ghép chuỗi HTML. SQL injection: Eloquent và Query Builder dùng prepared statement, chỗ viết SQL thô như `whereRaw` cũng truyền giá trị bằng dấu `?` như Lab 4. CSRF: mọi form POST, PATCH, DELETE có `@csrf`.

**Chỉ vào code:** `app/Models/User.php`, mảng `$fillable` · `app/Http/Requests/Auth/RegisterRequest.php` · `public/js/search.js`.

**Hỏi thêm: `cart.js` gửi bằng `fetch` thì CSRF thế nào?** `cart.js` gửi `new FormData(form)`, mà form có `@csrf` nên `FormData` đã chứa sẵn ô `_token`; Laravel kiểm tra ô này như với form thường.

## TV2 · Giao diện và trải nghiệm khách

### Câu 6. Bộ lọc sản phẩm hoạt động thế nào? Vì sao F5 vẫn giữ bộ lọc?

**Gợi ý trả lời:** Bộ lọc là một form gửi bằng GET, giống bài lọc của Lab 6. Form có `onchange="this.submit()"`: đổi ô nào là form gửi ngay, trang tải lại với tham số trên URL, ví dụ `/san-pham?price=300-500&sizes[]=M&sort=price_asc`. Vì bộ lọc nằm trên URL nên F5 hay gửi link cho bạn đều giữ nguyên. `ProductController::listing()` đọc từng tham số bằng `$request->query()`, giá trị lạ do sửa tay bị bỏ qua, rồi thêm điều kiện bằng `if`: `whereBetween` cho khoảng giá, `whereIn` cho danh mục và danh mục con, size và màu thì lấy danh sách `product_id` của biến thể còn hàng rồi `whereIn`. Phân trang gọi `withQueryString()` để link trang 2, trang 3 giữ bộ lọc.

**Chỉ vào code:** `app/Http/Controllers/Client/ProductController.php`, hằng `SORTS`, `PRICE_RANGES`, hàm `listing()` · `resources/views/client/products/_filters.blade.php`.

**Hỏi thêm: sắp xếp "Bán chạy" làm thế nào?** Mỗi sản phẩm có một câu `SELECT` con cộng số lượng đã bán trong các đơn hoàn thành, `ORDER BY` giảm dần; sản phẩm chưa bán được thì `COALESCE` đổi thành 0 nên vẫn có trong danh sách.

### Câu 7. Gợi ý khi gõ ô tìm kiếm chạy thế nào?

**Gợi ý trả lời:** `search.js` lắng nghe sự kiện `input` của ô tìm kiếm. Gõ từ 2 ký tự trở lên thì gọi `fetch` tới `/api/tim-kiem/goi-y?q=...`, giống bài tìm kiếm AJAX của Lab 3. `SearchController::suggest()` tìm bằng `LIKE '%từ khóa%'`, lấy 6 sản phẩm và tổng số kết quả, trả JSON `{items, total, all_url}`; mỗi item chỉ có tên, link, ảnh, giá đã định dạng, không trả nguyên model. JS dựng danh sách bằng `createElement` và `textContent`, dòng cuối là link "Xem tất cả N kết quả". Route giới hạn 60 lần gọi mỗi phút.

**Chỉ vào code:** `public/js/search.js` · `app/Http/Controllers/Client/SearchController.php` · `routes/web.php`, route `api.search.suggest`.

**Hỏi thêm: gõ "dam" có ra "Đầm" không?** Không. Bảng dùng collation `utf8mb4_unicode_ci`: bỏ qua dấu thanh nên "đam" khớp "Đầm", nhưng coi "d" và "đ" là 2 chữ khác nhau. Trước Giai đoạn 8 nhóm có tự tạo các cách viết đổi "d" thành "đ", nay bỏ cho đúng mức `LIKE` đã học.

### Câu 8. Trang chủ có những khối nào, lấy dữ liệu ra sao?

**Gợi ý trả lời:** Hero dùng carousel của Bootstrap, tự chuyển ảnh nhờ thuộc tính `data-bs-ride="carousel"`, không viết JS. Danh mục nổi bật đếm sản phẩm bằng một câu `GROUP BY category_id` rồi cộng số của danh mục con vào danh mục gốc bằng vòng lặp. Hàng mới về lấy 8 sản phẩm mới nhất. Flash sale có đồng hồ đếm ngược viết bằng `setInterval` như bài đồng hồ của Lab 3: server in sẵn số giây còn lại tới 23:59:59, mỗi giây JS trừ 1 rồi in lại giờ, phút, giây. Bán chạy nhất dùng JOIN 4 bảng `order_items`, `orders`, `product_variants`, `products` + `GROUP BY` + `ORDER BY SUM(quantity) DESC LIMIT 8` như Lab 5.

**Chỉ vào code:** `app/Http/Controllers/Client/HomeController.php`, hàm `index()` · `resources/views/client/home.blade.php`, đoạn script cuối khối Flash sale.

**Hỏi thêm: sao phải có `Product::findInOrder()`?** Câu GROUP BY trả về id sản phẩm theo thứ tự bán chạy, nhưng `whereIn('id', [...])` trả sản phẩm theo thứ tự trong bảng. Hàm này lấy sản phẩm rồi xếp lại đúng theo mảng id bằng vòng lặp.

### Câu 9. Trang chi tiết sản phẩm: chọn biến thể, đổi ảnh, đã xem gần đây làm thế nào?

**Gợi ý trả lời:** Màu và size chọn trong một `<select>`; biến thể hết hàng vẫn hiện để khách biết nhưng có thuộc tính `disabled` nên không chọn được. Bấm ảnh nhỏ thì `onclick` gán `src` của ảnh nhỏ cho ảnh lớn `#mainImage`, giống bài đổi ảnh của Lab 3. Điểm đánh giá dùng 2 câu SQL: `GROUP BY rating` đếm số đánh giá từng mức sao, `AVG(rating)` tính điểm trung bình. "Bạn đã xem gần đây" là mảng id sản phẩm lưu trong session: lấy 4 sản phẩm đã xem trước, rồi ghi sản phẩm đang xem lên đầu mảng, giữ tối đa 8 id.

**Chỉ vào code:** `resources/views/client/products/_variant-picker.blade.php`, `show.blade.php` · `app/Http/Controllers/Client/ProductController.php`, hàm `show()`.

**Hỏi thêm: biến thể sắp S, M, L, XL bằng cách nào?** Quan hệ `Product::variants()` gọi `orderBy('size')`. Cột `size` kiểu ENUM nên MySQL sắp theo thứ tự khai báo S, M, L, XL, Free chứ không theo chữ cái.

### Câu 10. Giao diện responsive và thân thiện điện thoại được bảo đảm thế nào?

**Gợi ý trả lời:** CSS viết mobile-first: viết cho màn hình nhỏ trước, `@media (min-width)` mở rộng dần; lưới sản phẩm 2, 3, 4 cột theo màn hình; ảnh có sẵn `width`, `height` để không giật bố cục, `loading="lazy"`. Menu điện thoại và cột bộ lọc dùng offcanvas của Bootstrap. Nhóm từng gặp lỗi trang bị tràn ngang trên khổ 375px do khung lưới CSS không khai báo cột nên cột nở theo nội dung bên trong; sửa bằng `grid-template-columns: minmax(0, 1fr)`. Vùng bấm tối thiểu 44px đặt trong `@media (pointer: coarse)`, chỉ áp dụng cho màn hình bấm bằng ngón tay.

**Chỉ vào code:** `public/css/app.css`, mục 35 "Rà soát điện thoại" và quy tắc `.product-detail__layout`.

**Hỏi thêm: vì sao `minmax(0, 1fr)` chứ không phải `1fr`?** `1fr` có bề rộng tối thiểu là `auto`, tức bằng nội dung rộng nhất bên trong. `minmax(0, 1fr)` cho phép cột co lại, nội dung dài tự xuống dòng.

## TV3 · Nghiệp vụ mua hàng

### Câu 11. Vì sao giỏ hàng chỉ lưu `id biến thể => số lượng` trong session mà không lưu giá?

**Gợi ý trả lời:** Dữ liệu lưu trong phiên hay gửi từ trình duyệt đều có thể cũ hoặc bị sửa, nên không bao giờ tin giá ở đó. Mỗi lần hiển thị, `CartService::summary()` đọc lại giá và tồn kho từ CSDL, chỉ tốn 2 truy vấn nhờ `with('product')`. Món đã ngừng bán hoặc hết hàng tự bị bỏ khỏi giỏ, số lượng vượt tồn kho tự giảm xuống, khách thấy câu giải thích vì sao giỏ thay đổi. Mỗi dòng tối đa 10 chiếc. Phí giao hàng tính trên tiền **sau** giảm giá: từ 499.000₫ miễn phí, dưới mức đó 30.000₫. Số trên biểu tượng giỏ chỉ cộng số lượng trong `session('cart')`, không truy vấn CSDL.

**Chỉ vào code:** `app/Services/CartService.php`, hàm `items()`, `add()`, `shippingFeeFor()`, `summary()` · đầu file `resources/views/layouts/app.blade.php`.

**Hỏi thêm: thêm vào giỏ khi tắt JavaScript có được không?** Được. Nút Thêm vào giỏ nằm trong form POST bình thường tới `/gio-hang`. Có JavaScript thì `cart.js` chặn việc gửi form, gửi bằng `fetch` kèm header `Accept: application/json` để server trả JSON thay vì chuyển trang.

### Câu 12. Hai khách cùng đặt món cuối cùng thì xử lý thế nào?

**Gợi ý trả lời:** `OrderService::place()` chạy trong `DB::transaction()`. Bước đầu là `SELECT ... FOR UPDATE` các biến thể trong giỏ, sắp theo id: khách đến sau phải **chờ** ở câu lệnh này tới khi khách trước commit, rồi mới đọc được tồn kho đã bị trừ và nhận thông báo "vừa hết hàng". Mã giảm giá cũng được khóa dòng như vậy. Khóa theo thứ tự id để 2 giỏ chéo nhau không chờ nhau mãi (deadlock). Có lỗi thì service `throw new Exception(...)`; ném lỗi bên trong transaction nên Laravel tự ROLLBACK, `CheckoutController::store()` bắt bằng `try/catch` rồi quay lại trang thanh toán kèm câu lỗi.

**Chỉ vào code:** `app/Services/OrderService.php`, hàm `place()`, `buildLines()`, `lockCoupon()` · `app/Http/Controllers/Client/CheckoutController.php`, hàm `store()`.

**Hỏi thêm: mạng lag, khách bấm "Đặt hàng" rồi bấm F5 hoặc đặt lại ở tab khác thì có ra 2 đơn không?** Không. Có 3 lớp chặn. (1) `onsubmit` khóa nút Đặt hàng ngay lần bấm đầu. (2) Mỗi lần mở trang thanh toán, `CheckoutController::index()` sinh một mã ngẫu nhiên 40 ký tự `Str::random(40)` đặt trong ô ẩn `checkout_token`; mọi lần gửi lại form đều mang cùng mã này. `OrderService::place()` tìm đơn đã có mã đó: request đến sau khi đơn đã tạo thì nhận lại đơn cũ; 2 request đến **cùng lúc** thì request sau chờ ở câu khóa tồn kho, xong mới kiểm tra mã nên thấy đơn của request trước và trả đơn đó, không báo nhầm "hết hàng". (3) Cột `orders.checkout_token` là `UNIQUE`, nên dù 2 request lọt qua cùng lúc, CSDL cũng từ chối đơn thứ 2; service bắt `UniqueConstraintViolationException` rồi trả đơn đã có, transaction tự ROLLBACK nên không trừ kho lần 2. Đã thử trên MySQL với 2 server chạy song song: 2 request cùng lúc và 1 lần F5 chỉ ra 1 đơn, kho trừ đúng 1 lần; bỏ ô mã đi thì ra 2 đơn.

### Câu 13. Mã giảm giá được kiểm tra những gì, theo thứ tự nào?

**Gợi ý trả lời:** Trước tiên tìm mã theo chữ khách nhập, đổi sang chữ in hoa; không có thì báo "Mã giảm giá không tồn tại". Sau đó `Coupon::checkUsable()` kiểm tra lần lượt bằng if: còn bật không, đã tới ngày bắt đầu chưa, đã hết hạn chưa, còn lượt dùng không, đơn đủ giá trị tối thiểu chưa. Hàm trả về null nếu dùng được, ngược lại trả về câu tiếng Việt cụ thể, ví dụ "Đơn hàng cần tối thiểu 300.000₫ để dùng mã này, bạn mua thêm 50.000₫ nhé." Mã được kiểm tra 2 lần: lúc bấm Áp dụng và lúc bấm Đặt hàng (khóa dòng mã rồi kiểm tra lại), vì có thể vừa hết lượt trong lúc khách điền form. Route áp mã giới hạn 10 lần mỗi phút để chặn dò mã.

**Chỉ vào code:** `app/Models/Coupon.php`, hàm `checkUsable()`, `calculateDiscount()` · `app/Services/CartService.php`, hàm `applyCoupon()` · `app/Services/OrderService.php`, hàm `lockCoupon()`.

**Hỏi thêm: ví dụ mã BLOOMIE10 với giỏ 1.839.000₫?** 10% là 183.900₫ nhưng trần 100.000₫, nên giảm 100.000₫; còn 1.739.000₫, trên 499.000₫ nên miễn phí giao hàng.

### Câu 14. Vì sao `order_items` lưu lại tên, size, màu, giá của sản phẩm?

**Gợi ý trả lời:** Đó là ảnh chụp (snapshot) tại thời điểm đặt. Sau này quản trị đổi giá, đổi tên hay xóa biến thể thì hóa đơn cũ vẫn đúng như lúc khách mua. Khóa ngoại `product_variant_id` để `nullOnDelete`: biến thể bị xóa thì cột này về `NULL` nhưng dòng đơn vẫn hiển thị đủ nhờ dữ liệu đã chụp. Mọi số tiền (tạm tính, giảm giá, phí giao hàng, tổng) do server tự tính lại từ giá trong CSDL; form thanh toán không gửi con số nào.

**Chỉ vào code:** `database/migrations/2026_10_14_000008_create_order_items_table.php` · `app/Services/OrderService.php`, hàm `buildLines()`.

**Hỏi thêm: xóa sản phẩm đã có trong đơn thì sao?** Biến thể bị xóa theo sản phẩm, `order_items.product_variant_id` về `NULL`, đơn và hóa đơn cũ vẫn xem được.

### Câu 15. VietQR hoạt động thế nào? Hủy đơn hoàn kho ra sao?

**Gợi ý trả lời:** `Order::qrUrl()` chỉ ghép chuỗi đường dẫn ảnh của dịch vụ img.vietqr.io gồm mã ngân hàng, số tài khoản lấy từ `.env`, số tiền và nội dung là mã đơn; không cài thư viện. `Order::needsTransfer()` quyết định có hiện mã QR không: đơn chuyển khoản, chưa thanh toán, chưa hủy, chưa hoàn thành. Khách quét bằng app ngân hàng là số tiền, nội dung đã điền sẵn; quản trị đối chiếu sao kê rồi bấm "Đánh dấu đã thanh toán". Hủy đơn: form có một ô lý do; `OrderController::cancel()` kiểm tra `OrderPolicy::cancel()` (đúng chủ đơn, đơn còn "Chờ xác nhận" và **chưa thanh toán**); `OrderService::cancel()` chạy trong transaction, khóa dòng đơn, kiểm tra lại trạng thái và `is_paid`, cộng lại tồn kho từng dòng, trả lại 1 lượt dùng mã giảm giá.

**Chỉ vào code:** `app/Models/Order.php`, hàm `qrUrl()`, `needsTransfer()` · `app/Services/OrderService.php`, hàm `cancel()`. Test: `test_cancelling_pending_order_restores_stock_and_coupon_usage`.

**Hỏi thêm: sao phải khóa dòng khi hủy đơn?** Bấm Hủy 2 lần liên tiếp, hoặc khách hủy đúng lúc quản trị xác nhận, thì request sau phải chờ rồi thấy trạng thái mới; nếu không, kho có thể bị cộng 2 lần.

**Hỏi thêm: khách đã chuyển khoản rồi muốn hủy thì sao?** Khách không tự hủy được: `OrderPolicy::cancel()` trả `false` khi `is_paid` đã bật nên form hủy bị ẩn, gửi thẳng request thì nhận 403; trang đơn hiện câu "Bloomie đã nhận được tiền nên đơn không tự hủy được", mời gọi hotline. Vì hủy đơn đã trả tiền kéo theo hoàn tiền, việc này do nhân viên làm: admin hủy ở trang quản trị thì hộp xác nhận, thông báo sau khi hủy và khung Thanh toán đều nhắc "cần hoàn X₫" (`Order::needsRefund()`: đã hủy mà `is_paid` vẫn bật); trang đơn của khách báo "Bloomie sẽ hoàn lại tiền".

**Hỏi thêm: khách chuyển khoản mà mạng lag, chưa thấy đơn đổi sang "Đã thanh toán" thì sao?** Tiền đi qua ngân hàng chứ không qua website, nên lag phía website không làm mất tiền. Website không tự đọc sao kê: nhân viên đối chiếu sao kê theo nội dung chuyển khoản (chính là mã đơn) rồi bấm "Đánh dấu đã thanh toán"; tới lúc đó trang đơn vẫn hiện mã QR và "Chưa thanh toán", nên khách cần chờ xác nhận chứ không chuyển lại. Lỡ chuyển 2 lần thì nhân viên thấy 2 giao dịch cùng mã đơn trên sao kê và hoàn lại khoản thừa. Đơn chuyển khoản chưa được đánh dấu thanh toán thì không xác nhận, không giao được (câu 19).

## TV4 · Quản trị và thống kê

### Câu 16. Biểu đồ doanh thu 6 tháng lấy số liệu bằng truy vấn nào?

**Gợi ý trả lời:** Vòng lặp PHP chạy 6 lần, mỗi tháng một câu: `SELECT SUM(total) FROM orders WHERE status = 'completed' AND created_at BETWEEN <đầu tháng> AND <cuối tháng>`. Viết bằng `Order::where('status', 'completed')->whereBetween('created_at', [...])->sum('total')`. Chỉ tính đơn **hoàn thành**, vì đơn chờ hay đang giao vẫn có thể bị hủy. Tháng không có đơn tự ra 0. Kết quả là 2 mảng nhãn và số tiền, đưa sang JavaScript bằng `@json` rồi Chart.js vẽ biểu đồ đường ở cuối trang.

**Chỉ vào code:** `app/Http/Controllers/Admin/DashboardController.php`, hàm `index()` · `resources/views/admin/dashboard.blade.php`, đoạn script cuối trang.

**Hỏi thêm: sao không dùng một câu `GROUP BY DATE_FORMAT(...)`?** `DATE_FORMAT` chỉ MySQL có; test chạy SQLite phải dùng hàm khác. Vòng lặp 6 câu `SUM` chạy giống nhau trên cả hai và dễ đọc hơn.

### Câu 17. Biểu đồ tròn doanh thu theo danh mục gom sản phẩm của danh mục con vào danh mục gốc thế nào?

**Gợi ý trả lời:** Bước 1 là một câu JOIN 4 bảng `order_items`, `orders`, `product_variants`, `products`, `GROUP BY products.category_id`, tính `SUM(order_items.price * order_items.quantity)` của đơn hoàn thành, ra doanh thu từng danh mục. Bước 2 là vòng lặp PHP trên danh mục gốc (`Category::menu()`): lấy doanh thu của chính nó cộng doanh thu các danh mục con. Danh mục chưa có doanh thu thì bỏ qua để biểu đồ không có phần rỗng.

**Chỉ vào code:** `app/Http/Controllers/Admin/DashboardController.php`, phần "Doanh thu theo danh mục".

**Hỏi thêm: sao không nối bảng `categories` với chính nó trong SQL?** Làm được bằng `LEFT JOIN categories AS parents` và `COALESCE`, nhưng cách đó chưa học ở Lab 5; tách 2 bước cho kết quả như nhau mà dễ giải thích hơn.

### Câu 18. "Top 5 khách thân thiết" dùng HAVING thế nào? WHERE khác HAVING ở đâu?

**Gợi ý trả lời:** Câu SQL: `SELECT users.id, users.name, users.email, COUNT(orders.id) AS orders_count, SUM(orders.total) AS total_spent FROM orders JOIN users ON users.id = orders.user_id WHERE orders.status = 'completed' GROUP BY users.id, users.name, users.email HAVING COUNT(orders.id) >= 2 ORDER BY total_spent DESC LIMIT 5`. WHERE lọc **từng dòng đơn** trước khi gom nhóm: chỉ giữ đơn hoàn thành. HAVING lọc **từng nhóm** sau khi gom: chỉ giữ khách có từ 2 đơn hoàn thành. WHERE không dùng được hàm gộp như `COUNT()`, nên điều kiện trên số đơn phải đặt ở HAVING.

**Chỉ vào code:** `app/Http/Controllers/Admin/DashboardController.php`, phần "Top 5 khách thân thiết", hằng `LOYAL_MIN_ORDERS`.

**Hỏi thêm: sao `GROUP BY` phải ghi đủ `users.id, users.name, users.email`?** MySQL bật chế độ `ONLY_FULL_GROUP_BY`: cột nào được SELECT mà không nằm trong hàm gộp thì phải có trong GROUP BY.

### Câu 19. Đổi trạng thái đơn được kiểm tra ở đâu? Ẩn nút trên giao diện chưa đủ sao?

**Gợi ý trả lời:** Luồng được định nghĩa một chỗ trong mảng `Order::NEXT_STATUSES`: chờ xác nhận, đã xác nhận, đang giao, hoàn thành; chỉ hủy được khi chưa giao. Giao diện chỉ hiện nút hợp lệ, nhưng ai đó sửa HTML hoặc gửi request bằng công cụ vẫn gửi được trạng thái sai, nên server luôn kiểm tra lại: `OrderService::changeStatus()` gọi `Order::canChangeTo()`, sai luồng thì `throw new Exception(...)`; `Admin\OrderController::updateStatus()` bắt lỗi và hiện câu "Không thể chuyển đơn từ ... sang ...". Đơn **COD** chuyển sang hoàn thành thì tự đánh dấu đã thanh toán, vì đó là lúc người giao hàng đã thu tiền. Đơn **chuyển khoản** chưa nhận tiền (`Order::waitingForTransfer()`) thì không xác nhận, giao hay hoàn thành được: server báo "Đơn ... chọn chuyển khoản nhưng Bloomie chưa nhận được tiền...", trang quản trị ẩn các nút chuyển tiếp và nhắc đối chiếu sao kê trước. Hủy đơn dùng lại `cancel()` của TV3 để hoàn kho.

**Chỉ vào code:** `app/Models/Order.php`, hằng `NEXT_STATUSES`, hàm `canChangeTo()` · `app/Services/OrderService.php`, hàm `changeStatus()` · `app/Http/Controllers/Admin/OrderController.php`, hàm `updateStatus()`. Test: `test_rejects_skipping_a_step_in_the_flow`, `test_rejects_moving_completed_order_backwards`.

**Hỏi thêm: khách hủy đúng lúc admin bấm "Xác nhận" thì sao?** `cancel()`, `changeStatus()` và `markPaid()` đều chạy trong `DB::transaction()` và đọc lại đơn bằng `lockForUpdate()` trước khi kiểm tra. Bên đến sau phải chờ bên kia xong rồi kiểm tra trên trạng thái mới nhất: khách hủy trước thì admin nhận lỗi "Không thể chuyển đơn từ “Đã hủy” sang “Đã xác nhận”", đơn không bị xác nhận trong khi kho đã được hoàn. Trước khi sửa (13/12/2026) chỉ `cancel()` khóa dòng, còn `changeStatus()` kiểm tra trên dữ liệu đọc lúc đầu request nên có thể ghi đè một đơn vừa bị hủy.

### Câu 20. Tải ảnh sản phẩm lên thế nào cho an toàn? Biến thể quản lý ra sao?

**Gợi ý trả lời:** `ProductRequest` kiểm tra mỗi ảnh: phải là ảnh, đúng loại jpg, jpeg, png, webp theo **nội dung thật** của file, tối đa 2MB, mỗi lần tối đa 8 ảnh. Hàm `upload_image()` làm như bài tải file của Lab 1: đặt tên mới bằng thời điểm tải lên cộng 6 ký tự ngẫu nhiên, đuôi lấy theo nội dung file, rồi `$file->move()` vào `public/uploads/products`; không dùng tên gốc nên không bị chèn `../` hay đuôi `.php` giả. Xóa ảnh, xóa sản phẩm thì `delete_uploaded_image()` xóa file, nhưng chỉ xóa đường dẫn bắt đầu bằng `uploads/`, không đụng link ảnh mẫu. Biến thể quản lý ở trang sửa sản phẩm bằng 3 route: thêm, sửa tồn kho, xóa; mỗi thao tác là một form nhỏ.

**Chỉ vào code:** `app/helpers.php`, hàm `upload_image()`, `delete_uploaded_image()` · `app/Http/Controllers/Admin/ProductController.php`, hàm `saveImages()`, `destroyImage()` · `app/Http/Controllers/Admin/ProductVariantController.php`.

**Hỏi thêm: SKU tự sinh theo quy tắc nào?** `BL` + id sản phẩm đủ 3 chữ số + size + tên màu viết liền không dấu, ví dụ `BL042-M-HONGPHAN`. Cùng sản phẩm không có 2 biến thể trùng size và màu, controller kiểm tra trước khi thêm.

### Câu 21. Sao lưu và phục hồi dữ liệu trên trang quản trị làm thế nào?

**Gợi ý trả lời:** Đây là phần đề cương mục 3.1.4 yêu cầu. Tạo bản sao lưu: mở file `.sql` bằng `fopen`, chạy `SHOW TABLES` lấy danh sách bảng; với mỗi bảng ghi `DROP TABLE IF EXISTS`, kết quả `SHOW CREATE TABLE`, rồi một câu `INSERT` cho mỗi dòng `SELECT *`; giá trị đi qua `quote()` của PDO để thoát dấu nháy, giá trị rỗng ghi `NULL`. File cùng dạng với `database/bloomie.sql` nên Import được bằng phpMyAdmin, HeidiSQL. Phục hồi: trước tiên tự sao lưu dữ liệu hiện tại thành file `truoc-phuc-hoi-...`, vì `DROP TABLE` không hoàn tác được; sau đó đọc file từng dòng, gom thành câu lệnh tới dấu `;` cuối dòng rồi chạy từng câu, câu nào lỗi thì dừng và báo đúng câu đó.

**Chỉ vào code:** `app/Http/Controllers/Admin/BackupController.php`, hàm `createBackup()`, `restore()`, `backupPath()` · `routes/web.php`, nhóm route `backups.*`.

**Hỏi thêm: làm sao không ai tải được file ngoài thư mục sao lưu?** File nằm trong `storage/app/private/backups`, không mở được từ trình duyệt. Route ràng buộc tham số `{file}` bằng regex chỉ gồm chữ, số, `-`, `_` và đuôi `.sql`, nên không chứa được `../`; sau đó còn kiểm tra `file_exists`. Chỉ quản trị viên vào được vì nhóm `/admin` có middleware `auth` và `admin`.

## Ngoài 21 câu: ai trong nhóm cũng nên trả lời được

- **Laravel 12 hay 13?** Máy cài Laravel 13; cấu trúc từ bản 11 (`bootstrap/app.php`, không còn `Kernel.php`) giống hệt bản 12 nên mọi yêu cầu của đề bài vẫn áp dụng.
- **Một request đi qua những bước nào?** `public/index.php` › khởi động ứng dụng › middleware (session, CSRF, khóa tài khoản) › route › Form Request kiểm tra dữ liệu › Controller (gọi Service khi là giỏ hàng, đặt hàng) › Model truy vấn CSDL › View Blade hoặc JSON trả về trình duyệt.
- **Khóa tài khoản khách thì khách đang đăng nhập bị gì?** Middleware `EnsureUserIsActive` chạy ở mọi request của nhóm web: thấy tài khoản bị khóa thì đăng xuất, xóa phiên, chuyển về trang đăng nhập kèm thông báo; có hiệu lực cả khi khách chọn "Ghi nhớ đăng nhập".
- **Làm sao biết dự án không lỗi?** `php artisan test` chạy 8 test đúng yêu cầu đề bài, mất vài giây. Ngoài ra nhóm đi thử các luồng chính trên trình duyệt theo mục ✅ KIỂM TRA của từng giai đoạn.
- **Vì sao đồ án được đơn giản hóa ở Giai đoạn 8?** Để mọi dòng code dùng đúng kiến thức đã học và cả nhóm giải thích được; chi tiết ở `docs/12-giai-doan-8-don-gian-hoa.md`.
- **Phần mình làm khó nhất là gì?** Mỗi người chuẩn bị một ví dụ thật: lỗi gặp phải, cách tìm ra, cách sửa (gợi ý: TV1 bộ đếm `throttle` dùng chung làm khóa nhầm đăng nhập; TV2 trang tràn ngang do lưới CSS; TV3 tranh chấp món hàng cuối; TV4 phục hồi phải chạy từng câu vì chạy cả file một lần thì MySQL bỏ qua lỗi ở giữa).
