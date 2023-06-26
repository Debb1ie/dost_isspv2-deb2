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
            $table->integer('strat_concern_id', true);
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
