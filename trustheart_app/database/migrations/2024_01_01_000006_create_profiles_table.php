<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('headline', 160)->nullable();
            $table->text('bio')->nullable();
            $table->unsignedSmallInteger('height_cm')->nullable();
            $table->string('education')->nullable();
            $table->string('religion')->nullable();
            $table->string('smoking', 32)->nullable();
            $table->string('drinking', 32)->nullable();
            $table->string('children', 32)->nullable();
            $table->string('pets', 32)->nullable();
            $table->string('occupation')->nullable();
            $table->string('industry')->nullable();
            $table->string('intent', 32)->nullable()->index();
            $table->json('looking_for')->nullable();
            $table->json('languages')->nullable();
            $table->json('interests')->nullable();
            $table->json('lifestyle')->nullable();
            $table->unsignedTinyInteger('completeness')->default(0);
            $table->string('visibility', 32)->default('public'); // public|verified_only|hidden
            $table->boolean('incognito')->default(false);
            $table->boolean('hide_from_search')->default(false);
            $table->boolean('verified_only_inbox')->default(false);
            $table->boolean('show_last_seen')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
