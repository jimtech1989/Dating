<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Schema completion (Part 24): columns the application writes but no migration
 * ever created. Found by tools/schema_audit.py — every add is guarded with
 * hasColumn() so the migration is idempotent against already-provisioned
 * databases (e.g. a partially-installed Hostinger DB).
 */
return new class extends Migration
{
    public function up(): void
    {
        // Message model fillable + creating hook write a ULID on every message.
        if (! Schema::hasColumn('messages', 'ulid')) {
            Schema::table('messages', function (Blueprint $table) {
                $table->char('ulid', 26)->nullable()->unique()->after('id');
            });
        }

        // PackageCatalogSeeder (multi-currency subscription catalogue).
        Schema::table('packages', function (Blueprint $table) {
            foreach ([
                ['code', fn () => $table->string('code', 64)->nullable()->unique()],
                ['billing_interval', fn () => $table->string('billing_interval', 16)->nullable()],
                ['price_usd', fn () => $table->decimal('price_usd', 12, 2)->default(0)],
                ['price_gbp', fn () => $table->decimal('price_gbp', 12, 2)->default(0)],
                ['price_eur', fn () => $table->decimal('price_eur', 12, 2)->default(0)],
                ['trial_days', fn () => $table->unsignedSmallInteger('trial_days')->default(0)],
                ['free_daily_messages', fn () => $table->unsignedInteger('free_daily_messages')->default(0)],
            ] as [$col, $add]) {
                if (! Schema::hasColumn('packages', $col)) {
                    $add();
                }
            }
        });
    }

    public function down(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->dropColumn('ulid');
        });
        Schema::table('packages', function (Blueprint $table) {
            $table->dropColumn([
                'code', 'billing_interval', 'price_usd', 'price_gbp', 'price_eur',
                'trial_days', 'free_daily_messages',
            ]);
        });
    }
};
