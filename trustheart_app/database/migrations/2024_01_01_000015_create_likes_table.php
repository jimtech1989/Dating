<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('likes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('liker_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('liked_id')->constrained('users')->cascadeOnDelete();
            $table->boolean('is_super')->default(false);
            $table->timestamp('matched_at')->nullable();
            $table->timestamps();

            $table->unique(['liker_id', 'liked_id']);
            $table->index('liked_id');
        });

        Schema::create('boosts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('purchase_id')->nullable();
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->unsignedInteger('impressions_gained')->default(0);
            $table->timestamps();
        });

        // gifts catalogue + gift sends live in 2024_03_03_000001_world_class_feature_tables
        // (catalog: gifts, sends ledger: gift_sends) — removed a duplicate legacy
        // "gifts" sends table here that collided with the catalogue schema.
    }

    public function down(): void
    {
        Schema::dropIfExists('likes');
        Schema::dropIfExists('boosts');
    }
};
