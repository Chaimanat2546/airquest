<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class QrcodeController extends Controller
{
    public function generator(){
        $u_id = Auth::user()->u_id;
        $token = $this->generateRandomToken();
        $user = User::find($u_id);
        $user->u_redeem_token = $token;
        $user->save();
        $string = 'https://prepro.informatics.buu.ac.th/airquest/redeem/'.$u_id.'/'.$token;
        $qr_code = QrCode::size(250)
        ->style('dot')
        ->eye('circle')
        ->margin(1)
        ->eyeColor(0, 204, 167, 26, 204, 167, 26)
        ->eyeColor(1, 204, 167, 26, 204, 167, 26)
        ->eyeColor(2, 204, 167, 26, 204, 167, 26)
        ->generate($string);
        return view('qr-generator')->with('Qr', $qr_code);
    }
    function generateRandomToken($length = 32) {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[random_int(0, $charactersLength - 1)];
        }
        return $randomString;
    }

}
