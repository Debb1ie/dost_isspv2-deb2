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
            $table->integer('is_planner_id', true);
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
