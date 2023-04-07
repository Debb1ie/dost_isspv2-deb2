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
        Schema::create('tblorganization', function (Blueprint $table) {
            $table->increments('org_id')->comment('Organization ID. A unique identification of records.');
            $table->string('org_name')->comment('Name of agency.');
            $table->string('org_acronym', 30)->comment('Short name or acronym.');
            $table->string('org_region')->comment('Address of the agency.');
            $table->integer('org_user')->comment('ID of of user who has access to organization profile');
            $table->integer('org_type')->comment('Indicator of organization: 0 - Agency; 1 - Department');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tblorganization');
    }
};
