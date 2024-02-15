<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     *
     */
    public function up(): void
    {
        Schema::create('performance_measurement_framework', function (Blueprint $table) {
            $table->integer('pmf_id', true);
            $table->string('hierarchy_targeted');
            $table->string('ovi');
            $table->string('baseline_data');
            $table->string('targets');
            $table->string('data_collection_method');
            $table->string('res_collect_data');
        });
    }

    /**
     * Reverse the migrations.
     * 
     *
     */
    public function down(): void
    {
        Schema::dropIfExists('performance_measurement_framework');
    }
};
