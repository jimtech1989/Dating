<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('phone', 32)->nullable()->unique();
            $table->timestamp('phone_verified_at')->nullable();

            // Identity / orientation (inclusive)
            $table->string('gender', 32)->nullable();
            $table->string('gender_custom')->nullable();
            $table->string('pronouns', 32)->nullable();
            $table->string('orientation', 32)->nullable();
            $table->date('dob')->nullable();

            // Location
            $table->string('country', 2)->nullable()->index();
            $table->string('city')->nullable()->index();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('timezone', 64)->nullable();
            $table->string('locale', 8)->default('en');
            $table->string('currency', 8)->default('KES');

            // Referrals
            $table->string('referral_code', 32)->nullable()->unique();
            $table->foreignId('referred_by')->nullable()->constrained('users')->nullOnDelete();

            // 2FA
            $table->text('two_factor_secret')->nullable();
            $table->text('two_factor_recovery_codes')->nullable();
            $table->timestamp('two_factor_confirmed_at')->nullable();

            // Safety / fraud
            $table->timestamp('last_seen_at')->nullable()->index();
            $table->boolean('is_banned')->default(false)->index();
            $table->timestamp('banned_at')->nullable();
            $table->string('ban_reason')->nullable();
            $table->timestamp('shadow_banned_at')->nullable();
            $table->decimal('fraud_score', 5, 2)->default(0);
            $table->unsignedSmallInteger('onboarding_step')->default(0);

            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
