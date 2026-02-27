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
            $table->string('plant_code')->nullable()->after('plant_name');
            $table->bigInteger('plant_capacity')->unsigned()->nullable()->after('plant_type');
            $table->string('registration_number')->nullable()->after('plant_capacity');
            $table->date('registration_expiry_date')->nullable()->after('registration_number');
            $table->string('make_of_asset')->nullable()->after('registration_expiry_date');
            $table->string('model_of_asset')->nullable()->after('make_of_asset');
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
            $table->dropColumn('plant_code');
            $table->dropColumn('plant_capacity');
            $table->dropColumn('registration_number');
            $table->dropColumn('registration_expiry_date');
            $table->dropColumn('make_of_asset');
            $table->dropColumn('model_of_asset');
        });
    }
};
