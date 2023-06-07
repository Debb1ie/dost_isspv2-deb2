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
        Schema::create('strat_concern', function (Blueprint $table) {
<<<<<<<< HEAD:database/backup/2023_05_25_015942_create_strat_concern.php
            $table->increments('strat_concern_id');
========
            $table->integer('strat_concern_id', true);
>>>>>>>> 8005a0f5da22a99cc30805d57b2ef03818131fe9:database/migrations/2023_06_07_082359_create_strat_concern_table.php
            $table->string('major_final_input');
            $table->string('description');
            $table->string('strat_concern_type');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('strat_concern');
    }
};
