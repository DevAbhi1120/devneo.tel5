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
        Schema::table('project_labours', function (Blueprint $table) {
            //
            $table->bigInteger('employment_type')->change();
            $table->bigInteger('employer_supplier')->change();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('project_labours', function (Blueprint $table) {
            //
        });
    }
};
