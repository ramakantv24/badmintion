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
class AdminServicesController extends Controller
{

    public function __construct(){
        $this->middleware('auth');
        $this->middleware('admin');
    }

    public function index(){
        $services = Features::get();
        return view('admin.services.index',compact('services'));
    }

    public function add(){
        $serviceInfo = [];
        return view('admin.services.add',compact('serviceInfo'));
    }

    public function edit($serviceID){
        $serviceID = base64_decode($serviceID);
        $serviceInfo = Features::where('id',$serviceID)->where('status',1)->first();
        return view('admin.services.add',compact('serviceInfo'));
    }

    public function storeOrUpdate(Request $request){
        $request->validate([
            'name'          => ['required', 'string', 'max:255'],
			'avatar'  	    => 'image|mimes:jpg,png,jpeg,gif,svg',
        ]);
        try {
            \DB::beginTransaction();
            $imageName = null;
            $featureID = 0;
            if(isset($request->featureID)){
                $featureID = $request->featureID;
            }
            if(isset($request->avatar)){
                $imageName = time().'.'.$request->avatar->extension();  
                $request->avatar->move(public_path('uploads/stadium/features/'), $imageName);
                $imageName = "stadium/features/".$imageName;
            }
            $featureInfo = Features::updateOrCreate(
                [
                    'id' => $featureID
                ],
                [
                    'name'      => $request->name,
                    'avatar'    => $imageName,
                ]
            );
            \DB::commit();
            return redirect('/admin/services')->with('success', 'You have successfully added!');
        } catch(\Exception $ex){
            \DB::rollback();
            return redirect()->back()->with('error',$ex->getMessage());
         }
    }

    public function deleteServices($serviceID){
        Features::where('id',$serviceID)->delete();
        return redirect('/admin/services')->with('success', 'You have successfully deleted!');
    }

    public function deleteCourtType($courtID){
        CourtType::where('id',$courtID)->delete();
        return redirect('/admin/court-type')->with('success', 'You have successfully deleted!');
    }
    
    public function updateStatus(Request $request) {
        $request->validate([
            'status'    => ['required'],
            'id'        => ['required'],
            'type'      => ['required'], // 1=> features, 2=> court type, 3=> Players & Stadium,
        ]);
        try {
            \DB::beginTransaction();
            $updateInfo = array();
			$updateInfo['status'] = $request->status;
            if($request->type == 1){
                Features::where('id',$request->id)->update($updateInfo);
            }else if($request->type == 3){
                User::where('id',$request->id)->update($updateInfo);
            }else{
                CourtType::where('id',$request->id)->update($updateInfo);
            }
            \DB::commit();
            return true;
        } catch(\Exception $ex){
            return false;
        }
    }

    public function courtList(){
        $courtType = CourtType::get();
        return view('admin.courtType.index',compact('courtType'));
    }

    public function addCourt(){
        $courtInfo = [];
        return view('admin.courtType.add',compact('courtInfo'));
    }

    public function courtTypeEdit($courtID){
        $courtID = base64_decode($courtID);
        $courtInfo = CourtType::where('id',$courtID)->first();
        return view('admin.courtType.add',compact('courtInfo'));
    }
    
    public function courtStoreOrUpdate(Request $request){
        $request->validate([
            'name'          => ['required', 'string', 'max:255'],
        ]);
        try {
            \DB::beginTransaction();
            $courtTypeID = 0;
            if(isset($request->courtTypeID)){
                $courtTypeID = $request->courtTypeID;
            }
            $courtTypeInfo = CourtType::updateOrCreate(
                ['id' => $courtTypeID],['name'      => $request->name]
            );
            \DB::commit();
            return redirect('/admin/court-type')->with('success', 'You have successfully added!');
        } catch(\Exception $ex){
            \DB::rollback();
            return redirect()->back()->with('error',$ex->getMessage());
         }
    }
}