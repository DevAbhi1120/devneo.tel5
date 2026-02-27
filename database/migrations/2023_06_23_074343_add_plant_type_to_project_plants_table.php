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
        Schema::table('project_plants', function (Blueprint $table) {
            //
            $table->bigInteger('plant_type')->unsigned()->nullable()->after('plant_id');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('project_plants', function (Blueprint $table) {
            //
            $table->dropColumn('plant_type');
        });
    }
};
