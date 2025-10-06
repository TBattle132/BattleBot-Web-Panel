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
        Schema::create('aiconversation', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('guildId', 32);
            $table->string('channelId', 32);
            $table->string('userId', 32);
            $table->text('rollingSummary')->nullable();
            $table->dateTime('createdAt', 3)->useCurrent();
            $table->dateTime('updatedAt', 3);

            $table->index(['guildId', 'channelId', 'userId'], 'aiconversation_guildid_channelid_userid_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aiconversation');
    }
};
