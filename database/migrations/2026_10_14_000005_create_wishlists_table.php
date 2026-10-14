<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Bảng trung gian nhiều - nhiều giữa users và products: một khách thích nhiều sản phẩm, một sản phẩm
     * được nhiều khách thích. WishlistController đọc, ghi bảng này bằng DB::table('wishlists').
     */
    public function up(): void
    {
        Schema::create('wishlists', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            // Thêm dòng mà không truyền created_at thì CSDL tự điền giờ hiện tại
            $table->timestamp('created_at')->useCurrent();

            // Khóa chính kép: mỗi khách chỉ "thả tim" 1 sản phẩm đúng 1 lần
            $table->primary(['user_id', 'product_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wishlists');
    }
};
