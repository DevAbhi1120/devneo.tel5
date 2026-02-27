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
        Schema::create('project_claims_invoice_jobs', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('claim_invoice_id')->unsigned();
            $table->foreign('claim_invoice_id')->references('id')->on('project_claims_invoices')->onDelete('cascade');
            $table->integer('job_id');
            $table->string('job_code');
            $table->integer('payment_term');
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
        Schema::dropIfExists('project_claims_invoice_jobs');
    }
};
