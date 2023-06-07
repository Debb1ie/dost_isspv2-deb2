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
        Schema::create('ict_structure', function (Blueprint $table) {
            $table->increments('ict_structure_id');
            $table->longText('exist_ict');
            $table->longText('proposed_ict');
            $table->longText('placement_ict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ict_structure');
    }
};
