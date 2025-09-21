<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCourtTimingTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('court_timing', function (Blueprint $table) {
            $table->id();
            $table->integer('court_id')->nullable();
            $table->dateTime('start_time', $precision = 0)->nullable();
            $table->dateTime('end_timing', $precision = 0)->nullable();
            $table->integer('price')->nullable();
            $table->enum('status',['1', '0'])->default('1');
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
        Schema::dropIfExists('court_timing');
    }
}
