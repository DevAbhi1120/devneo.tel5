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
        Schema::create('invoice_process', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_path');
            $table->date('date_entered')->nullable();
            $table->string('entered_by')->nullable();
            $table->string('received_via')->nullable();
            $table->date('invoice_date')->nullable();
            $table->bigInteger('supplier_name')->nullable();
            $table->string('invoice_number')->nullable();
            $table->string('invoice_value')->nullable();
            $table->string('invoice_ex_gst')->nullable();
            $table->bigInteger('term')->unsigned();
            $table->bigInteger('assigned_to')->unsigned();
            $table->longText('comment')->nullable();
            $table->tinyInteger('step');
            $table->tinyInteger('status')->default(1);
            $table->bigInteger('created_by')->unsigned();
            $table->bigInteger('updated_by')->unsigned()->nullable();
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
        Schema::dropIfExists('invoice_process');
    }
};
