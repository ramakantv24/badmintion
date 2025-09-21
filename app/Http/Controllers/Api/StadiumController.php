<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User; 
use App\Models\UserConfig; 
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

use Illuminate\Support\Facades\Auth; 
use Validator;

class StadiumController extends BaseController
{
    public $successStatus = 200;
	/** 
     * Stadium List api 
     * 
     * @return \Illuminate\Http\Response 
    */ 
	
    public function getStadiumCourtList() { 
        $stadiumData = User::leftJoin('stadium_config as sc', 'users.id', '=', 'sc.user_id')->where('users.role','stadium')->get(['users.*','sc.no_of_court']);
        if($stadiumData){
            foreach($stadiumData as $stadiumKey => $stadium){
                $stadiumID = $stadium->id;
                $courts = Court::join('users as us', 'us.id', '=', 'court.user_id')->join('court_type as ct', 'ct.id', '=', 'court.court_type_id','left')->where('court.user_id', $stadiumID)->where('court.status',1)->select('court.*','ct.name as courtType','us.name as stadiumName','court.id as courtID')->get();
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
                $stadiumData[$stadiumKey]['courtsInfo'] = $courts;
            }
            $message = "MSG006";
            if(count($stadiumData) == 0){
                $message = "MSG007";
            }
            return $this->sendResponse($stadiumData, $message, $this->successStatus);
        }else{
            return $this->sendError("MSG016", [], 401);
        }
    }
    /** 
     * Stadium Court Info By ID api 
     * 
     * @return \Illuminate\Http\Response 
    */ 
    public function getStadiumCourtInfo(Request $request, $stadiumID) {
        if($stadiumID){
            $courts = Court::join('users as us', 'us.id', '=', 'court.user_id')->join('court_type as ct', 'ct.id', '=', 'court.court_type_id','left')->join('stadium_config as sC', 'sC.user_id', '=', 'us.id','left')->where('us.id', $stadiumID)->where('court.status',1)->select('court.*','sC.id as stadiumConfigID','ct.name as courtType','us.name as stadiumName','court.id as courtID')->get();

            //dd($courts);
            foreach($courts as $key => $courtData){
                $courtGallery = CourtGallery::where('court_id',$courtData->courtID)->where('status',1)->get();
                $courts[$key]['court_gallery'] = $courtGallery;
                $courtTiming = CourtTiming::where('court_id',$courtData->courtID)->where('status','1')->get();
                $courts[$key]['court_timing'] = $courtTiming;
                if($courtData->is_bulk == 1){
                    $bulkDuration = CourtBulkDuration::where('court_id',$courtData->courtID)->where('status',1)->get();

                    $courts[$key]['bulk_duartion'] = $bulkDuration;
                    foreach($bulkDuration as $bulkDurationKey => $bulkDurationData){
                        $bulkTiming = CourtBulkTiming::where('court_id',$courtData->courtID)->where('court_bulk_duration_id',$bulkDurationData->id)->where('status',1)->get();
                        $courts[$key]['bulk_duartion'][$bulkDurationKey]['timing'] = $bulkTiming;
                    }
                }else{
                    $courts[$key]['bulk_duartion'] = array();
                }
            };
            if($courts){
                $message = "MSG006";
                return $this->sendResponse($courts, $message, $this->successStatus);
            }else{
                return $this->sendError("MSG007", [], 401);
            }
        }else{
            $error = [id => "The ID field is required."];
            return $this->sendError("MSG002", $error, 401);  
        }
    }

    public function getCourtBookingDateTime(Request $request) { 
        $input = $request->all();
        $validator = Validator::make($input, [ 
            'bookingType' => 'required|in:1,2',
            'courtID' => 'required',
        ]);
        if ($validator->fails()) { 
            return $this->sendError("MSG002", $validator->errors(), 401);           
        }else{
            $bookingType = $input['bookingType'];
            $courtID = $input['courtID'];
            $courtInfo = Court::join('users as us', 'us.id', '=', 'court.user_id')->join('court_config as cC', 'cC.court_id', '=', 'court.id','left')->join('court_type as ct', 'ct.id', '=', 'court.court_type_id','left')->join('stadium_config as sC', 'sC.user_id', '=', 'us.id','left')->where('court.id', $courtID)->where('us.status','1')->select('court.*','sC.id as stadiumConfigID','ct.name as courtType','us.name as stadiumName','court.id as courtID','cC.max_no_of_players','cC.extra_price_per_hours')->first();
            //dd($courtInfo);
            if($bookingType == 2){
                $courtTiming = CourtTiming::where('court_id',$courtID)->where('status','1')->get();
                $courtInfo['court_timing'] = $courtTiming;
            }else if($courtInfo->is_bulk == 1 && $bookingType == 1){
                $bulkDuration = CourtBulkDuration::where('court_id',$courtID)->where('status','1')->get();
                $courtInfo['bulk_duartion'] = $bulkDuration;
                foreach($bulkDuration as $bulkDurationKey => $bulkDurationData){
                    $bulkTiming = CourtBulkTiming::where('court_id',$courtID)->where('court_bulk_duration_id',$bulkDurationData->id)->where('status',1)->get();
                    $courtInfo['bulk_duartion'][$bulkDurationKey]['timing'] = $bulkTiming;
                }
            }else{
                $courtInfo['bulk_config']['bulk_duartion'] = array();
            }
            if($courtInfo){
                $message = "MSG006";
            }else{
                $message = "MSG007";
            }
            return $this->sendResponse($courtInfo, $message, $this->successStatus);
        }
    }

    public function saveLocation(Request $request) {
        $input = $request->all();
        $validator = Validator::make($input, [ 
             'address' => 'required',
         ]);
         if ($validator->fails()) { 
             return $this->sendError("MSG002", $validator->errors(), 401);           
         }else{
            $address = $input['address'];
            $user = Auth::user(); 
            if($user){
                $userID = $user->id;
                $updateInfo = userConfig::updateOrCreate(
                        ['user_id' => $userID],
                        ['user_id' => $userID, 'address' => $address]
                );
                $userInfo = User::join('user_config as uc', 'uc.user_id', '=', 'users.id')->where('users.id',$user->id)->get();
                return $this->sendResponse($userInfo, "MSG012", $this->successStatus);
            }else{
                return $this->sendError("MSG016", [], 401);
            }
        }
    }
}