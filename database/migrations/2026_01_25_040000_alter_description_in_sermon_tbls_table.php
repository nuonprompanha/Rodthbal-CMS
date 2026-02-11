<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('sermon_tbls', function (Blueprint $table) {
            DB::statement('ALTER TABLE sermon_tbls MODIFY description TEXT NOT NULL');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sermon_tbls', function (Blueprint $table) {
            DB::statement('ALTER TABLE sermon_tbls MODIFY description VARCHAR(255) NOT NULL');
        });
    }
};
