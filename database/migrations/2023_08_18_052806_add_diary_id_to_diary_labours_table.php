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
        Schema::table('diary_labours', function (Blueprint $table) {
            //
            $table->string('diary_id')->nullable()->after('labour_type');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('diary_labours', function (Blueprint $table) {
            //
            $table->dropColumn('diary_id');

        });
    }
};
