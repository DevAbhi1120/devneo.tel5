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
        Schema::create('timesheet_status', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('tid_id')->unsigned();
            $table->foreign('tid_id')->references('id')->on('timesheets')->onDelete('cascade');
            $table->date('approved_date');
            $table->string('signature')->comment('operation manager user signature path');
            $table->bigInteger('action_by')->unsigned()->comment('action by active operation manager');
            $table->longText('comment')->nullable();
            $table->tinyInteger('status')->comment('1=Approve'); 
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
        Schema::dropIfExists('timesheet_status');
    }
};
