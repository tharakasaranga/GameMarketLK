<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if(!auth()->check() || !auth()->user()->isAdmin()){
            abort(403,"Unauthorized access");
        }
        if(auth()->user()->is_banned){
            auth()->logout();
            return redirect()->route('login')->with('error','Your Account is Banned');
        }


        return $next($request);
    }
}
