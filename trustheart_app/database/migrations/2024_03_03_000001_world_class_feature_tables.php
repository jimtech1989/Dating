<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * World-class feature tables — completing the F-WC catalogue in code:
 * events/RSVPs (F-WC3), stories (F-WC5), gifts (F-WC9), loyalty (F-WC12),
 * compatibility answers (F-WC7), moderation cases (F-WC25).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->nullable()->constrained('tenants')->cascadeOnDelete();
            $table->foreignId('host_id')->constrained('users')->cascadeOnDelete();
            $table->string('title', 180);
            $table->text('description')->nullable();
            $table->string('type', 24)->default('in_person'); // online|in_person|hybrid
            $table->string('category', 60)->index();
            $table->string('venue', 255)->nullable();
            $table->string('city', 120)->index();
            $table->string('country', 2)->index();
            $table->decimal('lat', 10, 7)->nullable();
            $table->decimal('lng', 10, 7)->nullable();
            $table->timestamp('starts_at')->index();
            $table->timestamp('ends_at')->nullable();
            $table->unsignedInteger('capacity')->default(50);
            $table->string('privacy', 24)->default('public'); // public|members|invite_only
            $table->string('status', 24)->default('draft')->index();
            $table->foreignId('banner_media_id')->nullable();
            $table->timestamps();
        });

        Schema::create('event_rsvps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('status', 24)->default('going'); // going|maybe|waitlist|checked_in|cancelled
            $table->timestamp('checked_in_at')->nullable();
            $table->timestamps();
            $table->unique(['event_id', 'user_id']);
        });

        Schema::create('stories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('type', 24)->default('photo'); // photo|video|text|voice
            $table->foreignId('media_id')->nullable();
            $table->text('body')->nullable();
            $table->string('audience', 24)->default('matches'); // everyone|matches|close_friends
            $table->timestamp('expires_at')->index();
            $table->timestamp('published_at')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('story_views', function (Blueprint $table) {
            $table->id();
            $table->foreignId('story_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['story_id', 'user_id']);
        });

        Schema::create('gifts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->nullable()->constrained('tenants')->cascadeOnDelete();
            $table->string('name', 120);
            $table->string('category', 60)->index();
            $table->unsignedInteger('price_credits');
            $table->foreignId('media_id')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('gift_sends', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gift_id')->constrained()->cascadeOnDelete();
            $table->foreignId('sender_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('recipient_id')->constrained('users')->cascadeOnDelete();
            $table->string('message', 500)->nullable();
            $table->string('status', 24)->default('delivered'); // delivered|declined|refunded
            $table->string('reference', 120)->unique();
            $table->timestamps();
        });

        Schema::create('loyalty_ledgers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->bigInteger('points'); // signed
            $table->string('type', 40)->index();
            $table->string('reference', 120)->unique();
            $table->string('description', 255)->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });

        Schema::create('compatibility_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('dimension', 60)->index(); // values|attachment|love_language…
            $table->unsignedSmallInteger('question_no');
            $table->smallInteger('answer');
            $table->timestamps();
            $table->unique(['user_id', 'dimension', 'question_no']);
        });

        Schema::create('moderation_cases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->nullable()->constrained('tenants')->cascadeOnDelete();
            $table->morphs('subject'); // reported model (user, message, story…)
            $table->foreignId('reporter_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('assignee_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('category', 60)->index();
            $table->string('severity', 24)->default('normal');
            $table->string('status', 24)->default('open')->index();
            $table->string('resolution', 60)->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('first_action_at')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach ([
            'moderation_cases', 'compatibility_answers', 'loyalty_ledgers', 'gift_sends',
            'gifts', 'story_views', 'stories', 'event_rsvps', 'events',
        ] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
