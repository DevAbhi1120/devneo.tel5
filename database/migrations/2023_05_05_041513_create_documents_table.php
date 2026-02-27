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
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('user_id')->unsigned();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->string('document_title');
            $table->integer('document_type')->unsigned();
            $table->date('date_submitted');
            $table->bigInteger('submitted_by')->unsigned();
            $table->string('job_number');
            $table->longText('notes')->nullable();
            $table->tinyInteger('status')->default(1)->comment('1=Pending,2=Approval,3= Rejected');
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
        Schema::dropIfExists('documents');
    }
};
