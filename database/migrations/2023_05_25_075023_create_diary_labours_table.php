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
        Schema::create('diary_labours', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('employee_id')->unsigned()->comment('employee_id= User id');
            $table->string('start_time');
            $table->decimal('break_time')->unsigned();
            $table->decimal('hour')->unsigned();
            $table->integer('allowance')->unsigned();
            $table->bigInteger('supplier_id')->unsigned()->nullable();
            $table->longText('notes')->nullable();
            $table->date('diary_date');
            $table->bigInteger('submitted_by')->unsigned();
            $table->tinyInteger('labour_type')->comment('1=Neo Labour,2= Hire Labour');
            $table->bigInteger('created_by')->unsigned();
            $table->bigInteger('updated_by')->unsigned()->nullable();
            $table->tinyInteger('status')->default(1);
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
        Schema::dropIfExists('diary_labours');
    }
};
