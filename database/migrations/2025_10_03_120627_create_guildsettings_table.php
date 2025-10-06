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
        Schema::create('guildsettings', function (Blueprint $table) {
            $table->string('guildId')->primary();
            $table->string('locale')->default('en-US');
            $table->boolean('aiEnabled')->default(true);
            $table->boolean('automodManaged')->default(true);
            $table->json('pluginSettings');
            $table->boolean('voiceAutoRejoin')->default(true);
            $table->string('voicePreferredChan')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('guildsettings');
    }
};
