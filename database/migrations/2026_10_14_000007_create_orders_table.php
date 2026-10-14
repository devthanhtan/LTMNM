<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            // restrict: không xóa được khách đã có đơn, giữ nguyên lịch sử doanh thu
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->string('code', 20)->unique()->comment('Mã đơn hiển thị cho khách, VD BL261014K7Q2M');

            // Thông tin người nhận lưu riêng cho từng đơn: khách có thể giao tới địa chỉ khác hồ sơ
            $table->string('receiver_name', 100);
            $table->string('phone', 20);
            $table->string('address');
            $table->text('note')->nullable();

            $table->decimal('subtotal', 12, 0)->comment('Tổng tiền hàng');
            $table->decimal('discount', 12, 0)->default(0);
            $table->decimal('shipping_fee', 12, 0)->default(0);
            $table->decimal('total', 12, 0)->comment('subtotal - discount + shipping_fee');
            // null on delete: xóa mã giảm giá thì đơn cũ vẫn còn, số tiền đã giảm vẫn nằm ở cột discount
            $table->foreignId('coupon_id')->nullable()->constrained()->nullOnDelete();

            $table->enum('payment_method', ['cod', 'bank_transfer'])->default('cod');
            $table->boolean('is_paid')->default(false);
            $table->enum('status', ['pending', 'confirmed', 'shipping', 'completed', 'cancelled'])->default('pending');
            $table->string('cancelled_reason')->nullable();
            $table->timestamps();

            // Dashboard: WHERE status = 'completed' AND created_at BETWEEN ... (dùng cả 2 cột của index)
            $table->index(['status', 'created_at']);
            // Admin lọc đơn theo khoảng ngày mà không chọn trạng thái
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
