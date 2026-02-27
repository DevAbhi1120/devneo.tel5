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
        Schema::create('less_certified_claims', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('cid')->unsigned()->comment('cid=claim progress schedules id');
            $table->foreign('cid')->references('id')->on('claim_progress_schedules')->onDelete('cascade');
            $table->string('approved_value');
            $table->date('payment_received');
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
        Schema::dropIfExists('less_certified_claims');
    }
};
