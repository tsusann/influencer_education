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
        Schema::table('delivery_times', function (Blueprint $table) {
            $table->unsignedBigInteger('curriculums_id');
            $table->dateTime('delivery_from');
            $table->dateTime('delivery_to');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('delivery_times', function (Blueprint $table) {
            $table->dropColumn([
                'curriculums_id',
                'delivery_from',
                'delivery_to',
            ]);
        });
    }
};
