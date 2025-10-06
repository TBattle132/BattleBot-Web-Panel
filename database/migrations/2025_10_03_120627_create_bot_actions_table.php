<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bot_actions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('action');
            $table->string('guild_id');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->json('meta')->nullable();
            $table->string('status')->default('pending');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrentOnUpdate()->useCurrent();

            $table->index(['status', 'id'], 'bot_actions_status_id_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bot_actions');
    }
};
