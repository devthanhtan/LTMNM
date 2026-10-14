<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->enum('type', ['percent', 'fixed']);
            $table->decimal('value', 12, 0)->comment('percent: số phần trăm (10 = 10%); fixed: số tiền (50000)');
            $table->decimal('max_discount', 12, 0)->nullable()->comment('Trần số tiền giảm cho loại percent');
            $table->decimal('min_order', 12, 0)->default(0)->comment('Tạm tính tối thiểu để dùng mã');
            $table->unsignedInteger('max_uses')->nullable()->comment('NULL = không giới hạn lượt dùng');
            $table->unsignedInteger('used_count')->default(0);
            // DATETIME (không phải TIMESTAMP) để không bị giới hạn năm 2038
            $table->dateTime('starts_at')->nullable();
            $table->dateTime('expires_at')->nullable();
            $table->boolean('is_active')->default(true);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};
