<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use URL;
use App;
use Auth;
use Illuminate\Support\Str;
use file;
use App\Models\User;
use App\Models\Court;
use App\Models\Order;
use App\Models\Booking;
class AdminOrderController extends Controller
{

    public function __construct(){
        $this->middleware('auth');
        $this->middleware('admin');
    }

    public function index(){
        $orderData = Order::join('booking as bo', 'bo.id', '=', 'order.booking_id')->join('users as us', 'us.id', '=', 'bo.player_id')->join('court as cot', 'cot.id', '=', 'bo.court_id')->select('order.*','us.role','us.name as stadiumName','us.avatar as userAvatar','us.gender','us.mobile_number','cot.name as courtName','bo.no_of_players','bo.booking_type')->where('order.status','1')->get();
        return view('admin.order.index',compact('orderData'));
    }

    public function orderDetails($orderID){
        $orderData = Order::join('booking as bo', 'bo.id', '=', 'order.booking_id')->join('users as us', 'us.id', '=', 'bo.player_id')->join('court as cot', 'cot.id', '=', 'bo.court_id')->select('order.*','us.role','us.name as stadiumName','us.avatar as userAvatar','us.gender','us.mobile_number','cot.name as courtName','bo.no_of_players','bo.start_date','bo.end_date','bo.booking_type')->where('order.id', base64_decode($orderID) )->first();
        return view('admin.order.orderDetails',compact('orderData'));
    }
}