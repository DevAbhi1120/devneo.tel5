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
        Schema::table('project_claims_invoice_jobs', function (Blueprint $table) {
            //
            $table->string('payment_term_other')->nullable()->after('payment_term');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('project_claims_invoice_jobs', function (Blueprint $table) {
            //
            $table->dropColumn('payment_term_other');

        });
    }
};
