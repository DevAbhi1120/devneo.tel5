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
        Schema::create('claim_approval_variations', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('cid')->unsigned()->comment('cid=claim progress schedules id');
            $table->foreign('cid')->references('id')->on('claim_progress_schedules')->onDelete('cascade');
            $table->string('revised_contract_value');
            $table->date('project_variation_date');
            $table->string('value_of_work_completed');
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
        Schema::dropIfExists('claim_approval_variations');
    }
};
