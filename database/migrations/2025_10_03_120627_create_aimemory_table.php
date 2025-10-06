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
        Schema::create('aimemory', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('guildId', 32);
            $table->string('userId', 32)->nullable();
            $table->string('label');
            $table->text('value');
            $table->double('score')->nullable();
            $table->dateTime('createdAt', 3)->useCurrent();
            $table->dateTime('updatedAt', 3);

            $table->index(['guildId', 'userId'], 'aimemory_guildid_userid_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aimemory');
    }
};
