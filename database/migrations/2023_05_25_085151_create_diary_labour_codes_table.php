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
        Schema::create('diary_labour_codes', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('did')->unsigned()->comment('did= diary id');
            $table->foreign('did')->references('id')->on('diary_labours')->onDelete('cascade');
            $table->bigInteger('code_id')->unsigned()->comment('code_id= Project id');
            $table->decimal('hour')->unsigned();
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
        Schema::dropIfExists('diary_labour_codes');
    }
};
