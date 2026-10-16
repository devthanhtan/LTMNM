# Giai đoạn 4 – Mua hàng

> **Tài liệu lịch sử.** File này ghi lại cách làm ở giai đoạn trên, trước khi đồ án được đơn giản hóa ở Giai đoạn 8 (16/10/2026).
> Nhiều kỹ thuật nhắc tới bên dưới đã bỏ hoặc được viết lại ở mức kiến thức đã học (Lab 1 đến Lab 7). Code hiện tại xem
> [docs/08](08-doc-hieu-tong-quan.md) tới [docs/11](11-doc-hieu-file-giao-dien.md); danh sách thay đổi và lý do xem
> [docs/12](12-giai-doan-8-don-gian-hoa.md).

> Giỏ hàng lưu trong session kèm drawer, sản phẩm yêu thích, mã giảm giá, thanh toán, OrderService chạy trong
> transaction có khóa tồn kho, VietQR, đơn hàng phía khách, hủy đơn hoàn kho, đánh giá sản phẩm.
> Người phụ trách chính: **TV3**. Kiểm chứng bằng toàn bộ 75 test PHPUnit của dự án, trong đó 73 test mới cho giai đoạn này,
> cùng một lượt chạy thật trên Chrome và MySQL (mục 8).

## 1. Danh sách file theo thành viên

| Thành viên | File |
|---|---|
| **TV3** (tạo mới) | `app/Services/CartService.php`, `CouponService.php`, `OrderService.php`, `VietQrService.php` · `app/Http/Controllers/Client/CartController.php`, `CheckoutController.php`, `OrderController.php`, `WishlistController.php`, `ReviewController.php` · `app/Http/Requests/Client/AddToCartRequest.php`, `UpdateCartItemRequest.php`, `ApplyCouponRequest.php`, `CheckoutRequest.php`, `CancelOrderRequest.php`, `ReviewRequest.php` · `app/Policies/ReviewPolicy.php` · `resources/views/client/cart/index`, `_content` · `client/checkout/index`, `success`, `_steps`, `_vietqr` · `client/account/orders/index`, `show`, `_items`, `_totals`, `_timeline` · `client/wishlist/index` · `client/products/_review-form` · `partials/cart-drawer` · `public/js/cart.js`, `wishlist.js` · `public/css/app.css` mục 29 đến 34 · 8 file test trong `tests/Feature` (mục 8) |
| **TV3** (bổ sung vào file có sẵn) | `routes/web.php` (17 route, TV1 duyệt) · `layouts/app.blade.php` (drawer, bảng đường dẫn API cho JS, 2 file JS) · `app/Providers/AppServiceProvider.php` (số trên giỏ lấy từ CartService, View Composer cho form đánh giá) · `Auth/LoginController.php` (tham số `?redirect=`) · `app/Enums/PaymentMethod.php` (`description()`) · `config/shop.php` (`max_quantity_per_item`) · `client/products/show.blade.php` (gắn form đánh giá vào chỗ TV2 chừa sẵn) |
| **TV1** (duyệt) | Các file dùng chung ở dòng trên; kiểm tra tham số `?redirect=` chỉ nhận đường dẫn nội bộ |
| **TV2** (sửa sau lượt kiểm tra trình duyệt) | `resources/views/partials/view-transition-guard.blade.php` (tạo mới) · `partials/motion-boot.blade.php` (nạp partial đó) |
| **TV4** | Chưa có file. Nhận các hợp đồng ở mục 7 cho trang quản trị đơn hàng ở GĐ5 |

## 2. Luồng đặt hàng

```mermaid
sequenceDiagram
    actor K as Khách
    participant C as CheckoutController
    participant R as CheckoutRequest
    participant O as OrderService::place
    participant DB as MySQL (transaction)
    K->>C: POST /thanh-toan (người nhận, phương thức thanh toán)
    Note over C: block(): request thứ 2 của cùng phiên phải chờ, tránh tạo 2 đơn
    C->>R: Kiểm tra dữ liệu, chuẩn hóa số điện thoại
    R->>O: Dữ liệu hợp lệ (form KHÔNG chứa giá hay tổng tiền)
    O->>DB: BEGIN
    O->>DB: SELECT ... FROM product_variants WHERE id IN (...) ORDER BY id FOR UPDATE
    Note over DB: Khách khác mua cùng biến thể phải CHỜ ở đây tới khi transaction này kết thúc
    O->>O: Đủ hàng không? Giá lấy từ CSDL, tính tạm tính
    O->>DB: SELECT ... FROM coupons WHERE code = ? FOR UPDATE, kiểm tra lại mã
    O->>DB: INSERT orders, INSERT order_items (snapshot tên, size, màu, ảnh, giá)
    O->>DB: UPDATE product_variants SET stock = stock - ?, UPDATE coupons SET used_count = used_count + 1
    O->>DB: COMMIT
    O->>O: Xóa giỏ và mã giảm giá trong session
    C-->>K: Chuyển tới /dat-hang-thanh-cong/{mã đơn}
    Note over O,DB: Hết hàng hoặc mã hết lượt: ném ValidationException, Laravel tự ROLLBACK, khách quay lại trang thanh toán kèm thông báo
```

**VÌ SAO khóa theo thứ tự id:** hai giỏ cùng chứa biến thể 5 và 9 mà một bên khóa 5 trước, bên kia khóa 9 trước thì chờ nhau mãi (deadlock). Khóa theo cùng một thứ tự thì không xảy ra; nếu MySQL vẫn báo deadlock, `DB::transaction(..., attempts: 3)` tự chạy lại.

## 3. Giỏ hàng

- **Session chỉ lưu** `cart = [product_variant_id => số lượng]` và `cart_coupon = "BLOOMIE10"`. Giá, tên, ảnh, tồn kho luôn đọc lại từ CSDL ở mỗi lần hiển thị.
- **Tự dọn giỏ** mỗi lần hiển thị: sản phẩm bị ẩn hoặc hết hàng thì bỏ khỏi giỏ, số lượng vượt tồn kho thì giảm xuống, mã giảm giá không còn đủ điều kiện thì bỏ. Mỗi thay đổi có một câu giải thích hiện ngay trong giỏ.
- **Giới hạn mỗi dòng:** không vượt tồn kho và không quá 10 chiếc (`config/shop.php` → `max_quantity_per_item`, khớp ô số lượng ở trang chi tiết).
- **Phí giao hàng** tính trên tiền hàng SAU giảm giá: từ 499.000₫ miễn phí, dưới mức đó 30.000₫. Ví dụ hàng 520.000₫ dùng mã giảm 50.000₫ còn 470.000₫ nên vẫn tính phí giao hàng.
- **API trả về** `{ message, count, total, html }`, trong đó `html` là phần giỏ đã render bằng Blade cho đúng nơi đang hiển thị (`?view=drawer`, `page`, `checkout`). JS chỉ thay HTML, không tự tính tiền.
- **Chống mất món khi bấm nhanh:** route thêm, sửa, xóa có `->block()` (khóa session từng request) và cart.js xếp hàng các request. Không có hai lớp này, hai lần "thêm vào giỏ" chạy song song sẽ ghi đè session của nhau và mất một món.
- **Thêm vào giỏ:** ảnh sản phẩm bay theo đường cong vào biểu tượng giỏ (GSAP, chỉ animate transform và opacity), biểu tượng nảy, số đếm tăng, drawer trượt ra. Bật "giảm chuyển động" thì bỏ phần bay.

## 4. Mã giảm giá

Kiểm tra lần lượt, gặp điều kiện sai đầu tiên thì báo đúng lý do đó:

| Thứ tự | Điều kiện | Câu báo lỗi |
|---|---|---|
| 1 | Mã có tồn tại | Mã giảm giá không tồn tại. |
| 2 | `is_active` | Mã giảm giá này đã ngừng áp dụng. |
| 3 | Đã tới `starts_at` | Mã giảm giá chưa tới ngày áp dụng, bắt đầu từ dd/mm/yyyy. |
| 4 | Chưa qua `expires_at` | Mã giảm giá đã hết hạn từ ngày dd/mm/yyyy. |
| 5 | `used_count < max_uses` | Mã giảm giá đã hết lượt sử dụng. |
| 6 | Tạm tính ≥ `min_order` | Đơn hàng cần tối thiểu 599.000₫ để dùng mã này, bạn mua thêm 299.000₫ nhé. |

Loại `percent` có trần `max_discount`; mọi loại đều không giảm quá tiền hàng. Mã được kiểm tra 2 lần: khi bấm "Áp dụng" và lần cuối trong transaction lúc đặt hàng. Route áp mã có `throttle:10,1` để chặn dò mã bằng cách thử liên tục.

## 5. Đơn hàng, hủy đơn, đánh giá, yêu thích

- **Đơn hàng của tôi:** tab lọc theo trạng thái kèm số đơn (1 truy vấn GROUP BY), 8 đơn mỗi trang. Chi tiết đơn có timeline theo `OrderStatus::flow()`. CSDL không có bảng lịch sử trạng thái nên timeline chỉ hiện giờ đặt và giờ cập nhật gần nhất.
- **Hủy đơn:** chỉ chủ đơn, chỉ khi "Chờ xác nhận" (`OrderPolicy::cancel`). Khách chọn lý do có sẵn hoặc "Lý do khác" kèm mô tả. Trong một transaction: khóa dòng đơn, đổi trạng thái, cộng lại tồn kho, trả lại 1 lượt dùng mã giảm giá.
- **VietQR:** đơn chuyển khoản chưa thanh toán, chưa hủy, chưa hoàn thành thì trang thành công và trang chi tiết hiện ảnh QR từ `img.vietqr.io`, điền sẵn số tiền và nội dung chuyển khoản là mã đơn. Thông tin ngân hàng lấy từ `.env`.
- **Đánh giá:** chỉ khách có đơn **hoàn thành** chứa sản phẩm, mỗi người 1 đánh giá cho 1 sản phẩm, sửa được (`ReviewPolicy`). Form nằm cuối trang chi tiết, khách chưa đủ điều kiện thấy đúng lý do.
- **Yêu thích:** khách vãng lai bấm trái tim nhận 401, wishlist.js đưa tới `/dang-nhap?redirect=...`, đăng nhập xong quay lại đúng trang. LoginController chỉ nhận đường dẫn nội bộ bắt đầu bằng `/`, không nhận `//` hay `http`, chặn lỗi open redirect.

## 6. Route của giai đoạn này

| Method | URL | Name | Middleware |
|---|---|---|---|
| GET | `/gio-hang` | `cart.index` | – |
| GET | `/thanh-toan` | `checkout.index` | auth |
| POST | `/thanh-toan` | `checkout.store` | auth, block |
| GET | `/dat-hang-thanh-cong/{order:code}` | `checkout.success` | auth, can:view,order |
| GET | `/tai-khoan/don-hang` | `account.orders.index` | auth |
| GET | `/tai-khoan/don-hang/{order:code}` | `account.orders.show` | auth, can:view,order |
| POST | `/tai-khoan/don-hang/{order:code}/huy` | `account.orders.cancel` | auth, can:cancel,order, block |
| GET | `/yeu-thich` | `wishlist.index` | auth |
| POST | `/san-pham/{product:slug}/danh-gia` | `reviews.store` | auth, can:create,Review,product |
| PUT | `/danh-gia/{review}` | `reviews.update` | auth, can:update,review |
| GET | `/api/gio-hang` | `api.cart.show` | – |
| POST | `/api/gio-hang` | `api.cart.store` | block |
| PATCH | `/api/gio-hang/{variant}` | `api.cart.update` | block |
| DELETE | `/api/gio-hang/{variant}` | `api.cart.destroy` | block |
| POST | `/api/ma-giam-gia` | `api.coupon.apply` | throttle:10,1, block |
| DELETE | `/api/ma-giam-gia` | `api.coupon.remove` | block |
| POST | `/api/yeu-thich/{product}` | `api.wishlist.toggle` | auth |

Sau giai đoạn này không route khách nào còn dùng `client.coming-soon`; view đó có thể xóa ở GĐ6.

## 7. Hợp đồng cho TV4 (Giai đoạn 5)

| Việc ở trang quản trị | Cách làm |
|---|---|
| Hủy đơn | Gọi `app(OrderService::class)->cancel($order, $reason)`: tự hoàn kho và trả lượt mã giảm giá, theo luồng `OrderStatus::canTransitionTo()` |
| Đổi trạng thái khác | Kiểm tra `$order->status->canTransitionTo($next)` rồi gán `$order->status = $next` (cột không có trong `$fillable`) |
| Xác nhận đã nhận tiền chuyển khoản | Gán `$order->is_paid = true`; QR tự biến mất ở trang của khách |
| Nhập ngày hết hạn mã giảm giá | Lưu `expires_at` là cuối ngày (23:59:59), vì CouponService so sánh theo thời điểm |
| Ẩn đánh giá | Gán `$review->is_visible = false`; khách vẫn thấy đánh giá của mình kèm ghi chú "đang tạm ẩn" |

## 8. Đã kiểm tra

**PHPUnit: 75/75 đạt** (SQLite trong bộ nhớ, không đụng dữ liệu phát triển):

| File test | Nội dung chính |
|---|---|
| `Http/Controllers/Client/CartControllerTest` | Thêm, sửa, xóa; vượt tồn kho; sản phẩm bị ẩn; ngưỡng miễn phí giao hàng 498.000₫ và 499.000₫; mã có trần; mã dưới mức tối thiểu; tự bỏ mã khi giỏ giảm; trang giỏ tự bỏ món hết hàng |
| `Http/Controllers/Client/CheckoutControllerTest` | Khách vãng lai về `/dang-nhap`; giỏ trống; đặt hàng trừ đúng tồn kho, lưu snapshot, xóa giỏ; mã giảm giá và lượt dùng; phí giao hàng sau giảm giá; quá tồn kho không tạo đơn; mã hết lượt; validation tiếng Việt; bỏ qua giá và trạng thái trình duyệt gửi lên; VietQR; không xem được đơn người khác |
| `Http/Controllers/Client/OrderControllerTest` | Chỉ thấy đơn của mình; lọc trạng thái; hủy đơn hoàn kho và trả lượt mã; không hủy được đơn đã xác nhận hay đơn người khác; bắt buộc ghi rõ "Lý do khác"; đơn đã hủy hiện lý do; đơn hoàn thành có nút viết hoặc sửa đánh giá; ghi chú chứa `<script>` được escape |
| `Http/Controllers/Client/WishlistControllerTest` | 401 khi chưa đăng nhập; thêm, bỏ; 404 với sản phẩm bị ẩn; trang chỉ hiện sản phẩm còn bán |
| `Http/Controllers/Client/ReviewControllerTest`, `Policies/ReviewPolicyTest` | Ma trận quyền theo từng trạng thái đơn; 1 đánh giá mỗi sản phẩm; chỉ chủ đánh giá được sửa; form đúng theo từng loại khách |
| `Http/Controllers/Auth/LoginControllerTest` | `?redirect=` nội bộ được nhận; `//...` và `https://...` bị bỏ qua |
| `Services/CouponServiceTest` | Đủ 6 lý do mã không dùng được; giảm cố định không vượt tiền hàng; câu mô tả mã |

Môi trường test bật `preventLazyLoading`, và vài test dùng từ 2 bản ghi trở lên, nên trang nào quên `with()` (lỗi N+1 query) sẽ làm test thất bại. **Pint:** đạt. **Biên dịch toàn bộ view Blade:** đạt.

**Kiểm tra trên trình duyệt và MySQL thật** (làm sau GĐ5: Laragon bật, Chrome headless điều khiển qua DevTools Protocol ở khổ 1440px và 390px, server tạm `php -S 127.0.0.1:8099` có bật OPcache; kịch bản nằm trong `storage/app/private/qa/`, thư mục này bị git bỏ qua):

| Hạng mục | Kết quả |
|---|---|
| Thêm nhanh từ thẻ sản phẩm | Ảnh bay vào giỏ, drawer mở, số trên giỏ từ 0 lên 1, dòng mới được tô sáng, bản sao ảnh bay tự xóa |
| Drawer | Bấm + thì số lượng, số trên giỏ, tổng tiền cùng đổi; xóa dòng thì giỏ trống, số trên giỏ ẩn |
| Trang chi tiết, xem nhanh | Chọn size, số lượng 2 rồi thêm vào giỏ; thêm từ khung xem nhanh thì modal đóng, drawer mở |
| Mã giảm giá | `KHONGCOMA` báo "Mã giảm giá không tồn tại." ngay dưới ô; gõ `bloomie10` được nhận thành `BLOOMIE10`, giảm đúng trần −100.000₫ |
| Thanh toán khi chưa đăng nhập | Về `/dang-nhap`, đăng nhập xong quay lại `/thanh-toan`, form điền sẵn từ hồ sơ, giỏ và mã giảm giá còn nguyên |
| Chuyển khoản VietQR | Trang thành công có mã đơn, ảnh QR 540px tải được, nội dung chuyển khoản trong QR là mã đơn, số trên giỏ về 0 |
| Hủy đơn | Chọn lý do "Đặt nhầm sản phẩm": trạng thái Đã hủy, hiện lý do, hết form hủy, toast báo đã hoàn kho |
| Yêu thích | Bấm tim đổi trạng thái kèm toast; bỏ tim ngay trên `/yeu-thich` thì thẻ biến mất, số đếm từ 6 xuống 5; khách vãng lai bấm tim thì tới `/dang-nhap?redirect=%2Fsan-pham`, đăng nhập xong quay lại đúng trang |
| Đánh giá | Viết 5 sao từ đơn hoàn thành: toast cảm ơn, khung chuyển sang "Đánh giá của bạn", đánh giá hiện trong danh sách |
| Điện thoại 390px | Drawer phủ hết 390px; `/gio-hang`, `/thanh-toan`, `/tai-khoan/don-hang` và chi tiết đơn không cuộn ngang |
| Console trình duyệt | Chỉ còn 422 (mã sai) và 401 (bấm tim khi chưa đăng nhập): đó là phản hồi cố ý của API và JS đã xử lý |
| Khóa tồn kho trên MySQL (`lock-test.sh`) | Tiến trình A khóa biến thể còn 1 chiếc trong 5 giây; B đặt đúng chiếc đó phải **chờ 3,9 giây** tới khi A commit, rồi bị từ chối "Áo sơ mi lụa cổ nơ (S / Trắng) vừa hết hàng."; tồn kho cuối bằng 0, không âm |
| Hồi quy HTTP | GĐ2 đạt 49/49, GĐ3 đạt 52/52 |

**Lỗi tìm thấy và đã sửa:** console báo `InvalidStateError: Transition was aborted because of invalid state` khi khung nhìn đổi kích thước giữa lúc chuyển trang (xoay máy, thanh địa chỉ điện thoại co giãn). Trình duyệt tự bỏ hiệu ứng chuyển trang là đúng, nhưng lời hứa bị từ chối không có ai bắt nên thành lỗi đỏ. Đã thêm partial `resources/views/partials/view-transition-guard.blade.php` (TV2) lắng nghe sự kiện `pagereveal` và bắt lỗi đó; partial được nạp trong `partials/motion-boot` (trang khách) và `layouts/admin`. Chạy lại kịch bản thì không còn lỗi này.

**Số câu SQL mỗi trang** trên MySQL với toàn bộ dữ liệu mẫu (`storage/app/private/qa/query-count.php`; trang cần đăng nhập thực tế cộng thêm 1 câu đọc người dùng từ session). Không trang nào lazy loading, không câu SQL nào lặp từ 3 lần trở lên:

| Trang | SQL | Trang | SQL |
|---|---|---|---|
| Trang chủ | 15 | Giỏ hàng 3 dòng kèm mã | 5 |
| Danh sách sản phẩm (cả khi lọc, tìm kiếm) | 9 | API giỏ hàng | 3 |
| Danh mục | 11 | Thanh toán 3 dòng kèm mã | 5 |
| Chi tiết sản phẩm (vãng lai / đã đăng nhập) | 17 / 21 | Đơn hàng của tôi | 6 |
| API lọc / xem nhanh / gợi ý tìm kiếm | 6 / 3 / 3 | Chi tiết đơn của tôi | 7 |
| Tài khoản | 2 | Yêu thích | 7 |

**Đánh đổi đã chọn:** mở đơn của người khác nhận 403 (theo OrderPolicy của GĐ2) chứ không phải 404; mã đơn có 32⁵ khả năng mỗi ngày nên không dò được, nhưng đổi sang 404 sẽ kín hơn nữa.
