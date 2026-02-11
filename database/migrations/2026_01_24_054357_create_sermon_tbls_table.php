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
        Schema::create('sermon_tbls', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('description');
            $table->string('speaker');
            $table->string('youtube_url');
            $table->string('image_cover');
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sermon_tbls');
    }
};
