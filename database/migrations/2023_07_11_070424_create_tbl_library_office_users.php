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
        Schema::create('tbl_library_office_users', function (Blueprint $table) {
            $table->id('offc_user_id');
            $table->timestamps();
            $table->unsignedBigInteger('off_id');
            $table->foreign('off_id')->references('off_id')->on('tbl_library_offices');
            $table->string('access_lvl');
            $table->string('designation');
            $table->string('fn_name');
            $table->string('md_name')->nullable();
            $table->string('ln_name');
            $table->string('sx_name')->nullable();
            $table->string('username');
            $table->string('contact_no');
            $table->string('email');
            $table->string('password');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_library_office_users');
    }
};
