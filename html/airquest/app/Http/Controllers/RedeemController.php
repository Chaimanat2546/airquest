<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\TouristRedeemedModel;
use Illuminate\Support\Facades\Auth;

class RedeemController extends Controller
{
    public function storeRedeemPage($u_id,$token){
        $user = User::find($u_id);

        if($user->u_redeem_token == $token){
        return view('store.redeem', compact('u_id', 'token'));
        }return redirect('airquest/redeem/result')
        ->with('error', 'InvalidToken')
        ->with('user_name', $user->u_name)
        ;

    }
    public function storeToken(){
        $user_id = Auth::user()->u_id;
        $user = User::find($user_id);
        $store_token = $this->generateRandomStoreToken();
        $user->u_redeem_token = $store_token;
        $user->save();
        return view('store.token_redeem', compact('store_token'));
    }
    public function touristRedeem(Request $request){
        $u_id = $request->input('u_id');
        $token = $request->input('token');
        $user = User::find($u_id);
        $redeem_point = $request->input('redeem_point');
        if($user->u_redeem_token == $token){
            if($user->u_points >= $redeem_point){
                if($redeem_point > 0){
            $user->u_points -= $redeem_point;
            $token = $this->generateRandomToken();
            $user->u_redeem_token = $token;
            $user->save();
            $store = User::find(Auth::user()->u_id);
            $store->u_points += $redeem_point;
            $store->save();
            $this->writeTouristRedeemedHistory($user->u_id, $redeem_point);
            return redirect('airquest/redeem/result')
            ->with('success', true)
            ->with('points', $redeem_point)
            ->with('user_name', $user->u_name);
            }else{
                return redirect('airquest/redeem/result')
                ->with('error', 'InvalidRedeemPoint')
                ->with('user_name', $user->u_name);
            }
        }
            return redirect('airquest/redeem/result')
            ->with('error', 'NotEnoughPoints')
            ->with('user_name', $user->u_name);
        }return redirect('/redeem/result')
        ->with('error', 'InvalidToken')
        ->with('user_name', $user->u_name);
    }
    public function generateRandomToken($length = 32) {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[random_int(0, $charactersLength - 1)];
        }
        return $randomString;
    }
    public function generateRandomStoreToken($length = 6) {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[random_int(0, $charactersLength - 1)];
        }
        return $randomString;
    }

    public function writeTouristRedeemedHistory($u_id, $points){
        TouristRedeemedModel::create([
            'tr_timestamp' => now()->toDateTimeString(),
            'tr_points_redeemed'=>$points,
            'u_id_tourist' => $u_id,
            'u_id_store' => Auth::user()->u_id,
            ]);

    }
}
