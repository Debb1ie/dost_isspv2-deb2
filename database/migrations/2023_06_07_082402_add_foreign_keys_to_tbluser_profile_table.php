<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tbluser_profile', function (Blueprint $table) {
            $table->foreign(['usr_id'], 'tbluser_profile_ibfk_1')->references(['id'])->on('users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tbluser_profile', function (Blueprint $table) {
            $table->dropForeign('tbluser_profile_ibfk_1');
        });
    }
};
