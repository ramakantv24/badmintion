<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBulkDurationTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('court_bulk_duration', function (Blueprint $table) {
            $table->id();
            $table->integer('court_id')->nullable();
            $table->integer('no_of_days')->nullable();
            $table->enum('days_label',['Year','Days','Months'])->default('Days');
            $table->integer('total_no_of_days')->comment('calculated values')->nullable();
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
        Schema::dropIfExists('bulk_duration');
    }
}
