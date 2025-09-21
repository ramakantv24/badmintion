<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking; 
use App\Models\Order;
use App\Models\FavouriteStadiumCourt;
use Illuminate\Support\Facades\Auth; 
use Validator;
use Carbon\Carbon;

class BookingController extends BaseController
{
    public $successStatus = 200;
	/** 
     * Stadium List api 
     * 
     * @return \Illuminate\Http\Response 
    */ 
	
    public function savePaymentInfo(Request $request) {
        $input = $request->all();
        $validator = Validator::make($input, [ 
             'bookingID'            => 'required',
             'orderID'              => 'required',
             'amount'               => 'required',
             'billing_first_name'   => 'required',
             'billing_last_name'    => 'required',
             'billing_email'        => 'required',
             'billing_address'      => 'required',
             'billing_state'        => 'required',
             'payment_status'       => 'required|in:0,1',
             'receipt_url'          => 'required'
         ]);
         if ($validator->fails()) { 
             return $this->sendError("MSG002", $validator->errors(), 401);           
         }else{
            \DB::beginTransaction();
            $bookingID                  = $input['bookingID'];
            $orderID                    = $input['orderID'];
            $amount                     = $input['amount'];
            $billing_first_name         = $input['billing_first_name'];
            $billing_last_name          = $input['billing_last_name'];
            $billing_email              = $input['billing_email'];
            $billing_address            = $input['billing_address'];
            $billing_state              = $input['billing_state'];
            $payment_status             = $input['payment_status'];
            $receipt_url                = $input['receipt_url'];
            $payment_details            = '';
            $tax                        = '';
            $transaction_fee            = '';

            if(isset($input['payment_details'])){
                $payment_details = $input['payment_details'];
            }if(isset($input['tax'])){
                $tax = $input['tax'];
            }if(isset($input['transaction_fee'])){
                $transaction_fee = $input['transaction_fee'];
            }

            $user = Auth::user(); 
            if($user){
                $userID = $user->id;
                $orderWhere = [
                    'booking_id' => $bookingID, 
                    'id' => $orderID, 
                ];
                $orderInfo = Order::updateOrCreate($orderWhere,
                        [
                            'player_id'             => $userID,
                            'booking_id'            => $bookingID, 
                            'amount'                => $amount,
                            'billing_first_name'    =>  $billing_first_name,
                            'billing_last_name'     => $billing_last_name,
                            'billing_email'         => $billing_email,
                            'billing_address'       => $billing_address, 
                            'billing_state'         => $billing_state,
                            'payment_status'        => $payment_status,
                            'payment_details'       => $payment_details,
                            'receipt_url'           => $receipt_url,
                            'tax'                   => $tax,
                            'transaction_fee'       => $transaction_fee
                        ]
                );         
                \DB::commit();
                return $this->sendResponse($orderInfo, "MSG019", $this->successStatus);
            }else{
                return $this->sendError("MSG016", [], 401);
            }
        }
    }

    public function saveBookingInfo(Request $request) {
        $input = $request->all();
        $validator = Validator::make($input, [ 
             'bookingType'      => 'required|in:1,2',
             'noOfPlayers'      => 'required',
             'bookingStartDate' => 'required|date|after_or_equal:'.date("Y-m-d"),
             'bookingEndDate'   => 'required|date|after_or_equal:'.date("Y-m-d"),
             //'bookingTime'    => 'required|date_format:Y-m-d H:i:s|after_or_equal:'.date("Y-m-d H:i:s"),
             'courtID'          => 'required',
             'amount'           => 'required',
         ]);
         if ($validator->fails()) { 
             return $this->sendError("MSG002", $validator->errors(), 401);           
         }else{
            \DB::beginTransaction();
            $bookingType        = $input['bookingType'];
            $noOfPlayers        = $input['noOfPlayers'];
            $bookingStartDate   = $input['bookingStartDate'];
            $bookingEndDate     = $input['bookingEndDate'];
            $courtID            = $input['courtID'];
            $amount             = $input['amount'];

            $user = Auth::user(); 
            if($user){
                $userID = $user->id;
                $bookingWhere = [
                    'player_id' => $userID
                ];
                if(isset($input['bookingID'])){
                    $bookingID = $input['bookingID'];
                    $bookingWhere = [
                        'id' => $bookingID
                    ];
                }
                if($bookingType == 1){
                    $bookingInfo = Booking::updateOrCreate($bookingWhere,
                    [
                                'player_id'     => $userID,
                                'court_id'      => $courtID, 
                                'booking_type'  => $bookingType,
                                'amount'        =>  $amount,
                                'no_of_players' => $noOfPlayers,
                                'start_date'    => $bookingStartDate,
                                'end_date'      => $bookingEndDate, 
                            ]
                    );  
                    $orderInfo = Order::updateOrCreate(
                            [
                                'booking_id'    => $bookingInfo->id, 
                                'player_id'     => $userID,
                            ],
                            [
                                'player_id'     => $userID,
                                'booking_id'    => $bookingInfo->id, 
                                'amount'        => $amount,
                                'payment_status'=> '0' 
                            ]
                    );  
                    $bookingInfo->orderID = $orderInfo->id;
                    \DB::commit();
                    return $this->sendResponse($bookingInfo, "MSG018", $this->successStatus);
                }else{
                    dd('Comming Soon!');
                }
            }else{
                return $this->sendError("MSG016", [], 401);
            }
        }
    }

    /** 
     * Booking Info api 
     * 
     * @return \Illuminate\Http\Response 
    */ 
	
    public function getBookingInfo(Request $request) {
        $input = $request->all();
        $validator = Validator::make($input, [ 
             'bookingID'  => 'required',
         ]);
         if ($validator->fails()) { 
             return $this->sendError("MSG002", $validator->errors(), 401);           
         }else{
            $user = Auth::user(); 
            if($user){
            $userID = $user->id;
            $bookingInfo = Booking::where('id',$input['bookingID'])->where('player_id',$userID)->where('status', '1')->first();
            if($bookingInfo)
                return $this->sendResponse($bookingInfo, "MSG006", $this->successStatus);
            else
                return $this->sendResponse((object) [], "MSG007", $this->successStatus);
            }else{
                return $this->sendError("MSG016", [], 401);
            }
        }
    }

    /** 
     * Upcoming Event api 
     * 
     * @return \Illuminate\Http\Response 
    */ 
	
    public function getUpcomingInfo(Request $request, $eventType = 3) {
        $user = Auth::user(); 
        if($user){
            $userID = $user->id;   
            //dd(Carbon::now()->format('Y-m-d H:i:s'));
            $currentTime = Carbon::now()->format('Y-m-d H:i:s');
            if($eventType == 1){
                $event = Booking::where('player_id',$userID)->where('status', 1)->where('start_date', '>=', date('Y-m-d h:m:s'))->orderByDesc('start_date')->get();
            }else if($eventType == 2){
                $event = Booking::where('player_id',$userID)->where('status', 1)->where('start_date', '<', date('Y-m-d h:m:s'))->orderBy('start_date','asc')->get();
            }else{
                $event = Booking::where('player_id',$userID)->where('status', 1)->orderByDesc('start_date')->get();
            }
            return $this->sendResponse($event, "MSG006", $this->successStatus);
        }else{
            return $this->sendError("MSG016", [], 401);
        }
    }

    /** 
     * Upcoming Event api 
     * 
     * @return \Illuminate\Http\Response 
    */ 
	
    public function getFavouriteEvent() {
        $user = Auth::user(); 
        if($user){
            $event = FavouriteStadiumCourt::join('users', 'users.id', '=', 'favourite_stadium_court.user_id','left')->join('court', 'court.id', '=', 'favourite_stadium_court.court_id','left')->where('users.status','1')->where('favourite_stadium_court.status','1')->where('favourite_stadium_court.is_favourite','1')->get(['users.id','users.name','users.avatar', 'users.status']);
            if($event){
                $message = "MSG006";
                if(count($event) == 0)
                    $message = "MSG007";
                return $this->sendResponse($event, $message, $this->successStatus);
            }else{
                return $this->sendError("MSG016", [], 401);
            }
        }else{
            return $this->sendError("MSG016", [], 401);
        }
    }
}