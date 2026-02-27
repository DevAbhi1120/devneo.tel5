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
        Schema::create('dockets', function (Blueprint $table) {
            $table->id();
            $table->date('docket_date');
            $table->bigInteger('supplier')->unsigned();
            $table->string('job_code');
            $table->integer('sub_contractor')->unsigned();
            $table->longText('notes')->nullable();
            $table->boolean('is_invoice')->default(false);
            $table->tinyInteger('status')->default(0);
            $table->bigInteger('created_by')->unsigned();
            $table->bigInteger('updated_by')->unsigned();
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
        Schema::dropIfExists('dockets');
    }
};
