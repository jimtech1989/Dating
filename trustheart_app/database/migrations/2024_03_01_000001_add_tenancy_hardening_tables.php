<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * AMOUR.COM addendum (§152–§167): multi-tenancy, zero-hardcode content stores,
 * trigger engine, SEO tables, media library and provider registries.
 */
return new class extends Migration
{
    public function up(): void
    {
        // ---- F-TEN2: tenants -------------------------------------------------
        Schema::create('tenants', function (Blueprint $table) {
            $table->id();
            $table->string('name');                    // AMOUR.COM, Amour Kenya…
            $table->string('slug')->unique();          // amour, amour-ke
            $table->string('domain')->unique();        // amour.com, amour.ke
            $table->string('country', 2)->nullable();  // primary market ISO-2
            $table->string('default_locale', 8)->default('en');
            $table->string('default_currency', 3)->default('USD');
            $table->string('timezone')->default('UTC');
            $table->boolean('rtl')->default(false);
            $table->boolean('is_main')->default(false);
            $table->string('status')->default('active'); // active|suspended|archived
            $table->json('branding')->nullable();      // logo media ids, colors, fonts
            $table->json('settings')->nullable();      // tenant-level overrides
            $table->timestamps();
            $table->softDeletes();

            $table->index('country');
            $table->index('status');
        });

        // ---- F-HARD-001: DB translations ------------------------------------
        Schema::create('translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->nullable()->constrained()->nullOnDelete();
            $table->string('locale', 8)->default('en');
            $table->string('group')->default('app');   // app|validation|email|sms…
            $table->string('key');
            $table->text('value');
            $table->timestamps();

            $table->unique(['tenant_id', 'locale', 'group', 'key']);
        });

        // ---- F-TRG: trigger engine ------------------------------------------
        Schema::create('triggers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->nullable()->constrained()->nullOnDelete();
            $table->string('event_key')->index();      // user.registered, payment.succeeded…
            $table->string('channel')->index();        // sms|email|whatsapp|push|inapp
            $table->boolean('enabled')->default(true);
            $table->foreignId('template_id')->nullable();
            $table->unsignedInteger('delay_minutes')->default(0);
            $table->json('conditions')->nullable();
            $table->json('content')->nullable();       // per-channel editable body/subject
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();

            $table->unique(['tenant_id', 'event_key', 'channel']);
        });

        // ---- F-SEO8: SEO stores ---------------------------------------------
        Schema::create('seo_globals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->nullable()->constrained()->nullOnDelete();
            $table->string('key')->index();
            $table->text('value')->nullable();
            $table->unsignedBigInteger('media_id')->nullable(); // uploaded OG images
            $table->timestamps();

            $table->unique(['tenant_id', 'key']);
        });

        Schema::create('seo_pages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->nullable()->constrained()->nullOnDelete();
            $table->string('slug')->index();
            $table->string('locale', 8)->default('en');
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->unsignedBigInteger('og_media_id')->nullable();
            $table->string('canonical')->nullable();
            $table->boolean('noindex')->default(false);
            $table->json('schema_json')->nullable();
            $table->timestamps();

            $table->unique(['tenant_id', 'slug', 'locale']);
        });

        // ---- F-IMG / F-HARD-004: media library ------------------------------
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->nullable()->constrained()->nullOnDelete();
            $table->string('disk')->default('private');
            $table->string('path');                    // storage path above webroot
            $table->string('original_name');
            $table->string('mime', 100);
            $table->unsignedBigInteger('size');
            $table->unsignedInteger('width')->nullable();
            $table->unsignedInteger('height')->nullable();
            $table->string('alt_text')->nullable();
            $table->string('caption')->nullable();
            $table->string('credit')->nullable();
            $table->json('variants')->nullable();      // thumb/medium/webp/avif paths
            $table->json('tags')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['tenant_id', 'mime']);
        });

        // ---- F-CAP / F-WA: provider registries -------------------------------
        Schema::create('integration_providers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->nullable()->constrained()->nullOnDelete();
            $table->string('kind')->index();           // captcha|whatsapp|sms|email|ai|payment
            $table->string('driver')->index();         // turnstile, meta_cloud, stripe…
            $table->boolean('enabled')->default(false);
            $table->text('credentials')->nullable();   // encrypted JSON (Crypt)
            $table->json('config')->nullable();
            $table->timestamps();

            $table->unique(['tenant_id', 'kind', 'driver']);
        });

        // Tenant scoping columns on existing stores (F-TEN2-007).
        foreach (['settings', 'packages', 'coupons', 'cms_pages', 'reports'] as $tableName) {
            if (Schema::hasTable($tableName) && ! Schema::hasColumn($tableName, 'tenant_id')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->foreignId('tenant_id')->nullable()->after('id')->constrained()->nullOnDelete();
                });
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('integration_providers');
        Schema::dropIfExists('media');
        Schema::dropIfExists('seo_pages');
        Schema::dropIfExists('seo_globals');
        Schema::dropIfExists('triggers');
        Schema::dropIfExists('translations');
        Schema::dropIfExists('tenants');
    }
};
