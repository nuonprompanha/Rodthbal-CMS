<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('budgets_tbl', function (Blueprint $table) {
            $table->id();
            $table->string('id_reference')->unique();
            $table->enum('budget_type', ['income', 'expend']);
            $table->string('budget_title');
            $table->date('budget_date');
            $table->year('budget_year');
            $table->text('budget_description')->nullable();
            $table->decimal('budget_amount_khr', 15, 2);
            $table->decimal('budget_amount_usd', 15, 2);
            $table->string('budget_attach')->nullable();
            $table->string('holder');
            $table->string('created_by');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('budgets_tbl');
    }
};
