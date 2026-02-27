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
        Schema::create('timesheet_daily_summaries', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('tid')->unsigned()->comment('timesheet id');
            $table->foreign('tid')->references('id')->on('timesheets')->onDelete('cascade'); 
            $table->bigInteger('project_id')->unsigned();
            $table->integer('rl_hours')->unsigned()->nullable()->comment('Regular Hours');
            $table->decimal('sl_hours', 5, 2)->unsigned()->nullable()->comment('Sick Leave Hours');
            $table->decimal('al_hours')->unsigned()->nullable()->comment('Annual Leave Hours');
            $table->decimal('unpaid_hours')->unsigned()->nullable()->comment('Unpaid Leave Hours');
            $table->decimal('total_hours')->unsigned();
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
        Schema::dropIfExists('timesheet_daily_summaries');
    }
};
