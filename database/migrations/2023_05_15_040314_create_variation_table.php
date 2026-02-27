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
        Schema::create('variation', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('project_id')->unsigned();
            $table->foreign('project_id')->references('id')->on('projects')->onDelete('cascade');
            $table->string('principal');
            $table->string('neo_var_no');
            $table->string('client_var_no');
            $table->string('sep_portion');
            $table->string('rfi_ref_no');
            $table->longText('variation_description_location')->nullable();
            $table->string('total_variation_claim')->nullable();
            $table->string('claim_no')->nullable();
            $table->string('number_of_day')->nullable();
            $table->string('supervison_recovery')->nullable();
            $table->string('supervison_recovery_above')->nullable();
            $table->string('prepared_by')->nullable();
            $table->string('user_signature')->nullable();
            $table->date('date_approval')->nullable();
            $table->bigInteger('created_by')->unsigned();
            $table->bigInteger('updated_by')->unsigned()->nullable();
            $table->integer('step')->unsigned();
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
        Schema::dropIfExists('variation');
    }
};
