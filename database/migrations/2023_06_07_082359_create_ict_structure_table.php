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
        Schema::create('ict_structure', function (Blueprint $table) {
            $table->integer('ict_structure_id', true);
            $table->longText('exist_ict');
            $table->longText('proposed_ict');
            $table->longText('placement_ict');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ict_structure');
    }
};
