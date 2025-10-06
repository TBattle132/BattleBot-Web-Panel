<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Discord snowflakes fit in unsigned BIGINT
            if (!Schema::hasColumn('users', 'discord_id')) {
                $table->unsignedBigInteger('discord_id')->unique()->after('id');
            }

            // Add whatever your DiscordController writes (keep nullable to be safe)
            if (!Schema::hasColumn('users', 'discord_username')) {
                $table->string('discord_username')->nullable()->after('name');
            }
            if (!Schema::hasColumn('users', 'discord_avatar')) {
                $table->string('discord_avatar')->nullable()->after('discord_username');
            }
            if (!Schema::hasColumn('users', 'discord_access_token')) {
                $table->text('discord_access_token')->nullable()->after('discord_avatar');
            }
            if (!Schema::hasColumn('users', 'discord_refresh_token')) {
                $table->text('discord_refresh_token')->nullable()->after('discord_access_token');
            }
            if (!Schema::hasColumn('users', 'discord_token_expires_at')) {
                $table->timestamp('discord_token_expires_at')->nullable()->after('discord_refresh_token');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $drops = [
                'discord_id','discord_username','discord_avatar',
                'discord_access_token','discord_refresh_token','discord_token_expires_at'
            ];
            foreach ($drops as $col) {
                if (Schema::hasColumn('users', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
