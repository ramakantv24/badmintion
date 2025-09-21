<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User; 
use Illuminate\Support\Facades\Auth; 
use Validator;

class UserController extends BaseController
{
    public $successStatus = 200;
	/** 
     * details api 
     * 
     * @return \Illuminate\Http\Response 
    */ 
	
    public function getUserInfo() { 
        $user = Auth::user(); 
        if($user){
            return $this->sendResponse($user, "MSG006", $this->successStatus);
        }else{
            return $this->sendError("MSG016", [], 401);
        }
    }

    /** 
     * Updates User Info api 
     * 
     * @return \Illuminate\Http\Response 
    */ 
	
    public function updateUserInfo(Request $request) { 
        $input            = $request->all(); 
        $validator = Validator::make($input, [ 
            //'email'      => 'required|email',
            'name'   => 'required',
            'gender' => 'required',
            'bio' => 'required',
            'mobile_number'=> 'required',
        ]);
        if ($validator->fails()) { 
            return $this->sendError("MSG002", $validator->errors(), 401);           
		}else{
            $user = Auth::user(); 
            if($user){
                $user->name = $input['name'];
                $user->gender = $input['gender'];
                $user->bio = $input['bio'];
                $user->save();
                return $this->sendResponse($user, "MSG010", $this->successStatus);
            }else{
                return $this->sendError("MSG016", [], 401);
            }
        }
    }
}