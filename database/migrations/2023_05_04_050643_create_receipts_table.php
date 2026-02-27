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
        Schema::create('receipts', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('user_id')->unsigned();
            $table->date('receipt_date');
            $table->string('employee_name');
            $table->integer('recept_type')->unsigned();
            $table->integer('card_detail')->unsigned()->nullable();
            $table->string('card_photo');
            $table->string('project_code')->comment('when value is all means all projects assigned to field user');
            $table->string('project_value');
            $table->string('job_number')->comment('when value is all means all jobs assigned to field user');
            $table->string('job_code');
            $table->tinyInteger('is_fuel')->nullable();
            $table->tinyInteger('is_assign_to_asset')->nullable();
            $table->string('claimed_value');
            $table->string('value_ex_gst');
            $table->bigInteger('submitted_by')->unsigned();
            $table->bigInteger('assigned_to')->unsigned();
            $table->tinyInteger('status')->default(1)->comment('1=Pending,2=Approval,3= Rejected');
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
        Schema::dropIfExists('receipts');
    }
};
