<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('rating')->comment('1 đến 5 sao');
            $table->text('comment')->nullable();
            $table->boolean('is_visible')->default(true)->comment('Admin có thể ẩn đánh giá spam');
            $table->timestamps();

            // Mỗi khách chỉ có 1 đánh giá cho 1 sản phẩm (muốn đổi thì sửa đánh giá cũ)
            $table->unique(['user_id', 'product_id']);
            // Trang chi tiết: lấy đánh giá đang hiển thị của 1 sản phẩm
            $table->index(['product_id', 'is_visible']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
