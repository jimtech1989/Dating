<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('package_id')->constrained()->cascadeOnDelete();
            $table->foreignId('coupon_id')->nullable();
            $table->decimal('amount_kes', 12, 2);
            $table->decimal('amount_charged', 12, 2);
            $table->string('currency', 8);
            $table->decimal('fx_rate', 12, 8)->default(1);
            $table->string('gateway', 32)->nullable()->index();
            $table->string('status', 32)->default('pending')->index();
            $table->string('idempotency_key', 128)->nullable()->unique();
            $table->decimal('coupon_discount_kes', 12, 2)->default(0);
            $table->string('receipt_number', 32)->nullable()->unique();
            $table->string('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchases');
    }
};
