<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class RoleChecker
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if(!Auth::check()){
            return redirect()->route('login');
        }

        $user=Auth::user();
        if($user->u_role_id=='A'){
            return redirect('admin');
        }
        if($user->u_role_id=='T'){
            return redirect('tourist');
        }
        if($user->u_role_id=='M'){
            return redirect('manager');
        }
        if($user->u_role_id=='S'){
            return redirect('store');
        }
        else{
            return redirect()->route('forbidden');
        }
    }
}
