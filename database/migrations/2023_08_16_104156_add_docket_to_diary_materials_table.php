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
        Schema::table('diary_materials', function (Blueprint $table) {
            //
            $table->bigInteger('docket')->unsigned()->nullable()->after('submitted_by');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('diary_materials', function (Blueprint $table) {
            //
            $table->dropColumn('docket');

        });
    }
};
