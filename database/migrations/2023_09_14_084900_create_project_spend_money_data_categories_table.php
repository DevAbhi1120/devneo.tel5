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
        Schema::create('project_spend_money_data_categories', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('spend_money_id')->unsigned();
            $table->foreign('spend_money_id')->references('id')->on('project_spend_money')->onDelete('cascade');
            $table->bigInteger('category_id')->unsigned();
            $table->decimal('price', 10, 2);
            $table->tinyInteger('type');
            $table->bigInteger('code_id')->unsigned();
            $table->string('code_name');
            $table->bigInteger('code_type')->unsigned();
            $table->bigInteger('project_id')->unsigned();
            $table->integer('job_id')->unsigned();
            $table->string('job_code');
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
        Schema::dropIfExists('project_spend_money__data_categories');
    }
};
