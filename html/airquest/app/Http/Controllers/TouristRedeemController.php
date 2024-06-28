<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\LocationDataModel;
use App\Models\TouristRedeemModel;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
class TouristRedeemController extends Controller
{

    public function index()
    {
        $redeemedList = TouristRedeemModel::with('user')
        ->orderBy('tr_timestamp', 'desc')
        ->get(); // ดึงข้อมูลโมเดล TouristRedeemModel พร้อมกับข้อมูล User ที่เกี่ยวข้อง
        return view('redeem_list', compact('redeemedList'));
    }

}
