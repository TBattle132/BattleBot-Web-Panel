<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Create if missing
        if (!Schema::hasTable('bot_actions')) {
            Schema::create('bot_actions', function (Blueprint $t) {
                $t->bigIncrements('id');
                $t->string('action');                    // e.g. leave_guild
                $t->string('guild_id');                  // discord guild id (string)
                $t->unsignedBigInteger('user_id')->nullable(); // panel user id
                $t->json('meta')->nullable();            // freeform JSON
                $t->string('status')->default('pending'); // pending|done|failed
                $t->timestamp('created_at')->useCurrent();
                $t->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
            });
            return;
        }

        // Table exists: add/fix columns WITHOUT nuking data
        Schema::table('bot_actions', function (Blueprint $t) {
            if (!Schema::hasColumn('bot_actions', 'action'))   $t->string('action')->nullable()->after('id');
            if (!Schema::hasColumn('bot_actions', 'guild_id')) $t->string('guild_id')->nullable();
            if (!Schema::hasColumn('bot_actions', 'user_id'))  $t->unsignedBigInteger('user_id')->nullable();
            if (!Schema::hasColumn('bot_actions', 'meta'))     $t->json('meta')->nullable();
            if (!Schema::hasColumn('bot_actions', 'status'))   $t->string('status')->default('pending');

            if (!Schema::hasColumn('bot_actions', 'created_at')) $t->timestamp('created_at')->useCurrent();
            if (!Schema::hasColumn('bot_actions', 'updated_at')) $t->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();

            // If an old column named `type` exists and blocks inserts (NOT required), drop it.
            if (Schema::hasColumn('bot_actions', 'type')) {
                $t->dropColumn('type');
            }
        });

        // Ensure NOT NULL where we expect values going forward
        Schema::table('bot_actions', function (Blueprint $t) {
            $t->string('action')->nullable(false)->change();
            $t->string('guild_id')->nullable(false)->change();
        });
    }

    public function down(): void
    {
        // leave table as-is (safe down)
    }
};
