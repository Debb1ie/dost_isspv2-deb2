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
        Schema::create('cross_agency', function (Blueprint $table) {
            $table->integer('cross_agency_ID', true);
            $table->string('cross_name');
            $table->string('cross_objectives');
            $table->date('cross_from');
            $table->date('cross_to');
            $table->string('cross_lead');
            $table->string('cross_implementing');
            $table->integer('funding_source_ID');
            $table->foreign('funding_source_ID')->references('funding_source_ID')->on('funding_source')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cross_agency');
    }
};
