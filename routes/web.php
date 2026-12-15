<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Client\AccountController;
use App\Http\Controllers\Client\CartController;
use App\Http\Controllers\Client\CheckoutController;
use App\Http\Controllers\Client\ContactController;
use App\Http\Controllers\Client\HomeController;
use App\Http\Controllers\Client\OrderController;
use App\Http\Controllers\Client\PageController;
use App\Http\Controllers\Client\ProductController;
use App\Http\Controllers\Client\ReviewController;
use App\Http\Controllers\Client\SearchController;
use App\Http\Controllers\Client\WishlistController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes của Bloomie · tích hợp: [TV1]
|--------------------------------------------------------------------------
| Quy ước: URL tiếng Việt không dấu (tốt cho SEO), tên route tiếng Anh, trong view luôn gọi
| route('ten.route') chứ không viết cứng URL.
|
| Từ GĐ2 đến GĐ5, route chưa có Controller được khai báo tạm bằng Route::view(...'coming-soon'...) để menu
| không lỗi. Tới GĐ6 mọi route đều trỏ tới Controller thật nên hai view trang tạm đã được xóa.
*/

// ---------------------------------------------------------------- Trang khách · GĐ3 · TV2
Route::get('/', [HomeController::class, 'index'])->name('home');

// {product:slug}: route model binding theo cột slug, URL dạng /san-pham/dam-lua-hai-day-dang-suong (tốt cho SEO)
Route::get('/san-pham', [ProductController::class, 'index'])->name('products.index');
Route::get('/san-pham/{product:slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/danh-muc/{category:slug}', [ProductController::class, 'category'])->name('categories.show');

Route::get('/gioi-thieu', [PageController::class, 'about'])->name('pages.about');
Route::get('/huong-dan-chon-size', [PageController::class, 'sizeGuide'])->name('pages.size-guide');

Route::get('/lien-he', [ContactController::class, 'create'])->name('contact.create');
// throttle:5,1,lien-he = mỗi IP gửi tối đa 5 lần/phút, quá thì nhận trang lỗi 429 (chống spam).
// Tham số thứ 3 là tên bộ đếm riêng của route. Thiếu tên này thì mọi route có throttle dùng CHUNG một bộ đếm
// theo IP: khách gõ vài chữ vào ô tìm kiếm là đã bị tính vào lượt đăng nhập, gửi liên hệ
Route::post('/lien-he', [ContactController::class, 'store'])->middleware('throttle:5,1,lien-he')->name('contact.store');

// API trả JSON cho ô gợi ý tìm kiếm trên header (search.js gọi bằng fetch mỗi lần khách gõ).
// throttle:60,1,tim-kiem = mỗi IP gọi tối đa 60 lần/phút
Route::get('/api/tim-kiem/goi-y', [SearchController::class, 'suggest'])->middleware('throttle:60,1,tim-kiem')->name('api.search.suggest');

// ---------------------------------------------------------------- Giỏ hàng · GĐ4 · TV3
// Giỏ lưu trong session. Mỗi thao tác là một form gửi lên rồi quay lại trang trước kèm thông báo.
// {variant} là id biến thể; whereNumber('variant') để /gio-hang/ma-giam-gia không bị hiểu nhầm là {variant}
Route::get('/gio-hang', [CartController::class, 'index'])->name('cart.index');
Route::post('/gio-hang', [CartController::class, 'store'])->name('cart.store');
Route::patch('/gio-hang/{variant}', [CartController::class, 'update'])->whereNumber('variant')->name('cart.update');
Route::delete('/gio-hang/{variant}', [CartController::class, 'destroy'])->whereNumber('variant')->name('cart.destroy');
// throttle:10,1,ma-giam-gia chặn dò mã giảm giá bằng cách thử liên tục hàng nghìn mã
Route::post('/gio-hang/ma-giam-gia', [CartController::class, 'applyCoupon'])->middleware('throttle:10,1,ma-giam-gia')->name('coupon.apply');
Route::delete('/gio-hang/ma-giam-gia', [CartController::class, 'removeCoupon'])->name('coupon.remove');

// ---------------------------------------------------------------- Xác thực
// guest: người ĐÃ đăng nhập mở các trang này sẽ bị đưa về trang chủ
Route::middleware('guest')->group(function () {
    Route::get('/dang-nhap', [LoginController::class, 'create'])->name('login');
    // throttle:5,1,dang-nhap = mỗi máy gửi form đăng nhập tối đa 5 lần/phút, quá thì nhận trang lỗi 429 (chống dò mật khẩu)
    Route::post('/dang-nhap', [LoginController::class, 'store'])->middleware('throttle:5,1,dang-nhap')->name('login.store');
    Route::get('/dang-ky', [RegisterController::class, 'create'])->name('register');
    Route::post('/dang-ky', [RegisterController::class, 'store'])->middleware('throttle:5,1,dang-ky-otp')->name('register.store');
    Route::get('/dang-ky/xac-minh-otp', [RegisterController::class, 'showOtp'])->name('register.otp');
    Route::post('/dang-ky/xac-minh-otp', [RegisterController::class, 'verifyOtp'])->middleware('throttle:10,1,xac-minh-dang-ky')->name('register.otp.verify');
    Route::post('/dang-ky/gui-lai-otp', [RegisterController::class, 'resendOtp'])->middleware('throttle:3,1,gui-lai-otp-dang-ky')->name('register.otp.resend');

    Route::get('/quen-mat-khau', [PasswordResetController::class, 'create'])->name('password.request');
    Route::post('/quen-mat-khau', [PasswordResetController::class, 'sendOtp'])->middleware('throttle:5,1,quen-mat-khau')->name('password.email');
    Route::get('/quen-mat-khau/xac-minh-otp', [PasswordResetController::class, 'showOtp'])->name('password.otp');
    Route::post('/quen-mat-khau/xac-minh-otp', [PasswordResetController::class, 'verifyOtp'])->middleware('throttle:15,1,xac-minh-otp-quen-mk')->name('password.otp.verify');
    Route::get('/quen-mat-khau/dat-lai', [PasswordResetController::class, 'showReset'])->name('password.reset');
    Route::post('/quen-mat-khau/dat-lai', [PasswordResetController::class, 'reset'])->middleware('throttle:10,1,dat-lai-mat-khau')->name('password.update');
    Route::post('/quen-mat-khau/gui-lai-otp', [PasswordResetController::class, 'resendOtp'])->middleware('throttle:3,1,gui-lai-otp-quen-mk')->name('password.resend');
});

// Đăng xuất bằng POST (có CSRF) chứ không phải link GET, để trang web khác không thể
// lừa trình duyệt đăng xuất người dùng bằng một thẻ <img src="/dang-xuat">
Route::post('/dang-xuat', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

// ---------------------------------------------------------------- Tài khoản (cần đăng nhập)
Route::middleware('auth')->group(function () {
    Route::get('/tai-khoan', [AccountController::class, 'edit'])->name('account.edit');
    Route::put('/tai-khoan', [AccountController::class, 'update'])->name('account.update');
    Route::put('/tai-khoan/mat-khau', [AccountController::class, 'updatePassword'])->name('account.password');

    // ------------------------------------------------------------ Mua hàng · GĐ4 · TV3
    // Chưa đăng nhập mà vào /thanh-toan thì về /dang-nhap, đăng nhập xong tự quay lại đây (redirect()->intended)
    Route::get('/thanh-toan', [CheckoutController::class, 'index'])->name('checkout.index');
    // Nút "Đặt hàng" tự khóa ngay khi bấm (xem client/checkout/index) để khách không gửi form 2 lần
    Route::post('/thanh-toan', [CheckoutController::class, 'store'])->name('checkout.store');

    // {order:code}: tìm đơn theo mã (BL261015K7Q2M) thay vì id 1, 2, 3 để người khác không đoán được số đơn.
    // Quyền xem, hủy (đúng chủ đơn) do controller kiểm tra bằng OrderPolicy, sai thì nhận lỗi 403
    Route::get('/dat-hang-thanh-cong/{order:code}', [CheckoutController::class, 'success'])->name('checkout.success');
    Route::get('/dat-hang-thanh-cong/{order:code}/trang-thai', [CheckoutController::class, 'paymentStatus'])->name('checkout.payment-status');

    Route::get('/tai-khoan/don-hang', [OrderController::class, 'index'])->name('account.orders.index');
    Route::get('/tai-khoan/don-hang/{order:code}', [OrderController::class, 'show'])->name('account.orders.show');
    Route::post('/tai-khoan/don-hang/{order:code}/huy', [OrderController::class, 'cancel'])->name('account.orders.cancel');

    Route::get('/yeu-thich', [WishlistController::class, 'index'])->name('wishlist.index');
    // Bấm nút yêu thích: đã thích thì bỏ, chưa thích thì thêm. {product} là id sản phẩm
    Route::post('/yeu-thich/{product}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');

    // Quyền viết, sửa đánh giá do ReviewController kiểm tra bằng ReviewPolicy
    Route::post('/san-pham/{product:slug}/danh-gia', [ReviewController::class, 'store'])->name('reviews.store');
    Route::put('/danh-gia/{review}', [ReviewController::class, 'update'])->name('reviews.update');
});

// ---------------------------------------------------------------- Quản trị · GĐ5 · TV4
// auth: chưa đăng nhập thì về /dang-nhap; admin (EnsureUserIsAdmin): khách hàng vào thì nhận trang 403.
// Route::resource() sinh sẵn đủ 7 route CRUD theo quy ước Laravel (index, create, store, edit, update, destroy...);
// except/only bỏ các route không dùng. Các route riêng (toggle, in hóa đơn...) khai báo trước resource tương ứng.
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

        Route::resource('categories', Admin\CategoryController::class)->except('show');

        Route::patch('products/{product}/toggle', [Admin\ProductController::class, 'toggle'])->name('products.toggle');
        Route::delete('products/images/{image}', [Admin\ProductController::class, 'destroyImage'])->name('products.images.destroy');
        Route::resource('products', Admin\ProductController::class)->except('show');

        // Biến thể quản lý ngay ở trang sửa sản phẩm: thêm, sửa tồn kho, xóa
        Route::post('products/{product}/variants', [Admin\ProductVariantController::class, 'store'])->name('products.variants.store');
        Route::patch('variants/{variant}', [Admin\ProductVariantController::class, 'update'])->name('variants.update');
        Route::delete('variants/{variant}', [Admin\ProductVariantController::class, 'destroy'])->name('variants.destroy');

        Route::get('orders/{order}/in', [Admin\OrderController::class, 'print'])->name('orders.print');
        Route::patch('orders/{order}/status', [Admin\OrderController::class, 'updateStatus'])->name('orders.status');
        Route::patch('orders/{order}/paid', [Admin\OrderController::class, 'markPaid'])->name('orders.paid');
        Route::resource('orders', Admin\OrderController::class)->only(['index', 'show']);

        Route::patch('users/{user}/toggle', [Admin\UserController::class, 'toggle'])->name('users.toggle');
        Route::resource('users', Admin\UserController::class)->only(['index', 'show']);

        Route::resource('coupons', Admin\CouponController::class)->except('show');

        Route::patch('reviews/{review}/toggle', [Admin\ReviewController::class, 'toggle'])->name('reviews.toggle');
        Route::resource('reviews', Admin\ReviewController::class)->only(['index', 'destroy']);

        Route::patch('contacts/{contact}/read', [Admin\ContactController::class, 'markRead'])->name('contacts.read');
        Route::resource('contacts', Admin\ContactController::class)->only(['index', 'show', 'destroy']);

        // Sao lưu và phục hồi dữ liệu · GĐ8 · TV4.
        // where('file', ...): {file} chỉ nhận tên gồm chữ, số, dấu - và _ với đuôi .sql, nên không thể chứa ../
        // để đọc hay xóa file nằm ngoài thư mục sao lưu (giống cách ràng buộc tham số route của Lab 7)
        Route::get('sao-luu', [Admin\BackupController::class, 'index'])->name('backups.index');
        Route::post('sao-luu', [Admin\BackupController::class, 'store'])->name('backups.store');
        Route::post('sao-luu/tai-len', [Admin\BackupController::class, 'upload'])->name('backups.upload');
        Route::get('sao-luu/{file}', [Admin\BackupController::class, 'download'])
            ->where('file', '[A-Za-z0-9_-]+\.sql')
            ->name('backups.download');
        Route::post('sao-luu/{file}/phuc-hoi', [Admin\BackupController::class, 'restore'])
            ->where('file', '[A-Za-z0-9_-]+\.sql')
            ->name('backups.restore');
        Route::delete('sao-luu/{file}', [Admin\BackupController::class, 'destroy'])
            ->where('file', '[A-Za-z0-9_-]+\.sql')
            ->name('backups.destroy');
    });
