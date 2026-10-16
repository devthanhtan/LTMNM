<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CategoryRequest;
use App\Models\Category;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Quản lý danh mục 2 cấp (Route::resource, không có trang show). · [TV4]
 *
 * Hệ thống chỉ có 2 cấp (Áo > Áo sơ mi) để menu và bộ lọc đơn giản: danh mục cha phải là danh mục gốc,
 * và danh mục đang có con thì không được trở thành con của danh mục khác. Các quy tắc này kiểm tra bằng
 * if-else trong checkParent().
 */
class CategoryController extends Controller
{
    public function index(): View
    {
        // Số sản phẩm của từng danh mục: SELECT category_id, COUNT(*) AS total FROM products GROUP BY category_id
        $productCounts = DB::table('products')
            ->select('category_id', DB::raw('COUNT(*) AS total'))
            ->groupBy('category_id')
            ->pluck('total', 'category_id');

        return view('admin.categories.index', [
            'categories' => Category::menu(),
            'productCounts' => $productCounts,
        ]);
    }

    public function create(): View
    {
        return view('admin.categories.create', [
            'category' => new Category,
            'parents' => Category::whereNull('parent_id')->orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        $error = $this->checkParent($request, null);

        if ($error !== null) {
            return back()->withErrors(['parent_id' => $error])->withInput();
        }

        $data = [
            'name' => $request->input('name'),
            'slug' => unique_slug('categories', $request->input('name')),
            'parent_id' => $request->input('parent_id'),
            'sort_order' => $request->input('sort_order') ?? 0,
        ];

        if ($request->hasFile('image')) {
            try {
                $data['image'] = upload_image($request->file('image'), 'uploads/categories');
            } catch (Exception $e) {
                return back()->withInput()->withErrors([
                    'image' => 'Không thể tải ảnh danh mục lên. Bạn thử lại sau nhé. ('.$e->getMessage().')',
                ]);
            }
        }

        $category = Category::create($data);

        return redirect()->route('admin.categories.index')
            ->with('success', "Đã thêm danh mục “{$category->name}”.");
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.edit', [
            'category' => $category,
            // Danh mục cha chỉ chọn trong các danh mục gốc, trừ chính danh mục đang sửa
            'parents' => Category::whereNull('parent_id')
                ->where('id', '!=', $category->id)
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        $error = $this->checkParent($request, $category);

        if ($error !== null) {
            return back()->withErrors(['parent_id' => $error])->withInput();
        }

        $data = [
            'name' => $request->input('name'),
            'slug' => unique_slug('categories', $request->input('name'), $category->id),
            'parent_id' => $request->input('parent_id'),
            'sort_order' => $request->input('sort_order') ?? 0,
        ];

        $oldImage = $category->image;

        if ($request->hasFile('image')) {
            try {
                $data['image'] = upload_image($request->file('image'), 'uploads/categories');
            } catch (Exception $e) {
                return back()->withInput()->withErrors([
                    'image' => 'Không thể tải ảnh danh mục lên. Bạn thử lại sau nhé. ('.$e->getMessage().')',
                ]);
            }
        } elseif ($request->boolean('remove_image')) {
            $data['image'] = null;
        }

        $category->update($data);

        // Đã thay ảnh mới hoặc gỡ ảnh: xóa file ảnh cũ (hàm chỉ xóa file admin từng tải lên)
        if ($request->hasFile('image') || $request->boolean('remove_image')) {
            delete_uploaded_image($oldImage);
        }

        return redirect()->route('admin.categories.index')
            ->with('success', "Đã cập nhật danh mục “{$category->name}”.");
    }

    /**
     * Chặn xóa khi còn danh mục con hoặc còn sản phẩm, báo rõ lý do thay vì để CSDL báo lỗi khóa ngoại
     * (cả 2 khóa ngoại đều RESTRICT nên CSDL vẫn là lớp chặn cuối cùng).
     */
    public function destroy(Category $category): RedirectResponse
    {
        if ($category->children()->exists()) {
            return back()->with('error', "Danh mục “{$category->name}” còn danh mục con, hãy chuyển hoặc xóa các danh mục con trước.");
        }

        if ($category->products()->exists()) {
            return back()->with('error', "Danh mục “{$category->name}” còn sản phẩm, hãy chuyển sản phẩm sang danh mục khác trước.");
        }

        $category->delete();
        delete_uploaded_image($category->image);

        return redirect()->route('admin.categories.index')
            ->with('success', "Đã xóa danh mục “{$category->name}”.");
    }

    /**
     * Kiểm tra quy tắc 2 cấp khi chọn danh mục cha. Trả về câu lỗi, hoặc null nếu hợp lệ.
     * $category là danh mục đang sửa, null khi thêm mới.
     */
    private function checkParent(CategoryRequest $request, ?Category $category): ?string
    {
        // Không chọn cha: đây là danh mục gốc, luôn hợp lệ
        if ($request->input('parent_id') === null) {
            return null;
        }

        // Luật exists:categories,id trong CategoryRequest đã bảo đảm danh mục cha có thật
        $parent = Category::find($request->input('parent_id'));

        if ($parent->parent_id !== null) {
            return 'Danh mục cha phải là một danh mục gốc.';
        }

        if ($category !== null && $parent->id === $category->id) {
            return 'Danh mục không thể là cha của chính nó.';
        }

        if ($category !== null && $category->children()->exists()) {
            return 'Danh mục này đang có danh mục con nên phải giữ là danh mục gốc (hệ thống chỉ có 2 cấp).';
        }

        return null;
    }
}
