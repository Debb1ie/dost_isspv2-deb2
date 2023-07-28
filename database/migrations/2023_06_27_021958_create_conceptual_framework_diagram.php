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
        Schema::create('conceptual_framework_diagram', function (Blueprint $table) {
            $table->integer('con_frame_diagram_id', true);
            $table->longText('conceptual_diagram');
            $table->string('conceptual_descript');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('conceptual_framework_diagram');
    }
};
