<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            if (! Schema::hasColumn('events', 'telegram_bot_token')) {
                $table->string('telegram_bot_token', 255)->nullable()->after('bg_music_url');
            }
            if (! Schema::hasColumn('events', 'telegram_chat_id')) {
                $table->string('telegram_chat_id', 100)->nullable()->after('telegram_bot_token');
            }
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $cols = [];
            if (Schema::hasColumn('events', 'telegram_bot_token')) {
                $cols[] = 'telegram_bot_token';
            }
            if (Schema::hasColumn('events', 'telegram_chat_id')) {
                $cols[] = 'telegram_chat_id';
            }
            if ($cols !== []) {
                $table->dropColumn($cols);
            }
        });
    }
};
