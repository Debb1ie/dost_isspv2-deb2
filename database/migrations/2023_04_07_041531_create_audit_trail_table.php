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
        Schema::create('audit_trail', function (Blueprint $table) {
            $table->integer('log_id', true)->comment('Unique row identifier');
            $table->integer('log_usr_name')->comment('User full name');
            $table->integer('log_usr_id')->comment('User idnetification');
            $table->integer('log_action')->comment('User action identifier: 0 - Created; 1 - Added; 2 - Updated; 3 - Deleted');
            $table->timestamp('updated_at')->useCurrentOnUpdate()->useCurrent();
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
        Schema::dropIfExists('audit_trail');
    }
};
