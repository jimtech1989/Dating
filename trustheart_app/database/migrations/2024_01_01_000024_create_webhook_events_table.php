<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('webhook_events', function (Blueprint $table) {
            $table->id();
            $table->string('gateway', 32)->index();
            $table->string('event_id', 128);
            $table->string('event_type', 128)->nullable();
            $table->json('payload')->nullable();
            $table->boolean('signature_valid')->default(false);
            $table->timestamp('processed_at')->nullable();
            $table->unsignedSmallInteger('attempts')->default(0);
            $table->text('last_error')->nullable();
            $table->timestamps();

            $table->unique(['gateway', 'event_id']);
        });

        Schema::create('fx_rates', function (Blueprint $table) {
            $table->id();
            $table->string('base', 8);
            $table->string('quote', 8);
            $table->decimal('rate', 18, 8);
            $table->string('provider', 64)->nullable();
            $table->timestamp('fetched_at')->nullable();
            $table->timestamps();

            $table->index(['base', 'quote', 'fetched_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('webhook_events');
        Schema::dropIfExists('fx_rates');
    }
};
