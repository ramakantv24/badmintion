<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCourtTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('court', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id')->nullable();
            $table->longText('name')->nullable();
            $table->longText('description')->nullable();
            $table->enum('isTechnicalCourt',['1', '0'])->default('0');
            $table->integer('court_type_id')->nullable();
            $table->enum('is_bulk',['1', '0'])->comment('0=> General Court,1=> Technical Court')->default('0');
            $table->longText('address')->nullable();
            $table->longText('state')->nullable();
            $table->longText('city')->nullable();
            $table->longText('zip')->nullable();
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
        Schema::dropIfExists('court');
    }
}
