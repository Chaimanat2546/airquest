<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TouristCheckpointModel as TCM;
use App\Models\LocationDataModel as LDM;
use App\Models\CheckpointListModel as CLM;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class CheckInController extends Controller
{
    public function camera($lat, $long, Request $request){
        $user_lat = $request->input('user_lat');
        $user_long = $request->input('user_long');
        $user_lat = number_format($user_lat, 4, '.', '');
        $user_long = number_format($user_long, 4, '.', '');
        $latitude = (float) $lat;
        $longitude = (float) $long;
        $distance = abs($user_lat - $latitude) + abs($user_long - $longitude);
        if(CLM::where('cl_lat', $lat)->where('cl_long', $long)->exists()){

                $checkpoint_id = CLM::where('cl_lat', $lat)->where('cl_long', $long)->value('cl_id');
                $u_id = Auth::user()->u_id;
                if($distance < 2){
                    if(TCM::where('cl_id', $checkpoint_id)->where('u_id', $u_id)->exists()){
                        return redirect('tourist/check-in/result')->with('error','AlreadyCheckIn');
                    }else{
                        return view('tourist.camera',compact('latitude', 'longitude'));
                    }
                }else{
                    return redirect('tourist/check-in/result')->with('error','WrongUserLocation');
                }
        }else{
            return redirect('tourist/check-in/result')->with('error','WrongLocation');
            }

    }

    public function userCheckIn($lat, $long, Request $request){
        $user_id = Auth::user()->u_id;
        $lat = number_format($lat, 4, '.', '');
        $long = number_format($long, 4, '.', '');
        if (!is_numeric($lat) || !is_numeric($long)) {
            abort(400, 'Invalid latitude or longitude');
        }
        else{
            $isCheckpointExists = CLM::where('cl_lat', $lat)->where('cl_long', $long)->exists();
            if($isCheckpointExists) {
                $checkpoint_id = CLM::where('cl_lat', $lat)->where('cl_long', $long)->value('cl_id');
                if(!(TCM::where('cl_id', $checkpoint_id)->where('u_id', $user_id)->exists())){
                    $checkpoint_name = CLM::where('cl_lat', $lat)->where('cl_long', $long)->value('cl_name');
                    $this->insertTouristCheckpoint($checkpoint_id, $user_id);
                    if( $request->hasFile('upload-image')){
                        $image = $request->file('upload-image');
                        $path = public_path(). '/locations/img/'. $lat . '/' . $long .'/';
                        $filename = time().'.'.'lat.'. $lat .'.'.'long.'. $long .'.'.'u.'.$user_id.'.'.$image->getClientOriginalExtension();
                        $image->move($path,$filename);
                        $image_path = '/locations/img/'. $lat . '/' . $long .'/'.$filename;
                        $this->insertLocationData($checkpoint_id, $user_id, $image_path, $filename);
                        $ld_id = LDM::where('cl_id', $checkpoint_id)->where('u_id',$user_id)->value('ld_id');
                        $ld = LDM::find($ld_id);
                        $user = User::find($ld->u_id);
                        $checkpoint = CLM::find($ld->cl_id);
                        $datetime = $ld->ld_timestamp;
                        $aqi = $ld->ld_aqi_value;
                        $checkpoint_name = $checkpoint->cl_name;
                        $image_path = $ld->ld_image_path;
                        $photographer = $user->u_name;
                        $lat = $checkpoint->cl_lat;
                        $lat = number_format($lat, 5, '.', '');
                        $long = $checkpoint->cl_long;
                        $long = number_format($long, 5, '.', '');
                        return redirect('tourist/check-in/result')
                        ->with('checkpoint_name',$checkpoint_name)
                        ->with('success',true)
                        ->with('aqi',$aqi)
                        ->with('hu', $ld->ld_hu_value)
                        ->with('tp', $ld->ld_tp_value)
                        ->with('datetime',$datetime)
                        ->with('photographer',$photographer)
                        ->with('image_path',$image_path)
                        ->with('lat',$lat)
                        ->with('long',$long)
                        ;
                        //return redirect()->action([CheckInController::class, 'successfulCheckIn'],['ld_id'=>$ld_id]);
                    }else{
                        return redirect('/tourist/camera/'.$lat . '/' . $long .'/')->with('error','Your file has been corrupted.');
                    }
                }else{
                    return redirect('tourist/check-in/result')->with('error','AlreadyCheckIn');
                }
            }else{
                return redirect('tourist/check-in/result')->with('error','WrongLocation');
            }

        }
    }
    public function insertTouristCheckpoint($checkpoint_id, $user_id){
        TCM::create([
            'cl_id' => $checkpoint_id,
            'u_id' => $user_id,
        ]);
    }
    public function insertLocationData($checkpoint_id, $user_id, $image_path, $filename){
        $checkpoint = CLM::find($checkpoint_id);
        $lat = $checkpoint->cl_lat;
        $long = $checkpoint->cl_long;
        $data = $this->fetchAQI($lat, $long);
        $aqi = $data['current']['pollution']['aqius'];
        //$aqi = 14;
        $hu = $data['current']['weather']['hu'];
        $tp = $data['current']['weather']['tp'];
        $pr = $data['current']['weather']['pr'];
        $ws = $data['current']['weather']['ws'];
        $wd = $data['current']['weather']['wd'];


        LDM::create([
            'ld_timestamp' => now()->toDateTimeString(),
            'ld_image_path' => $image_path,
            'ld_aqi_value' => $aqi,
            'ld_hu_value' => $hu,
            'ld_tp_value' => $tp,
            'ld_pr_value' => $pr,
            'ld_ws_value' => $ws,
            'ld_wd_value' => $wd,
            'ld_image_title' => $filename,
            'u_id' => $user_id,
            'cl_id' => $checkpoint_id,
        ]);
        $user = User::find($user_id);
        $user->u_points += 2;
        $user->save();

    }
    public function openInstruction($lat, $long){
        if(CLM::where('cl_lat', $lat)->where('cl_long', $long)->exists()){
            $checkpoint_id = CLM::where('cl_lat', $lat)->where('cl_long', $long)->value('cl_id');
            $checkpoint = CLM::find($checkpoint_id);
            $image_path = $checkpoint->cl_template_image;
            $u_id = Auth::user()->u_id;
            if(TCM::where('cl_id', $checkpoint_id)->where('u_id', $u_id)->exists()){
                return redirect('tourist/check-in/result')->with('error','AlreadyCheckIn');
            }else{
            return view('tourist.instruction',compact('lat', 'long', 'image_path'));
            }
        }else{
            return redirect('tourist/check-in/result')->with('error','WrongLocation');
        }
    }

    public function successfulCheckIn($ld_id){
        $ld = LDM::find($ld_id);
        $user = User::find($ld->u_id);
        $checkpoint = CLM::find($ld->cl_id);
        $datetime = $ld->ld_timestamp;
        $aqi = $ld->ld_aqi_value;
        $checkpoint_name = $checkpoint->cl_name;
        $image_path = $ld->ld_image_path;
        $photographer = $user->u_name;
        return view('tourist.successful-check-in', compact($aqi, $photographer));
    }

    function fetchAQI($lat, $lon) {
        $apiKey = '01be866b-7d40-4116-835b-14b7c9ff9812'; // แทนที่ด้วย API key ของคุณ
        $url = "https://api.airvisual.com/v2/nearest_city?lat={$lat}&lon={$lon}&key={$apiKey}";

        $response = file_get_contents($url);
        if ($response === FALSE) {
            die('เกิดข้อผิดพลาดในการดึงข้อมูลจาก API');
        }

        $result = json_decode($response, true);
        if ($result['status'] === 'success') {
            return $result['data'];
        } else {
            die('เกิดข้อผิดพลาดในการดึงข้อมูลจาก API: ' . $result['data']['message']);
        }
    }
}
