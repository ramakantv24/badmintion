<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App;
use App\Models\State;
use App\Models\City;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        //$this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index() {
        return view('home');
    }

    public function getState(Request $request) {
        $request->validate([
            'countryID'    => ['required'],
        ]);
        $data = [];
        try {
            $data = State::where('status',1)->where('country_id',$request->countryID)->get();
            return $data;
        } catch(\Exception $ex){
            return $data;
        }
    }

    public function getCity(Request $request) {
        $request->validate([
            'stateID'      	=> ['required'],
        ]);
        $data = [];
        try {
            $data = City::where('state_id',$request->stateID)->get();
            return $data;
        } catch(\Exception $ex){
            \DB::rollback();
            return $data;
        }
    }
}
