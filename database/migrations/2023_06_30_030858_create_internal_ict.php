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
        Schema::create('internal_ict', function (Blueprint $table) {
            $table->integer('internal_ictID', true);
            $table->string('internal_name');
            $table->string('internal_objectives');
            $table->date('internal_from');
            $table->date('internal_to');
            $table->integer('funding_source_ID');
            $table->foreign('funding_source_ID')->references('funding_source_ID')->on('funding_source')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('internal_ict');
    }
};
