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
        Schema::create('asset_documents', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('aid')->unsigned()->comment('Asset id');
            $table->foreign('aid')->references('id')->on('assets')->onDelete('cascade');
            $table->string('name');
            $table->string('file_path');
            $table->string('file_extension');
            $table->tinyInteger('type')->comment('1=image,2=file'); 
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
        Schema::dropIfExists('asset_documents');
    }
};
