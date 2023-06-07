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
        Schema::create('is_planner', function (Blueprint $table) {
            $table->increments('is_planner_id ');
            $table->string('nameIsPlanner');
            $table->string('emailAdd');
            $table->string('plantillaPosition');
            $table->string('contactNum');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('is_planner');
    }
};
