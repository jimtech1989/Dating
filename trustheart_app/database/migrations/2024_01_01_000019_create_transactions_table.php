<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('gateway', 32)->index();
            $table->string('gateway_reference', 128)->index();
            $table->json('gateway_response')->nullable();
            $table->string('status', 32)->default('pending')->index();
            $table->decimal('amount', 12, 2);
            $table->string('currency', 8);
            $table->decimal('canonical_amount_kes', 12, 2);
            $table->decimal('fx_rate', 12, 8)->default(1);
            $table->string('idempotency_key', 128)->nullable();
            $table->string('webhook_event_id', 128)->nullable();
            $table->string('failure_reason')->nullable();
            $table->decimal('refunded_amount', 12, 2)->default(0);
            $table->timestamp('refunded_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index(['gateway', 'gateway_reference']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
