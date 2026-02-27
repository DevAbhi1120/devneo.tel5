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
        Schema::table('projects', function (Blueprint $table) {
            //
            $table->string('assign_profit_margin')->nullable()->after('provisional_sum_total_gst');
            $table->string('assign_profit_margin_value')->nullable()->after('assign_profit_margin');
            $table->string('insurance_percentage')->nullable()->after('assign_profit_margin_value');
            $table->string('insurance_percentage_value')->nullable()->after('insurance_percentage');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('projects', function (Blueprint $table) {
            //
            $table->dropColumn('assign_profit_margin');
            $table->dropColumn('assign_profit_margin_value');
            $table->dropColumn('insurance_percentage');
            $table->dropColumn('insurance_percentage_value');
        });
    }
};
