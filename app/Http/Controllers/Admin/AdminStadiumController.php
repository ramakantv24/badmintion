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
use App\Models\StadiumConfig;
use App\Models\Features;
use App\Models\StadiumGallery;
use App\Models\CourtGallery;
use App\Models\Court;
use App\Models\CourtConfig;
use App\Models\StadiumFeatures;
use App\Models\CourtTiming;
use App\Models\CourtType;
use App\Models\CourtBulkDuration;
use App\Models\CourtBulkTiming;
class AdminStadiumController extends Controller
{

    public function __construct(){
        $this->middleware('auth');
        $this->middleware('admin');
    }

    public function index(){
        return view('admin.stadium.index');
    }
	
	public function all_stadium(){ 
		$stadiums = User::where('role','stadium')->whereIn('status',array('1','0'))->get();
        foreach($stadiums as $key => $stadium){
            $stadiums[$key]['no_of_courts'] = Court::where('user_id',$stadium->id)->get()->count();
            $stadiums[$key]['features'] = StadiumFeatures::join('features', 'features.id', '=', 'stadium_features.feature_id')->where('stadium_features.user_id',$stadium->id)->where('stadium_features.feature_value',1)->select('stadium_features.*','features.name as featureName')->get();
        }
        return view('admin.stadium.index',compact('stadiums'));
    }
	public function add_stadium(){ 
        $vendors = User::where('role','stadium')->where('status',1)->get();
        $features = Features::where('status',1)->get();
        return view('admin.stadium.add',compact('vendors','features'));
    }
	public function add_stadium_action(Request $request){ 
		$request->validate([
            'name'          => ['required', 'string', 'max:255'],
            'email'         => ['required', 'string', 'email', 'max:255', 'unique:users'],
			'avatar'  	    => 'image|mimes:jpg,png,jpeg,gif,svg',
            'password'      => ['required', 'string', 'min:8', 'confirmed']
        ]);
        try {
            \DB::beginTransaction();
            $imageName = null;
            if(isset($request->avatar)){
                $imageName = time().'.'.$request->avatar->extension();  
                $request->avatar->move(public_path('uploads/stadium/'), $imageName);
                $imageName = "stadium/".$imageName;
            }
            $userInfo = User::create([
                'role'          => 'stadium',
                'name'          => $request->name,
                'email'         => $request->email,
                'price_in_hour'	=> $request->price_in_hour,
                'avatar'   	    => $imageName,
                'password'      => Hash::make($request->password),
            ]);
            $userInfo->save();
            $userID = $userInfo->id;
            foreach($request->stadium_feature as $stadiumServices){
                $courtFeatures = StadiumFeatures::updateOrCreate(
                    ['user_id' => $userID, 'feature_id' => $stadiumServices ],
                    ['user_id' => $userID, 'feature_id' => $stadiumServices, 'feature_value' => 1]
                );
            }
            if(isset($request->stadium_galleries)){
                $gallery = [];
                $count = 0;
                foreach($request->file('stadium_galleries') as $file){
                    $galleryName = $count.time().'.'.$file->getClientOriginalName();
                    $file->move(public_path().'/uploads/gallery/', $galleryName); 
                    $insertData = array(                        
                        'image' => 'gallery/'.$galleryName,
                        'user_id'     => $userID,
                        'created_at' => date('Y-m-d H:i:s'),
                        'updated_at' => date('Y-m-d H:i:s')
                    );
                    $gallery[] = $insertData; 
                    $count++;
                }
                $stadiumGallery = StadiumGallery::insert($gallery);
            }
            \DB::commit();
            return redirect('/admin/stadium')->with('success', 'You have successfully added!');
        } catch(\Exception $ex){
            \DB::rollback();
            return redirect()->back()->with('error',$ex->getMessage());
         }
    }

    public function edit_stadium($stadiumID){ 
        $userInfo = User::select('users.*','uc.category','uc.address','uc.country_id','uc.state_id','uc.city_id','uc.zip')->leftjoin('user_config as uc', 'uc.user_id', '=', 'users.id')->where('users.id',base64_decode($stadiumID))->where('users.role','stadium')->where('users.status','1')->first();
        //dd($userInfo);
        $features = Features::where('status','1')->get();
        return view('admin.stadium.edit',compact(['userInfo','features']));
    }
	
	public function edit_stadium_action(Request $request){ 
		$request->validate([
            'name'          => ['required', 'string', 'max:255'],
            'description'   => ['required', 'string'],
            'id'             => ['required'],
			'avatar'  	    => 'image|mimes:jpg,png,jpeg,gif,svg',
            'user_id'       => ['required'],
            'stadium_type'  => ['required'],
            'price_in_hour' => ['required'],
            'address'       => ['required'],
            'state'         => ['required'],
            'city'          => ['required'],
            'zip'           => ['required'],
        ]);
        try {
            \DB::beginTransaction();
            $imageName = null;
            if(isset($request->avatar)){
                $imageName = time().'.'.$request->avatar->extension();  
                $request->avatar->move(public_path('uploads/stadium/'), $imageName);
                $imageName = "stadium/".$imageName;
            }
            $userInfo = User::create([
                'role'          => 'stadium',
                'name'          => $request->name,
                'email'         => $request->email,
                'price_in_hour'	=> $request->price_in_hour,
                'avatar'   	    => $imageName,
                'password'      => Hash::make($request->password),
            ]);
            $userInfo->save();
            $userID = $userInfo->id;
            foreach($request->stadium_feature as $stadiumServices){
                $courtFeatures = StadiumFeatures::updateOrCreate(
                    ['user_id' => $userID, 'feature_id' => $stadiumServices ],
                    ['user_id' => $userID, 'feature_id' => $stadiumServices, 'feature_value' => 1]
                );
            }
            if(isset($request->stadium_galleries)){
                $gallery = [];
                $count = 0;
                foreach($request->file('stadium_galleries') as $file){
                    $galleryName = $count.time().'.'.$file->getClientOriginalName();
                    $file->move(public_path().'/uploads/gallery/', $galleryName); 
                    $insertData = array(                        
                        'image' => 'gallery/'.$galleryName,
                        'user_id'     => $userID,
                        'created_at' => date('Y-m-d H:i:s'),
                        'updated_at' => date('Y-m-d H:i:s')
                    );
                    $gallery[] = $insertData; 
                    $count++;
                }
                $stadiumGallery = StadiumGallery::insert($gallery);
            }
            \DB::commit();
            return redirect('/admin/stadium/edit/'.base64_encode($request->id))->with('success', 'You have successfully updated!');
        } catch(\Exception $ex){
            \DB::rollback();
            return redirect()->back()->with('error',$ex->getMessage());
        }
    }
    public function delete_stadium($stadium_id){
        try {
            \DB::beginTransaction();
            $stadiumData = array();
            $stadiumData['status'] = '2';
            User::where('id',$stadium_id)->update($stadiumData);
            $stadiumConfigData = array();
            $stadiumConfigData['status'] = '2';
            StadiumConfig::where('user_id',$stadium_id)->update($stadiumConfigData);
            \DB::commit();
            return redirect('/admin/stadium')->with('success', 'You have successfully deleted!');
        } catch(\Exception $ex){
            \DB::rollback();
            return redirect()->back()->with('error',$ex->getMessage());
        }
    }

    /* 
        ===================== COURT ======================== 
    */
    public function stadium_courts($stadiumID){ 
		$courts = Court::join('users as us', 'us.id', '=', 'court.user_id')->join('court_type as ct', 'ct.id', '=', 'court.court_type_id','left')->where('court.user_id', base64_decode($stadiumID))->where('court.status',1)->select('court.*','ct.name as courtType','us.name as stadiumName','court.id as courtID')->get();
        foreach($courts as $key => $courtData){
            $courtGallery = CourtGallery::where('court_id',$courtData->courtID)->where('status',1)->get();
            $courts[$key]['court_gallery'] = $courtGallery;
            $courtTiming = CourtTiming::where('court_id',$courtData->courtID)->where('status',1)->get();
            $courts[$key]['court_timing'] = $courtTiming;
            if($courtData->is_bulk == 1){
                $courts[$key]['bulk_config'] = [];
                $bulkDuration = CourtBulkDuration::where('court_id',$courtData->courtID)->where('status',1)->get();

                $courts[$key]['bulk_duartion'] = $bulkDuration;
                foreach($bulkDuration as $bulkDurationKey => $bulkDurationData){
                    $bulkTiming = CourtBulkTiming::where('court_id',$courtData->courtID)->where('court_bulk_duration_id',$bulkDurationData->id)->where('status',1)->get();
                    $courts[$key]['bulk_duartion'][$bulkDurationKey]['timing'] = $bulkTiming;
                }
            }else{
                $courts[$key]['bulk_duartion'] = array();
            }
        }
        //dd($courts);
        return view('admin.stadium.court.index',compact('courts'));
    }
    public function add_stadium_court(){ 
        $stadiums = User::where('role','stadium')->where('status',1)->get();
        $features = Features::where('status',1)->get();
        $courtTypeList = CourtType::where('status',1)->get();
        $start=7;
        $end=15;
        return view('admin.stadium.court.add',compact('stadiums','features','courtTypeList','start','end'));
    }
    public function add_court_action(Request $request){ 
		$request->validate([
            'stadiumID'             => ['required'],
            'court_name'            => ['required', 'string'],
            'court_description'     => ['string', 'max:255'],
            'court_type'            => ['required'],
            'court_timing'          => ['required'],
            'max_no_of_players'     => ['required'],
            'extra_price_per_hours' => ['required'],
        ]);
        try {
            //dd($request->all());
            \DB::beginTransaction();
            $userID = $request->stadiumID;
            $courtInfo = Court::create([
                'user_id'           => $userID,
                'name'              => $request->court_name,
                'description'       => $request->court_description,
                'isTechnicalCourt'  => ($request->is_technical_court) ? '1' : '0',
                'court_type_id'     => $request->court_type,
                'is_bulk'           => ($request->is_court_bulk) ? $request->is_court_bulk : "0",
            ]);
            $courtInfo->save();
            $courtID = $courtInfo->id;
            if(isset($request->court_galleries)){
                $gallery = [];
                $count = 0;
                foreach($request->file('court_galleries') as $file){
                    $galleryName = $count.time().'.'.$file->getClientOriginalName();
                    $file->move(public_path().'/uploads/stadium/court/', $galleryName); 
                    $insertData = array(                        
                        'court_id'     => $courtID,
                        'image' => 'stadium/court/'.$galleryName,
                        'created_at' => date('Y-m-d H:i:s'),
                        'updated_at' => date('Y-m-d H:i:s')
                    );
                    $gallery[] = $insertData; 
                    $count++;
                }
                $courtGallery = CourtGallery::insert($gallery);
            }
            if(isset($request->court_timing)){
                $courtTiming = [];
                $countCourtTiming = 0;
                $courtFormTiming = $request->court_timing;
                $start_timing = $courtFormTiming['start_timing'];
                $end_timing = $courtFormTiming['end_timing'];
                $price = $courtFormTiming['price'];
                foreach($start_timing as $singleCourt){
                    $insertData = array(                        
                        'court_id'   => $courtID,
                        'start_time' => $singleCourt,
                        'end_timing' => $end_timing[$countCourtTiming],
                        'price'      => $price[$countCourtTiming],
                        'created_at' => date('Y-m-d H:i:s'),
                        'updated_at' => date('Y-m-d H:i:s')
                    );
                    $courtTiming[] = $insertData; 
                    $countCourtTiming++;
                }
                $courtTiming = CourtTiming::insert($courtTiming);
            }
            if($request->is_court_bulk && ($request->is_court_bulk == 1)){
                if($request->court_bulk_timing_data && !empty($request->court_bulk_timing_data)){
                    $courtBulkData = $request->court_bulk_timing_data;
                    $decodeCourtBulk = json_decode($courtBulkData);
                    foreach($decodeCourtBulk as $courtBulk){
                        $courtBulkDuartionInfo = CourtBulkDuration::create([                       
                            'court_id'   => $courtID,
                            'no_of_days' => $courtBulk->court_bulk_days,
                            'days_label' => $courtBulk->court_bulk_days_label,
                            'total_no_of_days' => ($courtBulk->court_bulk_days_label == 'Days') ? $courtBulk->court_bulk_days : (($courtBulk->court_bulk_days_label == 'Months') ? $courtBulk->court_bulk_days * 30 : $courtBulk->court_bulk_days * 365)
                        ]);
                        $courtBulkDuartionInfo->save(); 
                        $courtBulkDuartionID = $courtBulkDuartionInfo->id;
                        foreach($courtBulk->court_bulk_timing as $courtBulkTiming){
                            $courtBulkTimingDataInfo = CourtBulkTiming::create([
                                'court_id'                  => $courtID,
                                'court_bulk_duration_id'    => $courtBulkDuartionID,
                                'start_time'                => $courtBulkTiming->start_timing,
                                'end_timing'                => $courtBulkTiming->end_timing,
                                'timing_label'              => $courtBulkTiming->timing_label,
                                'price'                     => $courtBulkTiming->timing_price,
                            ]);
                            $courtBulkTimingDataInfo->save();
                        }
                    }
                }
            }
            $stadiumConfigData = StadiumConfig::updateOrCreate(
                [
                    'user_id' => $userID
                ],
                [
                    'no_of_court' => $userID, 
                    'no_of_court' => Court::where('user_id',$userID)->get()->count()
                ]
            );

            $courtConfig = CourtConfig::updateOrCreate(
                [
                    'court_id' => $courtID
                ],
                [
                    'court_id' => $courtID, 
                    'max_no_of_players' => $request->max_no_of_players,
                    'extra_price_per_hours' => $request->extra_price_per_hours
                ]
            );

            \DB::commit();
            return redirect('/admin/stadium')->with('success', 'You have successfully added!');
        } catch(\Exception $ex){
            \DB::rollback();
            return redirect()->back()->with('error',$ex->getMessage());
         }
    }
    /* ===================== COURT ======================== */
}