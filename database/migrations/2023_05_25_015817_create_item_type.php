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
        Schema::create('item_type', function (Blueprint $table) {
            $table->increments('item_ID');
            $table->string('item_types');
            $table->string('ict_proj_office_prod');
            $table->string('co_mooe');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('item_type');
    }
};
