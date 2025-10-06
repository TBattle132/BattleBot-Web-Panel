<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('bot_audit_logs')) {
            Schema::table('bot_audit_logs', function (Blueprint $t) {
                if (!Schema::hasColumn('bot_audit_logs', 'summary')) {
                    $t->string('summary', 255)->nullable()->after('action');
                }
                $t->index(['action', 'created_at'], 'bal_action_created_idx');
                $t->index('guild_id', 'bal_guild_idx');
            });
        }
    }
    public function down(): void
    {
        if (Schema::hasTable('bot_audit_logs')) {
            Schema::table('bot_audit_logs', function (Blueprint $t) {
                $t->dropIndex('bal_action_created_idx');
                $t->dropIndex('bal_guild_idx');
                // leave "summary" in place for safety
            });
        }
    }
};
