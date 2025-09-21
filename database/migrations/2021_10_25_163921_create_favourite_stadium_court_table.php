<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFavouriteStadiumCourtTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('favourite_stadium_court', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id')->nullable();
            $table->integer('court_id')->nullable();
            $table->enum('is_favourite',['1', '0'])->default('0');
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
        Schema::dropIfExists('favourite_stadium_court');
    }
}
