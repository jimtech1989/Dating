<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('verifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('type', 32)->index();
            $table->string('status', 32)->default('pending')->index();
            $table->string('provider', 64)->nullable();
            $table->decimal('confidence', 6, 4)->nullable();
            $table->decimal('liveness_score', 6, 4)->nullable();
            $table->decimal('spoof_score', 6, 4)->nullable();
            $table->string('face_hash', 64)->nullable()->index();
            $table->string('document_type', 64)->nullable();
            $table->string('document_number')->nullable();
            $table->json('meta')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('review_notes')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('verifications');
    }
};
