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
        Schema::create('strat_concern', function (Blueprint $table) {
            $table->increments('strat_concern_id ');
            $table->string('major_final_input');
            $table->string('description');
            $table->string('strat_concern_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('strat_concern');
    }
};
