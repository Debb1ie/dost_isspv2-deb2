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
        Schema::create('tbl_ict_structure', function (Blueprint $table) {
            $table->id('resource_ict_struct_id');
            $table->longText('exist_ict_diagram');
            $table->string('ict_struct_desc');
            $table->longText('proposed_ict_diagram');
            $table->string('proposed_ict_desc');
            $table->longText('placement_ict_diagram');
            $table->string('placement_ict_desc');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_ict_structure');
    }
};
