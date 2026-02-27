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
        Schema::create('diary_material_codes', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('mid')->unsigned()->comment('mid= material diary id');
            $table->foreign('mid')->references('id')->on('diary_materials')->onDelete('cascade');
            $table->bigInteger('code_id')->unsigned()->comment('code_id= Project id');
            $table->integer('qty')->unsigned();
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
        Schema::dropIfExists('diary_material_codes');
    }
};
