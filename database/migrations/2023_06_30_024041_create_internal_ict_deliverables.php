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
        Schema::create('internal_ict_deliverables', function (Blueprint $table) {
            $table->integer('deliverables_id', true);
            $table->string('deliverables');
            $table->integer('internal_ictID');
            $table->foreign('internal_ictID')->references('internal_ictID')->on('internal_ict')->onDelete('cascade');
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('internal_ict_deliverables');
    }
};
