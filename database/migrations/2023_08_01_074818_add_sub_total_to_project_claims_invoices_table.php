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
        Schema::table('project_claims_invoices', function (Blueprint $table) {
            //
            $table->decimal('sub_total', 10, 2)->after('work_purchase_no')->nullable();
            $table->decimal('gst', 10, 2)->after('sub_total')->nullable();
            $table->decimal('total', 10, 2)->after('gst')->nullable();
            $table->bigInteger('created_by')->unsigned()->after('gst');
            $table->bigInteger('updated_by')->unsigned()->after('created_by');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('project_claims_invoices', function (Blueprint $table) {
            //
            $table->dropColumn('sub_total');
            $table->dropColumn('gst');
            $table->dropColumn('total');
            $table->dropColumn('created_by');
            $table->dropColumn('updated_by');
        });
    }
};
