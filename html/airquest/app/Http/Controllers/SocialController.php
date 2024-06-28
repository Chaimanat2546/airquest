<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\User;
use Validator;
use Exception;
use Illuminate\Support\Facades\Auth;
use Socialite;
class SocialController extends Controller
{
    public function facebookRedirect()
    {
        return Socialite::driver('facebook')->redirect();
    }
    public function loginWithFacebook()
    {
        try {

            $user = Socialite::driver('facebook')->stateless()->user();
            $existingUser = User::where('u_facebook_id', $user->id)->first();

            if($existingUser){
                Auth::login($existingUser);
                return redirect('/tourist');
            }else{
                $createUser = User::create([
                    'u_name' => $user->name,
                    'u_email' => $user->email,
                    'u_facebook_id' => $user->id,
                    'u_role_id' => 'T',
                    'u_points' => 0,

                ]);

                Auth::login($createUser);
                return redirect('/tourist');
            }

        } catch (\Throwable $th) {
          throw $th;
       }
    }
    public function googleRedirect()
    {
        return Socialite::driver('google')->redirect();
    }
    public function loginWithGoogle()
    {
        try {

            $user = Socialite::driver('google')->stateless()->user();
            $existingUser = User::where('u_google_id', $user->id)->first();
            $avatar = $user->avatar_original . "&access_token={$user->token}";
            if($existingUser){
                Auth::login($existingUser);
                return redirect('/tourist');
            }else{
                $createUser = User::create([
                    'u_name' => $user->name,
                    'u_email' => $user->email,
                    'u_google_id' => $user->id,
                    'u_role_id' => 'T',
                    'u_avatar' => $user->avatar,
                    'u_points' => 0,
                ]);

                Auth::login($createUser);
                return redirect('/tourist');
            }

        } catch (\Throwable $th) {
          throw $th;
       }
    }
}
