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
            $table->tinyInteger('labour_type')->nullable()->comment('1=neo,2=hire')->after('add_to_diary');
            $table->string('labour_agency')->nullable()->after('labour_type');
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
            $table->dropColumn('labour_type');
            $table->dropColumn('labour_agency');
        });
    }
};
