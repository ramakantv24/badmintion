<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StripeController;
use App\Http\Controllers\PayPalController;
use App\Http\Controllers\PDFController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\AdminStadiumController;
use App\Http\Controllers\Admin\AdminServicesController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\PlayerController;
use App\Http\Controllers\Admin\StadiumController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

/* Route::get('/', function () {
    return view('welcome');
}); */

Auth::routes();

Route::post('/getState', [HomeController::class, 'getState'])->name('getState');
Route::post('/getCity', [HomeController::class, 'getCity'])->name('getCity');

/* Route::get('cli/clear',function(){
	Artisan::call('cache:clear');
	Artisan::call('config:clear');
}); */

#ADMIN ROUTES
Route::group(['namespace' => 'Admin','prefix' => 'admin','middleware' => ['auth','admin']], function () {
    
	#DASHBOARD
	Route::get('/dashboard', [AdminController::class, 'index'])->name('adminDashboard');
	
    #LOGOUT
	Route::post('/logout', [\App\Http\Controllers\Auth\LoginController::class, 'logout']);
	
	#PROFILE
	Route::get('/profile', [AdminController::class, 'profile'])->name('dashboard.profile');
	Route::post('/update_profile', [AdminController::class, 'update_profile'])->name('dashboard.update_profile');
	
    #USERS
	Route::get('/players/', [AdminController::class, 'all_players'])->name('dashboard.all_players');
	Route::get('/add-player', [AdminController::class, 'add_player'])->name('dashboard.add_player');
	Route::post('/add_player_action', [AdminController::class, 'add_player_action'])->name('dashboard.add_player_action');
	Route::get('/player/edit/{id}', [AdminController::class, 'edit_player'])->name('dashboard.edit_player');
	Route::post('/player/edit_player_action', [AdminController::class, 'edit_player_action'])->name('dashboard.edit_player_action');
	Route::get('/player/delete/{id}', [AdminController::class, 'delete_player'])->name('dashboard.delete_player');

	#Stadium
	Route::get('/stadium/', [AdminStadiumController::class, 'all_stadium'])->name('dashboard.all_stadium');
	Route::get('/add-stadium', [AdminStadiumController::class, 'add_stadium'])->name('dashboard.add_stadium');
	Route::post('/add_stadium_action', [AdminStadiumController::class, 'add_stadium_action'])->name('dashboard.add_stadium_action');
	Route::get('/stadium/edit/{id}', [AdminStadiumController::class, 'edit_stadium'])->name('dashboard.edit_stadium');
	Route::post('/stadium/edit_stadium_action', [AdminStadiumController::class, 'edit_stadium_action'])->name('dashboard.edit_stadium_action');
	Route::get('/stadium/delete/{id}', [AdminStadiumController::class, 'delete_stadium'])->name('dashboard.delete_stadium');

	Route::get('/stadium/{id}/courts', [AdminStadiumController::class, 'stadium_courts'])->name('dashboard.stadium_courts');
	Route::get('/courts/add-court', [AdminStadiumController::class, 'add_stadium_court'])->name('dashboard.add_stadium_court');
	Route::post('/add_court_action', [AdminStadiumController::class, 'add_court_action'])->name('dashboard.add_court_action');

	#Services
	Route::get('/services', [AdminServicesController::class, 'index'])->name('dashboard.services');
	Route::get('/services/add', [AdminServicesController::class, 'add'])->name('services.add');
	Route::get('/services/{serviceID}', [AdminServicesController::class, 'edit'])->name('services.edit');
	Route::post('/service/storeOrUpdate', [AdminServicesController::class, 'storeOrUpdate'])->name('service.storeOrUpdate');
	Route::get('/services/delete/{serviceID}', [AdminServicesController::class, 'deleteServices'])->name('deleteServices');

	#Court Type
	Route::get('/court-type', [AdminServicesController::class, 'courtList'])->name('dashboard.courtType');
	Route::get('/court-type/add', [AdminServicesController::class, 'addCourt'])->name('dashboard.addCourt');
	Route::get('/court-type/{courtID}', [AdminServicesController::class, 'courtTypeEdit'])->name('court-type.edit');
	Route::post('/court-type/courtStoreOrUpdate', [AdminServicesController::class, 'courtStoreOrUpdate'])->name('courtType.courtStoreOrUpdate');
	Route::get('/court-type/delete/{courtID}', [AdminServicesController::class, 'deleteCourtType'])->name('deleteCourtType');

	#Update Status
	Route::post('/updateStatus', [AdminServicesController::class, 'updateStatus'])->name('updateStatus');

	#Orders
	Route::get('/orders', [AdminOrderController::class, 'index'])->name('orderList');
	Route::get('/orders/{orderID}', [AdminOrderController::class, 'orderDetails'])->name('orderDetails');
});

#Player ROUTES
Route::group(['namespace' => 'Player','prefix' => 'player','middleware' => ['auth','player']], function () {
    #DASHBOARD
	Route::get('/dashboard', [PlayerController::class, 'index'])->name('playerDashboard');

	#LOGOUT
	Route::post('/logout', [\App\Http\Controllers\Auth\LoginController::class, 'logout']);
	
	#Orders
	Route::get('/orders', [PlayerController::class, 'orders'])->name('orderList');
	Route::get('/orders/{orderID}', [PlayerController::class, 'orderDetails'])->name('orderDetails');

	#PROFILE
	Route::get('/profile', [PlayerController::class, 'profile'])->name('player.profile');
	Route::post('/update_profile', [PlayerController::class, 'update_profile'])->name('player.update_profile');
});


#Stadium ROUTES
Route::group(['namespace' => 'Player','prefix' => 'stadium','middleware' => ['auth','stadium']], function () {
    #DASHBOARD
	Route::get('/dashboard', [StadiumController::class, 'index'])->name('stadiumDashboard');

	#LOGOUT
	Route::post('/logout', [\App\Http\Controllers\Auth\LoginController::class, 'logout']);
	
	#PROFILE
	Route::get('/profile', [StadiumController::class, 'profile'])->name('stadium.profile');
	Route::post('/update_profile', [StadiumController::class, 'update_profile'])->name('stadium.update_profile');
});

#FRONTEND ROUTES

	Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
	Route::get('/about-us', [App\Http\Controllers\HomeController::class, 'about_us'])->name('home.about_us');
	Route::get('/contact-us', [App\Http\Controllers\HomeController::class, 'contact_us'])->name('home.contact_us');
	Route::get('/term-conditions', [App\Http\Controllers\HomeController::class, 'term_conditions'])->name('home.term_conditions');
	Route::get('/privacy-policy', [App\Http\Controllers\HomeController::class, 'privacy_policy'])->name('home.privacy_policy');
	Route::get('payment', [PayPalController::class, 'payment'])->name('payment');
	Route::get('cancel', [PayPalController::class, 'payment'])->name('payment.cancel');
	Route::get('payment/success', [PayPalController::class, 'success'])->name('payment.success');
	Route::get('stripe', [StripeController::class, 'stripe']);
	Route::post('stripe', [StripeController::class, 'stripePost'])->name('stripe.post');
	Route::get('generate-pdf', [PDFController::class, 'generatePDF']);
	
	
	Route::get('cli/clear',function(){
		Artisan::call('cache:clear');
		Artisan::call('config:clear');
		Artisan::call('route:clear');
		Artisan::call('config:cache');		
		return "clear";
	});