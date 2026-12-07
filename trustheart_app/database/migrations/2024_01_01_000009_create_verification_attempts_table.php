<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('verification_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('verification_id')->nullable()->constrained()->nullOnDelete();
            $table->json('challenge_sequence')->nullable();
            $table->json('completed_directions')->nullable();
            $table->string('frames_path')->nullable();
            $table->decimal('liveness_score', 6, 4)->nullable();
            $table->json('spoof_signals')->nullable();
            $table->boolean('motion_trajectory_ok')->default(false);
            $table->string('result', 32)->default('failed')->index();
            $table->text('failure_reason')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 500)->nullable();
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('verification_attempts');
    }
};
