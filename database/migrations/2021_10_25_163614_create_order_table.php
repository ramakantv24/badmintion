<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrderTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('order', function (Blueprint $table) {
            $table->id();
            $table->integer('player_id')->nullable();
            $table->integer('booking_id')->nullable();
            $table->integer('amount')->nullable();
            $table->longText('billing_first_name')->nullable();
            $table->longText('billing_last_name')->nullable();
            $table->longText('billing_email')->nullable();
            $table->longText('billing_address')->nullable();
            $table->longText('billing_state')->nullable();
            $table->enum('payment_status',['1', '0'])->default('1');
            $table->longText('payment_details')->nullable();
            $table->longText('receipt_url')->nullable();
            $table->longText('tax')->nullable();
            $table->longText('transaction_fee')->nullable();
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
        Schema::dropIfExists('order');
    }
}
