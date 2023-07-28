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
        Schema::create('cross_deliverables', function (Blueprint $table) {
            $table->integer('cross_deliverablesID', true);
            $table->string('cross_deliverables');
            $table->integer('cross_agency_ID');
            $table->foreign('cross_agency_ID')->references('cross_agency_ID')->on('cross_agency')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cross_deliverables');
    }
};
