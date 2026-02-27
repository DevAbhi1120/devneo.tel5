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
        Schema::create('project_labours', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('project_id')->unsigned();
            $table->foreign('project_id')->references('id')->on('projects')->onDelete('cascade');
            $table->bigInteger('user_id')->unsigned();
            $table->string('name');
            $table->string('employer_name');
            $table->tinyInteger('employer_type')->comment('1=Office Staff,2=Field Staff'); 
            $table->Integer('position')->comment('Relation to user_titles table'); 
            $table->string('rate');
            $table->string('timesheet');
            $table->smallInteger('add_to_diary')->default(0)->comment('1= Add to Diary,0=No add to diary');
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
        Schema::dropIfExists('project_labours');
    }
};
