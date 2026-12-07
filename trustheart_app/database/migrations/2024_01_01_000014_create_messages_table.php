<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conversation_id')->constrained()->cascadeOnDelete();
            $table->foreignId('sender_id')->constrained('users')->cascadeOnDelete();
            $table->string('type', 16)->default('text');
            $table->text('body')->nullable();
            $table->string('attachment_path')->nullable();
            $table->json('attachment_meta')->nullable();
            $table->foreignId('reply_to_id')->nullable()->constrained('messages')->nullOnDelete();
            $table->json('reactions')->nullable();
            $table->text('translated_body')->nullable();
            $table->string('translated_locale', 8)->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('read_at')->nullable()->index();
            $table->timestamp('edited_at')->nullable();
            $table->timestamp('deleted_for_sender_at')->nullable();
            $table->timestamp('deleted_for_everyone_at')->nullable();
            $table->json('moderation_flags')->nullable();
            $table->boolean('scam_flagged')->default(false)->index();
            $table->unsignedSmallInteger('credits_used')->default(0);
            $table->timestamps();

            $table->index(['conversation_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
