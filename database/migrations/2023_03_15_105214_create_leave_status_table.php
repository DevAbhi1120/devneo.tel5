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
        Schema::create('leave_status', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('leave_id')->unsigned();
            $table->foreign('leave_id')->references('id')->on('leaves')->onDelete('cascade');
            $table->date('received_date');
            $table->string('signature')->comment('operation manager user signature path');
            $table->bigInteger('action_by')->unsigned()->comment('action by active operation manager');
            $table->tinyInteger('status')->comment('1=Approve,2=Reject,3=Save Draft'); 
            $table->longText('comment')->nullable();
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
        Schema::dropIfExists('leave_status');
    }
};
