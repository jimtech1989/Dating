<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Security hardening + world-class feature tables (F-SEC2 / F-WC):
 * ip_blocks, security_settings, wallets, referrals, date_checkins,
 * support_tickets, outbound webhooks, experiments, search_alerts.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ip_blocks', function (Blueprint $table) {
            $table->id();
            $table->string('ip', 45)->index();
            $table->string('reason', 180)->nullable();
            $table->foreignId('tenant_id')->nullable()->constrained('tenants')->nullOnDelete();
            $table->boolean('active')->default(true)->index();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
            $table->unique(['ip', 'tenant_id']);
        });

        Schema::create('security_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->nullable()->constrained('tenants')->cascadeOnDelete();
            $table->string('key', 120);
            $table->text('value')->nullable();
            $table->string('description', 255)->nullable();
            $table->timestamps();
            $table->unique(['tenant_id', 'key']);
        });

        // Wallet & credits ecosystem (F-WC10).
        Schema::create('wallets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('currency', 3)->default('KES');
            $table->bigInteger('balance_credits')->default(0);
            $table->timestamps();
        });

        Schema::create('wallet_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wallet_id')->constrained()->cascadeOnDelete();
            $table->bigInteger('amount')->comment('signed: +credit, -debit');
            $table->string('type', 40)->index();
            $table->string('reference', 120)->unique();
            $table->string('description', 255)->nullable();
            $table->timestamps();
        });

        // Referral programme (F-WC11).
        Schema::create('referrals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('referrer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('referred_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('code', 24)->unique();
            $table->string('status', 24)->default('pending')->index();
            $table->integer('reward_credits')->default(0);
            $table->timestamp('rewarded_at')->nullable();
            $table->timestamps();
        });

        // Date safety toolkit (F-WC24).
        Schema::create('date_checkins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title', 180);
            $table->timestamp('starts_at');
            $table->timestamp('checkin_due_at');
            $table->timestamp('checked_in_at')->nullable();
            $table->string('status', 24)->default('scheduled')->index();
            $table->text('emergency_contacts')->nullable()->comment('JSON encrypted at rest');
            $table->timestamps();
        });

        // Support desk (F-WC27).
        Schema::create('support_tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('subject', 180);
            $table->string('category', 60)->index();
            $table->string('priority', 24)->default('normal');
            $table->string('status', 24)->default('open')->index();
            $table->timestamp('first_response_at')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
        });

        Schema::create('support_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('support_ticket_id')->constrained()->cascadeOnDelete();
            $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('from_staff')->default(false);
            $table->text('body');
            $table->timestamps();
        });

        // Outbound webhooks (F-WC46).
        Schema::create('webhook_endpoints', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->nullable()->constrained('tenants')->cascadeOnDelete();
            $table->string('url', 500);
            $table->string('secret', 120)->comment('HMAC signing secret, encrypted at rest');
            $table->json('events');
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('webhook_deliveries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('webhook_endpoint_id')->constrained()->cascadeOnDelete();
            $table->string('event', 120)->index();
            $table->json('payload');
            $table->smallInteger('attempts')->default(0);
            $table->string('status', 24)->default('pending')->index();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamps();
        });

        // Experimentation (F-WC36).
        Schema::create('experiments', function (Blueprint $table) {
            $table->id();
            $table->string('key', 120)->unique();
            $table->string('name', 180);
            $table->json('variants');
            $table->string('status', 24)->default('draft')->index();
            $table->timestamps();
        });

        Schema::create('experiment_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('experiment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('variant', 60);
            $table->boolean('converted')->default(false);
            $table->timestamps();
            $table->unique(['experiment_id', 'user_id']);
        });

        // Saved searches & alerts (F-WC17).
        Schema::create('search_alerts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name', 120);
            $table->json('criteria');
            $table->string('frequency', 24)->default('daily');
            $table->boolean('enabled')->default(true);
            $table->timestamp('last_run_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach ([
            'search_alerts', 'experiment_assignments', 'experiments', 'webhook_deliveries',
            'webhook_endpoints', 'support_messages', 'support_tickets', 'date_checkins',
            'referrals', 'wallet_entries', 'wallets', 'security_settings', 'ip_blocks',
        ] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
