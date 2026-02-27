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
        Schema::table('invoice_process', function (Blueprint $table) {
            //
            $table->tinyInteger('invoice_status')->nullable()->after('status');
            $table->decimal('total_invoice_amount', 5, 2)->nullable()->after('invoice_status');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('invoice_process', function (Blueprint $table) {
            //
            $table->dropColumn('invoice_status');
            $table->dropColumn('total_invoice_amount');
        });
    }
};
