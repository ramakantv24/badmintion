<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use URL;
use App;
//use DB;
use Auth;
use Illuminate\Support\Str;
use file;
use App\Models\User;
use App\Models\UserConfig;
use App\Models\Country;
use App\Models\State;
use App\Models\City;
use App\Models\Order;

class PlayerController extends Controller
{

    public function __construct(){
        $this->middleware('auth');
        $this->middleware('player');
    }
    public function index(){
        return view('player.dashboard');
    }

    public function profile(){ 
		$profileInfo = Auth::user();
        return view('player.profile',compact('profileInfo'));
    }
	
	public function update_profile(Request $request){
		$dataArray = array();
		$dataArray['name']  = $request->name;
		$dataArray['email'] = $request->email;
		$dataArray['mobile_number'] = $request->mobile_number;
		$dataArray['gender'] = $request->gender;
		User::where('id',Auth::user()->id)->where('role','player')->update($dataArray);
		return redirect('/player/profile')->with('success', 'Your profile has been updated successfully!');
	}

    public function orders(){
        $orderData = Order::join('booking as bo', 'bo.id', '=', 'order.booking_id')->join('users as us', 'us.id', '=', 'bo.player_id')->join('court as cot', 'cot.id', '=', 'bo.court_id')->select('order.*','us.role','us.name as stadiumName','us.avatar as userAvatar','us.gender','us.mobile_number','cot.name as courtName','bo.no_of_players','bo.booking_type')->where('order.status','1')->where('order.player_id',Auth::user()->id)->get();
        return view('player.order.index',compact('orderData'));
    }

    public function orderDetails($orderID){
        $orderData = Order::join('booking as bo', 'bo.id', '=', 'order.booking_id')->join('users as us', 'us.id', '=', 'bo.player_id')->join('court as cot', 'cot.id', '=', 'bo.court_id')->select('order.*','us.role','us.name as stadiumName','us.avatar as userAvatar','us.gender','us.mobile_number','cot.name as courtName','bo.no_of_players','bo.start_date','bo.end_date','bo.booking_type')->where('order.id', base64_decode($orderID) )->first();
        return view('player.order.orderDetails',compact('orderData'));
    }

}