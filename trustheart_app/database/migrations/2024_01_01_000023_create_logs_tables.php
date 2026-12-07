<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sms_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('provider', 64)->index();
            $table->string('to', 32)->index();
            $table->string('from', 32)->nullable();
            $table->text('body');
            $table->string('purpose', 64)->default('transactional')->index();
            $table->string('status', 32)->default('sent')->index();
            $table->string('provider_message_id', 128)->nullable();
            $table->decimal('cost', 12, 4)->default(0);
            $table->string('currency', 8)->default('USD');
            $table->unsignedSmallInteger('segments')->default(1);
            $table->string('dlr_status', 32)->nullable();
            $table->timestamp('dlr_at')->nullable();
            $table->text('error')->nullable();
            $table->unsignedBigInteger('campaign_id')->nullable();
            $table->timestamps();
        });

        Schema::create('email_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('provider', 64)->index();
            $table->string('to', 191)->index();
            $table->string('from', 191)->nullable();
            $table->string('subject');
            $table->string('template', 128)->nullable();
            $table->string('purpose', 64)->default('transactional')->index();
            $table->string('status', 32)->default('sent')->index();
            $table->string('provider_message_id', 128)->nullable();
            $table->timestamp('opened_at')->nullable();
            $table->timestamp('clicked_at')->nullable();
            $table->timestamp('bounced_at')->nullable();
            $table->timestamp('complained_at')->nullable();
            $table->timestamp('unsubscribed_at')->nullable();
            $table->text('error')->nullable();
            $table->unsignedBigInteger('campaign_id')->nullable();
            $table->timestamps();
        });

        Schema::create('ai_usage_logs', function (Blueprint $table) {
            $table->id();
            $table->string('provider', 64)->index();
            $table->string('capability', 64)->index();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedInteger('tokens_in')->default(0);
            $table->unsignedInteger('tokens_out')->default(0);
            $table->decimal('cost_usd', 12, 6)->default(0);
            $table->unsignedInteger('latency_ms')->default(0);
            $table->string('status', 16)->default('ok')->index();
            $table->text('error')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sms_logs');
        Schema::dropIfExists('email_logs');
        Schema::dropIfExists('ai_usage_logs');
    }
};
