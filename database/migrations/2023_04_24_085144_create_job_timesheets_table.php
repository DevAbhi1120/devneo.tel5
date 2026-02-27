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
        Schema::create('job_timesheets', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('job_id')->unsigned()->comment('timesheet id');
            $table->bigInteger('tid')->unsigned()->comment('timesheet id');
            $table->foreign('tid')->references('id')->on('timesheets')->onDelete('cascade');
            $table->string('job_start_date');
            $table->string('job_start_time');
            $table->string('job_on_break');
            $table->string('job_off_break');
            $table->string('job_finish_time');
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
        Schema::dropIfExists('job_timesheets');
    }
};
