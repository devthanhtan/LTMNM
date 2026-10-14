<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            // restrict: không xóa được danh mục khi còn sản phẩm, tránh sản phẩm "mồ côi"
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->string('name', 150);
            $table->string('slug', 180)->unique();
            $table->text('description')->nullable();
            $table->text('material')->nullable()->comment('Chất liệu và hướng dẫn bảo quản');
            // DECIMAL thay vì FLOAT: FLOAT lưu xấp xỉ nên cộng tiền có thể lệch vài đồng
            $table->decimal('price', 12, 0)->comment('Giá gốc (đồng)');
            $table->decimal('sale_price', 12, 0)->nullable()->comment('Giá khuyến mãi, NULL = không giảm');
            $table->string('thumbnail')->nullable()->comment('Ảnh đại diện = ảnh đầu tiên, đọc nhanh ở trang danh sách');
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            // Trang danh sách luôn lọc is_active = 1 rồi sắp xếp "mới nhất" theo created_at
            $table->index(['is_active', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
