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
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('client_name');
            $table->string('client_abn');
            $table->string('client_phone');
            $table->string('client_representative');
            $table->string('client_rep_email');
            $table->string('client_account_email');
            $table->string('client_terms');
            $table->longText('client_address');
            $table->longText('internal_note')->nullable();
            $table->string('client_logo');
            $table->tinyInteger('status')->default(1)->comment('0=Deactive,1=active,2=block');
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
        Schema::dropIfExists('clients');
    }
};
