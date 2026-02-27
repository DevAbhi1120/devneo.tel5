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
        Schema::table('projects', function (Blueprint $table) {
            //
            $table->bigInteger('claims_certification_period')->nullable()->after('payment_term_other');
            $table->bigInteger('claims_certification_period_other')->nullable()->after('claims_certification_period');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('projects', function (Blueprint $table) {
            //
            $table->dropColumn('claims_certification_period');
            $table->dropColumn('claims_certification_period_other');

        });
    }
};
