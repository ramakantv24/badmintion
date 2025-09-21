<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\StadiumController;
use App\Http\Controllers\Api\BookingController;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

/* Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
}); */

Route::group(['namespace' => 'Api'], function () {
	Route::post('register', [AuthController::class, 'register']);
	Route::post('login', [AuthController::class, 'login']);
	Route::post('forgot-password', [AuthController::class, 'forgotPassword']);
	Route::post('verify-token', [AuthController::class, 'verifyToken']);
	Route::post('resend-otp', [AuthController::class, 'resendOTP']);
	Route::post('reset-password', [AuthController::class, 'resetPassword']);

	Route::group(['middleware' => 'auth:api'], function(){
		Route::post('save-location', [StadiumController::class, 'saveLocation']);
		Route::match(['get', 'post'], 'get-user-info', [UserController::class, 'getUserInfo']);
		Route::post('update-user-info', [UserController::class, 'updateUserInfo']);
		Route::match(['get', 'post'], 'get-stadium-list', [StadiumController::class, 'getStadiumCourtList']);
		Route::get('get-stadium-info/{id}', [StadiumController::class, 'getStadiumCourtInfo']);
		Route::post('get-booking-date-time', [StadiumController::class, 'getCourtBookingDateTime']);
		
		Route::post('save-booking-info', [BookingController::class, 'saveBookingInfo']);
		Route::post('save-payment-info', [BookingController::class, 'savePaymentInfo']);

		Route::post('get-booking-info', [BookingController::class, 'getBookingInfo']);
		Route::get('get-upcoming-info/{eventType}', [BookingController::class, 'getUpcomingInfo']);
		Route::get('get-favourite-event', [BookingController::class, 'getFavouriteEvent']);
	});
});