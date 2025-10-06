<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('bot_actions')) {
            Schema::table('bot_actions', function (Blueprint $t) {
                // helps: WHERE status='pending' ORDER BY id LIMIT 10
                $t->index(['status', 'id'], 'bot_actions_status_id_idx');
            });
        }
    }
    public function down(): void
    {
        if (Schema::hasTable('bot_actions')) {
            Schema::table('bot_actions', function (Blueprint $t) {
                $t->dropIndex('bot_actions_status_id_idx');
            });
        }
    }
};
