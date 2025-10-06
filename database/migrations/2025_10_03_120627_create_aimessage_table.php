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
        Schema::create('aimessage', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('conversationId');
            $table->string('role');
            $table->text('content');
            $table->dateTime('createdAt', 3)->useCurrent();

            $table->index(['conversationId', 'createdAt'], 'aimessage_conversationid_createdat_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aimessage');
    }
};
