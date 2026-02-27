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
        Schema::create('timesheet_office', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('tid')->unsigned()->comment('timesheet id');
            $table->foreign('tid')->references('id')->on('timesheets')->onDelete('cascade');
            $table->bigInteger('user_id')->unsigned();
            $table->date('timesheet_date');
            $table->bigInteger('assigned_to')->unsigned();
            $table->string('start_time');
            $table->string('break_time');
            $table->string('finish_time');
            $table->string('rl_hours')->comment('Regular Hours');
            $table->string('unpaid_hours')->nullable();
            $table->string('total_weekend_rl_hours')->nullable()->comment('Total Weekend Regular Hours');
            $table->string('total_weekend_unpaid_hours')->nullable()->comment('Total Weekend Unpaid Hours');
            $table->string('total_weekend_hour_to_code')->nullable()->comment('Total Weekend Hours To Code');
            $table->string('total_weekend_hours')->nullable()->comment('Total Weekend Hours');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->string('signature');
            $table->mediumInteger('status')->default(1)->comment('1=submit for approval,2=save draft');
            $table->timestamps();
        });
        Schema::table('timesheet_office', function (Blueprint $table) {
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('timesheet_office');
    }
};
