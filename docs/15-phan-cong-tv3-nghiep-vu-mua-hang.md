# Phân công TV3 · Nghiệp vụ mua hàng

> Tài liệu dành cho thành viên **TV3**: bạn đã làm những nhiệm vụ nào, code nằm ở file nào, chạy ra sao, tự kiểm tra thế nào và chuẩn bị vấn đáp gì.
> Mọi tên file, hàm, route ghi theo code sau Giai đoạn 8 ngày 16/10/2026. Phần giải thích dài đã có sẵn ở `docs/09`, `docs/10`, `docs/11`, file này chỉ dẫn link tới đúng chỗ.
> Ba thành viên còn lại: [TV1 · Nền tảng và bảo mật](13-phan-cong-tv1-nen-tang-bao-mat.md) · [TV2 · Giao diện và trải nghiệm khách](14-phan-cong-tv2-giao-dien-trai-nghiem.md) · [TV4 · Quản trị và thống kê](16-phan-cong-tv4-quan-tri-thong-ke.md).
> Bức tranh chung của dự án xem [phần tổng quan](08-doc-hieu-tong-quan.md).

## 1. Tóm tắt phần việc

Bạn phụ trách toàn bộ đường đi của một đơn hàng phía khách: bỏ hàng vào giỏ, áp mã giảm giá, thanh toán, đặt hàng an toàn khi nhiều người cùng mua, mã VietQR cho đơn chuyển khoản, xem và tự hủy đơn, yêu thích, đánh giá sản phẩm.
Trái tim của phần này là 2 lớp Service: `CartService` giữ giỏ hàng trong session, `OrderService` tạo và hủy đơn trong transaction có khóa tồn kho.
Trang quản trị đơn hàng của TV4 dùng lại `OrderService` và vài view của bạn, nên phần này là chỗ nối giữa giao diện khách và trang quản trị.

| Mục | Số lượng |
|---|---|
| File phụ trách riêng, liệt kê ở mục 4 | 32 |
| Route phụ trách | 16 |
| Luồng trong `docs/09` | 6: Luồng 5 tới Luồng 10 |
| Test của đề bài thuộc phần bạn | 4: test số 2, 3, 4, 5 trong README |
| Câu vấn đáp | 5: câu 11 tới câu 15 |

## 2. Nhiệm vụ đã làm qua các giai đoạn

| Giai đoạn | Nhiệm vụ | Kết quả chính |
|---|---|---|
| GĐ0 | Nhận mảng "Nghiệp vụ mua hàng" | Tên route giỏ hàng, thanh toán, đơn hàng được đặt trước trong bảng route của `docs/00` |
| GĐ1 | Đọc hiểu các bảng TV1 tạo cho phần mua hàng | `orders`, `order_items` lưu snapshot, `coupons`, `wishlists`, `reviews`; từ điển dữ liệu ở `docs/01` |
| GĐ2 | Viết component nhãn trạng thái đơn | `<x-status-badge>` dùng ở trang khách và trang quản trị |
| GĐ3 | Nhận "hợp đồng" từ TV2 | Nút thêm vào giỏ, yêu thích và chỗ đặt form đánh giá ở trang chi tiết đã chừa sẵn cho bạn nối vào |
| GĐ4 | Làm toàn bộ nghiệp vụ mua hàng | Giỏ hàng, mã giảm giá, thanh toán, đặt hàng khóa tồn kho, VietQR, đơn của tôi, hủy đơn, yêu thích, đánh giá; 17 route; 73 test mới; tài liệu `docs/04` |
| GĐ5 | Bàn giao cho TV4 | TV4 thêm `changeStatus()`, `markPaid()` vào `OrderService` và dùng lại timeline, bảng tiền của bạn. Chạy thử khóa tồn kho trên MySQL: khách thứ hai chờ 3,9 giây rồi bị từ chối, tồn kho không âm |
| GĐ6 | Không đổi code | 3 test thanh toán, hủy đơn được chọn vào nhóm test của đề bài |
| GĐ7 | Chuẩn bị bàn giao | Câu vấn đáp 11 tới 15, phần báo cáo, slide 8 tới 10, 3 cảnh video của mảng mua hàng |
| 8.2 | Thu gọn bộ test | Toàn dự án còn 8 test; phần bạn giữ 4 test trong 2 file |
| 8.4 | Bỏ enum PHP | Phương thức thanh toán đọc từ mảng hằng `Order::PAYMENT_METHODS`; câu lỗi tồn kho dùng hàm `label()` của biến thể |
| 8.5 | Mua hàng bằng form thường | Giỏ hàng, mã giảm giá, yêu thích chuyển từ API JSON sang form thường. Bỏ drawer giỏ hàng, ảnh bay vào giỏ, khóa session `->block()`, file `wishlist.js`. `cart.js` viết lại còn 48 dòng. Nút Đặt hàng tự khóa bằng `onsubmit` |
| 8.6 | Viết lại service, controller | `CouponService` thành `Coupon::checkUsable()`, `Coupon::label()`; `VietQrService` thành `Order::qrUrl()`, `Order::needsTransfer()`. Service ném `Exception`, controller bắt bằng `try/catch` rồi `back()->withErrors()`. Khóa dòng chỉ còn ở `place()`, `cancel()`, bỏ thử lại 3 lần. Hủy đơn còn 1 ô lý do. Yêu thích dùng `DB::table('wishlists')`. Quyền kiểm tra bằng `abort_unless` trong controller |
| 8.9 | Tài liệu | Câu 11 tới 15, Luồng 5 tới 10 và phần file của bạn trong `docs/10`, `docs/11` được viết lại theo code mới |
| 13/12/2026 | Sửa lỗi nghiệp vụ | Chống đặt trùng đơn khi mạng lag bằng `checkout_token` (cột UNIQUE mới); khách không tự hủy đơn đã thanh toán ([`docs/12` mục 10](12-giai-doan-8-don-gian-hoa.md#10-sửa-lỗi-nghiệp-vụ-sau-buổi-rà-soát-ngày-13122026)) |

## 3. Giải thích từng nhiệm vụ

### 3.1 Giỏ hàng lưu trong session

- **Mục tiêu:** khách chưa đăng nhập vẫn bỏ hàng vào giỏ; giá và tồn kho hiển thị luôn đúng với CSDL.
- **File:** `app/Services/CartService.php`.
- **Cách làm:**
  1. Session là vùng nhớ server giữ riêng cho từng trình duyệt. Giỏ dùng 2 khóa: `cart` dạng `[id biến thể => số lượng]` (hằng `CartService::ITEMS_KEY`) và `cart_coupon` chứa mã giảm giá đang áp (hằng `CartService::COUPON_KEY`).
  2. `items()` đọc giỏ và bỏ dòng sai; `count()` cộng số lượng cho con số trên biểu tượng giỏ.
  3. `add()` cộng dồn khi biến thể đã có trong giỏ. Trước khi ghi, hàm riêng `ensureCanBuy()` kiểm tra: sản phẩm còn bán, còn hàng, không vượt tồn kho, không vượt `config('shop.max_quantity_per_item')` là 10 chiếc. Sai thì `throw new Exception('câu tiếng Việt')`.
  4. `summary()` đọc lại giá, tồn kho bằng `ProductVariant::with('product')->whereIn(...)`, cả giỏ chỉ tốn 2 câu truy vấn. Món ngừng bán hoặc hết hàng bị bỏ, số lượng vượt tồn kho bị giảm, mỗi thay đổi có một câu trong `notices`.
  5. `summary()` trả mảng `lines`, `count`, `subtotal`, `coupon`, `coupon_label`, `discount`, `shipping_fee`, `total`, `free_shipping_remaining`, `free_shipping_progress`, `notices`.
  6. `shippingFeeFor()` tính phí trên tiền **sau** giảm giá: từ 499.000₫ miễn phí, dưới mức đó 30.000₫. Hai con số nằm ở khóa `free_ship_threshold`, `shipping_fee` của `config/shop.php`.
  7. `clear()` xóa cả 2 khóa sau khi đặt hàng thành công.
- **Kiến thức đã học:** session của PHP ở Lab 1 bài tập 13, Laravel đọc ghi bằng hàm `session()`; controller nhận Service qua tham số và nạp trước quan hệ bằng `with()` ở slide chương 4.
- **Đọc thêm:** [CartService](10-doc-hieu-file-backend.md#be-cart-service) · [Luồng 6](09-doc-hieu-luong-hoat-dong.md#luong-6).

### 3.2 Thêm vào giỏ ở trang chi tiết

- **Mục tiêu:** bấm "Thêm vào giỏ" thì trang không tải lại; tắt JavaScript vẫn mua được.
- **File:** `public/js/cart.js`, `app/Http/Controllers/Client/CartController.php` hàm `store()`, `app/Http/Requests/Client/AddToCartRequest.php`. Form nằm trong `resources/views/client/products/_variant-picker.blade.php` của TV2.
- **Cách làm:**
  1. Form `#addToCartForm` là form POST thường tới route `cart.store`, có `@csrf`, ô chọn `product_variant_id` và ô `quantity`.
  2. `cart.js` bắt sự kiện `submit`, gọi `event.preventDefault()`, rồi gửi `fetch(addToCartForm.action, ...)` với `method: 'POST'`, header `Accept: application/json`, `body: new FormData(addToCartForm)`. `FormData` đã có ô `_token` nên Laravel vẫn kiểm tra CSRF như form thường.
  3. `AddToCartRequest` là Form Request, tức lớp kiểm tra dữ liệu form trước khi vào controller: biến thể phải có thật (`exists:product_variants,id`), số lượng từ 1 tới 10.
  4. `CartController::store()` gọi `CartService::add()` trong `try`. Có header JSON thì `$request->expectsJson()` đúng: thành công trả `{message, count}`, lỗi trả mã 422 kèm `message`. Không có JavaScript thì `back()->with('success', ...)` hoặc `back()->withErrors(['quantity' => ...])`.
  5. `cart.js` in câu vào `#addToCartMessage`. Có `count` thì đổi chữ số của `.cart-count` trên header; không có thì thêm class `is-error` cho chữ đỏ. Mã 419 nghĩa là token đã hết hạn, `cart.js` tự in câu "Phiên làm việc đã hết hạn...".
- **Kiến thức đã học:** `fetch` gửi `FormData` bằng POST ở Lab 3 bài tập 05; `addEventListener`, `getElementById`, `textContent` ở Lab 3; `@csrf` ở Lab 7 bài tập 05.
- **Đọc thêm:** [Luồng 5](09-doc-hieu-luong-hoat-dong.md#luong-5) · [cart.js](11-doc-hieu-file-giao-dien.md#fe-cart-js) · [CartController](10-doc-hieu-file-backend.md#be-cart-controller).

### 3.3 Trang giỏ hàng: sửa số lượng, xóa, phí giao hàng

- **Mục tiêu:** khách xem lại giỏ, sửa hoặc xóa từng món, biết còn thiếu bao nhiêu để được miễn phí giao hàng.
- **File:** `resources/views/client/cart/index.blade.php`, `resources/views/client/cart/_content.blade.php`, `CartController` các hàm `index()`, `update()`, `destroy()`, `app/Http/Requests/Client/UpdateCartItemRequest.php`.
- **Cách làm:**
  1. `CartController::index()` gửi `['cart' => $this->cart->summary()]` sang view.
  2. `_content` dùng chung 2 nơi: `$view = 'page'` ở trang giỏ, sửa được; `$view = 'checkout'` ở cột phải trang thanh toán, chỉ xem và có nút Đặt hàng.
  3. Mỗi dòng có form `PATCH` tới route `cart.update` gồm ô số và nút "Cập nhật", cùng form xóa tới route `cart.destroy` có `@method('DELETE')`.
  4. Hai route này có `whereNumber('variant')` để địa chỉ `/gio-hang/ma-giam-gia` không bị hiểu là một id biến thể.
  5. `update()`: biến thể vừa bị quản trị xóa thì bỏ khỏi giỏ kèm thông báo `warning`; số lượng không hợp lệ thì lỗi về khóa `quantity`, trang giỏ in bằng `@error('quantity')`. `destroy()` nhận id dạng số nên xóa được cả biến thể không còn trong CSDL.
  6. Thanh "Mua thêm ... để được miễn phí giao hàng" đọc `free_shipping_remaining` và `free_shipping_progress` của `summary()`.
- **Kiến thức đã học:** form có `@csrf`, `@method`, `@error`, `old()` ở Lab 7 bài tập 05; `whereNumber` ở Lab 7 bài tập 01.
- **Đọc thêm:** [Luồng 6](09-doc-hieu-luong-hoat-dong.md#luong-6) · [view trang khách](11-doc-hieu-file-giao-dien.md#fe-client).

### 3.4 Mã giảm giá

- **Mục tiêu:** khách nhập mã, hệ thống kiểm tra đủ điều kiện và báo lý do bằng tiếng Việt khi không dùng được.
- **File:** `app/Models/Coupon.php` gồm hàm `checkUsable()`, `label()` của bạn và `calculateDiscount()`, `hasUsesLeft()` có từ GĐ1; `CartService` hàm `applyCoupon()`, `removeCoupon()`; `CartController` hàm `applyCoupon()`, `removeCoupon()`; `app/Http/Requests/Client/ApplyCouponRequest.php`.
- **Cách làm:**
  1. Route `coupon.apply` gắn middleware `throttle:10,1,ma-giam-gia`: mỗi tài khoản, hoặc mỗi địa chỉ IP khi chưa đăng nhập, gửi tối đa 10 lần mỗi phút; chặn việc dò mã bằng cách thử liên tục.
  2. `applyCoupon()`: giỏ trống thì báo lỗi; tìm bằng `Coupon::where('code', strtoupper($code))` nên gõ `bloomie10` vẫn nhận; không có thì báo "Mã giảm giá không tồn tại."
  3. `checkUsable($subtotal)` kiểm bằng `if` theo thứ tự: còn bật, đã tới ngày bắt đầu, chưa hết hạn, còn lượt dùng, đủ giá trị đơn tối thiểu. Trả `null` là dùng được, ngược lại trả câu lý do như "Đơn hàng cần tối thiểu 300.000₫ để dùng mã này, bạn mua thêm 50.000₫ nhé."
  4. Session chỉ lưu **mã** chứ không lưu số tiền giảm. Mỗi lần `summary()` chạy, mã được kiểm tra lại và `calculateDiscount()` tính lại; mã không còn hợp lệ thì tự bỏ kèm câu giải thích.
  5. Lỗi về khóa `coupon_code` nên `_content` in ngay dưới ô nhập. `label()` in mô tả như "Giảm 10%, tối đa 100.000₫, đơn từ 300.000₫". Bỏ mã là form xóa gửi tới route `coupon.remove`.
- **Kiến thức đã học:** `if` và hàm trả về giá trị của PHP cơ bản; middleware `throttle` ở slide chương 4; `try/catch` như bài kết nối PDO ở Lab 4 bài tập 01.
- **Đọc thêm:** [Luồng 6](09-doc-hieu-luong-hoat-dong.md#luong-6) · [Model](10-doc-hieu-file-backend.md#be-models).

### 3.5 Thanh toán và đặt hàng an toàn

- **Mục tiêu:** tạo đơn đúng tiền, trừ đúng tồn kho, kể cả khi 2 khách cùng bấm mua món cuối cùng.
- **File:** `app/Http/Controllers/Client/CheckoutController.php` hàm `index()`, `store()`; `app/Http/Requests/Client/CheckoutRequest.php`; `app/Services/OrderService.php` hàm `place()`, `findPlacedOrder()`, `buildLines()`, `lockCoupon()`; migration `2026_12_13_085522_add_checkout_token_to_orders_table.php`; `resources/views/client/checkout/index.blade.php`, `resources/views/client/checkout/_steps.blade.php`.
- **Cách làm:**
  1. Route `checkout.index`, `checkout.store` nằm trong nhóm `auth`. Chưa đăng nhập thì về trang đăng nhập; đăng nhập xong `redirect()->intended()` của TV1 đưa khách về lại `/thanh-toan`.
  2. `index()`: giỏ trống thì về route `cart.index` kèm thông báo; form điền sẵn tên, số điện thoại, địa chỉ từ hồ sơ; các lựa chọn thanh toán in từ `Order::PAYMENT_METHODS`.
  3. `CheckoutRequest`: số điện thoại `regex:/^0[2-9]\d{8}$/`, tức 10 chữ số viết liền; địa chỉ từ 10 tới 255 ký tự; `payment_method` phải thuộc `in:cod,bank_transfer`. Form **không** gửi giá hay tổng tiền.
  4. `place()` chạy trong `DB::transaction()`. Transaction là nhóm câu lệnh được lưu cùng nhau, lỗi giữa chừng thì hủy hết. Bước đầu khóa các biến thể trong giỏ bằng `lockForUpdate()`, sắp theo id, tức câu `SELECT ... FOR UPDATE`: khách đến sau phải chờ tới khi khách trước xong.
  5. `buildLines()` kiểm lại tồn kho với số đang khóa, gặp món đầu tiên có vấn đề thì báo lỗi; mỗi dòng chép snapshot gồm tên, size, màu, ảnh, giá. `lockCoupon()` khóa dòng mã rồi gọi `checkUsable()` lần nữa.
  6. Tạo đơn bằng `$user->orders()->create([...])` với tiền do server tự tính, mã đơn từ `Order::generateCode()`; tạo từng dòng đơn, trừ kho bằng `decrement('stock', ...)`; có mã thì `increment('used_count')`. Xong transaction thì `CartService::clear()`.
  7. `store()` bắt `Exception`, quay lại trang thanh toán với lỗi khóa `cart` và giữ chữ khách đã nhập bằng `withInput()`.
  8. Nút "Đặt hàng" `#placeOrderButton` nằm ở cột phải, ngoài thẻ form, nên gắn `form="checkoutForm"`. `onsubmit` của form khóa nút này để khách không bấm 2 lần.
  9. Chống đặt trùng khi mạng lag: `index()` sinh `Str::random(40)` cho ô ẩn `checkout_token`. `place()` gọi `findPlacedOrder()` trước khi đọc giỏ (khách bấm F5 sau khi đơn đã lưu) và ngay sau khi khóa tồn kho (2 request cùng mã chạy cùng lúc); thấy đơn cùng mã thì trả lại đơn đó. Cột `orders.checkout_token` UNIQUE: lọt qua cả 2 lần kiểm tra thì CSDL từ chối đơn thứ 2, service bắt `UniqueConstraintViolationException` rồi trả đơn đã có.
- **Kiến thức đã học:** transaction là ngoại lệ nhóm chọn giữ, đã học ở học phần Cơ sở dữ liệu; Form Request ở slide chương 4; `try/catch` ở Lab 4; thuộc tính `onsubmit` ở Lab 3 bài tập 03.
- **Đọc thêm:** [Luồng 7](09-doc-hieu-luong-hoat-dong.md#luong-7) · [OrderService](10-doc-hieu-file-backend.md#be-order-service) · [CheckoutController](10-doc-hieu-file-backend.md#be-checkout-controller) · [kết quả thử khóa tồn kho trên MySQL](04-giai-doan-4-mua-hang.md#8-đã-kiểm-tra).

### 3.6 Trang đặt hàng thành công và VietQR

- **Mục tiêu:** báo mã đơn cho khách; đơn chuyển khoản có mã QR điền sẵn số tiền và nội dung.
- **File:** `CheckoutController` hàm `success()`; `resources/views/client/checkout/success.blade.php`, `resources/views/client/checkout/_vietqr.blade.php`; hàm `needsTransfer()`, `qrUrl()` của bạn trong `app/Models/Order.php`.
- **Cách làm:**
  1. Route `checkout.success` dùng `{order:code}`: tìm đơn theo mã như `BL261016K7Q2M` thay cho id 1, 2, 3.
  2. `success()` gọi `abort_unless($request->user()->can('view', $order), 403)`. `OrderPolicy::view` của TV1 so `user_id` của đơn với người đăng nhập; người khác mở thì lỗi 403.
  3. `needsTransfer()` đúng khi đơn chuyển khoản, chưa thanh toán, chưa hủy, chưa hoàn thành; khi đó trang có khối `_vietqr`.
  4. `qrUrl()` chỉ ghép chuỗi đường dẫn ảnh của img.vietqr.io gồm ngân hàng, số tài khoản, `amount` là tổng tiền, `addInfo` là mã đơn, `accountName` qua `rawurlencode()`. Thông tin ngân hàng lấy từ `config('shop.bank.id')`, `config('shop.bank.account')`, `config('shop.bank.name')`, tức các biến `SHOP_BANK_ID`, `SHOP_BANK_ACCOUNT`, `SHOP_BANK_NAME` trong `.env`.
  5. Khối QR cũng hiện ở trang chi tiết đơn. Quản trị đối chiếu sao kê rồi bấm xác nhận thanh toán ở phần của TV4.
- **Kiến thức đã học:** ghép chuỗi PHP; route model binding ở Lab 7 bài tập 06, chỉ đổi cột tìm sang `code`; Policy ở slide chương 4.
- **Đọc thêm:** [Luồng 7](09-doc-hieu-luong-hoat-dong.md#luong-7) · [view trang khách](11-doc-hieu-file-giao-dien.md#fe-client).

### 3.7 Đơn hàng của tôi và hủy đơn

- **Mục tiêu:** khách xem lịch sử, tiến trình đơn và tự hủy khi đơn còn "Chờ xác nhận" và chưa thanh toán, kho được cộng trả lại.
- **File:** `app/Http/Controllers/Client/OrderController.php`, `app/Http/Requests/Client/CancelOrderRequest.php`, `OrderService` hàm `cancel()`; view `client/account/orders/index`, `show`, `_items`, `_timeline`, `_totals` và `resources/views/components/status-badge.blade.php`.
- **Cách làm:**
  1. `index()` lọc theo tab `?status=`; giá trị lạ không có trong `Order::STATUSES` thì xem tất cả. Mỗi trang 8 đơn, `withQueryString()` giữ tab khi sang trang. Số đơn mỗi tab đếm bằng `DB::table('orders')`, `DB::raw('COUNT(*) AS total')`, `groupBy('status')`.
  2. `show()` gọi `abort_unless(... can('view', $order), 403)`, nạp `items.variant.product` và `coupon`. Đơn hoàn thành thì lấy `reviewedProductIds` để hiện nút "Viết đánh giá" hoặc "Đã đánh giá · Sửa".
  3. `_timeline` vẽ các bước theo `Order::FLOW`, nhãn và icon lấy từ `Order::STATUSES`. `_totals` in số tiền đã chốt trong bảng `orders`, không tính lại. `_items` in dữ liệu snapshot.
  4. Form hủy chỉ hiện trong `@can('cancel', $order)`: một ô `cancelled_reason` bắt buộc, `onsubmit="return confirm(...)"` hỏi lại trước khi gửi.
  5. `cancel()` kiểm `OrderPolicy::cancel`, tức đúng chủ đơn, đơn còn `pending` và chưa thanh toán, rồi gọi `OrderService::cancel($order, lý do, true)`. Lỗi đưa về khóa `cancelled_reason`.
  6. `OrderService::cancel()` chạy trong transaction: đọc lại và khóa dòng đơn, kiểm lại trạng thái và `is_paid` (khách hủy đơn đã thanh toán thì báo gọi hotline để hủy và hoàn tiền), đổi sang `cancelled`, cộng trả tồn kho từng dòng còn biến thể, trả lại một lượt `used_count` nếu đơn có mã. Khóa dòng để bấm Hủy 2 lần cũng không hoàn kho 2 lần.
- **Kiến thức đã học:** `COUNT` và `GROUP BY` như Lab 5 bài tập 01; `paginate()` ở slide chương 4 và Lab 6; `@can`, Policy ở slide chương 4; `confirm()` trước khi xóa ở Lab 4 bài tập 05 và Lab 7.
- **Đọc thêm:** [Luồng 8](09-doc-hieu-luong-hoat-dong.md#luong-8) · [Client\OrderController](10-doc-hieu-file-backend.md#be-client-order-controller) · [Policy](10-doc-hieu-file-backend.md#be-policies).

### 3.8 Sản phẩm yêu thích

- **Mục tiêu:** khách đã đăng nhập lưu sản phẩm muốn mua sau và xem lại ở `/yeu-thich`.
- **File:** `app/Http/Controllers/Client/WishlistController.php`, `resources/views/client/wishlist/index.blade.php`; nút ở trang chi tiết nằm trong `_variant-picker` của TV2.
- **Cách làm:**
  1. Bảng `wishlists` gồm `user_id`, `product_id`, `created_at` và không có model; mọi thao tác dùng `DB::table('wishlists')`.
  2. `toggle()`: sản phẩm đang ẩn thì lỗi 404; `exists()` cho biết đã thích chưa; đã thích thì `delete()`, chưa thì `insert()`; quay lại trang trước kèm thông báo.
  3. `index()`: `Product::join('wishlists', ...)` lọc theo người đăng nhập, chỉ lấy sản phẩm đang bán, `select('products.*')`, `with('variants')` cho `<x-product-card>`, sản phẩm mới thích xếp trước, 12 sản phẩm mỗi trang.
  4. Hai route `wishlist.index`, `wishlist.toggle` nằm trong nhóm `auth`; khách vãng lai ở trang chi tiết thấy link đăng nhập thay cho nút.
- **Kiến thức đã học:** `DB::table()` và JOIN như các bài Lab 5.
- **Đọc thêm:** [Luồng 9](09-doc-hieu-luong-hoat-dong.md#luong-9) · [WishlistController](10-doc-hieu-file-backend.md#be-wishlist-controller).

### 3.9 Đánh giá sản phẩm

- **Mục tiêu:** chỉ khách đã nhận hàng mới được đánh giá, mỗi người một đánh giá cho một sản phẩm, sửa được đánh giá của mình.
- **File:** `app/Http/Controllers/Client/ReviewController.php`, `app/Http/Requests/Client/ReviewRequest.php`, `app/Policies/ReviewPolicy.php`, `resources/views/client/products/_review-form.blade.php`.
- **Cách làm:**
  1. `ReviewPolicy::create()` trả `false` nếu đã đánh giá sản phẩm này; còn lại JOIN 3 bảng `orders`, `order_items`, `product_variants` tìm đơn `completed` của khách có chứa sản phẩm.
  2. `ReviewPolicy::update()` chỉ cho chủ đánh giá sửa.
  3. `ProductController::show()` của TV2 tính sẵn `$canReview`, `$userReview`. `_review-form` hiện form viết gửi tới route `reviews.store`, hoặc form sửa gửi tới route `reviews.update` có `@method('PUT')`.
  4. Chọn sao bằng 5 ô radio `rating` từ 1 tới 5; nhận xét tối đa 1000 ký tự; `onsubmit` khóa nút `#reviewSubmitButton`.
  5. `store()` gọi `abort_unless(... can('create', [Review::class, $product]), 403)` rồi `Review::create()`, quay về trang sản phẩm ở khu `#reviews` kèm lời cảm ơn. Ẩn, hiện đánh giá thuộc phần quản trị của TV4.
- **Kiến thức đã học:** Policy trả true hoặc false ở slide chương 4; JOIN nhiều bảng ở Lab 5; `@method('PUT')` ở Lab 7 bài tập 05.
- **Đọc thêm:** [Luồng 10](09-doc-hieu-luong-hoat-dong.md#luong-10) · [ReviewController](10-doc-hieu-file-backend.md#be-client-review-controller).

### 3.10 Bốn test của đề bài

- **Mục tiêu:** chứng minh bằng PHPUnit các yêu cầu chính của phần mua hàng.
- **File:** `tests/Feature/Http/Controllers/Client/CheckoutControllerTest.php`, `tests/Feature/Http/Controllers/Client/OrderControllerTest.php`.
- **Cách làm:**
  1. `test_guest_is_redirected_to_login`: khách chưa đăng nhập mở route `checkout.index` thì bị chuyển tới route `login`.
  2. `test_places_order_decrements_stock_and_clears_cart`: giỏ `['cart' => [id => 2]]`, giá 300.000₫; kiểm đơn 600.000₫, phí giao hàng 0, dòng snapshot đúng, tồn kho 5 còn 3, session không còn `cart`.
  3. `test_rejects_quantity_above_stock_without_creating_order`: tồn kho 1 mà đặt 2; lỗi khóa `cart` đúng câu "Đầm thử nghiệm (M / Hồng phấn) chỉ còn 1 sản phẩm.", không tạo đơn, tồn kho vẫn 1.
  4. `test_cancelling_pending_order_restores_stock_and_coupon_usage`: hủy đơn chờ xác nhận; tồn kho 3 cộng 2 thành 5, `used_count` từ 1 về 0.
  5. Test dùng `RefreshDatabase` trên SQLite trong bộ nhớ nên không đụng dữ liệu MySQL đang dùng.
- **Kiến thức đã học:** PHPUnit ở Lab 6 bài tập 11; factory ở Lab 6.
- **Đọc thêm:** [Test](10-doc-hieu-file-backend.md#be-tests) · [Luồng 21](09-doc-hieu-luong-hoat-dong.md#luong-21) · [README, mục Kiểm thử](../README.md#kiểm-thử).

## 4. Danh sách file phụ trách

**Route và cấu hình** (dùng chung, không tính vào 32 file)

| File | Vai trò | Đọc chi tiết |
|---|---|---|
| `routes/web.php` | Dùng chung với TV1. Phần của bạn là 16 route ở bảng ngay dưới | [Route](10-doc-hieu-file-backend.md#be-routes-web) |
| `config/shop.php` | Dùng chung với TV1. Phần của bạn: `free_ship_threshold`, `shipping_fee`, `max_quantity_per_item`, `bank` | [config/shop.php](10-doc-hieu-file-backend.md#be-config-shop) |

| Route | Phương thức, URL | Middleware |
|---|---|---|
| `cart.index` | GET `/gio-hang` | |
| `cart.store` | POST `/gio-hang` | |
| `cart.update` | PATCH `/gio-hang/{variant}` | `whereNumber('variant')` |
| `cart.destroy` | DELETE `/gio-hang/{variant}` | `whereNumber('variant')` |
| `coupon.apply` | POST `/gio-hang/ma-giam-gia` | `throttle:10,1,ma-giam-gia` |
| `coupon.remove` | DELETE `/gio-hang/ma-giam-gia` | |
| `checkout.index` | GET `/thanh-toan` | `auth` |
| `checkout.store` | POST `/thanh-toan` | `auth` |
| `checkout.success` | GET `/dat-hang-thanh-cong/{order:code}` | `auth`, `OrderPolicy::view` trong controller |
| `account.orders.index` | GET `/tai-khoan/don-hang` | `auth` |
| `account.orders.show` | GET `/tai-khoan/don-hang/{order:code}` | `auth`, `OrderPolicy::view` trong controller |
| `account.orders.cancel` | POST `/tai-khoan/don-hang/{order:code}/huy` | `auth`, `OrderPolicy::cancel` trong controller |
| `wishlist.index` | GET `/yeu-thich` | `auth` |
| `wishlist.toggle` | POST `/yeu-thich/{product}` | `auth` |
| `reviews.store` | POST `/san-pham/{product:slug}/danh-gia` | `auth`, `ReviewPolicy::create` trong controller |
| `reviews.update` | PUT `/danh-gia/{review}` | `auth`, `ReviewPolicy::update` trong controller |

**Controller, Form Request, Service, Policy**

| File | Vai trò | Đọc chi tiết |
|---|---|---|
| `app/Http/Controllers/Client/CartController.php` | Trang giỏ, thêm, sửa, xóa, áp và bỏ mã | [CartController](10-doc-hieu-file-backend.md#be-cart-controller) |
| `app/Http/Controllers/Client/CheckoutController.php` | Trang thanh toán, đặt hàng, trang thành công | [CheckoutController](10-doc-hieu-file-backend.md#be-checkout-controller) |
| `app/Http/Controllers/Client/OrderController.php` | Đơn của tôi, chi tiết đơn, tự hủy | [Client\OrderController](10-doc-hieu-file-backend.md#be-client-order-controller) |
| `app/Http/Controllers/Client/WishlistController.php` | Danh sách và nút yêu thích | [WishlistController](10-doc-hieu-file-backend.md#be-wishlist-controller) |
| `app/Http/Controllers/Client/ReviewController.php` | Viết, sửa đánh giá | [ReviewController](10-doc-hieu-file-backend.md#be-client-review-controller) |
| `app/Http/Requests/Client/AddToCartRequest.php` | Biến thể có thật, số lượng 1 tới 10 | [Form Request](10-doc-hieu-file-backend.md#be-requests) |
| `app/Http/Requests/Client/UpdateCartItemRequest.php` | Số lượng 1 tới 10 khi sửa giỏ | [Form Request](10-doc-hieu-file-backend.md#be-requests) |
| `app/Http/Requests/Client/ApplyCouponRequest.php` | Ô mã bắt buộc, tối đa 30 ký tự | [Form Request](10-doc-hieu-file-backend.md#be-requests) |
| `app/Http/Requests/Client/CheckoutRequest.php` | Người nhận, số điện thoại, địa chỉ, phương thức thanh toán | [Form Request](10-doc-hieu-file-backend.md#be-requests) |
| `app/Http/Requests/Client/CancelOrderRequest.php` | Lý do hủy bắt buộc, tối đa 255 ký tự | [Form Request](10-doc-hieu-file-backend.md#be-requests) |
| `app/Http/Requests/Client/ReviewRequest.php` | Số sao 1 tới 5, nhận xét tối đa 1000 ký tự | [Form Request](10-doc-hieu-file-backend.md#be-requests) |
| `app/Services/CartService.php` | Giỏ hàng trong session, tính tiền, phí giao hàng | [CartService](10-doc-hieu-file-backend.md#be-cart-service) |
| `app/Services/OrderService.php` | `place()`, `cancel()` của bạn; `changeStatus()`, `markPaid()` do TV4 thêm | [OrderService](10-doc-hieu-file-backend.md#be-order-service) |
| `app/Policies/ReviewPolicy.php` | Ai được viết, sửa đánh giá | [Policy](10-doc-hieu-file-backend.md#be-policies) |
| `app/Models/Coupon.php`, `app/Models/Order.php` | File của TV1, không tính vào 32 file. Phần của bạn: `checkUsable()`, `label()` trong Coupon; `needsTransfer()`, `qrUrl()` trong Order | [Model](10-doc-hieu-file-backend.md#be-models) |

**View, CSS, JavaScript**

| File | Vai trò | Đọc chi tiết |
|---|---|---|
| `resources/views/client/cart/index.blade.php` | Trang giỏ hàng | [view trang khách](11-doc-hieu-file-giao-dien.md#fe-client) |
| `resources/views/client/cart/_content.blade.php` | Nội dung giỏ dùng chung cho trang giỏ và trang thanh toán | [view trang khách](11-doc-hieu-file-giao-dien.md#fe-client) |
| `resources/views/client/checkout/index.blade.php` | Form thanh toán | [view trang khách](11-doc-hieu-file-giao-dien.md#fe-client) |
| `resources/views/client/checkout/_steps.blade.php` | Thanh 3 bước Giỏ hàng, Thanh toán, Hoàn tất | [view trang khách](11-doc-hieu-file-giao-dien.md#fe-client) |
| `resources/views/client/checkout/_vietqr.blade.php` | Khối mã VietQR | [view trang khách](11-doc-hieu-file-giao-dien.md#fe-client) |
| `resources/views/client/checkout/success.blade.php` | Trang đặt hàng thành công | [view trang khách](11-doc-hieu-file-giao-dien.md#fe-client) |
| `resources/views/client/account/orders/index.blade.php` | Đơn hàng của tôi, tab trạng thái | [view trang khách](11-doc-hieu-file-giao-dien.md#fe-client) |
| `resources/views/client/account/orders/show.blade.php` | Chi tiết đơn, form hủy | [view trang khách](11-doc-hieu-file-giao-dien.md#fe-client) |
| `resources/views/client/account/orders/_items.blade.php` | Các dòng hàng theo snapshot, nút viết đánh giá | [view trang khách](11-doc-hieu-file-giao-dien.md#fe-client) |
| `resources/views/client/account/orders/_timeline.blade.php` | Tiến trình đơn, TV4 dùng lại ở trang quản trị | [view trang khách](11-doc-hieu-file-giao-dien.md#fe-client) |
| `resources/views/client/account/orders/_totals.blade.php` | Bảng tiền đã chốt, TV4 dùng lại ở trang quản trị | [view trang khách](11-doc-hieu-file-giao-dien.md#fe-client) |
| `resources/views/client/wishlist/index.blade.php` | Trang yêu thích | [view trang khách](11-doc-hieu-file-giao-dien.md#fe-client) |
| `resources/views/client/products/_review-form.blade.php` | Khung viết, sửa đánh giá ở trang chi tiết | [view trang khách](11-doc-hieu-file-giao-dien.md#fe-client) |
| `resources/views/components/status-badge.blade.php` | `<x-status-badge>` nhãn trạng thái đơn | [Component](11-doc-hieu-file-giao-dien.md#fe-components) |
| `public/js/cart.js` | Thêm vào giỏ bằng `fetch`, 48 dòng | [cart.js](11-doc-hieu-file-giao-dien.md#fe-cart-js) |
| `public/css/app.css` | Dùng chung với TV2, không tính vào 32 file. Phần của bạn: mục 29 Giỏ hàng, 30 Thanh toán và đặt hàng thành công, 31 Đơn hàng của tôi, 32 Đánh giá sản phẩm, 33 Yêu thích | [CSS](11-doc-hieu-file-giao-dien.md#fe-css) |

**Test và tài liệu**

| File | Vai trò | Đọc chi tiết |
|---|---|---|
| `tests/Feature/Http/Controllers/Client/CheckoutControllerTest.php` | Test 2, 3, 4 của đề bài | [Test](10-doc-hieu-file-backend.md#be-tests) |
| `tests/Feature/Http/Controllers/Client/OrderControllerTest.php` | Test 5 của đề bài | [Test](10-doc-hieu-file-backend.md#be-tests) |
| `docs/04-giai-doan-4-mua-hang.md` | Tài liệu lịch sử của GĐ4, còn giữ kết quả thử khóa tồn kho trên MySQL | [docs/04](04-giai-doan-4-mua-hang.md) |
| `docs/07-cau-hoi-van-dap.md` | Dùng chung với cả nhóm. Phần của bạn: câu 11 tới 15 | [câu của TV3](07-cau-hoi-van-dap.md#tv3--nghiệp-vụ-mua-hàng) |

## 5. Phối hợp với thành viên khác

| Phần của bạn | Thành viên liên quan | Điều cần giữ nguyên |
|---|---|---|
| Khóa session `cart` dạng `[id biến thể => số lượng]` | TV1, TV2 | `layouts/app` tính số trên giỏ bằng `array_sum(session('cart', []))`; test đặt hàng gửi `withSession(['cart' => ...])` |
| Route `cart.store`, ô `product_variant_id`, `quantity`, JSON `{message, count}` | TV2 | Form `#addToCartForm`, chỗ in `#addToCartMessage` trong `_variant-picker`; chữ số `.cart-count` trên `partials/header` |
| Route `wishlist.toggle` | TV2 | Nút yêu thích ở `_variant-picker`; `ProductController::show` tự tính `$isWishlisted` từ bảng `wishlists` |
| `ReviewPolicy::create`, view `client.products._review-form` | TV2 | `ProductController::show` truyền `$canReview`, `$userReview`; `client/products/show` đặt form ở khu `#reviews` |
| `OrderService::cancel($order, $reason, $byCustomer = false)` | TV4 | `OrderService::changeStatus()` của TV4 gọi `cancel()` khi quản trị hủy đơn; giữ thứ tự và ý nghĩa tham số |
| `_timeline`, `_totals`, `<x-status-badge>` | TV4 | Trang `admin/orders/show`, `admin/orders/index`, `admin/dashboard`, `admin/users/show` dùng lại; cần biến `$order`, nạp sẵn `coupon` cho `_totals`; `:status` là một khóa của `Order::STATUSES` |
| Khóa lỗi `quantity`, `coupon_code`, `cart`, `cancelled_reason` | TV1, TV2 | View in lỗi bằng `@error` đúng tên khóa; test 4 kiểm khóa `cart`. Đổi tên khóa thì phải sửa cả view và test |
| Dùng `OrderPolicy::view`, `OrderPolicy::cancel`, `Order::STATUSES`, `Order::FLOW`, `Order::PAYMENT_METHODS`, `Order::generateCode()` | TV1 | Đây là code của TV1, bạn chỉ gọi. `ProductVariant::label()` phải giữ dạng "M / Hồng phấn" vì test 4 so đúng câu lỗi |
| Khách bị khóa tài khoản khi đang thêm vào giỏ | TV1 | `EnsureUserIsActive` trả JSON mã 401 cho request `fetch`; `cart.js` in `message` thành chữ đỏ vì không có `count` |
| Thanh toán khi chưa đăng nhập | TV1 | `LoginController` dùng `redirect()->intended()` để đưa khách về lại `/thanh-toan` |

## 6. Tự kiểm tra trên máy

Đặt hàng, hủy đơn, yêu thích, đánh giá đều ghi vào CSDL. Trước khi thử, tạo bản sao lưu ở `/admin/sao-luu`; thử xong muốn về đúng bộ mẫu thì Import lại `database/bloomie.sql`.

| Mở hoặc chạy | Thao tác | Kết quả mong đợi |
|---|---|---|
| Terminal tại thư mục dự án | `php artisan test tests/Feature/Http/Controllers/Client/CheckoutControllerTest.php` | `Tests: 3 passed` |
| Terminal | `php artisan test tests/Feature/Http/Controllers/Client/OrderControllerTest.php` | `Tests: 1 passed` |
| http://websitethoitrang.test:8080/san-pham, mở một sản phẩm | Chọn màu và size, bấm Thêm vào giỏ | Câu "Đã thêm ... vào giỏ." hiện dưới nút, số trên biểu tượng giỏ tăng, trang không tải lại |
| Cùng trang | Chọn biến thể có chữ "Chỉ còn N", nhập số lượng lớn hơn N rồi bấm Thêm vào giỏ | Câu lỗi đỏ "... chỉ còn N sản phẩm." dưới nút, số trên giỏ không đổi |
| Cùng trang, DevTools › Ctrl+Shift+P › Disable JavaScript | Thêm vào giỏ lần nữa | Trang tải lại, hộp thông báo xanh "Đã thêm ... vào giỏ." |
| http://websitethoitrang.test:8080/gio-hang | Nhập `bloomie10` rồi Áp dụng; sau đó Bỏ mã và nhập `KHONGCOMA` | "Đã áp dụng mã BLOOMIE10." và dòng giảm giá; mã sai báo "Mã giảm giá không tồn tại." ngay dưới ô |
| Cùng trang | Đổi số lượng cho tổng sau giảm lên trên, xuống dưới 499.000₫ | Phí giao hàng đổi giữa "Miễn phí" và 30.000₫ |
| http://websitethoitrang.test:8080/thanh-toan khi chưa đăng nhập | Đăng nhập `khach@bloomie.test` / `12345678` | Quay lại đúng `/thanh-toan`, form điền sẵn từ hồ sơ, giỏ và mã còn nguyên |
| Trang thanh toán | Chọn chuyển khoản, bấm Đặt hàng | Trang thành công có mã đơn và ảnh QR; số trên giỏ về 0 |
| http://websitethoitrang.test:8080/tai-khoan/don-hang | Mở đơn vừa đặt. Để trống lý do, bấm Hủy đơn hàng rồi OK ở hộp hỏi lại; sau đó ghi lý do và làm lại | Lần đầu báo "Bạn ghi lý do hủy đơn giúp Bloomie nhé."; lần sau đơn thành "Đã hủy", hiện lý do, kho được cộng lại |
| Đăng nhập `admin@bloomie.test`, mở `/admin/orders`, chép mã một đơn của khách khác; đăng nhập lại `khach@bloomie.test` | Mở `/tai-khoan/don-hang/<mã vừa chép>` | Trang lỗi 403 |
| Trang chi tiết sản phẩm và `/yeu-thich` | Bấm "Thêm vào yêu thích", mở `/yeu-thich`, bấm "Bỏ yêu thích" | Sản phẩm xuất hiện rồi biến mất, mỗi lần có thông báo |

| Lỗi hay gặp | Cách sửa |
|---|---|
| Bấm Thêm vào giỏ báo "Phiên làm việc đã hết hạn..." | Trang để mở quá lâu nên token CSRF hết hạn, mã 419: tải lại trang rồi thử lại |
| Áp mã nhận trang lỗi 429 | Đã gửi quá 10 lần trong 1 phút do `throttle:10,1,ma-giam-gia`: chờ 1 phút |
| Mã `BLOOMIE10` báo đã hết hạn hoặc hết lượt | CSDL không còn đúng bộ mẫu, mã mẫu dùng được tới hết 31/12/2027: Import lại `database/bloomie.sql` |
| Đặt hàng báo "Chưa đặt được hàng: ... vừa hết hàng" | Đúng thiết kế: tồn kho đổi trong lúc điền form. Giỏ đã tự cập nhật, bấm Đặt hàng lại |
| Không thấy nút "Viết đánh giá" | Chỉ đơn "Hoàn thành" mới có nút; sản phẩm đã đánh giá thì hiện "Đã đánh giá · Sửa" |

## 7. Chuẩn bị vấn đáp

Câu hỏi và gợi ý trả lời đầy đủ ở [`07-cau-hoi-van-dap.md`, phần TV3](07-cau-hoi-van-dap.md#tv3--nghiệp-vụ-mua-hàng).

**Câu 11. Vì sao giỏ hàng chỉ lưu `id biến thể => số lượng` trong session mà không lưu giá?**
- Dữ liệu trong phiên hay từ trình duyệt có thể cũ hoặc bị sửa; `CartService::summary()` luôn đọc lại giá, tồn kho từ CSDL bằng 2 câu truy vấn.
- Giỏ tự dọn món ngừng bán, hết hàng, giảm số lượng vượt tồn kho và ghi lý do vào `notices`.
- Phí giao hàng tính sau giảm giá: từ 499.000₫ miễn phí, dưới mức đó 30.000₫. Tắt JavaScript vẫn thêm vào giỏ được vì nút nằm trong form POST thường ([Luồng 5](09-doc-hieu-luong-hoat-dong.md#luong-5)).

**Câu 12. Hai khách cùng đặt món cuối cùng thì xử lý thế nào?**
- `OrderService::place()` chạy trong `DB::transaction()`, khóa các biến thể bằng `lockForUpdate()` theo thứ tự id; khách sau chờ rồi đọc được tồn kho đã trừ và nhận câu "vừa hết hàng".
- Mã giảm giá cũng bị khóa dòng. Biến thể được khóa theo thứ tự id để 2 giỏ chứa cùng vài món không chờ nhau mãi, tức deadlock.
- Lỗi ném trong transaction thì Laravel tự hủy mọi thay đổi; `CheckoutController::store()` bắt bằng `try/catch`.
- Mạng lag, khách bấm F5 hay đặt ở tab khác: `onsubmit` khóa nút; mọi lần gửi mang cùng `checkout_token` nên `place()` trả lại đơn đã tạo; cột UNIQUE là lớp chặn cuối. Thử trên MySQL: 2 request cùng lúc và 1 lần F5 chỉ ra 1 đơn ([Luồng 7](09-doc-hieu-luong-hoat-dong.md#luong-7)).

**Câu 13. Mã giảm giá được kiểm tra những gì, theo thứ tự nào?**
- Tìm mã sau khi đổi sang chữ in hoa; không có thì báo không tồn tại.
- `Coupon::checkUsable()`: còn bật, tới ngày bắt đầu, chưa hết hạn, còn lượt, đủ đơn tối thiểu; trả `null` hoặc câu lý do.
- Kiểm 2 lần: lúc bấm Áp dụng và lúc bấm Đặt hàng qua `lockCoupon()`. Route áp mã giới hạn 10 lần mỗi phút.
- Ví dụ `BLOOMIE10` với giỏ 1.839.000₫: 10% là 183.900₫ nhưng trần 100.000₫, còn 1.739.000₫ nên miễn phí giao hàng.

**Câu 14. Vì sao `order_items` lưu lại tên, size, màu, giá của sản phẩm?**
- Đó là snapshot lúc đặt: đổi giá, đổi tên hay xóa biến thể sau này thì hóa đơn cũ vẫn đúng.
- `product_variant_id` để `nullOnDelete`: biến thể bị xóa thì cột về `NULL`, dòng đơn vẫn hiển thị nhờ dữ liệu đã chụp.
- Mọi số tiền do server tự tính trong `buildLines()` và `place()`, form không gửi con số nào.

**Câu 15. VietQR hoạt động thế nào? Hủy đơn hoàn kho ra sao?**
- `Order::qrUrl()` chỉ ghép chuỗi link ảnh img.vietqr.io; `Order::needsTransfer()` quyết định có hiện QR.
- Hủy đơn: `OrderPolicy::cancel` cho phép khi đúng chủ đơn, đơn còn `pending` và chưa thanh toán (đã chuyển khoản thì gọi hotline, nhân viên hủy và hoàn tiền); `OrderService::cancel()` khóa dòng đơn, cộng lại tồn kho, trả lại một lượt dùng mã.
- Khóa dòng khi hủy để bấm Hủy 2 lần hoặc hủy đúng lúc quản trị xác nhận không làm kho bị cộng 2 lần ([Luồng 8](09-doc-hieu-luong-hoat-dong.md#luong-8)).

**Câu hỏi thêm nên chuẩn bị** (mục [Ngoài 21 câu](07-cau-hoi-van-dap.md#ngoài-21-câu-ai-trong-nhóm-cũng-nên-trả-lời-được)):
- **Một request đi qua những bước nào?** Với giỏ hàng, đặt hàng: route, middleware, Form Request, controller gọi `CartService` hoặc `OrderService`, model đọc ghi CSDL, trả view hoặc JSON.
- **Phần mình làm khó nhất là gì?** Tranh chấp món hàng cuối: kể lại phép thử trên MySQL, khách thứ hai chờ 3,9 giây rồi bị từ chối, tồn kho cuối bằng 0.
- **Làm sao biết dự án không lỗi?** 4 trong 8 test của đề bài thuộc phần bạn; chạy `php artisan test` rồi giải thích từng test ở mục 3.10.

## 8. Việc còn lại khi bàn giao

| Việc | Nằm ở đâu | Ghi chú |
|---|---|---|
| Báo cáo chương 2, mục 2.9 Nghiệp vụ bán hàng trực tuyến | [Dàn ý báo cáo](07-giai-doan-7-ban-giao.md#3-dàn-ý-báo-cáo-word) | Giỏ hàng trong session, mã giảm giá, VietQR, vòng đời đơn hàng |
| Báo cáo chương 2, mục 2.8 Giao diện, JavaScript | Cùng chỗ | Viết chung với TV2; phần của bạn là `fetch` với `FormData` trong `cart.js` |
| Báo cáo chương 3, mục 3.2 Đặc tả chức năng | Cùng chỗ | Use case Đặt hàng đã có bảng mẫu; bạn viết thêm use case Hủy đơn |
| Báo cáo chương 3, mục 3.6 Sơ đồ luồng | Luồng 5, 7 trong `docs/09` | Thêm vào giỏ, đặt hàng là 2 luồng có sơ đồ ★ |
| Báo cáo chương 4, mục 4.4 Đoạn code tiêu biểu | Cùng chỗ | `OrderService::place()` và `Coupon::checkUsable()`, chụp code kèm giải thích ngắn |
| Slide 8 Giỏ hàng và mã giảm giá, 1:00 · Slide 9 Đặt hàng an toàn, 1:15 · Slide 10 VietQR và đơn hàng của khách, 0:45 | [Dàn ý slide](07-giai-doan-7-ban-giao.md#4-dàn-ý-slide) | Slide 8 dùng ảnh 10, 11; slide 9 dùng sơ đồ Luồng 7; slide 10 dùng ảnh 13, 15 |
| Video: cảnh 1:20 tới 1:45, 1:45 tới 2:25, 2:25 tới 2:45 | [Kịch bản video](07-giai-doan-7-ban-giao.md#5-kịch-bản-video-demo) | Thêm vào giỏ; giỏ hàng và thanh toán; VietQR và đơn của tôi |
| Ảnh màn hình 08, 10, 11, 12, 13, 14, 15 | [Danh sách ảnh](07-giai-doan-7-ban-giao.md#1-danh-sách-file-theo-thành-viên) | Đã chụp lại theo giao diện sau Giai đoạn 8; ảnh 08 là Sản phẩm yêu thích, ảnh 10 là Thêm vào giỏ ở trang chi tiết |
| Dòng [TV3] trong bảng tự đánh giá đóng góp | [Phụ lục B](07-giai-doan-7-ban-giao.md#6-mẫu-bảng-tự-đánh-giá-đóng-góp-phụ-lục-b-của-báo-cáo) | Giỏ hàng, mã giảm giá, đặt hàng, VietQR, đánh giá |
| Dọn dữ liệu thử của phần mua hàng | [Checklist nộp bài](07-giai-doan-7-ban-giao.md#2-sản-phẩm-bàn-giao-và-checklist-nộp-bài) | Báo nhóm nếu CSDL còn đơn chạy thử; cần Import lại `database/bloomie.sql` trước khi TV1, TV4 xuất file `.sql` nộp kèm |

## 9. Lộ trình đọc hiểu

1. Đọc [Luồng 0 ở phần tổng quan](08-doc-hieu-tong-quan.md#3-luồng-0-một-yêu-cầu-đi-từ-trình-duyệt-tới-csdl-rồi-quay-về) để nắm một request đi qua route, middleware, controller, service, model, view.
2. Mở `routes/web.php`, đọc 2 khối có chú thích "Giỏ hàng · GĐ4 · TV3" và "Mua hàng · GĐ4 · TV3". Sau bước này bạn đọc được bảng 16 route ở mục 4.
3. Đọc `app/Services/CartService.php` từ trên xuống, dừng lâu ở `ensureCanBuy()` và `summary()`. Bạn sẽ giải thích được câu 11.
4. Đọc `CartController`, 3 Form Request của giỏ, rồi `client/cart/_content.blade.php` cùng [Luồng 6](09-doc-hieu-luong-hoat-dong.md#luong-6). Bạn nắm được trang giỏ và mã giảm giá.
5. Đọc `public/js/cart.js` cạnh `client/products/_variant-picker.blade.php` của TV2 và [Luồng 5](09-doc-hieu-luong-hoat-dong.md#luong-5). Bạn hiểu vì sao tắt JavaScript vẫn mua được.
6. Đọc `Coupon::checkUsable()`, `Coupon::calculateDiscount()`, `Coupon::label()` trong `app/Models/Coupon.php`. Bạn trả lời được câu 13 kèm ví dụ `BLOOMIE10`.
7. Đọc `OrderService::place()`, `buildLines()`, `lockCoupon()`, rồi `CheckoutController`, `CheckoutRequest` và sơ đồ [Luồng 7](09-doc-hieu-luong-hoat-dong.md#luong-7). Đây là phần quan trọng nhất, dùng cho câu 12 và câu 14.
8. Đọc `Order::needsTransfer()`, `Order::qrUrl()` và `client/checkout/_vietqr.blade.php`. Bạn giải thích được mã QR mà không cần thư viện.
9. Đọc `Client\OrderController`, `OrderPolicy` của TV1, `OrderService::cancel()` và 5 view trong `client/account/orders`, theo [Luồng 8](09-doc-hieu-luong-hoat-dong.md#luong-8). Bạn trả lời được câu 15.
10. Đọc `WishlistController`, `ReviewController`, `ReviewPolicy`, `client/products/_review-form.blade.php` theo [Luồng 9](09-doc-hieu-luong-hoat-dong.md#luong-9) và [Luồng 10](09-doc-hieu-luong-hoat-dong.md#luong-10).
11. Đọc 2 file test ở mục 3.10, chạy `php artisan test` và xem kết quả `Tests: 8 passed`.
12. Tập trả lời câu 11 tới 15 thành tiếng, mỗi câu khoảng 1 phút, vừa nói vừa mở đúng file; làm lại bảng tự kiểm tra ở mục 6 trên máy của bạn.
