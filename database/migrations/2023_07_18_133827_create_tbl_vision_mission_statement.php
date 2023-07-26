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
        Schema::create('tbl_vision_mission_statement', function (Blueprint $table) {
            $table->integer('org_id', true);
            $table->longText('legal_basis');
            $table->longText('functions');
            $table->longText('mission');
            $table->longText('vision');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_vision_mission_statement');
    }
};
