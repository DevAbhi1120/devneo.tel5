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
        Schema::create('extension_of_time', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('project_id')->unsigned();
            $table->foreign('project_id')->references('id')->on('projects')->onDelete('cascade');
            $table->string('principal');
            $table->string('neo_eot_no');
            $table->longText('case_of_delay');
            $table->string('number_of_day');
            $table->date('original_date_practical_completion');
            $table->date('revised_date_practical_completion');
            $table->tinyInteger('is_variation');
            $table->string('variation_no');
            $table->string('name')->nullable();
            $table->string('title')->nullable();
            $table->string('user_signature')->nullable();
            $table->string('client_representative')->nullable();
            $table->string('signed')->nullable();
            $table->bigInteger('created_by')->unsigned();
            $table->bigInteger('updated_by')->unsigned()->nullable();
            $table->integer('step')->unsigned();
            $table->tinyInteger('status')->default(1)->comment('1=Pending Approval,2=Approved,3=Processed,4=Paid,5=Overdue,6=Part-Paid');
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
        Schema::dropIfExists('extension_of_time');
    }
};
