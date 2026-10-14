<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_images', function (Blueprint $table) {
            $table->id();
            // cascade: ảnh không có ý nghĩa khi sản phẩm bị xóa (file vật lý do Controller xóa)
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('path')->comment('URL đầy đủ, đường dẫn trong public/ hoặc trong storage/app/public');
            $table->unsignedInteger('sort_order')->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_images');
    }
};
