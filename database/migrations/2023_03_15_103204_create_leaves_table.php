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
        Schema::create('leaves', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('user_id')->unsigned();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->date('apply_date');
            $table->tinyInteger('leave_type')->comment('1=Annual leave,2=Sick leave');
            $table->date('leave_date');
            $table->date('leave_return_date');
            $table->string('no_of_days');
            $table->longText('message')->comment('leave reasons')->nullable();
            $table->string('signature')->comment('apply user signature path');
            $table->bigInteger('assigned_to')->unsigned()->comment('assigned to active operation manager'); 
            $table->tinyInteger('is_publish')->comment('0=Save Draft,1=Publish');
            $table->tinyInteger('status')->comment('0=Pending,1=Approve,2=Reject,3=Save Draft'); 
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
        Schema::dropIfExists('leaves');
    }
};
