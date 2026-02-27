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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->tinyInteger('project_region')->comment('1=metro,2=regional');
            $table->string('project_number');
            $table->longText('project_description')->nullable();
            $table->longText('project_address')->nullable();
            $table->bigInteger('client_id')->unsigned()->nullable();
            $table->string('client_representative')->nullable();
            $table->string('client_rep_email')->nullable();
            $table->string('invoices_sent_to')->nullable();
            $table->bigInteger('project_manager')->unsigned()->nullable();
            $table->bigInteger('supervisor')->unsigned()->nullable();
            $table->tinyInteger('contractor_type')->comment('1=Principal,2=Subcontractor')->nullable();
            $table->string('superintendent')->nullable();
            $table->bigInteger('contract_type')->unsigned()->nullable();
            $table->string('contract_number')->nullable();
            $table->date('commencement_date')->nullable();
            $table->date('completion_date')->nullable();
            $table->string('payment_term')->nullable();
            $table->string('payment_term_other')->nullable();
            $table->tinyInteger('lump_sum')->default(0)->nullable()->comment('0=disable,1=enable');
            $table->tinyInteger('schedule_of_rate')->default(0)->nullable()->comment('0=disable,1=enable');
            $table->string('contract_value')->nullable();
            $table->smallInteger('contract_gst_status')->nullable();
            $table->string('contract_gst_rate')->nullable();
            $table->string('contract_value_gst')->nullable();
            $table->string('provisional_sum_total')->nullable();
            $table->smallInteger('pst_status')->nullable();
            $table->string('pst_gst_rate')->nullable();
            $table->string('provisional_sum_total_gst')->nullable();
            $table->smallInteger('bank_guarantee_required')->nullable();
            $table->string('practical_completion')->nullable();
            $table->string('custom_practical_completion')->nullable();
            $table->string('practical_completion_amount')->nullable();
            $table->string('final_completion')->nullable();
            $table->string('custom_final_completion')->nullable();
            $table->string('final_completion_amount')->nullable();
            $table->smallInteger('cash_retentions_required')->nullable();
            $table->string('cash_practical_completion')->nullable();
            $table->string('custom_cash_practical_completion')->nullable();
            $table->string('cash_practical_completion_amount')->nullable();
            $table->string('cash_final_completion')->nullable();
            $table->string('custom_cash_final_completion')->nullable();
            $table->string('cash_final_completion_amount')->nullable();
            $table->smallInteger('is_project_pricing_schedule')->default(0)->comment('0=Sheet not Import,1=Sheet import');
            $table->smallInteger('is_project_material')->default(0)->comment('0=no record,1=record found');
            $table->smallInteger('is_project_plant')->default(0)->comment('0=no record,1=record found');
            $table->smallInteger('is_project_labourer')->default(0)->comment('0=no record,1=record found');

            $table->tinyInteger('status')->default(0)->comment('1=active,2=deactive');
            $table->integer('step')->default(0)->comment('Project setup 13 step');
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
        Schema::dropIfExists('projects');
    }
};
