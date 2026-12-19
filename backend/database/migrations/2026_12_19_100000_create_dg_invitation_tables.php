<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 30)->nullable()->after('email');
            $table->enum('role', ['admin', 'user'])->default('user')->after('password');
        });

        Schema::create('templates', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('slug', 140)->unique();
            $table->string('category', 60)->default('Wedding');
            $table->string('layout_key', 60)->default('khmer-royal');
            $table->text('description')->nullable();
            $table->json('ui_config');
            $table->boolean('is_active')->default(true)->index();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('template_id')->constrained('templates')->restrictOnDelete();
            $table->string('title', 200);
            $table->string('slug', 160)->unique();
            $table->string('event_type', 50)->default('Wedding');
            $table->string('host_line', 150);
            $table->string('event_date', 40);
            $table->string('venue_name', 255);
            $table->string('venue_address', 255)->nullable();
            $table->string('map_url', 500)->nullable();
            $table->text('greeting_text')->nullable();
            $table->text('message_template')->nullable();
            $table->json('schedule')->nullable();
            $table->json('khqr_gift')->nullable();
            $table->json('gallery_images')->nullable();
            $table->string('bg_music_url', 500)->nullable();
            $table->enum('status', ['draft', 'published'])->default('published')->index();
            $table->timestamps();
        });

        Schema::create('guests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->string('prefix', 60)->nullable();
            $table->string('full_name', 150);
            $table->string('group_name', 60)->default('General');
            $table->string('phone', 30)->nullable();
            $table->unsignedTinyInteger('max_pax')->default(1);
            $table->string('invite_token', 32)->unique();
            $table->enum('send_status', ['not_sent', 'sent'])->default('not_sent');
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('opened_at')->nullable();
            $table->unsignedInteger('open_count')->default(0);
            $table->timestamp('checked_in_at')->nullable();
            $table->timestamps();

            $table->index(['event_id', 'send_status']);
        });

        Schema::create('rsvps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guest_id')->unique()->constrained('guests')->cascadeOnDelete();
            $table->enum('attendance', ['attending', 'declined']);
            $table->unsignedTinyInteger('guests_count')->default(1);
            $table->text('wish_message')->nullable();
            $table->timestamp('responded_at')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rsvps');
        Schema::dropIfExists('guests');
        Schema::dropIfExists('events');
        Schema::dropIfExists('templates');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['phone', 'role']);
        });
    }
};
