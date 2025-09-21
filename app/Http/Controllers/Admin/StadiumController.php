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

class StadiumController extends Controller
{

    public function __construct(){
        $this->middleware('auth');
        $this->middleware('stadium');
    }
    public function index(){
        return view('stadium.dashboard');
    }

    public function profile(){ 
		$profileInfo = Auth::user();
        return view('stadium.profile',compact('profileInfo'));
    }
	
	public function update_profile(Request $request){
		$dataArray = array();
		$dataArray['name']  = $request->name;
		$dataArray['email'] = $request->email;
		$dataArray['mobile_number'] = $request->mobile_number;
		$dataArray['gender'] = $request->gender;
		User::where('id',Auth::user()->id)->where('role','stadium')->update($dataArray);
		return redirect('/stadium/profile')->with('success', 'Your profile has been updated successfully!');
	}

}