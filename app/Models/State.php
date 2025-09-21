<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
//use Laravel\Sanctum\HasApiTokens;
use Laravel\Passport\HasApiTokens;

class State extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;
    protected $table = 'states';
    //public $timestamps = false;
    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'name',
        'country_id',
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