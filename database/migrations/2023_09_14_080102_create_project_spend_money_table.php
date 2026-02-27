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
        Schema::create('project_spend_money', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('supplier')->unsigned();
            $table->longText('detail')->nullable();
            $table->date('transaction_date');
            $table->date('payment_date');
            $table->date('end_date');
            $table->decimal('value', 10, 2);
            $table->decimal('value_ex_gst', 10, 2);
            $table->decimal('total_amount', 10, 2);
            $table->tinyInteger('recurring_type');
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
        Schema::dropIfExists('project_spend_money');
    }
};
