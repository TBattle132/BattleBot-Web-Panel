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
        Schema::create('voicestate', function (Blueprint $table) {
            $table->string('guildId')->primary();
            $table->string('channelId');
            $table->string('lastTrackUrl')->nullable();
            $table->boolean('paused')->default(false);
            $table->dateTime('updatedAt', 3);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('voicestate');
    }
};
