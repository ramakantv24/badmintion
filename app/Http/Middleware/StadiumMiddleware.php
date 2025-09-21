<?php

namespace App\Http\Middleware;

use Closure;
use Auth;
use Illuminate\Http\Request;

class StadiumMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if(Auth::user()->role=='stadium'){
            return $next($request);
        }else if(Auth::user()->role == 'admin'){
            return redirect('admin/dashboard');
		}
        else{
			return redirect('player/dashboard');
		}
    } 
}