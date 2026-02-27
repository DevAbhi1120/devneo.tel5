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
        Schema::table('assets', function (Blueprint $table) {
            //
            $table->bigInteger('asset_capacity')->unsigned()->nullable()->after('asset_type');
            $table->string('asset_name')->nullable()->after('asset_number');
            $table->bigInteger('supplier')->unsigned()->nullable()->after('asset_code')->comment('supplier cat id');
            $table->string('make_of_asset')->nullable()->after('registration_expiry_date');
            $table->string('model_of_asset')->nullable()->after('make_of_asset');
            $table->bigInteger('unit')->unsigned()->nullable()->after('model_of_asset');
            $table->string('rate')->nullable()->after('unit');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('assets', function (Blueprint $table) {
            //
            $table->dropColumn('asset_capacity');
            $table->dropColumn('asset_name');
            $table->dropColumn('supplier');
            $table->dropColumn('make_of_asset');
            $table->dropColumn('model_of_asset');
            $table->dropColumn('unit');
            $table->dropColumn('rate');

        });
    }
};
