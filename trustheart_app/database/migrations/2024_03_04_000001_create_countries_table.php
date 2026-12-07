<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Reference table of countries (dial codes, currency, locale, geo regions).
 * Seeded by Database\Seeders\CountrySeeder (236 ISO entries).
 *
 * Added in Part 23: the seeder existed but no migration ever created the
 * table — `db:seed` failed on every fresh install with
 * "Table '...countries' doesn't exist".
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('countries', function (Blueprint $table) {
            $table->id();
            $table->string('iso2', 2)->unique();
            $table->string('name');
            $table->string('iso3', 3)->nullable();
            $table->string('dial_code', 16)->nullable();
            $table->string('currency', 8)->nullable();
            $table->string('locale', 8)->nullable();
            $table->string('timezone', 64)->nullable();
            $table->string('region', 64)->nullable();
            $table->string('sub_region', 64)->nullable();
            $table->boolean('enabled')->default(true);
            $table->timestamps();

            $table->index('region');
            $table->index('enabled');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('countries');
    }
};
