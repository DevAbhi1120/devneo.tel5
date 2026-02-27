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
        Schema::create('diary_forms', function (Blueprint $table) {
            $table->id();
            $table->string('weather_conditions');
            $table->bigInteger('submitted_by');
            $table->date('diary_date');
            $table->string('diary_id');
            $table->bigInteger('created_by');
            $table->bigInteger('updated_by');
            $table->integer('number_of_personals');
            $table->string('prestart_meeting');
            $table->string('staff_inductions');
            $table->string('incident_reports');
            $table->string('toolbox_meeting');
            $table->string('site_audit');
            $table->string('plant_movement_report');
            $table->string('weekly_site_inspection');
            $table->string('variations');
            $table->string('summary_of_day');
            $table->string('other_comment');
            $table->string('visitor_name');
            $table->string('visitor_organisation');
            $table->string('visitor_time_in');
            $table->string('visitor_time_out');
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
        Schema::dropIfExists('diary_forms');
    }
};
