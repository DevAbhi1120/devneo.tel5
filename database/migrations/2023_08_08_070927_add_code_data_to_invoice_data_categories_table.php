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
        Schema::table('invoice_data_categories', function (Blueprint $table) {
            //
            $table->bigInteger('code_id')->unsigned()->nullable()->after('type');
            $table->string('code_name')->nullable()->after('code_id');
            $table->unsignedBigInteger('code_type')->nullable()->after('code_name')->comment('1=Project,2=Assets');
            $table->bigInteger('project_id')->unsigned()->nullable()->after('code_type');
            $table->integer('job_id')->unsigned()->nullable()->after('project_id');
            $table->string('job_code')->nullable()->after('job_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('invoice_data_categories', function (Blueprint $table) {
            //
            $table->dropColumn('code_id');
            $table->dropColumn('code_name');
            $table->dropColumn('code_type');
            $table->dropColumn('project_id');
            $table->dropColumn('job_id');
            $table->dropColumn('job_code');

        });
    }
};
