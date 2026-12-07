<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // F-AUTH2-009/010 — lockout with progressive delays
            $table->unsignedInteger('failed_login_count')->default(0);
            $table->timestamp('locked_until')->nullable();
            // F-AUTH2-012 — password history anchor
            $table->timestamp('password_changed_at')->nullable();
            // F-AUTH2-021..023 — onboarding checklist persistence
            $table->timestamp('onboarding_completed_at')->nullable();
            // F-AUTH2-043..046 — preference bundle (notification per channel,
            // theme, accessibility, distance unit, visibility toggles)
            $table->json('preferences')->nullable();
            // F-AUTH2-001/002 — pending contact changes
            $table->string('new_email')->nullable();
            $table->string('new_phone', 32)->nullable();
        });

        Schema::create('password_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('password_hash');
            $table->timestamps();

            $table->index(['user_id', 'id']);
        });

        Schema::create('trusted_devices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('device_fingerprint', 64)->index();
            $table->string('label')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 500)->nullable();
            $table->string('country', 2)->nullable();
            $table->timestamp('last_used_at')->nullable();
            $table->timestamp('revoked_at')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'device_fingerprint']);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'failed_login_count', 'locked_until', 'password_changed_at',
                'onboarding_completed_at', 'preferences', 'new_email', 'new_phone',
            ]);
        });

        Schema::dropIfExists('password_history');
        Schema::dropIfExists('trusted_devices');
    }
};
