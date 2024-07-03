<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/airquest/role-check';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    protected function login(Request $request){
        $credentials = $request->validate([
            'u_username' => 'required',
            'password' => 'required',
        ]);
        if(Auth::attempt($credentials)){
            if(Auth::user()->u_status == 1){
            $user_role = Auth::user()->u_role_id;

            switch($user_role){
                case 'T':
                    return redirect('/tourist');
                case 'A':
                    return redirect('/admin');
                case 'S':
                    return redirect('/store');
                case 'M':
                    return redirect('/manager');
                default:
                    Auth::logout();
                    return redirect('/login-store')->with('error','Login failed');
                }
            } else{
                Auth::logout();
                return redirect('/login-store')->with('error','Sorry, but your account has been banned.'); }
        }else{
            return redirect('/login-store')->with('error','Invalid Username or Password. Please try again.');
        }
    }
    public function logout(Request $request) {
        Auth::logout();
        return redirect('/login');
      }
}
