<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBookingTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('booking', function (Blueprint $table) {
            $table->id();
            $table->integer('player_id')->nullable();
            $table->integer('court_id')->nullable();
            $table->enum('booking_type',['1', '2'])->comment('1=> One time, 2=> Bulk Booking')->default('1');
            $table->integer('amount')->nullable();
            $table->integer('no_of_players')->nullable();
            $table->dateTime('start_date', $precision = 0)->nullable();
            $table->dateTime('end_date', $precision = 0)->nullable();
            $table->enum('booking_status',['1', '2','3'])->comment('1=> Pending, 2=> Done, 3=>Cancel')->default('1');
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
        Schema::dropIfExists('booking');
    }
}
