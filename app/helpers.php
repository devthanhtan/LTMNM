<?php

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/**
 * Các hàm trợ giúp dùng chung toàn dự án Bloomie.
 *
 * File này được nạp tự động qua khai báo "autoload.files" trong composer.json,
 * nên có thể gọi format_vnd() ở bất kỳ đâu (Controller, Service, Blade).
 * Bọc trong function_exists() để không bị lỗi "Cannot redeclare" khi file
 * vô tình được require hai lần.
 */
if (! function_exists('format_vnd')) {
    /**
     * Định dạng số tiền theo kiểu Việt Nam: 350000 -> "350.000₫".
     *
     * VÌ SAO: giá trong CSDL lưu dạng số (decimal) để tính toán và sắp xếp;
     * chỉ khi hiển thị mới định dạng, tránh lưu chuỗi "350.000₫" vào bảng.
     */
    function format_vnd(int|float|string|null $amount, bool $withSymbol = true): string
    {
        $formatted = number_format((float) ($amount ?? 0), 0, ',', '.');

        return $withSymbol ? $formatted.'₫' : $formatted;
    }
}

if (! function_exists('discount_percent')) {
    /**
     * Tính phần trăm giảm giá (làm tròn) để hiện badge "-30%".
     * Trả về 0 nếu không có giá sale hoặc giá sale không nhỏ hơn giá gốc.
     */
    function discount_percent(int|float|string $price, int|float|string|null $salePrice): int
    {
        $price = (float) $price;
        $salePrice = (float) ($salePrice ?? 0);

        if ($price <= 0 || $salePrice <= 0 || $salePrice >= $price) {
            return 0;
        }

        return (int) round(($price - $salePrice) / $price * 100);
    }
}

if (! function_exists('image_url')) {
    /**
     * Đổi giá trị cột ảnh trong CSDL thành URL hiển thị. Cột ảnh có thể chứa 2 kiểu:
     *  - link đầy đủ của ảnh mẫu, VD https://picsum.photos/...: giữ nguyên
     *  - đường dẫn file trong thư mục public, VD ảnh admin tải lên "uploads/products/1760600000_ab12cd.jpg":
     *    asset() thêm địa chỉ website phía trước
     * Không có ảnh thì trả ảnh placeholder để giao diện không bị vỡ khung.
     */
    function image_url(?string $path): string
    {
        if ($path === null || $path === '') {
            return asset('images/placeholder.svg');
        }

        if (str_starts_with($path, 'http')) {
            return $path;
        }

        return asset($path);
    }
}

if (! function_exists('upload_image')) {
    /**
     * Lưu ảnh admin tải lên vào public/{thư mục} rồi trả về đường dẫn để ghi vào CSDL. · [TV4]
     * VD upload_image($file, 'uploads/products') trả về "uploads/products/1760600000_ab12cd.jpg".
     *
     * Giống bài tải file của Lab 1: move() chuyển file tạm của PHP vào thư mục đích.
     * VÌ SAO không dùng tên gốc của file: tên do người dùng đặt có thể trùng file khác hoặc chứa ký tự lạ.
     * Tên mới = thời điểm tải lên + 6 ký tự ngẫu nhiên, đuôi lấy theo NỘI DUNG file (extension()) chứ không tin tên gốc.
     */
    function upload_image(UploadedFile $file, string $folder): string
    {
        $cloudName = config('services.cloudinary.cloud_name');
        $apiKey = config('services.cloudinary.api_key');
        $apiSecret = config('services.cloudinary.api_secret');

        // Nếu đã cấu hình Cloudinary thì tải thẳng lên Cloudinary qua REST API và trả về URL https://...
        if ($cloudName && $apiKey && $apiSecret) {
            $timestamp = time();
            $signature = sha1("folder={$folder}&timestamp={$timestamp}{$apiSecret}");

            $response = Http::timeout(30)
                ->attach('file', file_get_contents($file->getRealPath()), $file->getClientOriginalName())
                ->post("https://api.cloudinary.com/v1_1/{$cloudName}/image/upload", [
                    'api_key' => $apiKey,
                    'timestamp' => $timestamp,
                    'folder' => $folder,
                    'signature' => $signature,
                ]);

            if ($response->failed()) {
                throw new RuntimeException('Tải ảnh lên Cloudinary thất bại: '.$response->body());
            }

            return (string) $response->json('secure_url');
        }

        $fileName = time().'_'.Str::random(6).'.'.$file->extension();
        $file->move(public_path($folder), $fileName);

        return $folder.'/'.$fileName;
    }
}

if (! function_exists('unique_slug')) {
    /**
     * Tạo đường dẫn (slug) từ tên, VD "Áo sơ mi" thành "ao-so-mi", không trùng với dòng khác trong bảng. · [TV4]
     * Tên đã được kiểm tra không trùng, nhưng 2 tên khác nhau vẫn có thể ra cùng slug (VD "Áo" và "Ao"),
     * khi đó thêm số giây hiện tại phía sau cho khác đi.
     * $ignoreId là id của dòng đang sửa (được giữ slug của chính nó), để null khi thêm mới.
     */
    function unique_slug(string $table, string $name, ?int $ignoreId = null): string
    {
        $slug = Str::slug($name);
        $query = DB::table($table)->where('slug', $slug);

        if ($ignoreId !== null) {
            $query->where('id', '!=', $ignoreId);
        }

        if ($query->exists()) {
            $slug = $slug.'-'.time();
        }

        return $slug;
    }
}

if (! function_exists('delete_uploaded_image')) {
    /**
     * Xóa file ảnh admin đã tải lên. · [TV4]
     * Chỉ xóa đường dẫn bắt đầu bằng "uploads/" và file có thật: link ảnh mẫu picsum hay ảnh có sẵn của
     * giao diện (images/...) không bao giờ bị xóa nhầm.
     */
    function delete_uploaded_image(?string $path): void
    {
        if ($path === null || $path === '') {
            return;
        }

        if (str_starts_with($path, 'uploads/') && file_exists(public_path($path))) {
            unlink(public_path($path));

            return;
        }

        // Nếu là ảnh trên Cloudinary (chỉ xóa trong uploads/products hoặc uploads/categories, không xóa ảnh uploads/brand)
        $cloudName = config('services.cloudinary.cloud_name');
        $apiKey = config('services.cloudinary.api_key');
        $apiSecret = config('services.cloudinary.api_secret');

        if ($cloudName && $apiKey && $apiSecret && str_contains($path, 'res.cloudinary.com/'.$cloudName.'/')) {
            if (preg_match('#/upload/(?:v\d+/)?(uploads/(?:products|categories)/.+)\.[a-zA-Z0-9]+$#', $path, $matches)) {
                $publicId = $matches[1];
                $timestamp = time();
                $signature = sha1("public_id={$publicId}&timestamp={$timestamp}{$apiSecret}");

                Http::timeout(15)->post("https://api.cloudinary.com/v1_1/{$cloudName}/image/destroy", [
                    'public_id' => $publicId,
                    'api_key' => $apiKey,
                    'timestamp' => $timestamp,
                    'signature' => $signature,
                ]);
            }
        }
    }
}

if (! function_exists('brand_image')) {
    /**
     * Ảnh trang trí (hero, lookbook, trang đăng nhập...): dùng ảnh thật nếu nhóm đã đặt file
     * vào thư mục public/, chưa có thì lấy ảnh picsum theo "hạt giống" cố định để giao diện không trống.
     * VD brand_image('images/hero/hero-1.jpg', 'bloomie-hero-1', 1600, 1000)
     */
    function brand_image(string $publicPath, string $picsumSeed, int $width = 1200, int $height = 1600): string
    {
        if (str_starts_with($publicPath, 'http')) {
            return $publicPath;
        }

        if (is_file(public_path($publicPath))) {
            return asset($publicPath);
        }

        $brandImages = config('home.brand_images', []);
        if (isset($brandImages[$publicPath]) && is_string($brandImages[$publicPath]) && $brandImages[$publicPath] !== '') {
            return $brandImages[$publicPath];
        }

        return "https://picsum.photos/seed/{$picsumSeed}/{$width}/{$height}";
    }
}

if (! function_exists('versioned_asset')) {
    /**
     * URL file CSS/JS kèm "?v=<thời điểm sửa file>", VD /css/app.css?v=1760450000.
     *
     * VÌ SAO: trình duyệt lưu cache CSS/JS. Dự án không dùng Vite nên tự thêm phiên bản theo giờ sửa file:
     * sửa app.css là URL đổi, trình duyệt của cả nhóm tải bản mới thay vì dùng bản cũ trong cache.
     */
    function versioned_asset(string $path): string
    {
        $file = public_path($path);

        return asset($path).(is_file($file) ? '?v='.filemtime($file) : '');
    }
}

if (! function_exists('active_class')) {
    /**
     * Trả về class CSS khi route hiện tại khớp mẫu, dùng để tô đậm menu đang mở.
     * Ví dụ: <a class="{{ active_class('admin.products.*') }}">
     */
    function active_class(string|array $routePatterns, string $class = 'active'): string
    {
        return request()->routeIs($routePatterns) ? $class : '';
    }
}
