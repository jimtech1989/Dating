<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Failed login attempts are recorded with user_id = NULL (the account is
 * unknown by definition). The original column was constrained NOT NULL, so
 * every wrong-password attempt 500ed on the integrity violation.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('login_history', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('login_history', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable(false)->change();
        });
    }
};
