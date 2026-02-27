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
        
        Schema::create('project_spend_money_documents', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('spend_money_id')->unsigned();
            $table->foreign('spend_money_id')->references('id')->on('project_spend_money')->onDelete('cascade');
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
        Schema::dropIfExists('project_spend_money_documents');
    }
};
