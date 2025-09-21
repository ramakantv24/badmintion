<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User; 
use Illuminate\Support\Facades\Auth; 
use Validator;
use Illuminate\Support\Facades\Password;
use Mail;

class AuthController extends BaseController
{
    public $successStatus = 200;
	/** 
     * login api 
     * 
     * @return \Illuminate\Http\Response 
     */ 
	 
    public function login(){
        if(Auth::attempt(['email' => request('email'), 'password' => request('password')])){ 
            $user = Auth::user();
	    if($user->status == "1"){
	            $token = $user->createToken(env('PASSPORT_KEY',null))->accessToken;
		    $success['data']  = $user;
	            $success['token'] =  $token; 

		   return $this->sendResponse($success, "MSG005", $this->successStatus);
	    }elseif($user->status == "0"){
			 $token = $user->createToken(env('PASSPORT_KEY',null))->accessToken;
			 $success['data']  = $user;
	         //$success['token'] =  $token; 

		   return $this->sendResponse($success, "MSG005", $this->successStatus);
	 		 
	    }else{
		   return $this->sendError("MSG003", [], 401);
	    }
//            return $this->sendResponse($success, "MSG005", $this->successStatus);
        }else{ 
            return $this->sendError("MSG003", [], 401);
        } 
    }
 
	/** 
     * Register api 
     * 
     * @return \Illuminate\Http\Response 
     */ 
	 
   public function register(Request $request) {

        $validator = Validator::make($request->all(), [ 
            'name'       => 'required',
            'email'      => 'required|email|unique:users',
            'password'   => 'required',
            'c_password' => 'required|same:password',
        ]);
        if ($validator->fails()) { 
            return $this->sendError("MSG002", $validator->errors(), 401);           
		}
		$input              = $request->all(); 
        $code               = $this->generateRandomNumber();

        \DB::beginTransaction();
        $input['password']                  = bcrypt($input['password']);
        $input['status']                    = "0";
        $input['email_verification_code']   = $code;
        $user                               = User::create($input); 
       
        $success['token']  =  $user->createToken(env('PASSPORT_KEY',null))-> accessToken; 
        $success['data']   =  $user;

        $data = [
            'name' => $input['name'],
            'code' => $code,
            'subject' => 'OTP Verification',
            'title' => 'OTP Verification'
        ];
        $usersInfo['to'] = $request->email;
		Mail::send('mails.sendOTP',$data,function($message) use ($usersInfo){
			$message->to($usersInfo['to']);
			$message->subject('Badminton OTP Verification');
		});

        $user->save();
        \DB::commit();
        return $this->sendResponse($success, "MSG004", $this->successStatus);
    }

    /** 
     * Forgot api 
     * 
     * @return \Illuminate\Http\Response 
     */ 
	 
    public function forgotPassword(Request $request) {
        $input = $request->only('email');
        $validator = Validator::make($input, [ 
            'email'      => 'required|email',
        ]);
        if ($validator->fails()) { 
            return $this->sendError("MSG002", $validator->errors(), 401);           
		}else{
            \DB::beginTransaction();
            $userData = User::where('email', $request->email)->first();
            if($userData){
                $message = "MSG014";
                $code = $this->generateRandomNumber();
                $updateUser = User::where('email', $request->email)->first();
                $updateUser->email_verification_code = $code;
                $updateUser->save();
                $data = [
                    'name' => $userData['name'],
                    'code' => $code,
                    'subject' => 'Forgot Password',
                    'title' => 'Forgot Password'
                ];
                $usersInfo['to'] = $request->email;
                Mail::send('mails.sendOTP',$data,function($mailmsg) use ($usersInfo){
                    $mailmsg->to($usersInfo['to']);
                    $mailmsg->subject('Badminton Forgot Password');
                });
                $message = "MSG014";
                \DB::commit();
                return $this->sendResponse($updateUser, $message, $this->successStatus);
            }else{
                $message = "MSG011";
                return $this->sendError($message, [], 401);
            }
        }
    }

    /** 
     * Verify Token
     * 
     * @return \Illuminate\Http\Response 
     */ 
	 
    public function verifyToken(Request $request) {
        $validator = Validator::make($request->all(), [ 
            'email'      => 'required|email',
            'token'      => 'required',
        ]);
        if ($validator->fails()) { 
            return $this->sendError("MSG002", $validator->errors(), 401);           
		}else{
            $userData = User::where('email', $request->email)->where('email_verification_code', $request->token)->first();
            if($userData){
                $message = "MSG015";
                $userData->email_verification_code = null;
		        $userData->status = "1";
                $userData->save();
				
				 $token = $userData->createToken(env('PASSPORT_KEY',null))->accessToken;
				 $userData['token'] = $token;
				 
                return $this->sendResponse($userData, $message, $this->successStatus);
            }else{
                $message = "MSG016";
                return $this->sendError($message, [], 401);
            }
        }
    }

    public function resendOTP(Request $request){
        $validator = Validator::make($request->all(), [ 
            'email'      => 'required|email',
        ]);
        if ($validator->fails()) { 
            return $this->sendError("MSG002", $validator->errors(), 401);           
		}else{
            \DB::beginTransaction();
            $userData = User::where('email', $request->email)->where('status', '1')->first();
            if($userData){
                $code = $this->generateRandomNumber();
                $userData->email_verification_code = $code;
                $userData->save();
                $data = [
                    'name' => $userData['name'],
                    'code' => $code,
                    'subject' => 'OTP Verification',
                    'title' => 'OTP Verification'
                ];
                $usersInfo['to'] = $request->email;
                Mail::send('mails.sendOTP',$data,function($mailmsg) use ($usersInfo){
                    $mailmsg->to($usersInfo['to']);
                    $mailmsg->subject('Badminton OTP Verification');
                });
                \DB::commit();
                return $this->sendResponse($userData, 'MSG014', $this->successStatus);
            }else{
                $message = "MSG001";
                return $this->sendError($message, [], 401);
            }
        }
    }

    /** 
     * Reset Password
     * 
     * @return \Illuminate\Http\Response 
     */ 
	 
    public function resetPassword(Request $request) {
        $validator = Validator::make($request->all(), [ 
            'email'      => 'required|email',
            'password'   => 'required',
            'c_password' => 'required|same:password',
        ]);
        if ($validator->fails()) { 
            return $this->sendError("MSG002", $validator->errors(), 401);           
		}else{
            $userData = User::find(1)->where('email', $request->email)->first();
            if($userData){
                $message = "MSG017";
                $userData->password = bcrypt($request->password);
                $userData->save();
                return $this->sendResponse('', $message, $this->successStatus);
            }else{
                $message = "MSG016";
                return $this->sendError($message, [], 401);
            }
        }
    }
}
