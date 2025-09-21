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

class AdminController extends Controller
{

    public function __construct(){
        $this->middleware('auth');
        $this->middleware('admin');
    }

    public function index(){
        return view('admin.dashboard');
    }
	
	public function profile(){ 
		$profileInfo = Auth::user();
        return view('admin.profile',compact('profileInfo'));
    }
	
	public function update_profile(Request $request){
		$dataArray = array();
		$dataArray['name']  = $request->name;
		$dataArray['email'] = $request->email;
		$dataArray['mobile_number'] = $request->mobile_number;
		$dataArray['gender'] = $request->gender;
		User::where('id',Auth::user()->id)->where('role','admin')->update($dataArray);
		return redirect('/admin/profile')->with('success', 'Your profile has been updated successfully!');
	}
	
	public function all_players(){ 
		$users = User::whereIn('role',array('player'))->whereIn('status',array('1','0'))->get();
        return view('admin.players.index',compact('users'));
    }
	
	public function add_player(){ 
		$countries = Country::get();
        return view('admin.players.add_player',compact('countries'));
    }
	
	public function add_player_action(Request $request){ 
        
		$request->validate([
            'name'      	=> ['required', 'string', 'max:255'],
            'email'     	=> ['required', 'string', 'email', 'max:255', 'unique:users'],
           	//'password'  	=> ['required', 'string', 'min:8', 'confirmed'],
            'password'  	=> ['required', 'string', 'min:8'],
			//'avatar'  	=> 'image|mimes:jpg,png,jpeg,gif,svg',
			//'gender'  	=> ['required'],
			'mobile_number' => ['required'],
			//'category' 	=> ['required'],
			//'area' 		=> ['string', 'max:255'],
			//'country' 	=> ['required'],
			//'state' 		=> ['required'],
			//'city' 		=> ['required'],
        ]);
		$imageName = null;
		if(isset($request->avatar)){
		    $imageName = time().'.'.$request->avatar->extension();  
            $request->avatar->move(public_path('uploads/user/'), $imageName);
			$imageName = "user/".$imageName;
		}
		\DB::beginTransaction();
		$userInfo = User::create([
            'name'      => $request->name,
            'email'     => $request->email,
			'gender'	=> $request->gender,
            'avatar'   	=> $imageName,
            'password'  => Hash::make($request->password),
			'mobile_number' => $request->mobile_number
        ]);
		$userInfo->save();
        $userID = $userInfo->id;
		$userConfig = UserConfig::updateOrCreate(
			[
				'user_id' => $userID
			],
			[
				'user_id' => $userID, 
				'address' => $request->area, 
				'category' => $request->category,
				'country_id' => $request->country,
				'state_id' => $request->state, 
				'city_id' => $request->city 
			]
		);
		\DB::commit();
		return redirect('/admin/players')->with('success', 'You have successfully added!');
    }
	
	public function edit_player($user_id){
		$userInfo = User::select('users.*','uc.category','uc.address','uc.country_id','uc.state_id','uc.city_id','uc.zip','st.name as stateName','ct.name as cityName','co.name as countryName')->leftjoin('user_config as uc', 'uc.user_id', '=', 'users.id')->leftjoin('states as st', 'st.id', '=', 'uc.state_id')->leftjoin('cities as ct', 'ct.id', '=', 'uc.city_id')->leftjoin('country as co', 'co.id', '=', 'uc.country_id')->where('users.id',base64_decode($user_id))->first();
		$countries = Country::get();
        return view('admin.players.edit_player',compact('userInfo','countries'));
    }
	
	public function edit_player_action(Request $request){
		$request->validate([
            'name'      	=> ['required', 'string', 'max:255'],
			'mobile_number' => ['required'],
			'userID'		=> ['required']
        ]);
		$userID 	= $request->userID;
		$userInfo = User::select('users.*','uc.category','uc.address','uc.country','uc.state','uc.city','uc.zip','st.name as stateName','ct.name as cityName','co.name as countryName')->leftjoin('user_config as uc', 'uc.user_id', '=', 'users.id')->leftjoin('states as st', 'st.id', '=', 'uc.state')->leftjoin('cities as ct', 'ct.id', '=', 'uc.city')->leftjoin('countries as co', 'co.id', '=', 'uc.country')->where('users.id',$userID)->first();

		$imageName = $userInfo->avatar;
		if(isset($request->avatar)){
		    $imageName = time().'.'.$request->avatar->extension();  
            $request->avatar->move(public_path('uploads/user/'), $imageName);
			$imageName = "user/".$imageName;
		}
		\DB::beginTransaction();
		$userInfo = User::updateOrCreate(
			[
				'id'	=>	$userID,
				'email'	=>	$request->email
			],
			[
				'name'      => $request->name,
				'gender'	=> $request->gender,
				'avatar'   	=> $imageName,
				'password'  => Hash::make($request->password),
				'mobile_number' => $request->mobile_number
			]
		);
		$userConfig = UserConfig::updateOrCreate(
			[
				'user_id' => $userID
			],
			[
				'user_id' => $userID, 
				'address' => $request->area, 
				'category' => $request->category,
				'country_id' => $request->country,
				'state_id' => $request->state, 
				'city_id' => $request->city 
			]
		);
		\DB::commit();
        return redirect('/admin/player/edit/'.base64_encode($userID))->with('success', 'You have successfully updated!');
    }
	
	public function delete_player($user_id){
		\DB::beginTransaction();
			$userConfigData = array();
			$userConfigData['status'] = '2';
			UserConfig::where('user_id',$user_id)->update($userConfigData);
			User::where('id',$user_id)->update($userConfigData);
		\DB::commit();
        return redirect('/admin/players')->with('success', 'You have successfully deleted!');
    }
}