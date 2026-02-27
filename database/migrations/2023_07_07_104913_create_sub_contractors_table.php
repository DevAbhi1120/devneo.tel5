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
        Schema::create('sub_contractors', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('business_name');
            $table->string('business_name_other')->nullable();
            $table->string('rep_name');
            $table->string('subcontractor_asset_id');
            $table->bigInteger('type_of_work');
            $table->string('type_of_work_other')->nullable();
            $table->boolean('is_docket')->default(false);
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
        Schema::dropIfExists('sub_contractors');
    }
};
