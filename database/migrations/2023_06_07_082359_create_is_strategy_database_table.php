<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('is_strategy_database', function (Blueprint $table) {
            $table->integer('databaseID', true);
            $table->string('dbname');
            $table->string('status');
            $table->string('info_system_serve');
            $table->string('data_archiving');
            $table->string('users');
            $table->string('owner');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('is_strategy_database');
    }
};
