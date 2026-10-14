<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Biến thể = 1 tổ hợp size + màu của sản phẩm. Tồn kho quản lý theo biến thể,
     * vì "Áo sơ mi" có thể còn size M màu trắng nhưng đã hết size S màu hồng.
     */
    public function up(): void
    {
        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->enum('size', ['S', 'M', 'L', 'XL', 'Free', '36', '37', '38', '39']);
            $table->string('color', 50);
            $table->string('color_hex', 7)->default('#CCCCCC');
            $table->string('sku', 50)->unique()->comment('Mã kho, VD BL001-M-HONGPHAN');
            // UNSIGNED: CSDL từ chối giá trị âm, lớp bảo vệ cuối cùng nếu code trừ kho sai
            $table->unsignedInteger('stock')->default(0);

            // Một sản phẩm không thể có 2 dòng trùng size + màu.
            // Index này bắt đầu bằng product_id nên MySQL dùng luôn cho khóa ngoại.
            $table->unique(['product_id', 'size', 'color']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_variants');
    }
};
