<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Quản lý sản phẩm: danh sách có tìm kiếm, lọc, phân trang; thêm, sửa thông tin và ảnh; ẩn/hiện; xóa. · [TV4]
 * Biến thể (size, màu, tồn kho) quản lý ở trang sửa, xem ProductVariantController.
 */
class ProductController extends Controller
{
    public function index(Request $request): View
    {
        // Đọc bộ lọc trên URL. Giá trị lạ (VD ?status=abc) bị bỏ qua; $filters chỉ giữ bộ lọc hợp lệ để view chọn sẵn
        $filters = [];
        // with('variants'): nạp sẵn biến thể để tính tổng tồn kho và số biến thể sắp hết của từng dòng
        $query = Product::with(['category.parent', 'variants']);

        $keyword = $request->query('q');

        if (is_string($keyword)) {
            $filters['q'] = $keyword;
            // Tìm theo tên sản phẩm HOẶC mã SKU của biến thể: câu SELECT con lấy id các sản phẩm có SKU khớp
            $query->whereRaw(
                '(name LIKE ? OR id IN (SELECT product_id FROM product_variants WHERE sku LIKE ?))',
                ['%'.$keyword.'%', '%'.$keyword.'%']
            );
        }

        $categoryId = $request->query('category');

        if (is_string($categoryId)) {
            $category = Category::find($categoryId);

            if ($category !== null) {
                $filters['category'] = $category->id;
                // Chọn danh mục gốc thì lấy cả sản phẩm của các danh mục con
                $query->whereIn('category_id', $category->selfAndChildrenIds());
            }
        }

        $status = $request->query('status');

        if ($status === 'active') {
            $filters['status'] = $status;
            $query->where('is_active', true);
        } elseif ($status === 'hidden') {
            $filters['status'] = $status;
            $query->where('is_active', false);
        } elseif ($status === 'featured') {
            $filters['status'] = $status;
            $query->where('is_featured', true);
        }

        if ($request->query('stock') === 'low') {
            $filters['stock'] = 'low';
            // Sản phẩm có ít nhất 1 biến thể tồn kho dưới ngưỡng: lấy danh sách product_id rồi whereIn
            $lowStockProductIds = ProductVariant::where('stock', '<', ProductVariant::LOW_STOCK_THRESHOLD)->pluck('product_id');
            $query->whereIn('id', $lowStockProductIds);
        }

        return view('admin.products.index', [
            'products' => $query->orderByDesc('id')->paginate(15)->withQueryString(),
            'categories' => Category::menu(),
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        return view('admin.products.create', [
            'product' => new Product(['is_active' => true]),
            'categories' => Category::menu(),
        ]);
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        try {
            $uploadedPaths = $this->uploadImages($request);
        } catch (Exception $e) {
            return back()->withInput()->withErrors([
                'images' => 'Không thể tải ảnh lên. Bạn thử lại sau nhé. ('.$e->getMessage().')',
            ]);
        }

        $product = Product::create($this->productData($request, null));
        $this->attachUploadedImages($product, $uploadedPaths);

        return redirect()->to(route('admin.products.edit', $product).'#variants')
            ->with('success', "Đã thêm sản phẩm “{$product->name}”. Bạn thêm biến thể (size, màu, tồn kho) ở khung bên dưới để khách mua được nhé.");
    }

    public function edit(Product $product): View
    {
        // Biến thể đã được sắp theo size ngay trong quan hệ Product::variants()
        $product->load(['images', 'variants']);

        return view('admin.products.edit', [
            'product' => $product,
            'categories' => Category::menu(),
        ]);
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        try {
            $uploadedPaths = $this->uploadImages($request);
        } catch (Exception $e) {
            return back()->withInput()->withErrors([
                'images' => 'Không thể tải ảnh lên. Bạn thử lại sau nhé. ('.$e->getMessage().')',
            ]);
        }

        $product->update($this->productData($request, $product->id));
        $this->attachUploadedImages($product, $uploadedPaths);

        // Cập nhật màu gắn với từng ảnh sản phẩm (nếu admin chọn trong khung Ảnh sản phẩm)
        $imageColors = $request->input('image_colors', []);

        if (is_array($imageColors)) {
            foreach ($product->images()->get() as $img) {
                if (array_key_exists($img->id, $imageColors)) {
                    $colorValue = trim((string) $imageColors[$img->id]);
                    $img->color = $colorValue !== '' ? mb_substr($colorValue, 0, 50) : null;
                    $img->save();
                }
            }
        }

        return redirect()->route('admin.products.edit', $product)
            ->with('success', "Đã lưu sản phẩm “{$product->name}”.");
    }

    /**
     * Xóa sản phẩm và các file ảnh admin đã tải lên.
     * Khóa ngoại tự xử lý phần còn lại: ảnh, biến thể, đánh giá, yêu thích bị xóa theo (CASCADE);
     * dòng hàng của đơn cũ chỉ mất liên kết biến thể (SET NULL) nhưng vẫn đủ tên, giá nhờ dữ liệu chụp lại lúc đặt.
     */
    public function destroy(Product $product): RedirectResponse
    {
        $imagePaths = $product->images()->pluck('path');

        $product->delete();

        // Chỉ xóa file SAU KHI xóa dữ liệu thành công
        foreach ($imagePaths as $path) {
            delete_uploaded_image($path);
        }

        return redirect()->route('admin.products.index')
            ->with('success', "Đã xóa sản phẩm “{$product->name}” và các ảnh của sản phẩm.");
    }

    /**
     * Bật/tắt nhanh "đang bán" hoặc "nổi bật" ngay ở trang danh sách.
     */
    public function toggle(Request $request, Product $product): RedirectResponse
    {
        $request->validate([
            'field' => 'required|in:is_active,is_featured',
        ]);

        if ($request->input('field') === 'is_active') {
            $product->is_active = ! $product->is_active;
            $message = $product->is_active ? 'Đang bán' : 'Đã ẩn';
        } else {
            $product->is_featured = ! $product->is_featured;
            $message = $product->is_featured ? 'Nổi bật' : 'Bỏ nổi bật';
        }

        $product->save();

        return back()->with('success', "“{$product->name}”: {$message}.");
    }

    public function destroyImage(ProductImage $image): RedirectResponse
    {
        $product = $image->product;

        $image->delete();
        delete_uploaded_image($image->path);

        // Xóa đúng ảnh đại diện thì ảnh kế tiếp trở thành ảnh đại diện
        $this->refreshThumbnail($product);

        return back()->with('success', 'Đã xóa ảnh.');
    }

    /**
     * Các cột của bảng products lấy từ form. $productId là id sản phẩm đang sửa, null khi thêm mới.
     */
    private function productData(ProductRequest $request, ?int $productId): array
    {
        return [
            'category_id' => $request->input('category_id'),
            'name' => $request->input('name'),
            // Đường dẫn tự tạo từ tên, VD "Đầm lụa hai dây" thành "dam-lua-hai-day"
            'slug' => unique_slug('products', $request->input('name'), $productId),
            'description' => $request->input('description'),
            'material' => $request->input('material'),
            'price' => $request->input('price'),
            'sale_price' => $request->input('sale_price'),
            // Ô checkbox không được tích thì trình duyệt không gửi gì: boolean() trả về false
            'is_active' => $request->boolean('is_active'),
            'is_featured' => $request->boolean('is_featured'),
        ];
    }

    /**
     * Tải toàn bộ ảnh vừa chọn lên trước khi lưu CSDL. Nếu 1 ảnh bị lỗi giữa chừng thì xóa các ảnh đã tải
     * của lượt đó rồi ném Exception để controller báo lỗi gọn trên form thay vì tạo sản phẩm thiếu ảnh.
     *
     * @return array<int, string>
     */
    private function uploadImages(ProductRequest $request): array
    {
        $files = $request->file('images', []);

        if (count($files) === 0) {
            return [];
        }

        $uploaded = [];

        try {
            foreach ($files as $file) {
                $uploaded[] = upload_image($file, 'uploads/products');
            }
        } catch (Exception $e) {
            foreach ($uploaded as $path) {
                delete_uploaded_image($path);
            }

            throw $e;
        }

        return $uploaded;
    }

    /**
     * Nối các đường dẫn ảnh vừa tải lên vào sau các ảnh đang có của sản phẩm và cập nhật thumbnail.
     *
     * @param  array<int, string>  $paths
     */
    private function attachUploadedImages(Product $product, array $paths): void
    {
        if (count($paths) === 0) {
            return;
        }

        $position = $product->images()->count();

        foreach ($paths as $path) {
            $product->images()->create([
                'path' => $path,
                'sort_order' => $position,
            ]);
            $position++;
        }

        $this->refreshThumbnail($product);
    }

    /**
     * products.thumbnail = đường dẫn ảnh đứng đầu, để trang danh sách đọc ảnh đại diện mà không cần JOIN bảng ảnh.
     */
    private function refreshThumbnail(Product $product): void
    {
        $firstImage = $product->images()->first();

        if ($firstImage !== null) {
            $product->thumbnail = $firstImage->path;
        } else {
            $product->thumbnail = null;
        }

        $product->save();
    }
}
