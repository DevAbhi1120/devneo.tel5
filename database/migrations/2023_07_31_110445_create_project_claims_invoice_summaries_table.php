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
    Schema::create('project_claims_invoice_summaries', function (Blueprint $table) {
        $table->id();
        $table->bigInteger('claim_invoice_id')->unsigned();
        $table->foreign('claim_invoice_id')->references('id')->on('project_claims_invoices')->onDelete('cascade');
        $table->integer('qty');
        $table->string('description');
        $table->string('unit'); // Assuming the unit is a string, update to your actual data type
        $table->float('rate');
        $table->float('value');
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('project_claims_invoice_summaries');
    }
};
