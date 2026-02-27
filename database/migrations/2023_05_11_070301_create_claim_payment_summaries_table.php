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
        Schema::create('claim_payment_summaries', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('project_id')->unsigned();
            $table->foreign('project_id')->references('id')->on('projects')->onDelete('cascade');
            $table->date('claim_date');
            $table->string('claim_number');
            $table->string('claim_period');
            $table->string('value_inc_gst');
            $table->string('value_exc_gst');
            $table->string('gst');
            $table->date('due_date');
            $table->string('amount_paid');
            $table->bigInteger('created_by')->unsigned();
            $table->bigInteger('updated_by')->unsigned()->nullable();
            $table->tinyInteger('status')->default(1)->comment('1=Pending Approval,2=Approved,3=Processed,4=Paid,5=Overdue,6=Part-Paid');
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
        Schema::dropIfExists('claim_payment_summaries');
    }
};
