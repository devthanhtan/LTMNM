# Đọc hiểu mã nguồn Bloomie · Phần 3: Từng file phía server

> Các file xếp theo **đường đi của một yêu cầu**: route › khởi động và middleware › Form Request › Controller ›
> Service › Model, Policy › Provider, helpers, config › database › lang › tests › file ở thư mục gốc.
> Ý nghĩa các trường (Vai trò, Hàm chính, Được gọi bởi, Gọi tới, Dữ liệu, Test, Luồng, TV) xem
> [phần 1, mục 6](08-doc-hieu-tong-quan.md). "Luồng N" là luồng thứ N trong [phần 2](09-doc-hieu-luong-hoat-dong.md).
>
> Quan hệ "được gọi bởi", "gọi tới" lấy bằng cách đọc lại mã nguồn ngày 16/10/2026, sau Giai đoạn 8 (đơn giản hóa về
> mức Lab 1 đến Lab 7). Đường dẫn test viết gọn, bỏ phần `tests/Feature/Http/Controllers/`
> (VD `Client/CheckoutControllerTest` là `tests/Feature/Http/Controllers/Client/CheckoutControllerTest.php`).

| # | Nhóm | Thư mục |
|---|---|---|
| 1 | [Route](#be-routes) | `routes/` |
| 2 | [Khởi động ứng dụng](#be-bootstrap), [Middleware](#be-middleware) | `bootstrap/`, `app/Http/Middleware/` |
| 3 | [Form Request](#be-requests) | `app/Http/Requests/` |
| 4 | Controller: [xác thực](#be-controllers-auth), [khách hàng](#be-controllers-client), [quản trị](#be-controllers-admin) | `app/Http/Controllers/` |
| 5 | [Service](#be-services) | `app/Services/` |
| 6 | [Model](#be-models), [Policy](#be-policies) | `app/Models/`, `app/Policies/` |
| 7 | [Provider](#be-provider), [helpers](#be-helpers), [config](#be-config) | `app/Providers/`, `app/helpers.php`, `config/` |
| 8 | [database](#be-database): migration, factory, seeder, file dữ liệu `bloomie.sql` | `database/` |
| 9 | [lang](#be-lang) | `lang/` |
| 10 | [tests](#be-tests) | `tests/` |
| 11 | [File ở thư mục gốc, storage](#be-root) | `/`, `storage/` |

---

<a id="be-routes"></a>
## 1. Route

| File | Vai trò | TV |
|---|---|---|
| [`routes/web.php`](#be-routes-web) | Toàn bộ URL của website, API gợi ý tìm kiếm và trang quản trị | TV1 tích hợp; mỗi TV khai báo nhóm route của mình |
| `routes/console.php` | File mặc định của Laravel, khai báo lệnh mẫu `php artisan inspire`; dự án không dùng | Mặc định |

<a id="be-routes-web"></a>
### `routes/web.php`

- **Vai trò:** bảng chỉ đường duy nhất: mỗi dòng nối một URL và phương thức HTTP với một hàm của Controller, kèm middleware. Ứng dụng có 78 route, bảng đầy đủ xem ở [`docs/00`](00-giai-doan-0-khoi-dong.md) mục 7, đối chiếu với code bằng `php artisan route:list --except-vendor`.
- **Hàm chính:** các nhóm route theo thứ tự trong file:
  - Trang khách: `home`, `products.index`, `products.show` (`{product:slug}`: route model binding theo cột `slug`), `categories.show` (`{category:slug}`), `pages.about`, `pages.size-guide`, `contact.create`, `contact.store` (`throttle:5,1,lien-he`).
  - `api.search.suggest` (`GET /api/tim-kiem/goi-y`, `throttle:60,1,tim-kiem`): API duy nhất, trả JSON cho ô gợi ý tìm kiếm. Nằm trong `web.php` như mọi route khác.
  - Giỏ hàng: `cart.index`, `cart.store`, `cart.update`, `cart.destroy`, `coupon.apply` (`throttle:10,1,ma-giam-gia`), `coupon.remove`. `{variant}` là id biến thể kèm `whereNumber('variant')`, nhờ vậy `/gio-hang/ma-giam-gia` không bị hiểu nhầm là `{variant}`.
  - Nhóm `guest`: `login`, `login.store` (`throttle:5,1,dang-nhap`), `register`, `register.store`. `logout` là `POST` có middleware `auth`, để trang web khác không lừa được trình duyệt đăng xuất bằng một thẻ `<img>`.
  - Nhóm `auth`: tài khoản (`account.edit`, `account.update`, `account.password`), thanh toán (`checkout.index`, `checkout.store`, `checkout.success`), đơn của tôi (`account.orders.index`, `account.orders.show`, `account.orders.cancel`), yêu thích (`wishlist.index`, `wishlist.toggle`), đánh giá (`reviews.store`, `reviews.update`). Route đơn hàng dùng `{order:code}` (tìm theo mã đơn như `BL261015K7Q2M`, người khác không đoán được số đơn). Quyền xem, hủy đơn và quyền đánh giá **không** gắn trên route: controller tự kiểm bằng policy và `abort_unless(..., 403)`.
  - Nhóm `prefix('admin')->name('admin.')->middleware(['auth', 'admin'])`: `dashboard`; `Route::resource()` cho danh mục, sản phẩm, đơn hàng, khách hàng, mã giảm giá, đánh giá, liên hệ (bỏ hàm không dùng bằng `except`, `only`); các route riêng (`products.toggle`, `products.images.destroy`, `orders.print`, `orders.status`, `orders.paid`, `users.toggle`, `reviews.toggle`, `contacts.read`) khai báo trước `resource` tương ứng; biến thể `products.variants.store`, `variants.update`, `variants.destroy`; sao lưu `backups.index`, `backups.store`, `backups.upload`, `backups.download`, `backups.restore`, `backups.destroy`. Phía quản trị tìm model theo **id**.
  - Route sao lưu có `{file}` ràng buộc bằng `where('file', '[A-Za-z0-9_-]+\.sql')`: tên file chỉ gồm chữ, số, `-`, `_` và đuôi `.sql`, nên không thể chứa `../` để đọc hay xóa file ngoài thư mục sao lưu.
  - **Throttle có tên bộ đếm riêng:** tham số thứ 3 (`lien-he`, `tim-kiem`, `ma-giam-gia`, `dang-nhap`) là tên bộ đếm của route đó. Thiếu tên này thì mọi route có throttle dùng **chung** một bộ đếm theo IP: khách gõ vài chữ vào ô tìm kiếm là đã bị tính vào lượt đăng nhập, gửi liên hệ. Quá giới hạn thì nhận trang lỗi 429.
- **Được gọi bởi:** `bootstrap/app.php` (`withRouting(web: ...)`). Mọi view dùng tên route qua `route('...')`; `search.js` đọc địa chỉ API từ thuộc tính `data-suggest-url` của ô tìm kiếm trong `partials/header`; `cart.js` gửi tới `action` của form thêm vào giỏ.
- **Gọi tới:** 23 controller trong `app/Http/Controllers` (2 xác thực, 11 khách hàng, 10 quản trị).
- **Test:** gián tiếp qua cả 8 test; `Admin/DashboardControllerTest::test_customer_gets_403_on_admin_dashboard` kiểm tra nhóm `admin`, `Client/CheckoutControllerTest::test_guest_is_redirected_to_login` kiểm tra nhóm `auth`.
- **Luồng:** tất cả.
- **TV:** TV1 dựng khung và tích hợp; TV2 nhóm trang khách và API gợi ý; TV3 nhóm giỏ hàng, mua hàng, đơn của tôi, yêu thích, đánh giá; TV4 nhóm `/admin`, kể cả sao lưu.

---

<a id="be-bootstrap"></a>
## 2. Khởi động ứng dụng và middleware

| File | Vai trò | TV |
|---|---|---|
| [`bootstrap/app.php`](#be-bootstrap-app) | Tạo ứng dụng: file route, middleware, cách trả lỗi | TV1 |
| `bootstrap/providers.php` | Danh sách service provider tự viết, chỉ có `AppServiceProvider` | Mặc định |
| `bootstrap/cache/.gitignore` | Giữ thư mục chứa file cache do Laravel sinh ra (`packages.php`, `services.php`), không đưa file cache lên Git | Mặc định |
| [`EnsureUserIsActive`](#be-middleware) | Đăng xuất tài khoản bị khóa | TV1 |
| [`EnsureUserIsAdmin`](#be-middleware) | Chặn người không phải quản trị viên | TV1 |

<a id="be-bootstrap-app"></a>
### `bootstrap/app.php`

- **Vai trò:** từ Laravel 11 không còn `app/Http/Kernel.php`: route, middleware, xử lý lỗi đều khai báo tại đây. `public/index.php` nạp file này cho mọi yêu cầu.
- **Hàm chính:**
  - `withRouting()`: file `routes/web.php`, `routes/console.php` và đường kiểm tra sống `/up`.
  - `withMiddleware()`: tên ngắn `admin` (`EnsureUserIsAdmin`), `active` (`EnsureUserIsActive`); gắn `EnsureUserIsActive` vào **cuối nhóm `web`** (`web(append: [...])`) nên chạy ở mọi request, sau khi session đã khởi động; `redirectGuestsTo()` đưa khách chưa đăng nhập về `login`; `redirectUsersTo()` đưa người đã đăng nhập mở trang của nhóm `guest` về `home`.
  - `withExceptions()`: để trống. Request thường nhận trang lỗi tự thiết kế trong `resources/views/errors`; request `fetch` gửi kèm header `Accept: application/json` thì Laravel tự trả lỗi dạng JSON.
- **Được gọi bởi:** `public/index.php`, `artisan`.
- **Gọi tới:** `EnsureUserIsAdmin`, `EnsureUserIsActive`, route `login`, `home`.
- **Test:** `Client/CheckoutControllerTest::test_guest_is_redirected_to_login` (`redirectGuestsTo`), `Admin/DashboardControllerTest::test_customer_gets_403_on_admin_dashboard` (alias `admin`).
- **Luồng:** 0, [12](09-doc-hieu-luong-hoat-dong.md#luong-12), [18](09-doc-hieu-luong-hoat-dong.md#luong-18), [19](09-doc-hieu-luong-hoat-dong.md#luong-19).
- **TV:** TV1.

<a id="be-middleware"></a>
### `app/Http/Middleware/`

#### `EnsureUserIsActive.php`

- **Vai trò:** đăng xuất ngay tài khoản bị quản trị viên khóa, ở request kế tiếp, kể cả khi đăng nhập bằng "Ghi nhớ đăng nhập".
- **Hàm chính:** `handle()`: chưa đăng nhập hoặc `is_active` đúng thì cho đi tiếp; ngược lại `Auth::logout()`, `invalidate()` session, `regenerateToken()` tạo CSRF token mới. Request mong JSON (`expectsJson()`, VD nút "Thêm vào giỏ" do `cart.js` gửi bằng `fetch`) nhận JSON 401 kèm câu thông báo; trang thường chuyển về `login` kèm flash `error`.
- **Được gọi bởi:** `bootstrap/app.php` (cuối nhóm `web` và alias `active`).
- **Gọi tới:** câu `auth.inactive` trong `lang/vi/auth.php`.
- **Test:** không có test tự động; kiểm tra tay theo Luồng 18.
- **Luồng:** [18](09-doc-hieu-luong-hoat-dong.md#luong-18).
- **TV:** TV1.

#### `EnsureUserIsAdmin.php`

- **Vai trò:** cửa chặn khu vực `/admin`. Luôn đặt sau `auth`: `auth` lo "đã đăng nhập chưa", middleware này lo "có quyền quản trị không".
- **Hàm chính:** `handle()`: `$user === null || ! $user->isAdmin()` thì `abort(403, 'Khu vực này chỉ dành cho quản trị viên.')`. 403 nghĩa là đã biết bạn là ai nhưng bạn không có quyền, khác 401 là chưa đăng nhập.
- **Được gọi bởi:** `bootstrap/app.php` (alias `admin`), nhóm route `/admin` trong `routes/web.php`.
- **Gọi tới:** `User::isAdmin()`.
- **Test:** `Admin/DashboardControllerTest::test_customer_gets_403_on_admin_dashboard` (test của đề bài).
- **Luồng:** [14](09-doc-hieu-luong-hoat-dong.md#luong-14), [19](09-doc-hieu-luong-hoat-dong.md#luong-19).
- **TV:** TV1.

---

<a id="be-requests"></a>
## 3. Form Request

Form Request là class kiểm tra dữ liệu gửi lên. Controller chỉ cần khai báo kiểu tham số, VD `store(CheckoutRequest $request)`, Laravel tự chạy `authorize()` rồi `rules()` **trước** khi vào hàm. Sai thì trang được đưa về form kèm lỗi (`@error`) và dữ liệu cũ (`old()`); request `fetch` mong JSON nhận JSON 422. Câu lỗi lấy từ `messages()` của class, không có thì từ `lang/vi/validation.php`.

Mỗi Form Request chỉ gồm 3 hàm `authorize()`, `rules()`, `messages()`. Rule viết dạng chuỗi như `'required|in:cod,bank_transfer'` hoặc `'unique:users,email,'.$id`. Bỏ khoảng trắng đầu cuối và đổi ô để trống thành `null` do 2 middleware mặc định của Laravel (`TrimStrings`, `ConvertEmptyStringsToNull`) làm sẵn.

Mọi `authorize()` trong dự án đều trả `true`: quyền đã được kiểm tra bằng middleware (`auth`, `admin`) hoặc bằng policy ở đầu hàm controller (`abort_unless($request->user()->can(...), 403)`).

| File | Dùng ở | Điểm chính | TV |
|---|---|---|---|
| `Auth/LoginRequest` | `LoginController::store` | Chỉ kiểm email đúng định dạng, mật khẩu không trống. Đối chiếu tài khoản bằng `Auth::attempt()` nằm ở controller; chống dò mật khẩu bằng `throttle:5,1,dang-nhap` trên route | TV1 |
| `Auth/RegisterRequest` | `RegisterController::store` | Họ tên tối đa 100 ký tự; email `unique:users,email`; số điện thoại không bắt buộc, đúng mẫu `regex:/^0[2-9]\d{8}$/`; mật khẩu tối thiểu 8 ký tự, `confirmed` khớp ô nhập lại. Chỉ trường có trong `rules()` mới vào `validated()`, nên `role` gửi lén bị loại | TV1 |
| `Client/UpdateProfileRequest` | `AccountController::update` | Email `'unique:users,email,'.$this->user()->id`: trùng email của **chính** tài khoản này vẫn hợp lệ | TV1 |
| `Client/UpdatePasswordRequest` | `AccountController::updatePassword` | Rule có sẵn `current_password` so với mật khẩu đang dùng; mật khẩu mới tối thiểu 8 ký tự, `confirmed`, `different:current_password` | TV1 |
| `Client/ContactRequest` | `Client\ContactController::store` | Họ tên, email bắt buộc; số điện thoại không bắt buộc; nội dung 10 tới 2000 ký tự. Chống spam bằng `throttle:5,1,lien-he` trên route | TV2 |
| `Client/AddToCartRequest` | `CartController::store` | Biến thể phải `exists:product_variants,id`; số lượng 1 tới `config('shop.max_quantity_per_item')`. Không có ô giá: giá luôn lấy từ CSDL | TV3 |
| `Client/UpdateCartItemRequest` | `CartController::update` | Số lượng 1 tới mức tối đa; muốn bỏ dòng thì bấm nút xóa, không gửi số lượng 0 | TV3 |
| `Client/ApplyCouponRequest` | `CartController::applyCoupon` | Chỉ kiểm đã nhập mã, tối đa 30 ký tự; mã dùng được hay không do `CartService::applyCoupon()` và `Coupon::checkUsable()` quyết định | TV3 |
| `Client/CheckoutRequest` | `CheckoutController::store` | Người nhận; số điện thoại 10 chữ số viết liền, bắt đầu bằng 0; địa chỉ tối thiểu 10 ký tự; ghi chú; `payment_method` `in:cod,bank_transfer`. Không nhận giá, tổng tiền | TV3 |
| `Client/CancelOrderRequest` | `Client\OrderController::cancel` | Ô `cancelled_reason` bắt buộc, tối đa 255 ký tự | TV3 |
| `Client/ReviewRequest` | `Client\ReviewController::store`, `update` | Số sao `between:1,5`, nhận xét tối đa 1000 ký tự | TV3 |
| `Admin/ProductRequest` | `Admin\ProductController::store`, `update` | Tên không trùng (`unique:products,name`, thêm id khi sửa) vì slug sinh từ tên; giá từ 1.000₫ tới 100.000.000₫; giá khuyến mãi `lt:price`; mỗi lần tải tối đa `MAX_IMAGES` (8) ảnh, mỗi ảnh `image\|mimes:jpg,jpeg,png,webp\|max:2048`. Biến thể không nằm trong form này | TV4 |
| `Admin/CategoryRequest` | `Admin\CategoryController::store`, `update` | Tên không trùng; `parent_id` phải tồn tại; thứ tự 0 tới 9999; ảnh JPG, PNG, WEBP tối đa 2MB. Quy tắc 2 cấp kiểm bằng if-else trong controller | TV4 |
| `Admin/CouponRequest` | `Admin\CouponController::store`, `update` | Mã `alpha_dash`, không trùng; `type` `in:percent,fixed`; `max_uses` không nhỏ hơn số lượt đã dùng (`max(1, used_count)`); ngày hết hạn `after_or_equal:starts_at`. Ràng buộc theo loại mã kiểm trong controller | TV4 |
| `Admin/UpdateOrderStatusRequest` | `Admin\OrderController::updateStatus` | `status` thuộc 5 giá trị của bảng `orders`; chọn hủy thì `required_if:status,cancelled` bắt buộc ghi lý do. Đúng luồng hay không do `OrderService::changeStatus()` kiểm | TV4 |

Vài form nhỏ kiểm tra ngay trong controller bằng `$request->validate([...])` thay vì tạo class riêng: `Admin\ProductVariantController::store`, `update`; `Admin\ProductController::toggle` (`field` phải là `in:is_active,is_featured`); `Admin\BackupController::upload` (file `.sql` tối đa 20MB).

`lang/vi/validation.php` có mục `custom` cho 3 câu dùng chung nhiều form: `phone.regex` (10 chữ số, bắt đầu bằng 0), `email.unique` (email đã có tài khoản), `password.different` (mật khẩu mới phải khác mật khẩu hiện tại).

**Test:** `Client/CheckoutControllerTest` gửi `CheckoutRequest` hợp lệ; `Client/OrderControllerTest` gửi `CancelOrderRequest`; `Admin/OrderControllerTest` gửi `UpdateOrderStatusRequest`. **Luồng:** [5](09-doc-hieu-luong-hoat-dong.md#luong-5), [7](09-doc-hieu-luong-hoat-dong.md#luong-7), [12](09-doc-hieu-luong-hoat-dong.md#luong-12), [15](09-doc-hieu-luong-hoat-dong.md#luong-15), [19](09-doc-hieu-luong-hoat-dong.md#luong-19).

---

## 4. Controller

Controller nhận request (đã qua Form Request), gọi Model, Query Builder hoặc Service, rồi trả view hoặc `redirect`. Chỉ 2 chỗ trả JSON: `SearchController::suggest` và `CartController::store` khi được `cart.js` gửi bằng `fetch`. Mọi controller kế thừa `app/Http/Controllers/Controller.php`, file mặc định của Laravel và đang để trống. Mọi controller chỉ **được gọi bởi** `routes/web.php`, nên trường này không nhắc lại trong từng khối. `app/Http/Controllers/Admin/.gitkeep` là file rỗng giữ chỗ cho thư mục từ GĐ0, khi chưa có controller quản trị nào.

Hai quy ước chung:

- **Lỗi nghiệp vụ:** `CartService`, `OrderService` báo lỗi bằng `throw new Exception('...')`; controller bắt bằng `try/catch` rồi `back()->withErrors([...])`, câu lỗi hiện dưới đúng ô của form nhờ `@error`.
- **Nhận service:** khai báo trong constructor (`public function __construct(private CartService $cart) {}`, viết gọn bằng constructor promotion) hoặc làm tham số hàm (`store(CheckoutRequest $request, OrderService $orders)`). Laravel tự tạo đối tượng và truyền vào, controller không phải tự `new`.

<a id="be-controllers-auth"></a>
### 4.1 `app/Http/Controllers/Auth/`

| File | Route | TV |
|---|---|---|
| `LoginController` | `login`, `login.store`, `logout` | TV1 |
| `RegisterController` | `register`, `register.store` | TV1 |

Hồ sơ và đổi mật khẩu (`Client\AccountController`) cũng do TV1 làm, xem [khối riêng](#be-account-controller) ở mục 4.2.

#### `LoginController.php`

- **Vai trò:** hiện form đăng nhập, đăng nhập, đăng xuất.
- **Hàm chính:**
  - `create()`: trả view `auth.login`.
  - `store(LoginRequest)`: `Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))` tự băm mật khẩu vừa nhập rồi so với chuỗi bcrypt trong CSDL, tham số thứ 2 là ô "Ghi nhớ đăng nhập". Sai thì `back()->withErrors(['email' => __('auth.failed')])->onlyInput('email', 'remember')`. Tài khoản bị khóa thì `Auth::logout()` ngay và báo `auth.inactive`. Đúng thì `session()->regenerate()` (chống session fixation) rồi `redirect()->intended()` về trang khách định vào trước khi bị bắt đăng nhập (VD `/thanh-toan`); mặc định quản trị viên vào `admin.dashboard`, khách về `home`.
  - `destroy(Request)`: `Auth::logout()`, `invalidate()` session, `regenerateToken()`, về trang chủ.
- **Gọi tới:** `LoginRequest`, `User::isAdmin()`, câu `auth.failed`, `auth.inactive` trong `lang/vi/auth.php`, view `auth.login`.
- **Dữ liệu:** route `login.store` có `throttle:5,1,dang-nhap`: gửi form quá 5 lần mỗi phút thì nhận trang 429.
- **Test:** không có test tự động (test dùng `actingAs()` đăng nhập thẳng); kiểm tra tay theo Luồng 12.
- **Luồng:** [12](09-doc-hieu-luong-hoat-dong.md#luong-12).
- **TV:** TV1.

#### `RegisterController.php`

- **Vai trò:** đăng ký tài khoản khách hàng rồi đăng nhập luôn.
- **Hàm chính:** `create()` trả `auth.register`; `store(RegisterRequest)`: `User::create($request->validated())`, `Auth::login()`, `session()->regenerate()`, về trang chủ kèm lời mời dùng mã BLOOMIE10.
- **Gọi tới:** `RegisterRequest`, `User`.
- **Dữ liệu:** `role`, `is_active` không nằm trong `$fillable` của `User` nên lấy giá trị mặc định của CSDL (`customer`, `true`); mật khẩu tự băm nhờ cast `hashed`.
- **Test:** không có test tự động; kiểm tra tay theo Luồng 12.
- **Luồng:** [12](09-doc-hieu-luong-hoat-dong.md#luong-12).
- **TV:** TV1.

<a id="be-controllers-client"></a>
### 4.2 `app/Http/Controllers/Client/`

| File | Việc | Gọi tới chính | TV |
|---|---|---|---|
| [`HomeController`](#be-home-controller) | Trang chủ | `Product`, `Category`, Query Builder, `config/home.php` | TV2 |
| [`ProductController`](#be-client-product-controller) | Danh sách, danh mục, chi tiết | `Product`, `ProductVariant`, Query Builder | TV2 |
| [`SearchController`](#be-search-controller) | API gợi ý tìm kiếm | `Product` | TV2 |
| [`PageController`](#be-page-controller) | Giới thiệu, hướng dẫn chọn size | `config/shop.php` | TV2 |
| [`ContactController`](#be-contact-controller) | Form liên hệ | Model `Contact` | TV2 |
| [`CartController`](#be-cart-controller) | Trang giỏ, các form giỏ hàng, mã giảm giá | `CartService` | TV3 |
| [`CheckoutController`](#be-checkout-controller) | Thanh toán, trang đặt hàng thành công | `CartService`, `OrderService` | TV3 |
| [`OrderController`](#be-client-order-controller) | Đơn của tôi, hủy đơn | `OrderService`, `OrderPolicy` | TV3 |
| [`WishlistController`](#be-wishlist-controller) | Yêu thích | `DB::table('wishlists')` | TV3 |
| [`ReviewController`](#be-client-review-controller) | Viết, sửa đánh giá | Model `Review`, `ReviewPolicy` | TV3 |
| [`AccountController`](#be-account-controller) | Hồ sơ, đổi mật khẩu | Model `User` | TV1 |

<a id="be-home-controller"></a>
#### `HomeController.php`

- **Vai trò:** trang chủ: nội dung tĩnh lấy từ `config/home.php`, nội dung động truy vấn ngay trong controller.
- **Hàm chính:**
  - `index()`: 5 danh mục gốc đầu menu (`Category::menu()->take(5)`); số sản phẩm đang bán của từng danh mục bằng `DB::table('products')` `GROUP BY category_id`, rồi `foreach` cộng số của danh mục con vào danh mục gốc; 8 sản phẩm mới nhất kèm `with('variants')`; flash sale 4 sản phẩm giảm sâu nhất theo phần trăm (`orderByRaw('(price - sale_price) * 1.0 / price DESC')`, nhân 1.0 để CSDL chia số thực); bán chạy: JOIN `order_items`, `orders`, `product_variants`, `products`, chỉ đơn `completed`, `SUM(order_items.quantity) AS sold`, `GROUP BY product_id`, lấy 8 id rồi `Product::findInOrder()` lấy model theo đúng thứ tự đó; số giây còn lại tới 23:59:59 cho đồng hồ flash sale.
  - Hàm riêng `lookbook()`: đổi danh sách slug trong `config('home.lookbook')` thành model bằng **một** câu `whereIn('slug', ...)` rồi `keyBy('slug')`, bỏ qua sản phẩm đã ẩn hoặc đã xóa.
- **Gọi tới:** `Category::menu()`, `Product::findInOrder()`, facade `DB`, `config('home.hero_slides')`, `config('home.lookbook')`, `config('home.instagram')`, view `client.home`.
- **Dữ liệu:** biến view `heroSlides`, `featuredCategories`, `categoryProductCounts`, `newArrivals`, `looks`, `flashSaleProducts`, `flashSaleSecondsLeft`, `bestSellers`, `instagramPosts`.
- **Test:** `Client/HomeControllerTest::test_home_page_returns_200_and_lists_new_arrivals`.
- **Luồng:** [1](09-doc-hieu-luong-hoat-dong.md#luong-1).
- **TV:** TV2.

<a id="be-client-product-controller"></a>
#### `ProductController.php` (phía khách)

- **Vai trò:** trang tất cả sản phẩm, trang danh mục, trang chi tiết. Bộ lọc là form GET bình thường: mỗi lần lọc là tải lại trang với tham số trên URL, VD `?price=300-500&sizes[]=M`.
- **Hàm chính:**
  - Hằng `SORTS` (`newest`, `best_selling`, `price_asc`, `price_desc` kèm nhãn tiếng Việt), `PRICE_RANGES` (khóa như `300-500` chính là giá trị `?price=` trên URL, mỗi khoảng có `min`, `max` để `whereBetween` trên cột `price`).
  - `index(Request)`: `/san-pham`; có `?category=slug` của một danh mục có thật thì chuyển sang `/danh-muc/{slug}`, giữ nguyên các tham số khác (bỏ `page`), để mỗi danh mục chỉ có một địa chỉ.
  - `category(Request, Category)`: `/danh-muc/{category:slug}`, danh mục không tồn tại thì Laravel trả 404.
  - `show(Request, Product)`: sản phẩm bị ẩn thì 404; `load()` danh mục cha, ảnh, biến thể; 6 đánh giá đang hiện mới nhất kèm người viết; phân bố số sao bằng `GROUP BY rating` và điểm trung bình bằng `avg('rating')`; 4 sản phẩm cùng danh mục; "đã xem gần đây" lấy 4 id trong session `recently_viewed` **trước**, rồi mới ghi sản phẩm hiện tại lên đầu danh sách (giữ tối đa 8 id). Khách đã đăng nhập thì thêm: đã thả tim chưa (`DB::table('wishlists')->exists()`), đánh giá đã viết, quyền viết đánh giá `$user->can('create', [Review::class, $product])`.
  - Hàm riêng `listing(Request, ?Category)` dùng chung cho `index` và `category`: đọc `q`, `price`, `sort`, `sizes[]`, `colors[]`, `sale` trên URL, giá trị lạ do sửa tay bị bỏ qua thay vì báo lỗi; thêm từng điều kiện bằng `if`: danh mục gồm cả danh mục con (`whereIn('category_id', $category->selfAndChildrenIds())`), tìm tên bằng `LIKE '%từ khóa%'`, chỉ hàng đang giảm, khoảng giá, size và màu (lấy `product_id` của các biến thể **còn hàng** đúng size, màu rồi `whereIn('id', ...)`); sắp xếp, riêng "Bán chạy" dùng câu SELECT con `COALESCE(SUM(...), 0)` trong `orderByRaw()`; thêm `orderByDesc('id')` để 2 sản phẩm bằng nhau không đổi chỗ giữa các trang; `paginate(config('shop.per_page'))->withQueryString()` giữ bộ lọc trên link phân trang; màu cho cột lọc bằng JOIN và `GROUP BY color`.
- **Gọi tới:** `Category::menu()`, `Category::selfAndChildrenIds()`, `Product::findInOrder()`, `Product::visibleReviews()`, `ProductVariant::SIZES`, `Review`, `ReviewPolicy` qua `can()`, view `client.products.index`, `client.products.show`.
- **Dữ liệu:** session `recently_viewed` (mảng id sản phẩm, xem sau cùng đứng đầu).
- **Test:** không có test tự động; kiểm tra tay theo Luồng 2, 4.
- **Luồng:** [2](09-doc-hieu-luong-hoat-dong.md#luong-2), [4](09-doc-hieu-luong-hoat-dong.md#luong-4).
- **TV:** TV2.

<a id="be-search-controller"></a>
#### `SearchController.php`

- **Vai trò:** API gợi ý cho ô tìm kiếm trên header: `search.js` gọi bằng `fetch` mỗi lần khách gõ rồi tự dựng danh sách bằng `createElement`.
- **Hàm chính:** `suggest(Request)`: từ khóa dưới 2 ký tự (`mb_strlen`) thì trả rỗng, không truy vấn; ngược lại tìm `LIKE '%từ khóa%'` theo tên sản phẩm đang bán, lấy 6 sản phẩm mới nhất và đếm tổng. Trả `{items, total, all_url}`, mỗi phần tử của `items` chỉ gồm `name`, `url`, `image`, `price` (đã định dạng `350.000₫`), không trả nguyên model ra ngoài.
- **Gọi tới:** `Product::thumbnailUrl()`, `Product::finalPrice()`, `format_vnd()`.
- **Dữ liệu:** route `api.search.suggest` có `throttle:60,1,tim-kiem`.
- **Test:** không có test tự động; kiểm tra tay theo Luồng 3.
- **Luồng:** [3](09-doc-hieu-luong-hoat-dong.md#luong-3).
- **TV:** TV2.

<a id="be-page-controller"></a>
#### `PageController.php`

- **Vai trò:** 2 trang tĩnh; nội dung động nằm trong `config/shop.php`.
- **Hàm chính:** `about()` truyền `team` = `config('shop.team')`; `sizeGuide()` chỉ trả view, bảng số đo do `partials/size-table` đọc thẳng `config('shop.size_chart')`.
- **Gọi tới:** view `client.pages.about`, `client.pages.size-guide`.
- **Test:** không có test tự động.
- **Luồng:** [11](09-doc-hieu-luong-hoat-dong.md#luong-11).
- **TV:** TV2.

<a id="be-contact-controller"></a>
#### `ContactController.php` (phía khách)

- **Vai trò:** trang liên hệ và lưu tin nhắn vào bảng `contacts`; quản trị viên đọc ở `/admin/contacts`.
- **Hàm chính:** `create()` trả `client.contact` (view tự điền sẵn họ tên, email, số điện thoại nếu khách đã đăng nhập, nhờ `auth()->user()` và toán tử `??`); `store(ContactRequest)`: `Contact::create($request->validated())`, quay về trang liên hệ kèm flash cảm ơn.
- **Gọi tới:** `ContactRequest`, `Contact`.
- **Dữ liệu:** route `contact.store` có `throttle:5,1,lien-he`.
- **Test:** không có test tự động.
- **Luồng:** [11](09-doc-hieu-luong-hoat-dong.md#luong-11).
- **TV:** TV2.

<a id="be-cart-controller"></a>
#### `CartController.php`

- **Vai trò:** trang `/gio-hang` và các form thêm, đổi số lượng, xóa, áp và bỏ mã giảm giá. Form xử lý xong thì quay lại trang trước kèm flash. Riêng nút "Thêm vào giỏ" ở trang chi tiết có thể được `cart.js` gửi bằng `fetch`, khi đó trả JSON để trang không tải lại.
- **Hàm chính:**
  - `__construct(private CartService $cart)`: nhận `CartService` một lần cho mọi hàm.
  - `index()`: trang giỏ `client.cart.index` với `cart` = `CartService::summary()`.
  - `store(AddToCartRequest)`: `ProductVariant::with('product')->findOrFail()`, `try` gọi `add()`; `catch (Exception)`: request `fetch` (`expectsJson()`) nhận JSON 422 `{message}`, form thường quay lại với lỗi ở ô `quantity` và `withInput()`. Thành công thì trả JSON `{message, count}` hoặc `back()` kèm flash `success`.
  - `update(UpdateCartItemRequest, int $variant)`: biến thể vừa bị quản trị viên xóa thì `remove()` khỏi giỏ và báo `warning` thay vì lỗi 404 khó hiểu; còn thì `try` gọi `update()`.
  - `destroy(int $variant)`, `applyCoupon(ApplyCouponRequest)` (lỗi đưa về ô `coupon_code`, trùng tên ô nhập mã), `removeCoupon()`.
- **Gọi tới:** `CartService`, `ProductVariant::label()`, view `client.cart.index`.
- **Dữ liệu:** tham số `{variant}` là **số id**, không phải model, để xóa được cả biến thể không còn trong CSDL; route `coupon.apply` có `throttle:10,1,ma-giam-gia` chặn dò mã.
- **Test:** không gọi trực tiếp; `Client/CheckoutControllerTest` dựng sẵn giỏ bằng `withSession(['cart' => [...]])`.
- **Luồng:** [5](09-doc-hieu-luong-hoat-dong.md#luong-5), [6](09-doc-hieu-luong-hoat-dong.md#luong-6).
- **TV:** TV3.

<a id="be-checkout-controller"></a>
#### `CheckoutController.php`

- **Vai trò:** trang thanh toán, đặt hàng, trang đặt hàng thành công. Cả 3 route cần đăng nhập.
- **Hàm chính:**
  - `index(Request, CartService)`: giỏ trống thì về `cart.index` kèm flash `info`; ngược lại truyền `cart` (`summary()`), `user` (điền sẵn form), `paymentMethods` = `Order::PAYMENT_METHODS`, `checkoutToken` = `Str::random(40)` cho ô ẩn chống đặt trùng.
  - `store(CheckoutRequest, OrderService)`: `try` gọi `place($request->user(), $request->validated())` (dữ liệu gồm cả `checkout_token`; gửi lại form trùng mã thì nhận lại đơn đã tạo); `catch (Exception)` thì quay lại trang thanh toán với lỗi ở khóa `cart` và giữ thông tin khách đã nhập (`withInput()`). Thành công thì chuyển tới `checkout.success` kèm flash.
  - `success(Request, Order)`: `abort_unless($request->user()->can('view', $order), 403)`, nạp `items`, `coupon`. Khung QR chuyển khoản trong view dựa vào `Order::needsTransfer()`, `Order::qrUrl()`.
- **Gọi tới:** `CartService::summary()`, `OrderService::place()`, `OrderPolicy::view` qua `can()`, `Order::PAYMENT_METHODS`, view `client.checkout.index`, `client.checkout.success`.
- **Test:** `Client/CheckoutControllerTest` (cả 3 test: chưa đăng nhập bị chuyển về đăng nhập; đặt hàng trừ kho và xóa giỏ; vượt tồn kho thì báo lỗi, không tạo đơn).
- **Luồng:** [7](09-doc-hieu-luong-hoat-dong.md#luong-7).
- **TV:** TV3.

<a id="be-client-order-controller"></a>
#### `OrderController.php` (phía khách)

- **Vai trò:** "Đơn hàng của tôi": lịch sử lọc theo trạng thái, chi tiết có timeline, khách tự hủy đơn.
- **Hàm chính:**
  - `index(Request)`: `?status=` phải là một khóa của `Order::STATUSES`, giá trị lạ coi như xem tất cả; 8 đơn mỗi trang kèm `with('items')`; số đơn từng trạng thái cho các tab bằng `DB::table('orders')` `GROUP BY status`.
  - `show(Request, Order)`: `abort_unless(... can('view', $order), 403)`; nạp `items.variant.product`, `coupon` (biến thể có thể đã bị xóa, khi đó dòng đơn hiện bằng dữ liệu chụp lại); đơn hoàn thành thì lấy id các sản phẩm khách đã đánh giá (`whereIn` rồi `pluck`) để hiện "Đã đánh giá" thay cho nút "Viết đánh giá".
  - `cancel(CancelOrderRequest, Order, OrderService)`: `abort_unless(... can('cancel', $order), 403)`; `try` gọi `cancel($order, lý do, true)`, tham số thứ 3 `true` nghĩa là khách tự hủy; lỗi đưa về ô `cancelled_reason`.
- **Gọi tới:** `Order::STATUSES`, `OrderPolicy`, `OrderService::cancel()`, `Review`, view `client.account.orders.index`, `client.account.orders.show`.
- **Test:** `Client/OrderControllerTest::test_cancelling_pending_order_restores_stock_and_coupon_usage`.
- **Luồng:** [8](09-doc-hieu-luong-hoat-dong.md#luong-8).
- **TV:** TV3.

<a id="be-wishlist-controller"></a>
#### `WishlistController.php`

- **Vai trò:** danh sách yêu thích, lưu trong bảng trung gian `wishlists` (`user_id`, `product_id`, `created_at`).
- **Hàm chính:**
  - `index(Request)`: `Product::join('wishlists', ...)` lấy sản phẩm đang bán khách đã thích, `select('products.*')`, `with('variants')`, mới thích xếp trước, 12 mỗi trang.
  - `toggle(Request, Product)`: sản phẩm bị ẩn thì 404; `DB::table('wishlists')->exists()`: có rồi thì `delete()`, chưa có thì `insert()` kèm `created_at`; quay lại trang trước kèm flash.
- **Gọi tới:** facade `DB`, `Product`, view `client.wishlist.index`.
- **Dữ liệu:** 2 route nằm trong nhóm `auth`. Form yêu thích ở trang chi tiết (`client/products/_variant-picker`) chỉ hiện cho khách đã đăng nhập (`@auth`); khách vãng lai thấy link "Đăng nhập để lưu sản phẩm yêu thích". Trang `/yeu-thich` có form "Bỏ yêu thích" dưới mỗi thẻ, cũng gửi tới `wishlist.toggle`.
- **Test:** không có test tự động.
- **Luồng:** [9](09-doc-hieu-luong-hoat-dong.md#luong-9).
- **TV:** TV3.

<a id="be-client-review-controller"></a>
#### `ReviewController.php` (phía khách)

- **Vai trò:** viết và sửa đánh giá.
- **Hàm chính:**
  - `store(ReviewRequest, Product)`: `abort_unless(... can('create', [Review::class, $product]), 403)`, rồi `Review::create()` với `user_id`, `product_id`, `rating`, `comment`.
  - `update(ReviewRequest, Review)`: `abort_unless(... can('update', $review), 403)`, rồi `update()` số sao và nhận xét.
  - Cả hai quay về `products.show` tại khung `#reviews`.
- **Gọi tới:** `ReviewRequest`, `ReviewPolicy`, `Review`.
- **Dữ liệu:** bảng `reviews` có `unique(user_id, product_id)`; `is_visible` mặc định `true` trong CSDL.
- **Test:** không có test tự động.
- **Luồng:** [10](09-doc-hieu-luong-hoat-dong.md#luong-10).
- **TV:** TV3.

<a id="be-account-controller"></a>
#### `AccountController.php`

- **Vai trò:** trang hồ sơ cá nhân và đổi mật khẩu (lịch sử đơn thuộc `Client\OrderController`).
- **Hàm chính:** `edit(Request)` trả `client.account.edit`; `update(UpdateProfileRequest)`: `$request->user()->update($request->validated())`; `updatePassword(UpdatePasswordRequest)`: `update(['password' => ...])` với mật khẩu thường, cast `hashed` của `User` tự băm trước khi lưu.
- **Gọi tới:** `UpdateProfileRequest`, `UpdatePasswordRequest`, view `client.account.edit`.
- **Test:** không có test tự động.
- **Luồng:** [13](09-doc-hieu-luong-hoat-dong.md#luong-13).
- **TV:** TV1.

<a id="be-controllers-admin"></a>
### 4.3 `app/Http/Controllers/Admin/`

Mọi route quản trị nằm trong nhóm `['auth', 'admin']`, tên bắt đầu bằng `admin.`, model trên URL tìm theo **id**. Các trang danh sách đọc bộ lọc cùng một cách: lấy từng tham số bằng `$request->query()`, kiểm bằng `if` (giá trị lạ trên URL bị bỏ qua thay vì báo lỗi), mảng `$filters` chỉ giữ bộ lọc hợp lệ để view chọn sẵn; tìm trên nhiều cột bằng `whereRaw('(name LIKE ? OR email LIKE ?)', [...])`, dấu `?` được thay bằng giá trị như câu lệnh chuẩn bị của Lab 4; số liệu theo nhóm bằng `DB::table()->groupBy()->pluck()`; `paginate(15)->withQueryString()`.

| File | Route | Gọi tới chính | TV |
|---|---|---|---|
| [`DashboardController`](#be-admin-dashboard-controller) | `admin.dashboard` | Query Builder, `Order::pendingCount()`, `Category::menu()` | TV4 |
| [`ProductController`](#be-admin-product-controller) | `resource` trừ `show` + `toggle`, `images.destroy` | `ProductRequest`, helper `unique_slug()`, `upload_image()`, `delete_uploaded_image()` | TV4 |
| [`ProductVariantController`](#be-admin-variant-controller) | `products.variants.store`, `variants.update`, `variants.destroy` | `ProductVariant` | TV4 |
| [`OrderController`](#be-admin-order-controller) | `index`, `show` + `status`, `paid`, `print` | `OrderService`, `UpdateOrderStatusRequest` | TV4 |
| [`UserController`](#be-admin-user-controller) | `index`, `show` + `toggle` | Model `User`, Query Builder | TV4 |
| [`CategoryController`](#be-admin-category-controller) | `resource` trừ `show` | `CategoryRequest`, helper ảnh và slug | TV4 |
| [`CouponController`](#be-admin-coupon-controller) | `resource` trừ `show` | `CouponRequest` | TV4 |
| [`ReviewController`, `ContactController`](#be-admin-crud) | `index`, `destroy` + `toggle`; `index`, `show`, `destroy` + `read` | Model `Review`, `Contact` | TV4 |
| [`BackupController`](#be-admin-backup-controller) | 6 route `backups.*` | Facade `DB`, các hàm file của PHP | TV4 |

<a id="be-admin-dashboard-controller"></a>
#### `DashboardController.php`

- **Vai trò:** trang Tổng quan. Mọi số liệu tính ngay trong controller bằng Eloquent và Query Builder (`JOIN`, `GROUP BY`, `HAVING` như Lab 5); câu SQL tương đương ghi ngay trên mỗi truy vấn để giải thích khi vấn đáp. Doanh thu **chỉ** tính đơn `completed`, vì đơn chờ, đang giao vẫn có thể bị hủy.
- **Hàm chính:** `index()` gồm 5 phần:
  - 4 thẻ số liệu: doanh thu từ ngày 1 tháng này tới hiện tại so với **cả** tháng trước (`subMonthNoOverflow()`: ngày 31/3 lùi một tháng thành 28/2 hoặc 29/2, không tràn sang tháng 3) và phần trăm tăng giảm (tháng trước bằng 0 thì để `null` vì không chia được); số đơn chờ xác nhận `Order::pendingCount()`; số khách hàng (`role = customer`); số biến thể dưới `ProductVariant::LOW_STOCK_THRESHOLD` của sản phẩm đang bán.
  - Biểu đồ đường: vòng `for` qua 6 tháng gần nhất, mỗi tháng một câu `SUM(total)`, nhãn dạng `T10/2026`.
  - Biểu đồ tròn: doanh thu theo `products.category_id` (JOIN 4 bảng, `GROUP BY`), rồi `foreach` trên `Category::menu()` cộng doanh thu danh mục con vào danh mục gốc, bỏ danh mục có doanh thu 0.
  - Top 5 sản phẩm bán chạy (`SUM(quantity) AS sold_quantity`, `SUM(price * quantity) AS revenue`); top 5 khách thân thiết: chi tiêu nhiều nhất trong các khách có từ `LOYAL_MIN_ORDERS` (2) đơn hoàn thành, dùng `havingRaw('COUNT(orders.id) >= ?', [...])` vì điều kiện đặt trên kết quả hàm gộp sau khi gom nhóm, `WHERE` không làm được.
  - 5 đơn mới nhất kèm khách.
- **Gọi tới:** `Order`, `Order::pendingCount()`, `User`, `Category::menu()`, `ProductVariant::LOW_STOCK_THRESHOLD`, facade `DB`, view `admin.dashboard` (vẽ 2 biểu đồ bằng Chart.js).
- **Dữ liệu:** biến view `revenueThisMonth`, `revenueChange`, `pendingOrders`, `customers`, `lowStockVariants`, `monthLabels`, `monthRevenues`, `categoryLabels`, `categoryRevenues`, `topProducts`, `topCustomers`, `loyalMinOrders`, `latestOrders`.
- **Test:** `Admin/DashboardControllerTest::test_customer_gets_403_on_admin_dashboard` (chỉ kiểm quyền vào trang).
- **Luồng:** [14](09-doc-hieu-luong-hoat-dong.md#luong-14).
- **TV:** TV4.

<a id="be-admin-product-controller"></a>
#### `ProductController.php` (quản trị)

- **Vai trò:** quản lý sản phẩm: danh sách có tìm, lọc, phân trang; thêm, sửa thông tin và ảnh; bật tắt nhanh; xóa. Biến thể quản lý ở trang sửa, xem [`ProductVariantController`](#be-admin-variant-controller).
- **Hàm chính:**
  - `index(Request)`: tìm theo tên **hoặc** SKU của biến thể bằng `whereRaw('(name LIKE ? OR id IN (SELECT product_id FROM product_variants WHERE sku LIKE ?))', ...)`; lọc danh mục (gồm cả danh mục con), trạng thái `active`, `hidden`, `featured`, sắp hết hàng (`?stock=low`: `pluck('product_id')` của biến thể dưới ngưỡng rồi `whereIn`); `with(['category.parent', 'variants'])` để view tính tổng tồn kho và số biến thể sắp hết của từng dòng.
  - `create()`, `edit(Product)`: form dùng chung, danh mục chọn từ `Category::menu()`; `edit` nạp ảnh và biến thể.
  - `store(ProductRequest)`: `Product::create()` rồi lưu ảnh, chuyển tới trang sửa tại khung `#variants` kèm lời nhắc thêm biến thể. `update(ProductRequest, Product)`: lưu thông tin, nối thêm ảnh mới.
  - `destroy(Product)`: lấy danh sách đường dẫn ảnh, xóa sản phẩm, **sau đó** mới `delete_uploaded_image()` từng file. Khóa ngoại tự xóa ảnh, biến thể, đánh giá, yêu thích (`CASCADE`); dòng đơn cũ chỉ mất liên kết biến thể (`SET NULL`) nhưng vẫn đủ tên, giá nhờ dữ liệu chụp lại.
  - `toggle(Request, Product)`: `$request->validate()` ô `field` thuộc `is_active`, `is_featured`; if-else đảo cột tương ứng rồi `save()`.
  - `destroyImage(ProductImage)`: xóa dòng ảnh, xóa file, gọi `refreshThumbnail()` để ảnh kế tiếp làm ảnh đại diện.
  - Hàm riêng `productData()` (slug `unique_slug('products', tên, id)`; checkbox bằng `boolean()`, ô không tích thì trình duyệt không gửi gì), `saveImages()` (mỗi file `upload_image($file, 'uploads/products')`, `sort_order` nối sau các ảnh đang có), `refreshThumbnail()` (`products.thumbnail` = đường dẫn ảnh đứng đầu, hết ảnh thì `null`, để trang danh sách khỏi JOIN bảng ảnh).
- **Gọi tới:** `ProductRequest`, `Category::menu()`, `Category::selfAndChildrenIds()`, `ProductVariant::LOW_STOCK_THRESHOLD`, helper `unique_slug()`, `upload_image()`, `delete_uploaded_image()`, view `admin.products.index`, `create`, `edit`.
- **Dữ liệu:** ảnh tải lên lưu ở `public/uploads/products`, cột `product_images.path` lưu dạng `uploads/products/<tên file>`.
- **Test:** không có test tự động; kiểm tra tay theo Luồng 15.
- **Luồng:** [15](09-doc-hieu-luong-hoat-dong.md#luong-15).
- **TV:** TV4.

<a id="be-admin-variant-controller"></a>
#### `ProductVariantController.php`

- **Vai trò:** biến thể (size, màu, tồn kho) của một sản phẩm, quản lý ngay ở khung `#variants` của trang sửa sản phẩm. Mỗi thao tác là một form nhỏ, xong thì quay lại trang sửa. Tách ra ở GĐ8 thay cho bảng nhiều dòng biến thể trong form sản phẩm.
- **Hàm chính:**
  - `store(Request, Product)`: `$request->validate()` size `'required|in:'.implode(',', ProductVariant::SIZES)`, màu tối đa 50 ký tự, mã màu `regex:/^#[0-9a-fA-F]{6}$/` (ô `<input type="color">` gửi dạng `#rrggbb`), tồn kho 0 tới 100000; trùng cặp size và màu thì báo lỗi ở ô `color` (bảng có `unique(product_id, size, color)`); SKU tự ghép `'BL'.str_pad($product->id, 3, '0', STR_PAD_LEFT).'-'.$size.'-'.strtoupper(Str::slug($color, ''))`, VD `BL007-M-HONGPHAN`, lỡ trùng (VD màu "Hồng" và "Hong") thì thêm `'-'.time()`; mã màu lưu chữ hoa.
  - `update(Request, ProductVariant)`: chỉ sửa tồn kho.
  - `destroy(ProductVariant)`: xóa biến thể; dòng đơn cũ chỉ mất liên kết (`SET NULL`), vẫn đủ tên, size, màu, giá nhờ dữ liệu chụp lại.
- **Gọi tới:** `ProductVariant`, `ProductVariant::SIZES`, `ProductVariant::label()`, `Str::slug()`, route `admin.products.edit`.
- **Test:** không có test tự động; kiểm tra tay theo Luồng 15.
- **Luồng:** [15](09-doc-hieu-luong-hoat-dong.md#luong-15).
- **TV:** TV4.

<a id="be-admin-order-controller"></a>
#### `OrderController.php` (quản trị)

- **Vai trò:** quản lý đơn: lọc, xem, chuyển trạng thái đúng luồng, xác nhận thanh toán, in hóa đơn.
- **Hàm chính:**
  - `__construct(private OrderService $orders)`.
  - `index(Request)`: lọc trạng thái (phải là khóa của `Order::STATUSES`), phương thức thanh toán (khóa của `Order::PAYMENT_METHODS`), mã đơn `LIKE`, khoảng ngày (`preg_match('/^\d{4}-\d{2}-\d{2}$/')`, so với `00:00:00` của ngày bắt đầu và `23:59:59` của ngày kết thúc); `with(['user', 'items'])`; số đơn từng tab bằng `GROUP BY status`.
  - `show(Order)`: nạp `items.variant.product`, `user`, `coupon`; view chỉ hiện nút của các bước kế tiếp hợp lệ (`Order::NEXT_STATUSES`).
  - `updateStatus(UpdateOrderStatusRequest, Order)`: `try` gọi `changeStatus($order, status, cancelled_reason)`; lỗi chuyển sai luồng hoặc đơn chuyển khoản chưa nhận tiền đưa về khóa `status`, trạng thái đơn giữ nguyên. Hủy đơn đã thanh toán (`needsRefund()`) thì câu thông báo thêm "Khách đã thanh toán X₫, nhớ hoàn tiền cho khách."
  - `markPaid(Order)`: `try` gọi `markPaid()`, lỗi đưa về khóa `is_paid`.
  - `print(Order)`: trang `admin.orders.print` riêng, không có menu quản trị, định dạng in bằng CSS `@media print`.
- **Gọi tới:** `OrderService`, `UpdateOrderStatusRequest`, `Order::STATUSES`, `Order::PAYMENT_METHODS`, `Order::statusLabel()`, view `admin.orders.index`, `show`, `print`.
- **Test:** `Admin/OrderControllerTest` (2 test của đề bài: từ chối nhảy bước "Chờ xác nhận" sang "Đang giao"; từ chối đưa đơn "Hoàn thành" quay lui).
- **Luồng:** [17](09-doc-hieu-luong-hoat-dong.md#luong-17).
- **TV:** TV4.

<a id="be-admin-user-controller"></a>
#### `UserController.php`

- **Vai trò:** quản lý khách hàng: danh sách, lịch sử mua, khóa và mở khóa.
- **Hàm chính:**
  - `index(Request)`: chỉ tài khoản `role = customer`; tìm họ tên, email, số điện thoại bằng `whereRaw('(name LIKE ? OR email LIKE ? OR phone LIKE ?)', ...)`; lọc đang hoạt động, đã khóa; với các khách **trên trang hiện tại** (`whereIn('user_id', ...)`): số đơn (`COUNT(*) ... GROUP BY user_id`) và tổng chi tiêu đơn hoàn thành (`SUM(total) ... GROUP BY user_id`).
  - `show(User)`: đơn của khách 10 mỗi trang, số đơn theo trạng thái (`GROUP BY status`), tổng chi tiêu đơn hoàn thành.
  - `toggle(User)`: từ chối khóa tài khoản quản trị viên (tránh tự khóa chính mình); đảo `is_active` bằng gán trực tiếp rồi `save()` vì cột này không có trong `$fillable`. Khách bị khóa bị `EnsureUserIsActive` đăng xuất ở lần tải trang kế tiếp.
- **Gọi tới:** `User`, `User::isAdmin()`, `Order`, facade `DB`, view `admin.users.index`, `admin.users.show`.
- **Test:** không có test tự động; kiểm tra tay theo Luồng 18.
- **Luồng:** [18](09-doc-hieu-luong-hoat-dong.md#luong-18).
- **TV:** TV4.

<a id="be-admin-category-controller"></a>
#### `CategoryController.php`

- **Vai trò:** quản lý danh mục **2 cấp** (Áo › Áo sơ mi) để menu và bộ lọc đơn giản; `Route::resource` không có trang `show`.
- **Hàm chính:**
  - `index()`: `Category::menu()` (danh mục gốc kèm con) và số sản phẩm mỗi danh mục bằng `GROUP BY category_id`.
  - `create()`, `edit(Category)`: danh sách chọn danh mục cha chỉ gồm danh mục gốc (`whereNull('parent_id')`), trang sửa bỏ chính danh mục đang sửa.
  - `store(CategoryRequest)`, `update(CategoryRequest, Category)`: gọi `checkParent()` trước, lỗi đưa về ô `parent_id`; slug `unique_slug('categories', tên, id)`; ảnh mới lưu bằng `upload_image($file, 'uploads/categories')`; tích "gỡ ảnh" (`remove_image`) thì `image = null`; đã thay hoặc gỡ ảnh thì `delete_uploaded_image()` file cũ sau khi lưu.
  - `destroy(Category)`: còn danh mục con hoặc còn sản phẩm thì báo flash `error` rõ lý do thay vì để CSDL báo lỗi khóa ngoại (2 khóa ngoại `RESTRICT` vẫn là lớp chặn cuối); xóa xong thì xóa file ảnh.
  - Hàm riêng `checkParent()`: if-else trả câu lỗi hoặc `null`: không chọn cha thì hợp lệ; cha phải là danh mục gốc; danh mục không là cha của chính nó; danh mục đang có con thì phải giữ là danh mục gốc.
- **Gọi tới:** `CategoryRequest`, `Category::menu()`, helper `unique_slug()`, `upload_image()`, `delete_uploaded_image()`, view `admin.categories.index`, `create`, `edit`.
- **Dữ liệu:** ảnh tải lên lưu ở `public/uploads/categories`.
- **Test:** không có test tự động.
- **Luồng:** [16](09-doc-hieu-luong-hoat-dong.md#luong-16).
- **TV:** TV4.

<a id="be-admin-coupon-controller"></a>
#### `CouponController.php`

- **Vai trò:** quản lý mã giảm giá; `Route::resource` không có trang `show`.
- **Hàm chính:**
  - `index()`: 15 mã mỗi trang, số đơn đã dùng mỗi mã bằng `GROUP BY coupon_id`.
  - `create()`: `new Coupon(['is_active' => true, 'min_order' => 0])` để form có sẵn giá trị mặc định; `edit(Coupon)`.
  - `store(CouponRequest)`, `update(CouponRequest, Coupon)`: gọi `checkValue()` trước, rồi `create()`, `update()` với mảng từ `couponData()`.
  - `destroy(Coupon)`: xóa mã; đơn cũ giữ nguyên số tiền được giảm (cột `discount`), khóa ngoại `coupon_id` thành NULL.
  - Hàm riêng `checkValue()`: if-else theo loại mã: phần trăm chỉ từ 1 tới 100, số tiền cố định từ 1.000₫; lỗi đưa về ô `value`.
  - Hàm riêng `couponData()`: mã viết hoa bằng `strtoupper()` để khách gõ thường hay hoa đều tìm được; `is_active` bằng `boolean()`; mã giảm số tiền thì bỏ `max_discount`; ngày bắt đầu ghép `00:00:00`, ngày hết hạn ghép `23:59:59` để mã dùng được trọn ngày cuối.
- **Gọi tới:** `CouponRequest`, `Coupon`, facade `DB`, view `admin.coupons.index`, `create`, `edit` (ô chọn loại mã lấy từ `Coupon::TYPES`).
- **Dữ liệu:** form không có `used_count`: số lượt đã dùng chỉ `OrderService` được tăng, giảm.
- **Test:** không có test tự động.
- **Luồng:** [16](09-doc-hieu-luong-hoat-dong.md#luong-16).
- **TV:** TV4.

<a id="be-admin-crud"></a>
#### Mẫu CRUD chung, `ReviewController`, `ContactController`

Các controller quản trị đi theo cùng một mẫu, mô tả ở [Luồng 16](09-doc-hieu-luong-hoat-dong.md#luong-16): `index()` lọc và phân trang; `create()`, `edit()` dùng chung một `_form`; `store()`, `update()` nhận Form Request rồi `Model::create()`, `update()`; `destroy()` xóa rồi quay lại kèm flash `success` hoặc `error`. Cột trạng thái không có trong `$fillable` (`is_visible`, `is_read`, `is_active`) được đổi bằng gán trực tiếp rồi `save()`. Hai controller kiểm duyệt dưới đây chỉ dùng một phần của mẫu:

| File | Hàm public | View | Điểm riêng |
|---|---|---|---|
| `ReviewController` | `index`, `toggle`, `destroy` | `admin.reviews.index` | `Review::join('products', ...)->join('users', ...)` để tìm theo tên sản phẩm, tên khách, nội dung; `select('reviews.*')` chỉ lấy cột của bảng `reviews`, tên và ảnh nạp riêng bằng `with(['user', 'product'])`; lọc đang hiện, đã ẩn, số sao `'1'` tới `'5'`; `toggle()` đảo `is_visible` |
| `ContactController` | `index`, `show`, `markRead`, `destroy` | `admin.contacts.index`, `show` | Tìm theo họ tên, email, nội dung; lọc chưa đọc, đã đọc; tin chưa đọc xếp đầu (`orderBy('is_read')`) rồi tới tin mới nhất; `markRead()` đặt `is_read = true` |

**Test:** không có test tự động. **Luồng:** [16](09-doc-hieu-luong-hoat-dong.md#luong-16). **TV:** TV4.

<a id="be-admin-backup-controller"></a>
#### `BackupController.php`

- **Vai trò:** sao lưu và phục hồi dữ liệu theo mục 3.1.4 của đề cương, làm ở GĐ8. Bản sao lưu là file `.sql` gồm `DROP TABLE`, `CREATE TABLE` và một câu `INSERT` cho mỗi dòng dữ liệu, cùng dạng với `database/bloomie.sql`, nên Import được bằng phpMyAdmin, HeidiSQL hay lệnh `mysql`. File nằm ở `storage/app/private/backups` (hằng `FOLDER`): thư mục này không mở được từ trình duyệt và không đưa lên Git.
- **Hàm chính:**
  - `index()`: `glob()` lấy mọi file `*.sql` trong thư mục, chỉ giữ tên hợp lệ với route (`preg_match('/^[A-Za-z0-9_-]+\.sql$/')`) để các nút đều dùng được, kèm dung lượng `filesize()` và thời điểm `filemtime()`; `usort()` đưa bản mới nhất lên đầu.
  - `store()`: `createBackup('bloomie')`, tên file dạng `bloomie-20261016-153000.sql`.
  - `upload(Request)`: `$request->validate()` ô `backup_file` `required|file|extensions:sql|max:20480` (tối đa 20MB) kèm câu lỗi tiếng Việt; đặt tên mới `tai-len-<ngày giờ>.sql` thay cho tên gốc (có thể chứa khoảng trắng, chữ có dấu) rồi `move()` vào thư mục sao lưu. File chỉ được thêm vào danh sách, muốn nạp dữ liệu phải bấm "Phục hồi" riêng.
  - `download(string $file)`: `response()->download()`.
  - `restore(string $file)`: file không có chữ `CREATE TABLE` thì từ chối; tạo trước bản an toàn `truoc-phuc-hoi-<ngày giờ>.sql` vì `DROP TABLE`, `CREATE TABLE` không hoàn tác được bằng transaction; đọc file từng dòng bằng `file()`, bỏ dòng trống và dòng chú thích `--` giữa các câu, gom tới dòng kết thúc bằng `;` thì chạy câu đó bằng `DB::unprepared()`. Câu nào lỗi thì dừng ngay, báo thứ tự câu lệnh và tên bản an toàn để quay lại.
  - `destroy(string $file)`: `unlink()`.
  - Hàm riêng `backupPath()`: đường dẫn đầy đủ của file, không có thì `abort_unless(file_exists(...), 404)`.
  - Hàm riêng `createBackup($prefix)`: ghi file bằng `fopen`, `fwrite`, `fclose` như bài ghi file của Lab 1; đặt `time_zone '+00:00'` cho kết nối để cột `TIMESTAMP` đọc ra theo giờ UTC; đầu file ghi `SET NAMES utf8mb4`, `SET time_zone`, `SET FOREIGN_KEY_CHECKS = 0` (tạo bảng, thêm dữ liệu theo thứ tự nào cũng được), cuối file bật lại bằng `= 1`; `SHOW TABLES` rồi với mỗi bảng: `DROP TABLE IF EXISTS`, kết quả `SHOW CREATE TABLE`, mỗi dòng một câu `INSERT` có đủ tên cột, giá trị bọc bằng `DB::getPdo()->quote()` (thêm dấu nháy, thoát ký tự đặc biệt), giá trị rỗng ghi `NULL`.
- **Gọi tới:** facade `DB`, `Str::limit()`, các hàm file của PHP (`glob`, `fopen`, `fwrite`, `file`, `unlink`), view `admin.backups.index`.
- **Dữ liệu:** thư mục `storage/app/private/backups`, bị bỏ qua nhờ `storage/app/private/.gitignore`. Route `{file}` chỉ nhận `[A-Za-z0-9_-]+\.sql` nên không thể chứa `../`. Phục hồi thay cả bảng `users`: file không có tài khoản quản trị đang dùng thì người đang dùng bị đăng xuất ở lần tải trang kế tiếp (trang sao lưu có cảnh báo).
- **Test:** không có test tự động: `SHOW TABLES`, `SHOW CREATE TABLE` là lệnh của MySQL, còn test chạy trên SQLite; kiểm tra tay trên trang `/admin/sao-luu`.
- **Luồng:** [20](09-doc-hieu-luong-hoat-dong.md#luong-20); lý do làm xem [`docs/12`](12-giai-doan-8-don-gian-hoa.md) mục 7, cách dùng xem mục "Sao lưu và phục hồi" của [`README.md`](../README.md).
- **TV:** TV4.

---

<a id="be-services"></a>
## 5. Service: `app/Services/`

Service chứa **nghiệp vụ** được nhiều controller dùng chung. Dự án chỉ giữ 2 service: giỏ hàng và đơn hàng. Đây là 2 nghiệp vụ gọi từ nhiều nơi, đơn hàng còn phải chạy trong transaction; các phần khác (lọc sản phẩm, thống kê, kiểm tra mã giảm giá, lưu ảnh, link QR) viết thẳng trong controller, model hoặc `app/helpers.php` để dễ giải thích. Service báo lỗi bằng `throw new Exception('câu tiếng Việt')`, controller bắt bằng `try/catch` rồi `back()->withErrors([...])`. Laravel tự tạo service khi controller khai báo nó trong constructor hoặc làm tham số hàm.

| File | Việc | Dùng ở | TV |
|---|---|---|---|
| [`CartService`](#be-cart-service) | Giỏ hàng trong session, mã đang áp, phí giao hàng | `CartController`, `CheckoutController`, `OrderService` | TV3 |
| [`OrderService`](#be-order-service) | Đặt hàng, hủy đơn, đổi trạng thái, xác nhận thanh toán | `CheckoutController`, `Client\OrderController`, `Admin\OrderController` | TV3, TV4 bổ sung |

<a id="be-cart-service"></a>
### `CartService.php`

- **Vai trò:** giỏ hàng lưu trong session. Session **chỉ** lưu `[id biến thể => số lượng]` (khóa `cart`) và mã giảm giá đang áp (khóa `cart_coupon`); giá, tên, ảnh luôn đọc lại từ CSDL vì giá có thể đã đổi và không bao giờ tin dữ liệu phía khách. Dùng session nên khách chưa đăng nhập vẫn mua được, khách bỏ giỏ không để lại dữ liệu rác trong CSDL; đăng nhập chỉ đổi mã session, giỏ giữ nguyên.
- **Hàm chính:**
  - Hằng `ITEMS_KEY` (`cart`), `COUPON_KEY` (`cart_coupon`); đọc, ghi bằng helper `session()`. Không có constructor.
  - `items()` (bỏ id, số lượng không hợp lệ), `count()` (`array_sum`), `couponCode()`.
  - `add()` (cộng dồn nếu biến thể đã có trong giỏ), `update()` (dòng không còn trong giỏ thì ném `Exception`), `remove(int $variantId)` (nhận id chứ không nhận model, để xóa được cả biến thể đã bị xóa khỏi CSDL), `clear()`. Thêm và sửa đều qua hàm riêng `ensureCanBuy()`: sản phẩm còn bán, còn hàng, không vượt tồn kho, không vượt giới hạn mỗi món; gặp điều kiện sai đầu tiên thì ném `Exception`. Đây là kiểm tra "mềm" để báo sớm; kiểm tra quyết định nằm ở `OrderService::place()`.
  - `applyCoupon($code)`: giỏ trống thì báo lỗi; tìm `Coupon::where('code', strtoupper($code))`, không có thì "Mã giảm giá không tồn tại."; `checkUsable($subtotal)` trả câu lý do thì ném `Exception` với câu đó; hợp lệ thì lưu **mã** vào session, không lưu số tiền giảm (tiền giảm tính lại mỗi lần theo tạm tính mới nhất). `removeCoupon()`.
  - `shippingFeeFor()`: tính trên tiền hàng **sau giảm**; từ `shop.free_ship_threshold` trở lên miễn phí, dưới thì `shop.shipping_fee`. `maxQuantityFor()`: nhỏ hơn giữa tồn kho và `shop.max_quantity_per_item`.
  - `summary()`: đọc lại biến thể kèm sản phẩm (`with('product')`, 2 truy vấn cho cả giỏ), đồng thời **dọn giỏ**: bỏ món đã bị xóa, ngừng bán, hết hàng; giảm số lượng vượt mức; kiểm lại mã đang áp bằng `checkUsable()` theo tạm tính mới, không còn dùng được thì bỏ mã. Mỗi thay đổi có một câu trong `notices` để khách biết vì sao giỏ khác đi. Trả mảng `lines`, `count`, `subtotal`, `coupon`, `coupon_label` (`Coupon::label()`), `discount`, `shipping_fee`, `total`, `free_shipping_remaining`, `free_shipping_progress`, `notices`.
  - Hàm riêng `saveItems()`: giỏ trống thì `clear()` luôn cả mã giảm giá.
- **Được gọi bởi:** `CartController`, `CheckoutController::index` (`summary`), `OrderService` (`items`, `couponCode`, `shippingFeeFor`, `clear`). Con số trên biểu tượng giỏ ở header không gọi service: `layouts/app` tính thẳng `array_sum(session('cart', []))`.
- **Gọi tới:** `ProductVariant` (`label()`, `isOutOfStock()`), `Product::finalPrice()`, `Coupon` (`checkUsable()`, `calculateDiscount()`, `label()`), `config('shop.*')`.
- **Dữ liệu:** session `cart`, `cart_coupon`.
- **Test:** `Client/CheckoutControllerTest` (giỏ dựng bằng `withSession(['cart' => [...]])`; đặt hàng xong session không còn `cart`).
- **Luồng:** [5](09-doc-hieu-luong-hoat-dong.md#luong-5), [6](09-doc-hieu-luong-hoat-dong.md#luong-6), [7](09-doc-hieu-luong-hoat-dong.md#luong-7).
- **TV:** TV3.

<a id="be-order-service"></a>
### `OrderService.php`

- **Vai trò:** mọi thao tác đổi **nhiều bảng cùng lúc** của đơn hàng (`orders`, `order_items`, tồn kho `product_variants.stock`, `coupons.used_count`). Đặt hàng và hủy đơn chạy trong `DB::transaction()`: hoặc lưu hết, hoặc không lưu gì. Lỗi ném ra bên trong transaction thì Laravel tự ROLLBACK rồi ném tiếp ra ngoài cho controller bắt.
- **Hàm chính:**
  - `__construct(private CartService $cart)`.
  - `place(User, array $shipping)`: chống đặt trùng trước: `findPlacedOrder()` tìm đơn của khách có cùng `checkout_token`, có rồi thì xóa giỏ và trả đơn đó; giỏ trống thì báo lỗi; trong `DB::transaction()`: khóa các dòng biến thể bằng `lockForUpdate()` (`SELECT ... FOR UPDATE`) theo thứ tự `orderBy('id')`, nên 2 khách cùng mua món cuối thì khách sau phải chờ và đọc được tồn kho đã trừ, khóa cùng thứ tự để tránh deadlock; có khóa rồi thì gọi lại `findPlacedOrder()` (request trùng mã chạy cùng lúc thấy đơn của request trước và trả đơn đó); hàm riêng `buildLines()` kiểm từng dòng với tồn kho đang khóa, gặp dòng sai **đầu tiên** thì ném lỗi (VD "Đầm thử nghiệm (M / Hồng phấn) chỉ còn 1 sản phẩm."), đồng thời chụp lại tên, size, màu, ảnh, giá cho `order_items`; cộng tạm tính; hàm riêng `lockCoupon()` khóa dòng mã rồi gọi lại `checkUsable()`; tạo đơn bằng `$user->orders()->create()` với `Order::generateCode()`, `checkout_token` và tiền do server tự tính; `$order->items()->create()` từng dòng, `decrement('stock')`; `increment('used_count')` của mã. `catch (UniqueConstraintViolationException)`: CSDL từ chối đơn thứ 2 cùng mã thì trả đơn đã có. Xong thì `CartService::clear()`.
  - `cancel(Order, string $reason, bool $byCustomer = false)`: trong transaction đọc lại đơn kèm `lockForUpdate()` (bấm "Hủy" 2 lần hoặc khách hủy đúng lúc quản trị viên xác nhận thì request sau phải chờ rồi thấy trạng thái mới, không hoàn kho 2 lần); khách chỉ hủy được đơn `pending` và chưa thanh toán, sai thì báo kèm hotline `config('shop.hotline')`; quản trị viên theo `canChangeTo('cancelled')`; gán `status`, `cancelled_reason` trực tiếp rồi `save()`; cộng lại tồn kho (bỏ qua dòng có biến thể đã bị xóa); trả 1 lượt mã (`decrement('used_count')` khi đang lớn hơn 0).
  - `changeStatus(Order, string $next, ?string $reason = null)`: hủy thì đi qua `cancel()` (lý do mặc định "Quản trị viên hủy đơn."); trạng thái khác thì trong `DB::transaction()` đọc lại đơn bằng `lockForUpdate()` (khách hủy đúng lúc admin xác nhận thì bên sau thấy trạng thái mới), kiểm `canChangeTo()`, sai thì ném "Không thể chuyển đơn từ “Chờ xác nhận” sang “Đang giao”." (tên trạng thái lấy từ `Order::STATUSES`); đơn chuyển khoản chưa nhận tiền (`waitingForTransfer()`) thì ném lỗi nhắc đối chiếu sao kê; chỉ đơn COD chuyển sang `completed` mới đặt `is_paid = true` vì shipper đã thu tiền.
  - `markPaid(Order)`: trong transaction đọc lại đơn bằng `lockForUpdate()`, từ chối đơn đã hủy hoặc đã thanh toán, còn lại đặt `is_paid = true`.
- **Được gọi bởi:** `CheckoutController::store` (`place`), `Client\OrderController::cancel` (`cancel`), `Admin\OrderController` (`changeStatus`, `markPaid`).
- **Gọi tới:** `CartService`, `ProductVariant`, `Order` (`generateCode()`, `canChangeTo()`, `waitingForTransfer()`, `statusLabel()`, `STATUSES`), `Coupon` (`checkUsable()`, `calculateDiscount()`), `config('shop.hotline')`.
- **Dữ liệu:** cột `orders.checkout_token` (UNIQUE, thêm ngày 13/12/2026) chống đặt trùng: nút "Đặt hàng" tự khóa khi bấm chỉ là lớp ngoài; bấm F5, đặt ở tab khác, hay 2 request tới cùng lúc đều mang cùng mã nên chỉ tạo 1 đơn và trừ kho 1 lần (đã thử trên MySQL bằng 2 server chạy song song).
- **Test:** `Client/CheckoutControllerTest` (`place`: trừ kho, xóa giỏ; vượt tồn kho thì không tạo đơn, không trừ kho), `Client/OrderControllerTest` (`cancel`: hoàn kho, trả lượt mã), `Admin/OrderControllerTest` (`changeStatus`: từ chối nhảy bước, từ chối quay lui). Khóa dòng `lockForUpdate()` không kiểm được trên SQLite của PHPUnit; phép thử 2 tiến trình trên MySQL ghi ở [`docs/04`](04-giai-doan-4-mua-hang.md) mục 8.
- **Luồng:** [7](09-doc-hieu-luong-hoat-dong.md#luong-7), [8](09-doc-hieu-luong-hoat-dong.md#luong-8), [17](09-doc-hieu-luong-hoat-dong.md#luong-17).
- **TV:** TV3 (`place`, `cancel`); TV4 bổ sung `changeStatus`, `markPaid` ở GĐ5. Ngày 13/12/2026 sửa lỗi nghiệp vụ: chống đặt trùng (TV3), chặn hủy đơn đã thanh toán (TV3), chặn giao đơn chuyển khoản chưa nhận tiền và khóa dòng khi đổi trạng thái (TV4).

---

<a id="be-models"></a>
## 6. Model, Policy

### 6.1 Model: `app/Models/`

Mỗi model ứng với một bảng; cột và khóa ngoại xem [`docs/01`](01-giai-doan-1-csdl.md) mục 7, sơ đồ ERD ở [`docs/00`](00-giai-doan-0-khoi-dong.md) mục 5. Các quy ước chung:

- **`$fillable`** liệt kê cột được gán hàng loạt bằng `create()`, `update()`. Cột trạng thái và quyền (`users.role`, `users.is_active`, `orders.status`, `orders.is_paid`, `orders.cancelled_reason`, `reviews.is_visible`, `contacts.is_read`, `coupons.used_count`) cố ý **không** có trong `$fillable`: chỉ code nghiệp vụ gán trực tiếp sau khi đã kiểm tra, form bị sửa cũng không đổi được (chặn mass assignment).
- **`casts()`** đổi kiểu khi đọc ra: tiền thành `integer`, cờ thành `boolean`, ngày của mã giảm giá thành đối tượng Carbon, `password` thành `hashed`. Cột trạng thái giữ dạng chuỗi (`'pending'`, `'admin'`, `'percent'`) và so sánh bằng `===`.
- Model chỉ gồm `$fillable`, `casts()`, quan hệ `hasMany`, `belongsTo` và **hàm thường**: gọi `$product->finalPrice()`, `$order->statusLabel()`, `Order::pendingCount()`. Điều kiện lọc viết thẳng trong controller bằng `where('is_active', true)`; truy vấn dùng ở nhiều nơi thì gom thành hàm tĩnh (`Category::menu()`, `Product::findInOrder()`).
- `$timestamps = false` ở 4 bảng không có cột `created_at`, `updated_at`: `product_images`, `product_variants`, `coupons`, `order_items`.
- Hầu hết controller, service, factory, seeder, test đều dùng model, nên trường "Được gọi bởi" chỉ ghi nơi dùng hàm **riêng** của model.
- Thành viên: model không có thẻ ở đầu file, do TV1 tạo ở GĐ1; phần bổ sung sau có thẻ ngay tại hàm (VD `Coupon::checkUsable()` của TV3).

| Model | Bảng | Quan hệ | Hằng, hàm riêng | Được gọi bởi |
|---|---|---|---|---|
| `User` | `users` | `orders()`, `reviews()` | `isAdmin()` (`role === 'admin'`); cast `password` = `hashed`; `$hidden` ẩn `password`, `remember_token` | `isAdmin()`: `EnsureUserIsAdmin`, `LoginController`, `Admin\UserController`, `partials/header`, `partials/mobile-menu`, `admin/users/show` |
| `Category` | `categories` | `parent()`, `children()` (tự tham chiếu, con sắp theo `sort_order` rồi tên), `products()` | `static menu()`: danh mục gốc kèm con, `with('children')` nên chỉ 2 câu truy vấn; `selfAndChildrenIds()`: id chính nó cộng id các con (hệ thống 2 cấp nên chỉ 1 tầng con); `imageUrl()` qua helper `image_url()` | `menu()`: `layouts/app` (menu), `HomeController`, `Client\ProductController`, `Admin\CategoryController`, `Admin\DashboardController`, `Admin\ProductController`; `selfAndChildrenIds()`: 2 `ProductController`; `imageUrl()`: `client/home`, `admin/categories` |
| `Product` | `products` | `category()`, `images()`, `variants()`, `reviews()`, `visibleReviews()` | Xem [khối riêng](#be-product-model) | Xem khối riêng |
| `ProductImage` | `product_images` | `product()` | `url()` qua `image_url()` | `client/products/show`, `admin/products/_form` |
| `ProductVariant` | `product_variants` | `product()`, `orderItems()` | Hằng `SIZES` (`S`, `M`, `L`, `XL`, `Free`, khớp ENUM của cột), `LOW_STOCK_THRESHOLD` (5); `isRunningLow()` (còn 1 tới 4), `isOutOfStock()`, `label()` ("M / Hồng phấn") | `SIZES`: 2 `ProductController` lọc size, `ProductVariantController`, `admin/products/_variants`; `LOW_STOCK_THRESHOLD`: `Admin\DashboardController`, `Admin\ProductController`; `label()`: `CartService`, `OrderService`, `CartController` |
| `Coupon` | `coupons` | `orders()` | Xem [khối riêng](#be-model-constants) | Xem khối riêng |
| `Order` | `orders` | `user()`, `items()`, `coupon()` | Xem [khối riêng](#be-model-constants) | Xem khối riêng |
| `OrderItem` | `order_items` | `order()`, `variant()` (có thể `null` nếu biến thể đã bị xóa) | Lưu **bản chụp** tên, size, màu, ảnh, giá lúc đặt; `lineTotal()`, `thumbnailUrl()` | View chi tiết đơn phía khách, quản trị, hóa đơn in |
| `Review` | `reviews` | `user()`, `product()` | Cast `user_id` integer để `ReviewPolicy` so sánh `===` đúng kiểu | `ReviewPolicy`, 2 `ReviewController` |
| `Contact` | `contacts` | không có | `static unreadCount()`: số tin chưa đọc | `admin/partials/sidebar` (số cạnh mục "Liên hệ") |

<a id="be-product-model"></a>
#### `Product.php`

- **Vai trò:** sản phẩm, model được dùng nhiều nhất phía khách.
- **Hàm chính:**
  - Hằng `NEW_ARRIVAL_DAYS` (30 ngày đầu được gắn nhãn NEW).
  - Quan hệ `images()` sắp theo `sort_order` rồi `id` (ảnh đứng đầu là ảnh đại diện); `variants()` sắp theo `size` rồi `color` (cột `size` kiểu ENUM nên MySQL sắp theo thứ tự khai báo S, M, L, XL, Free chứ không theo chữ cái); `visibleReviews()` = `reviews()->where('is_visible', true)`.
  - `static findInOrder(array $ids)`: lấy sản phẩm đang bán kèm `variants` bằng `whereIn`, `keyBy('id')`, rồi vòng lặp theo mảng id để trả `Collection` đúng thứ tự truyền vào (vì `whereIn` trả theo thứ tự trong bảng). Dùng cho "Bán chạy nhất" và "Bạn đã xem gần đây".
  - `isInStock()` (còn ít nhất 1 biến thể có hàng, cần nạp sẵn `variants`), `isOnSale()`, `finalPrice()` (giá khách thực trả: giá sale nếu đang giảm, ngược lại giá gốc), `discountPercent()` (qua helper `discount_percent()`), `isNew()`, `thumbnailUrl()` (qua helper `image_url()`).
- **Được gọi bởi:** `HomeController`, `Client\ProductController` (`findInOrder`, `visibleReviews`), `SearchController` (`finalPrice`, `thumbnailUrl`), `CartService`, `OrderService` (`finalPrice` khi tính tiền và chụp giá), `components/product-card` (`isOnSale`, `discountPercent`, `isNew`, `isInStock`, `thumbnailUrl`), `client/products/_variant-picker` (`isInStock`).
- **Gọi tới:** `Category`, `ProductImage`, `ProductVariant`, `Review`, helper `image_url()`, `discount_percent()`.
- **Test:** `Client/HomeControllerTest`, `Client/CheckoutControllerTest` (tạo sản phẩm bằng `ProductFactory`).
- **Luồng:** [1](09-doc-hieu-luong-hoat-dong.md#luong-1), [2](09-doc-hieu-luong-hoat-dong.md#luong-2), [4](09-doc-hieu-luong-hoat-dong.md#luong-4), [15](09-doc-hieu-luong-hoat-dong.md#luong-15).
- **TV:** TV1 tạo ở GĐ1; viết lại thành hàm thường ở GĐ8.

<a id="be-model-constants"></a>
#### Mảng hằng trong `Order` và `Coupon`

Giá trị cố định (trạng thái đơn, phương thức thanh toán, loại mã giảm giá) khai báo bằng **mảng hằng** ngay trong model: khóa của mảng chính là chuỗi lưu trong CSDL, giá trị là nhãn tiếng Việt và thông tin hiển thị. View và controller tra thẳng, VD `Order::STATUSES[$order->status]['label']`.

**`Order.php`**

- **Hằng:**
  - `STATUSES`: 5 trạng thái `pending` (Chờ xác nhận), `confirmed` (Đã xác nhận), `shipping` (Đang giao), `completed` (Hoàn thành), `cancelled` (Đã hủy); mỗi trạng thái có `label`, `badge` (class màu như `status-pending`, định nghĩa trong `public/css/app.css`, layout quản trị cũng nạp file này), `icon` (Bootstrap Icons cho timeline).
  - `FLOW`: 4 bước của timeline `pending`, `confirmed`, `shipping`, `completed`.
  - `NEXT_STATUSES`: **luồng chuyển trạng thái** của cả hệ thống: `pending` › `confirmed` hoặc `cancelled`; `confirmed` › `shipping` hoặc `cancelled`; `shipping` › `completed`; `completed`, `cancelled` là trạng thái cuối (mảng rỗng). Chỉ hủy được khi hàng chưa rời kho.
  - `PAYMENT_METHODS`: `cod`, `bank_transfer`, mỗi phương thức có `label`, `short` (cột bảng quản trị), `icon`, `description` (câu giải thích ở trang thanh toán).
- **Thuộc tính:** `$fillable` không có `status`, `is_paid`, `cancelled_reason` (có `checkout_token` vì `OrderService::place()` gán khi tạo đơn); `$attributes` đặt sẵn `status = 'pending'`, `is_paid = false` để đơn vừa `create()` có ngay trạng thái mà không phải đọc lại CSDL; cast `user_id` integer để `OrderPolicy` so sánh `===` đúng kiểu, tiền integer, `is_paid` boolean.
- **Hàm:** `statusLabel()`, `paymentLabel()`; `canChangeTo($status)`: `in_array()` trong `NEXT_STATUSES`, kiểm tra luồng ở **server** nên sửa HTML để gửi trạng thái sai cũng bị chặn; `needsTransfer()`: chọn chuyển khoản, chưa thanh toán, chưa hủy, chưa hoàn thành; `waitingForTransfer()`: chọn chuyển khoản mà chưa thanh toán, khi đó không được xác nhận, giao, hoàn thành; `needsRefund()`: đã hủy mà `is_paid` vẫn bật, tức shop phải hoàn tiền; `qrUrl()`: ghép link ảnh `https://img.vietqr.io/image/{bank.id}-{bank.account}-{qr_template}.png?amount=<tổng tiền>&addInfo=<mã đơn>&accountName=<tên chủ tài khoản>` (tên qua `rawurlencode()`), ảnh do VietQR tạo nên không cần cài thư viện sinh QR, app ngân hàng nào cũng quét được; `static pendingCount()`; `static generateCode()`: `'BL'.date('ymd').strtoupper(Str::random(5))`, VD `BL261016K7Q2M`, lặp `do...while` trong trường hợp hiếm mã đã có.
- **Được gọi bởi:** `STATUSES`: 2 `OrderController`, `OrderService`, view đơn hàng phía khách và quản trị, `admin/users/show`, `components/status-badge`; `FLOW`: `client/account/orders/_timeline`; `NEXT_STATUSES`: `admin/orders/show` (chỉ hiện nút của bước kế tiếp hợp lệ); `PAYMENT_METHODS`: `CheckoutController`, `Admin\OrderController`, `client/checkout/index`, view danh sách đơn; `canChangeTo()`: `OrderService`; `statusLabel()`: `OrderService`, `Admin\OrderController`, `admin/orders/print`; `paymentLabel()`: trang thành công, chi tiết đơn, hóa đơn in; `needsTransfer()`: `client/checkout/success`, `client/account/orders/show`; `waitingForTransfer()`: `OrderService::changeStatus()`, `admin/orders/show`; `needsRefund()`: `Admin\OrderController::updateStatus`, `admin/orders/show`, `client/account/orders/show`; `qrUrl()`: `client/checkout/_vietqr`; `pendingCount()`: `Admin\DashboardController`, `admin/partials/sidebar`; `generateCode()`: `OrderService`, `OrderFactory`, `OrderSeeder`.
- **Dữ liệu:** `config('shop.bank.id')`, `bank.account`, `bank.name`, `bank.qr_template` cho `qrUrl()`.

**`Coupon.php`**

- **Hằng:** `TYPES`: `percent` (Giảm theo phần trăm), `fixed` (Giảm số tiền cố định); ô chọn loại mã trong `admin/coupons/_form` lấy từ mảng này.
- **Thuộc tính:** `$fillable` không có `used_count` (chỉ `OrderService` tăng, giảm bằng `increment()`, `decrement()`); `$timestamps = false`; cast `starts_at`, `expires_at` thành `datetime`.
- **Hàm:**
  - `checkUsable(int $subtotal): ?string` (TV3): trả `null` nếu dùng được, ngược lại trả câu lý do tiếng Việt, kiểm theo thứ tự: ngừng áp dụng › chưa tới ngày bắt đầu › đã hết hạn › hết lượt (`hasUsesLeft()`) › chưa đủ giá trị đơn tối thiểu (kèm số tiền cần mua thêm). "Mã có tồn tại" do nơi gọi kiểm trước. Dùng ở 2 thời điểm: lúc bấm "Áp dụng" (`CartService`) và lúc bấm "Đặt hàng" (`OrderService` kiểm lại trong transaction, vì mã có thể vừa hết lượt).
  - `label()`: câu mô tả như "Giảm 10%, tối đa 100.000₫, đơn từ 300.000₫".
  - `calculateDiscount(int $subtotal)`: chỉ tính, gọi sau khi `checkUsable()` trả `null`; mã phần trăm dùng `intdiv()` và trần `max_discount`; không bao giờ giảm nhiều hơn tiền hàng.
  - `hasUsesLeft()`: `max_uses` để trống (không giới hạn) hoặc `used_count < max_uses`.
- **Được gọi bởi:** `CartService` (`checkUsable`, `calculateDiscount`, `label`), `OrderService` (`checkUsable`, `calculateDiscount`), `admin/coupons/index` (`hasUsesLeft`), `admin/coupons/_form` (`TYPES`).

**Test:** `Client/CheckoutControllerTest`, `Client/OrderControllerTest`, `Admin/OrderControllerTest` (câu lỗi "Không thể chuyển đơn từ “Hoàn thành” sang “Chờ xác nhận”." ghép từ `STATUSES`). **Luồng:** [6](09-doc-hieu-luong-hoat-dong.md#luong-6), [7](09-doc-hieu-luong-hoat-dong.md#luong-7), [8](09-doc-hieu-luong-hoat-dong.md#luong-8), [17](09-doc-hieu-luong-hoat-dong.md#luong-17). **TV:** TV1 tạo model ở GĐ1; phần nghiệp vụ mua hàng (`checkUsable()`, `label()`, `calculateDiscount()`, `needsTransfer()`, `qrUrl()`) thuộc TV3; `NEXT_STATUSES`, `pendingCount()` phục vụ trang quản trị của TV4.

<a id="be-policies"></a>
### 6.2 Policy: `app/Policies/`

Policy trả lời câu hỏi "**người này** có được làm việc này với **bản ghi này** không", mỗi hàm trả `true` hoặc `false`. Laravel tự tìm policy theo tên model (`Order` › `OrderPolicy`), không cần đăng ký. Gọi trong controller bằng `abort_unless($request->user()->can('view', $order), 403)`, trong Blade bằng `@can`. Khác middleware `admin` (chặn cả một khu vực theo vai trò), policy xét từng bản ghi.

#### `OrderPolicy.php`

- **Vai trò:** quyền của **khách** với đơn hàng. Quản trị viên xem đơn qua `/admin`, không đi qua policy này.
- **Hàm chính:** `view()`: `$order->user_id === $user->id`; `cancel()`: đúng chủ đơn, `$order->status === 'pending'` và chưa thanh toán (`! $order->is_paid`); đơn đã chuyển khoản thì khách gọi hotline để nhân viên hủy và hoàn tiền.
- **Được gọi bởi:** `CheckoutController::success`, `Client\OrderController::show` (`can('view', $order)`), `Client\OrderController::cancel` (`can('cancel', $order)`); `@can('cancel', $order)` trong `client/account/orders/show` để chỉ hiện form hủy khi được phép.
- **Test:** `Client/OrderControllerTest::test_cancelling_pending_order_restores_stock_and_coupon_usage` (chủ đơn hủy được đơn chờ xác nhận).
- **Luồng:** [7](09-doc-hieu-luong-hoat-dong.md#luong-7), [8](09-doc-hieu-luong-hoat-dong.md#luong-8).
- **TV:** TV1.

#### `ReviewPolicy.php`

- **Vai trò:** quyền viết và sửa đánh giá. Chỉ khách đã thật sự nhận hàng mới được đánh giá, chặn đánh giá ảo.
- **Hàm chính:** `create(User, Product)`: chưa đánh giá sản phẩm này (`Review::where(...)->exists()`) **và** có đơn hoàn thành chứa một biến thể của sản phẩm (`DB::table('orders')` JOIN `order_items`, `product_variants`, rồi `exists()`); `update(User, Review)`: `$review->user_id === $user->id`.
- **Được gọi bởi:** `Client\ReviewController::store`, `update` (`abort_unless(..., 403)`), `Client\ProductController::show` (biến `$canReview` quyết định có hiện form viết đánh giá hay không).
- **Gọi tới:** `Review`, facade `DB`.
- **Test:** không có test tự động; kiểm tra tay theo Luồng 10.
- **Luồng:** [10](09-doc-hieu-luong-hoat-dong.md#luong-10).
- **TV:** TV3.

---

## 7. Provider, helpers, config

<a id="be-provider"></a>
### `app/Providers/AppServiceProvider.php`

- **Vai trò:** cài đặt chung chạy một lần mỗi request, trước khi vào controller.
- **Hàm chính:**
  - `register()`: để trống (mặc định).
  - `boot()`: chỉ một dòng `Paginator::useBootstrapFive()`: link phân trang dùng class của Bootstrap 5, mặc định Laravel dùng Tailwind.
- **Được gọi bởi:** `bootstrap/providers.php`.
- **Gọi tới:** `Illuminate\Pagination\Paginator`.
- **Dữ liệu:** provider không cấp dữ liệu cho view; mỗi layout tự lấy bằng khối `@php` ngay trong view. `layouts/app` gọi `Category::menu()` cho menu và tính số trên biểu tượng giỏ bằng `array_sum(session('cart', []))`; `admin/partials/sidebar` gọi `Order::pendingCount()`, `Contact::unreadCount()` cho 2 con số cạnh menu.
- **Test:** không có test riêng.
- **Luồng:** 0.
- **TV:** TV1.

<a id="be-helpers"></a>
### `app/helpers.php`

- **Vai trò:** các hàm dùng chung gọi được ở mọi nơi (controller, model, Blade). Nạp tự động nhờ khai báo `autoload.files` trong `composer.json`; mỗi hàm bọc trong `function_exists()` để không lỗi "Cannot redeclare" khi file lỡ bị nạp 2 lần.
- **Hàm chính:**

  | Hàm | Làm gì | Dùng ở |
  |---|---|---|
  | `format_vnd($amount, $withSymbol = true)` | `350000` thành `350.000₫` bằng `number_format()` | Hầu hết view có giá, `Coupon::checkUsable()`, `Coupon::label()`, `SearchController` |
  | `discount_percent($price, $salePrice)` | Phần trăm giảm làm tròn, không âm, cho badge "-30%" | `Product::discountPercent()`, `components/price` |
  | `image_url($path)` | Đổi giá trị cột ảnh thành URL: trống thì ảnh `images/placeholder.svg`; bắt đầu bằng `http` (ảnh mẫu picsum) thì giữ nguyên; còn lại là file trong `public/` nên `asset($path)` | `Category::imageUrl()`, `Product::thumbnailUrl()`, `ProductImage::url()`, `OrderItem::thumbnailUrl()`, `admin/dashboard` |
  | `upload_image($file, $folder)` | Lưu ảnh tải lên giống bài tải file của Lab 1: tên mới `time().'_'.Str::random(6).'.'.$file->extension()` (đuôi theo **nội dung** file, không tin tên gốc), `$file->move(public_path($folder), $tenFile)`, trả `uploads/.../tên file` để ghi vào CSDL | `Admin\CategoryController`, `Admin\ProductController` |
  | `delete_uploaded_image($path)` | Chỉ xóa đường dẫn bắt đầu bằng `uploads/` và file có thật (`unlink`), nên link picsum hay ảnh `images/...` của giao diện không bao giờ bị xóa nhầm | `Admin\CategoryController`, `Admin\ProductController` |
  | `unique_slug($table, $name, $ignoreId = null)` | `Str::slug($name)`, VD "Áo sơ mi" thành `ao-so-mi`; đã có dòng **khác** dùng slug này (`DB::table($table)`, bỏ qua `$ignoreId`) thì thêm `'-'.time()` | `Admin\CategoryController`, `Admin\ProductController` |
  | `brand_image($publicPath, $seed, $w, $h)` | Ảnh trang trí: có file thật trong `public/` thì dùng, chưa có thì ảnh picsum theo hạt giống cố định | `client/home`, `auth/login`, `auth/register`, `client/pages/about`, `errors/layout` |
  | `versioned_asset($path)` | URL CSS, JS kèm `?v=<thời điểm sửa file>` để trình duyệt không dùng bản cũ trong cache (dự án không dùng Vite) | `layouts/app`, `layouts/admin`, `errors/layout`, `admin/orders/print`, `client/products/show` (nạp `cart.js`) |
  | `active_class($routePatterns, $class = 'active')` | Trả class khi tên route hiện tại khớp mẫu (VD `admin.products.*`), để tô đậm menu đang mở | `partials/header`, `partials/account-nav`, `admin/partials/sidebar` |

- **Test:** gián tiếp: `Client/CheckoutControllerTest`, `Client/HomeControllerTest` mở trang có giá và ảnh.
- **TV:** TV1; TV4 thêm `upload_image()`, `unique_slug()`, `delete_uploaded_image()` ở GĐ8.

<a id="be-config"></a>
### `config/`

| File | Nội dung | Dự án đã sửa gì | TV |
|---|---|---|---|
| [`shop.php`](#be-config-shop) | Thông tin cửa hàng | File riêng của dự án | TV1; TV2, TV3 bổ sung |
| [`home.php`](#be-config-home) | Nội dung tĩnh trang chủ | File riêng của dự án | TV2 |
| `app.php` | Tên ứng dụng, môi trường, ngôn ngữ, múi giờ | `timezone` đổi thành `Asia/Ho_Chi_Minh` để giờ đơn hàng đúng giờ Việt Nam (Laravel 13 không đọc `APP_TIMEZONE` từ `.env`). Ngôn ngữ `vi`, dữ liệu giả `vi_VN` đặt trong `.env` | TV1 |
| `auth.php` | Cách đăng nhập: guard `web` dùng session, lấy user từ model `User` | Giữ mặc định | Mặc định |
| `database.php` | Kết nối CSDL | Giữ mặc định; `.env` chọn `mysql`, CSDL `websitethoitrang` | Mặc định |
| `session.php` | Phiên làm việc | Giữ mặc định; `.env` chọn lưu file | Mặc định |
| `cache.php`, `queue.php` | Bộ nhớ đệm, hàng đợi | Giữ mặc định; `.env` chọn cache file, hàng đợi `sync` (chạy ngay, không cần worker) | Mặc định |
| `filesystems.php` | Ổ lưu file của Laravel | Giữ mặc định; dự án không dùng: ảnh tải lên lưu thẳng vào `public/uploads` bằng `move()`, bản sao lưu ghi bằng hàm file của PHP | Mặc định |
| `logging.php`, `mail.php`, `services.php` | Ghi log, gửi mail, khóa dịch vụ ngoài | Giữ mặc định; `.env` chọn mail `log` (chỉ ghi vào log, không gửi thật) | Mặc định |

Các file "giữ mặc định" giống bản do Laravel tạo khi khởi tạo dự án; giá trị thay đổi đều đặt trong `.env`, mẫu xem `.env.example`.

<a id="be-config-shop"></a>
#### `config/shop.php`

- **Vai trò:** mọi thông tin cửa hàng ở một chỗ. Code luôn gọi `config('shop.x')` chứ không gọi `env()` thẳng: sau khi chạy `php artisan config:cache`, `env()` ngoài thư mục `config` trả `null`.
- **Dữ liệu:**

  | Khóa | Lấy từ `.env` | Dùng ở |
  |---|---|---|
  | `name`, `slogan`, `hotline`, `email`, `address` | `APP_NAME`, `SHOP_HOTLINE`, `SHOP_EMAIL`, `SHOP_ADDRESS` (`slogan` viết thẳng) | Hai layout, footer, trang liên hệ, trang lỗi, hóa đơn in, chi tiết đơn của khách, `OrderService` (hotline trong câu báo lỗi hủy đơn) |
  | `free_ship_threshold`, `shipping_fee` | `SHOP_FREE_SHIP_THRESHOLD` (499.000₫), `SHOP_SHIPPING_FEE` (30.000₫) | `CartService`, trang chi tiết sản phẩm, `OrderFactory`, `OrderSeeder`, `CouponSeeder` (mã FREESHIP giảm đúng phí giao hàng) |
  | `per_page` | không | `Client\ProductController` (12 sản phẩm mỗi trang) |
  | `max_quantity_per_item` | không | `AddToCartRequest`, `UpdateCartItemRequest`, `CartService`, `client/products/_variant-picker` (10) |
  | `announcements` | không | `partials/announcement-bar` |
  | `size_chart` | không | `partials/size-table` (trang hướng dẫn chọn size và tab bảng size ở trang chi tiết) |
  | `team` | không | `PageController::about` |
  | `socials` | `SHOP_INSTAGRAM`, `SHOP_FACEBOOK`, `SHOP_TIKTOK` | `partials/footer`, `client/home` |
  | `bank.id`, `bank.account`, `bank.name`, `bank.qr_template` | `SHOP_BANK_ID`, `SHOP_BANK_ACCOUNT`, `SHOP_BANK_NAME` (`qr_template` = `compact2` viết thẳng) | `Order::qrUrl()`, `client/checkout/_vietqr` |

- **TV:** TV1 tạo ở GĐ0 (gom mọi biến `SHOP_*` của `.env`); TV3 thêm `max_quantity_per_item`; TV2 thêm `size_chart`, `team`. Chuỗi `[TV1]`...`[TV4]` trong mảng `team` là dữ liệu giữ chỗ để nhóm thay bằng tên thật, không phải thẻ thành viên.
- **Luồng:** [5](09-doc-hieu-luong-hoat-dong.md#luong-5), [6](09-doc-hieu-luong-hoat-dong.md#luong-6), [7](09-doc-hieu-luong-hoat-dong.md#luong-7), [11](09-doc-hieu-luong-hoat-dong.md#luong-11).

<a id="be-config-home"></a>
#### `config/home.php`

- **Vai trò:** nội dung tĩnh của trang chủ, đổi mà không phải sửa view.
- **Dữ liệu:** `hero_slides` (ảnh, hạt giống picsum, chú thích); `lookbook` (mỗi bộ phối đồ có `title`, `caption`, `image`, `seed` và `products` là danh sách **slug** các món trong bộ, hiện thành link dưới ảnh); `instagram` (ảnh, hạt giống, tên tài khoản); `popular_searches` (từ khóa gợi ý trong dropdown tìm kiếm của header). Ảnh đi qua helper `brand_image()`: đặt file thật vào `public/images/...` đúng tên là trang tự dùng ảnh thật.
- **Được gọi bởi:** `HomeController::index` (`hero_slides`, `lookbook` qua hàm riêng `lookbook()`, `instagram`), `partials/header` (`popular_searches`).
- **Luồng:** [1](09-doc-hieu-luong-hoat-dong.md#luong-1), [3](09-doc-hieu-luong-hoat-dong.md#luong-3).
- **TV:** TV2.

---

<a id="be-database"></a>
## 8. `database/`: file dữ liệu, migration, factory, seeder

Dữ liệu mẫu **chính thức** của nhóm là file `database/bloomie.sql`: mỗi máy tạo CSDL `websitethoitrang` rồi Import file này. Migration, factory, seeder vẫn giữ để chạy `php artisan migrate:fresh --seed` theo Lab 6, nhưng lệnh này xóa sạch mọi bảng rồi tạo lại nên chỉ chạy trên **CSDL thử**. Chi tiết lệnh này chạy gì xem [Luồng 20](09-doc-hieu-luong-hoat-dong.md#luong-20). Toàn bộ thư mục do TV1 làm: migration, factory ở GĐ1; seeder viết lại theo kiểu Lab 6 và file `bloomie.sql` ở GĐ8.

<a id="be-bloomie-sql"></a>
### 8.1 File dữ liệu `database/bloomie.sql`

- **Vai trò:** bản chụp toàn bộ CSDL mẫu để cả nhóm và giảng viên có cùng một bộ dữ liệu, không phụ thuộc số ngẫu nhiên của seeder.
- **Nội dung:** xuất bằng `mysqldump` từ MySQL 8.4 ngày 16/10/2026, bảng mã utf8mb4; đầu file có chú thích tiếng Việt về cách nạp. Cập nhật ngày 13/12/2026: bảng `orders` thêm cột `checkout_token`, bảng `migrations` thêm dòng 14. Gồm 19 bảng (kể cả bảng `migrations`, nên không cần chạy `php artisan migrate`), mỗi bảng có `DROP TABLE IF EXISTS` rồi `CREATE TABLE` và `INSERT`. Không có `CREATE DATABASE`, `USE`: dữ liệu vào đúng CSDL đang chọn.
- **Dữ liệu:** 11 tài khoản (`admin@bloomie.test`, `khach@bloomie.test` và 9 khách khác, mật khẩu đều là `12345678`), 34 danh mục (9 gốc, 25 con), 58 sản phẩm, 334 biến thể, 174 ảnh, 39 đơn hàng (26 hoàn thành, 7 đã hủy, 3 chờ xác nhận, 1 đã xác nhận, 2 đang giao) với 72 dòng đơn, 25 đánh giá, 28 lượt yêu thích, 3 mã giảm giá, 6 tin liên hệ. Ngày tháng cố định theo ngày xuất file (đơn mới nhất ngày 03/12/2026).
- **Cách nạp:** Import bằng phpMyAdmin, Adminer, HeidiSQL, hoặc lệnh `mysql -u root --default-character-set=utf8mb4 websitethoitrang -e "source database/bloomie.sql"`. Khi đã đăng nhập quản trị, cũng có thể tải file lên ở trang `/admin/sao-luu` rồi bấm "Phục hồi" ([`BackupController`](#be-admin-backup-controller)).
- **TV:** TV1, GĐ8.

### 8.2 Migration: `database/migrations/`

Mỗi file có hàm `up()` tạo bảng và `down()` xóa bảng. Laravel chạy theo **thứ tự tên file**, nên file được đánh số để bảng được tham chiếu tạo trước bảng chứa khóa ngoại. Cột, kiểu, khóa ngoại của từng bảng xem [`docs/01`](01-giai-doan-1-csdl.md) mục 7; ở đây chỉ ghi điểm cần nhớ.

| File | Bảng | Điểm cần nhớ |
|---|---|---|
| `0001_01_01_000000_create_users_table.php` | `users`, `password_reset_tokens`, `sessions` | File mặc định đã sửa: thêm `phone`, `address`, `role` (ENUM `customer`, `admin`, mặc định `customer`), `is_active` (mặc định `true`); bỏ `email_verified_at` |
| `0001_01_01_000001_create_cache_table.php` | `cache`, `cache_locks` | Mặc định của Laravel, giữ nguyên |
| `0001_01_01_000002_create_jobs_table.php` | `jobs`, `job_batches`, `failed_jobs` | Mặc định của Laravel, giữ nguyên (dự án chạy hàng đợi `sync`) |
| `2026_10_14_000001_create_categories_table.php` | `categories` | `slug` duy nhất; `parent_id` tự trỏ về chính bảng, `RESTRICT`: còn danh mục con thì không xóa được cha |
| `..._000002_create_products_table.php` | `products` | `category_id` `RESTRICT`; `slug` duy nhất; giá `DECIMAL(12,0)` (tiền đồng, không phần lẻ); `thumbnail` lưu sẵn ảnh đại diện để trang danh sách khỏi phải JOIN bảng ảnh; chỉ mục `(is_active, created_at)` cho trang danh sách |
| `..._000003_create_product_images_table.php` | `product_images` | `CASCADE` theo sản phẩm; không có cột thời gian |
| `..._000004_create_product_variants_table.php` | `product_variants` | `CASCADE` theo sản phẩm; `unique(product_id, size, color)`; `size` là ENUM S, M, L, XL, Free; `sku` duy nhất |
| `..._000005_create_wishlists_table.php` | `wishlists` | Bảng trung gian nhiều-nhiều, khóa chính ghép `(user_id, product_id)`, `CASCADE` theo cả khách và sản phẩm |
| `..._000006_create_coupons_table.php` | `coupons` | `code` duy nhất; `type` là ENUM `percent`, `fixed`; `used_count` đếm lượt đã dùng |
| `..._000007_create_orders_table.php` | `orders` | `user_id` `RESTRICT` (không xóa được khách đã có đơn); `coupon_id` `SET NULL`; `code` duy nhất; `payment_method`, `status` là ENUM |
| `..._000008_create_order_items_table.php` | `order_items` | `CASCADE` theo đơn; `product_variant_id` `SET NULL` để giữ lịch sử khi xóa sản phẩm; cột chụp lại tên, size, màu, ảnh, giá |
| `..._000009_create_reviews_table.php` | `reviews` | `unique(user_id, product_id)`: mỗi khách một đánh giá cho một sản phẩm; `is_visible` mặc định `true` |
| `..._000010_create_contacts_table.php` | `contacts` | Tin nhắn liên hệ, `is_read` mặc định `false` |
| `2026_12_13_085522_add_checkout_token_to_orders_table.php` | `orders` | Thêm ngày 13/12/2026: cột `checkout_token` varchar(40), cho phép `NULL` (đơn cũ để trống), `UNIQUE` để CSDL không cho 2 đơn cùng mã chống đặt trùng; `down()` bỏ chỉ mục rồi bỏ cột |

### 8.3 Factory: `database/factories/`

Factory sinh dữ liệu giả cho test và seeder, gọi bằng `Model::factory()`. **State** là biến thể có tên của dữ liệu giả, VD `Order::factory()->completed()->create()`. Khóa ngoại trong `definition()` khai báo bằng factory khác (VD `'product_id' => Product::factory()`), nên tạo một dòng đơn là tự có đủ đơn, khách, sản phẩm, danh mục. Dữ liệu tiếng Việt nhờ `APP_FAKER_LOCALE=vi_VN` và các mảng tên riêng trong `UserFactory`.

| Factory | State | Ghi chú |
|---|---|---|
| `UserFactory` | `admin()` | Khách hàng nữ người Việt: họ, tên, đường phố ghép từ 3 mảng hằng `LAST_NAMES`, `GIVEN_NAMES`, `STREETS`; mật khẩu `12345678` (cast `hashed` tự băm) |
| `CategoryFactory` | không có | Tên "Danh mục N", slug bằng `Str::slug()` |
| `ProductFactory` | không có | Slug kèm số ngẫu nhiên để không trùng; ảnh đại diện là link picsum |
| `ProductImageFactory` | không có | Link picsum |
| `ProductVariantFactory` | không có | Cặp size và màu không trùng (`fake()->unique()`), mã màu lấy từ hằng `COLOR_HEX` |
| `CouponFactory` | không có | Mã `BL` + 4 chữ số; mặc định giảm 10%, tối đa 100.000₫, 100 lượt, đang trong hạn |
| `OrderFactory` | `completed()` | Mã qua `Order::generateCode()`; phí giao hàng theo `config('shop.*')`; `completed()` đặt `status = completed`, `is_paid = true` |
| `OrderItemFactory` | `forVariant($variant, $quantity = 1)` | Chụp tên, size, màu, ảnh, giá từ biến thể như khi đặt hàng thật |
| `ReviewFactory` | không có | 4 hoặc 5 sao, nhận xét chọn trong 3 câu mẫu |
| `ContactFactory` | không có | Email không trùng |

**Được gọi bởi:** 8 test (`User`, `Product`, `ProductVariant`, `Order`, `OrderItem`, `Coupon`), `UserSeeder` (9 khách ngẫu nhiên), `ContactSeeder`.

### 8.4 Seeder: `database/seeders/`

Viết theo kiểu Lab 6: `Model::create([...])` với mảng dữ liệu viết tay, vòng `foreach`, `rand()`; cột không có trong `$fillable` (`role`, `status`, `is_paid`, `is_visible`, `created_at`...) thì gán trực tiếp rồi `save()`. Ảnh mẫu là link picsum theo hạt giống cố định. Theo đúng thứ tự `DatabaseSeeder` gọi:

| File | Tạo gì | Gọi tới |
|---|---|---|
| `DatabaseSeeder.php` | Gọi 8 seeder dưới đây bằng `$this->call([...])`; thứ tự quan trọng vì bảng được tham chiếu (`users`, `categories`, `products`) phải có dữ liệu trước | 8 seeder |
| `UserSeeder.php` | `admin@bloomie.test` (gán `role = 'admin'` rồi `save()`), khách demo `khach@bloomie.test` và 9 khách ngẫu nhiên; mật khẩu đều là `12345678` | `User::create()`, `User::factory()` |
| `CategorySeeder.php` | 8 danh mục gốc (Áo, Váy/Đầm, Quần, Chân váy, Set đồ, Áo khoác, Phụ kiện, Đồ ngủ) và các danh mục con trong hằng `CATEGORIES`; slug viết tay vì `Str::slug('Váy/Đầm')` ra `vaydam` | `Category::create()` |
| `ProductSeeder.php` | 40 sản phẩm viết tay trong hằng `CATALOG`, bảng màu `COLORS`; hàng mới về tạo trong 20 ngày gần đây, hàng cũ 200 tới 240 ngày trước; sản phẩm nổi bật 4 ảnh, sản phẩm thường 3 ảnh; mỗi cặp size và màu một biến thể, SKU dạng `BL001-M-HONGPHAN`; tồn kho ngẫu nhiên khoảng 4% hết hàng, 8% sắp hết | `Product::create()`, `ProductImage::create()`, `ProductVariant::create()` |
| `CouponSeeder.php` | `BLOOMIE10` (giảm 10%, tối đa 100.000₫, đơn từ 300.000₫), `FREESHIP` (giảm đúng phí giao hàng, đơn từ 199.000₫), `SUMMER50K` (giảm 50.000₫ cho đơn từ 599.000₫, 50 lượt); dùng được từ 7 tháng trước tới 3 tháng sau ngày chạy lệnh | `Coupon::create()`, `config('shop.shipping_fee')` |
| `OrderSeeder.php` | 39 đơn: khách demo có 5 đơn đủ trạng thái để trình diễn; 4 đơn mới chờ quản trị xử lý; mỗi tháng trong 6 tháng gần nhất 4 đơn hoàn thành và 1 đơn hủy cho biểu đồ doanh thu. Tiền tính giống `OrderService` (chưa dùng mã giảm giá); khoảng 2 phần 3 đơn COD | `Order::generateCode()`, `OrderItem::create()` |
| `ReviewSeeder.php` | Đánh giá chỉ cho sản phẩm trong đơn hoàn thành (khoảng 60% khách viết), mỗi khách một đánh giá cho một sản phẩm; 2 bình luận spam để ở trạng thái ẩn; chừa đơn hoàn thành mới nhất của khách demo để còn thử viết đánh giá | `new Review([...])`, `save()` |
| `WishlistSeeder.php` | Khách demo có 5 sản phẩm yêu thích, khách khác 0 tới 4; `shuffle()` danh sách id để không trùng | `DB::table('wishlists')->insert()` |
| `ContactSeeder.php` | 6 tin liên hệ trong hằng `MESSAGES`: 3 tin cũ đã đọc, 3 tin mới chưa đọc (để số "tin mới" ở menu quản trị có số liệu) | `Contact::factory()` |

`database/.gitignore` bỏ qua file `*.sqlite*`; dự án dùng MySQL, còn test dùng SQLite trong bộ nhớ nên không sinh file.

**Test:** gián tiếp: 8 test dùng factory; seeder kiểm tra tay bằng `migrate:fresh --seed` trên CSDL thử. **Luồng:** [20](09-doc-hieu-luong-hoat-dong.md#luong-20). **TV:** TV1.

---

<a id="be-lang"></a>
## 9. `lang/`

Laravel đọc câu thông báo theo `APP_LOCALE=vi` trong `.env`. Toàn bộ do TV1 làm ở GĐ2.

| File | Nội dung | Dùng ở |
|---|---|---|
| `lang/vi/validation.php` | Câu lỗi tiếng Việt cho mọi rule (`required`, `email`, `unique`, `current_password`...); mục `custom` cho 3 câu riêng (`phone.regex`, `email.unique`, `password.different`); mục `attributes` đổi tên trường thành tiếng Việt (`phone` thành "số điện thoại") | Mọi Form Request không tự khai báo câu trong `messages()`, các lệnh `$request->validate()` trong controller |
| `lang/vi/auth.php` | `failed` (sai email hoặc mật khẩu), `inactive` (tài khoản bị khóa); `password`, `throttle` là câu có sẵn để đủ bộ | `LoginController` (`failed`, `inactive`), `EnsureUserIsActive` (`inactive`) |
| `lang/vi/pagination.php` | Chữ "Trước", "Sau" của nút phân trang | View phân trang Bootstrap 5 của Laravel |
| `lang/vi/passwords.php` | Câu cho chức năng đặt lại mật khẩu; dự án **chưa** có chức năng quên mật khẩu, file để sẵn cho đủ bộ | Chưa dùng |
| `lang/vi.json` | Dịch các chữ tiếng Anh trong view phân trang mặc định ("Showing", "to", "of", "results", "Pagination Navigation") | View phân trang của Laravel |

---

<a id="be-tests"></a>
## 10. `tests/`

Bộ test chỉ gồm **8 test của đề bài**, nằm trong 5 file thuộc bộ `Feature`; nhóm không thêm test khi chưa có yêu cầu. Cách chạy, cấu hình SQLite và giới hạn của bộ test xem [Luồng 21](09-doc-hieu-luong-hoat-dong.md#luong-21). Chạy bằng `php artisan test`. Mỗi file có thẻ thành viên ở chú thích đầu file và dùng trait `RefreshDatabase` (mỗi test chạy migration trên SQLite trong bộ nhớ, xong thì xóa sạch). `tests/TestCase.php` là lớp cha mặc định của Laravel, đang để trống.

| File test | Kiểm tra class | Test và kịch bản | TV |
|---|---|---|---|
| `Client/HomeControllerTest` | `HomeController` | `test_home_page_returns_200_and_lists_new_arrivals`: trang chủ trả 200, có tên và link của sản phẩm vừa tạo | TV2 |
| `Client/CheckoutControllerTest` | `CheckoutController`, `CheckoutRequest`, `CartService`, `OrderService::place()` | `test_guest_is_redirected_to_login`: chưa đăng nhập mở `/thanh-toan` thì về trang đăng nhập. `test_places_order_decrements_stock_and_clears_cart`: giỏ 2 chiếc giá 300.000₫ thành đơn 600.000₫ miễn phí giao hàng, có dòng đơn chụp lại tên, size, màu, giá; tồn kho 5 còn 3; session không còn `cart`. `test_rejects_quantity_above_stock_without_creating_order`: kho còn 1 mà đặt 2 thì báo lỗi ở khóa `cart`, không tạo đơn, kho giữ nguyên | TV3 |
| `Client/OrderControllerTest` | `Client\OrderController::cancel`, `CancelOrderRequest`, `OrderPolicy::cancel`, `OrderService::cancel()` | `test_cancelling_pending_order_restores_stock_and_coupon_usage`: đơn chuyển "Đã hủy" kèm lý do, tồn kho 3 cộng 2 thành 5, `used_count` của mã từ 1 về 0 | TV3 |
| `Admin/OrderControllerTest` | `Admin\OrderController::updateStatus`, `OrderService::changeStatus()`, `Order::canChangeTo()` | `test_rejects_skipping_a_step_in_the_flow`: "Chờ xác nhận" sang thẳng "Đang giao" bị từ chối. `test_rejects_moving_completed_order_backwards`: "Hoàn thành" về "Chờ xác nhận" bị từ chối. Cả hai kiểm câu lỗi và trạng thái trong CSDL giữ nguyên | TV4 |
| `Admin/DashboardControllerTest` | `EnsureUserIsAdmin`, nhóm route `/admin` | `test_customer_gets_403_on_admin_dashboard`: khách hàng đã đăng nhập mở `/admin` nhận 403 | TV4 |

Cấu hình nằm trong `phpunit.xml` (xem mục 11). Phần không có test tự động (đăng nhập, giỏ hàng qua giao diện, quản trị sản phẩm, sao lưu...) kiểm tra tay theo từng luồng ở phần 2.

---

<a id="be-root"></a>
## 11. File ở thư mục gốc và `storage/`

| File | Vai trò | Ai sửa |
|---|---|---|
| `composer.json` | Khai báo thư viện PHP: chỉ `laravel/framework`, `laravel/tinker`; bộ công cụ phát triển (`phpunit`, `pint`, `faker`, `laravel/boost`...). Dự án thêm `app/helpers.php` vào `autoload.files`. Script `composer setup` cài thư viện, tạo `.env` từ `.env.example`, sinh khóa ứng dụng; dữ liệu nạp riêng bằng `database/bloomie.sql` (không có bước npm) | TV1 |
| `composer.lock` | Phiên bản chính xác của từng thư viện đã cài, để máy nào `composer install` cũng ra cùng phiên bản. Không sửa tay | Composer tự sinh |
| `.env.example` | Mẫu cấu hình có chú thích tiếng Việt: Laragon cổng 8080, `APP_LOCALE=vi`, `APP_FAKER_LOCALE=vi_VN`, MySQL `websitethoitrang`, session và cache lưu file, hàng đợi `sync`, mail `log`, các biến `SHOP_*`. Mỗi máy chép thành `.env` (file `.env` thật **không** đưa lên Git vì chứa khóa và mật khẩu) | TV1 |
| `phpunit.xml` | Cấu hình test: chỉ bộ `Feature`; SQLite trong bộ nhớ (`DB_DATABASE=:memory:`); 3 biến `APP_CONFIG_CACHE`, `APP_ROUTES_CACHE`, `APP_EVENTS_CACHE` cố ý trỏ tới file không tồn tại để test không đọc cấu hình đã cache và lỡ chạy trên MySQL thật (TV1 thêm ở GĐ6) | TV1 |
| `artisan` | Điểm vào của mọi lệnh `php artisan ...` | Mặc định |
| `README.md` | Giới thiệu, cài đặt trên Laragon, nạp dữ liệu mẫu, tài khoản demo, sao lưu và phục hồi, kiểm thử, bảng tài liệu | TV1 |
| `.gitignore` | Không đưa lên Git: `.env`, `vendor/`, `node_modules/`, `public/storage`, `public/uploads` (ảnh quản trị viên tải lên), file log, thư mục cấu hình riêng của từng IDE | Mặc định; dòng `/public/uploads` thêm ở GĐ8 |
| `.gitattributes` | Chuẩn hóa xuống dòng `LF` cho mọi file văn bản, tránh Git báo đổi cả file khi nhóm dùng cả Windows và macOS | Mặc định |
| `.editorconfig` | Quy ước soạn thảo: UTF-8, thụt 4 dấu cách, xuống dòng `LF`; trình soạn thảo đọc và áp dụng tự động | Mặc định |
| `CLAUDE.md`, `AGENTS.md`, `boost.json`, thư mục `.agents/skills`, `.claude/skills` | Hướng dẫn cho công cụ AI hỗ trợ lập trình. `CLAUDE.md` và `AGENTS.md` cùng nội dung: phần đầu là quy tắc Giai đoạn 8 của nhóm (chỉ dùng kiến thức Lab 1 đến Lab 7), phần sau sinh bởi gói `laravel/boost`. Không ảnh hưởng tới website | Nhóm, công cụ sinh |
| `storage/app/.gitignore`, `storage/app/private/.gitignore`, `storage/app/public/.gitignore`, `storage/framework/.gitignore` và các thư mục con `cache`, `cache/data`, `cache/locks`, `sessions`, `testing`, `views`, `storage/logs/.gitignore` | 11 file giữ chỗ: giữ cấu trúc thư mục `storage/` trên Git nhưng bỏ qua nội dung bên trong (session, view đã biên dịch, log). Bản sao lưu `.sql` của trang quản trị nằm ở `storage/app/private/backups`, cũng bị bỏ qua nhờ `storage/app/private/.gitignore` | Mặc định |

Thư mục `vendor/` (thư viện Composer cài về) và `storage/` (file sinh ra khi chạy) không sửa tay. File phía trình duyệt trong `public/` xem [phần 4](11-doc-hieu-file-giao-dien.md).
