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
        Schema::create('monthly_forecast_revenues', function (Blueprint $table) {
            $table->id();
            $table->year('year');
            $table->string('month');
            $table->string('forecast_claim');
            $table->string('forecast_claim_value');
            $table->string('actual_month_claim');
            $table->string('forecast_actual_difference');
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
        Schema::dropIfExists('monthly_forecast_revenues');
    }
};
