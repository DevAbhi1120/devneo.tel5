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
        Schema::create('project_plants', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('project_id')->unsigned();
            $table->foreign('project_id')->references('id')->on('projects')->onDelete('cascade');
            $table->string('plant_id');
            $table->string('plant_name');
            $table->string('supplier');
            $table->string('unit');
            $table->string('rate');
            $table->smallInteger('is_docket')->default(0)->comment('0=No for docket,1=Yes for docket');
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
        Schema::dropIfExists('project_plants');
    }
};
