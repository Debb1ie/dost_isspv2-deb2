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
        Schema::create('tbluser_profile', function (Blueprint $table) {
            $table->unsignedBigInteger('usr_id')->unique('usr_id');
            $table->string('usr_nm_first');
            $table->string('usr_nm_middle');
            $table->string('usr_nm_last');
            $table->tinyInteger('usr_role')->default(0)->comment('0 - User; 1 - Admin');
            $table->timestamp('updated_at')->useCurrent();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tbluser_profile');
    }
};
