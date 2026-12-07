<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // F-CHAT2-005 — ULID message keys (sortable, client-safe identifiers).
        Schema::table('messages', function (Blueprint $table) {
            $table->string('ulid', 26)->nullable()->unique()->after('id');
        });

        // F-CHAT2-006 — edit history.
        Schema::create('message_edits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('message_id')->constrained()->cascadeOnDelete();
            $table->text('previous_body');
            $table->timestamps();
        });

        // F-PAY2-031 — receipt/invoice numbering sequence per year.
        Schema::create('invoice_counters', function (Blueprint $table) {
            $table->unsignedSmallInteger('year')->primary();
            $table->unsignedInteger('last_number')->default(0);
            $table->timestamps();
        });

        Schema::table('purchases', function (Blueprint $table) {
            $table->string('receipt_number', 32)->nullable()->unique()->after('idempotency_key');
        });
    }

    public function down(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->dropColumn('ulid');
        });
        Schema::table('purchases', function (Blueprint $table) {
            $table->dropColumn('receipt_number');
        });
        Schema::dropIfExists('message_edits');
        Schema::dropIfExists('invoice_counters');
    }
};
