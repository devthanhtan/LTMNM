<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Mã chống đặt trùng đơn · [TV3]
 *
 * Mỗi lần mở trang thanh toán, form nhận một mã ngẫu nhiên 40 ký tự. Khách bấm "Đặt hàng" 2 lần (mạng lag rồi bấm F5,
 * hoặc đặt ở 2 tab) thì cả 2 request mang cùng một mã. unique: CSDL không cho 2 đơn cùng mã, nên chỉ đơn đầu được tạo.
 * nullable: các đơn cũ tạo trước khi có cột này để trống (MySQL cho phép nhiều giá trị NULL trong cột unique).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('checkout_token', 40)->nullable()->unique()->after('code');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropUnique(['checkout_token']);
            $table->dropColumn('checkout_token');
        });
    }
};
