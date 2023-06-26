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
        Schema::create('organizational_profile', function (Blueprint $table) {
            $table->integer('org_id', true);
            $table->string('legal_basis');
            $table->string('function_prof');
            $table->longText('functional_interaface');
            $table->longText('mission');
            $table->longText('vision');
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
        Schema::dropIfExists('organizational_profile');
    }
};
