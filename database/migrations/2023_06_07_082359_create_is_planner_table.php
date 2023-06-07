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
        Schema::create('is_planner', function (Blueprint $table) {
<<<<<<<< HEAD:database/backup/2023_05_25_015315_create_is_planner.php
            $table->increments('is_planner_id');
========
            $table->integer('is_planner_id', true);
>>>>>>>> 8005a0f5da22a99cc30805d57b2ef03818131fe9:database/migrations/2023_06_07_082359_create_is_planner_table.php
            $table->string('nameIsPlanner');
            $table->string('emailAdd');
            $table->string('plantillaPosition');
            $table->string('contactNum');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('is_planner');
    }
};
