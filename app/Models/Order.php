<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
//use Laravel\Sanctum\HasApiTokens;
use Laravel\Passport\HasApiTokens;

class Order extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;
    protected $table = 'order';
    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'player_id',
        'booking_id',
        'amount',
        'billing_first_name',
        'billing_last_name',
        'billing_email',
        'billing_address',
        'billing_state',
        'payment_status',
        'payment_details',
        'receipt_url',
        'tax',
        'transaction_fee',
        'status'
    ];
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array
    */
    protected $hidden = [
        'created_at',
        'updated_at',
    ];
}