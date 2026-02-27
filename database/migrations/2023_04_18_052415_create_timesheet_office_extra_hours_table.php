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
        Schema::create('timesheet_office_extra_hours', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('tid')->unsigned()->comment('timesheet id');
            $table->foreign('tid')->references('id')->on('timesheet_office')->onDelete('cascade');
            $table->string('job_code');
            $table->string('hours_to_code');
            $table->integer('type')->comment('1=>regular hours for work on a separate project with different job code,2=Al,3=SL');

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
        Schema::dropIfExists('timesheet_office_extra_hours');
    }
};
