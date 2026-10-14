<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Dòng hàng của đơn. Các cột product_name, size, color, thumbnail, price là "ảnh chụp"
     * (snapshot) lúc đặt hàng: sau này sản phẩm đổi giá, đổi tên hay bị xóa thì hóa đơn cũ
     * vẫn hiển thị đúng như lúc khách mua.
     */
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            // null on delete: xóa biến thể thì dòng hàng vẫn còn nhờ dữ liệu snapshot
            $table->foreignId('product_variant_id')->nullable()->constrained()->nullOnDelete();
            $table->string('product_name', 150);
            $table->string('size', 10);
            $table->string('color', 50);
            $table->string('thumbnail')->nullable();
            $table->decimal('price', 12, 0)->comment('Đơn giá tại thời điểm đặt hàng');
            $table->unsignedInteger('quantity');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
