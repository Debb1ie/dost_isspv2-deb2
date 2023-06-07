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
        Schema::create('information_system', function (Blueprint $table) {
            $table->integer('information_system_id', true);
            $table->string('name_info_system');
            $table->string('name_sub_system');
            $table->longText('description');
            $table->string('status');
            $table->string('dev_strategy');
            $table->string('com_scheme');
            $table->string('internal_user');
            $table->string('external_user');
            $table->string('owners');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('information_system');
    }
};
