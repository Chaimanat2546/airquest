<?php

namespace App\Http\Controllers;
use App\Models\CheckpointListModel;
use App\Models\User;
use App\Models\LocationDataModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use App\Http\Controllers\excel\ExcelController;
use Illuminate\Support\Facades\App;
use App\Exports\LocationDataExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;

class AQIController extends Controller
{
    public function showInspectResult($id, Request $request)
    {
        $data = [
            'ld_id' => $id,
            'ld_timestamp' => $request->query('timestamp'),
            'user_name' => $request->query('user'),
            'ld_aqi_value' => $request->query('aqi'),
            'ld_image_path' => $request->query('image'),
            'cl_lat' => $request->query('lat'),
            'cl_long' => $request->query('lon'),
        ];

        return view('data_aqi.inspect-result', compact('data'));
    }
    public function showAllCheckpoints(Request $request)
    {
        $search = $request->input('search');
        $query = CheckpointListModel::query();

        if ($search) {
            $query->where('cl_name', 'LIKE', "%{$search}%")
                  ->orWhere('cl_lat', 'LIKE', "%{$search}%")
                  ->orWhere('cl_long', 'LIKE', "%{$search}%");
        }

        $checkpoints = $query->where('rg_id', Auth::user()->rg_id)
        ->get();

        $checkpointsData = $checkpoints->map(function ($checkpoint) {
            $latestData = LocationDataModel::where('cl_id', $checkpoint->cl_id)
                ->orderBy('ld_timestamp', 'desc')
                ->first();

            return [
                'checkpoint' => $checkpoint,
                'latest_image' => $latestData ? $latestData->ld_image_path : null,
                'latest_aqi' => $latestData ? $latestData->ld_aqi_value : null,
            ];
        });

        return view('manager.checkpoint-details', compact('checkpointsData', 'search'));
    }

    public function checkpointQrCodeGenerator($lat, $long)
    {
        $string = 'http://localhost:8000/tourist/instruction/' . $lat . '/' . $long;
        $qr_code = QrCode::size(250)
            ->format('png')
            ->style('dot')
            ->eye('circle')
            ->margin(1)
            ->eyeColor(0, 204, 167, 26, 204, 167, 26)
            ->eyeColor(1, 204, 167, 26, 204, 167, 26)
            ->eyeColor(2, 204, 167, 26, 204, 167, 26)
            ->generate($string);
        return $qr_code;
    }
    public function editCheckpoint($checkpointId)
    {
        $checkpoint = CheckpointListModel::findOrFail($checkpointId);
        return view('manager.edit-checkpoint', compact('checkpoint'));
    }

    public function updateCheckpoint(Request $request, $checkpointId)
    {
        $checkpoint = CheckpointListModel::findOrFail($checkpointId);
        if(Auth::user()->rg_id == $checkpoint->rg_id){
        $validated = $request->validate([
            'cl_name' => 'required|string|max:255',
            'cl_lat' => 'required|numeric',
            'cl_long' => 'required|numeric',
        ]);
        $checkpoint->update($validated);
        $qr_code = $this->checkpointQrCodeGenerator($checkpoint->cl_lat, $checkpoint->cl_long);
        if ($request->hasFile('upload-image')) {

            $image = $request->file('upload-image');
            $path = public_path() . '/checkpoints/img/' . $checkpoint->cl_lat . '/' . $checkpoint->cl_long . '/';
            $filename = time() . '.' . 'lat.' . $checkpoint->cl_lat . '.' . 'long.' . $checkpoint->cl_long . '.' . 'u.' . Auth::user()->user_id . '.' . $image->getClientOriginalExtension();
            $image->move($path, $filename);
            $image_path = '/checkpoints/img/' . $checkpoint->cl_lat . '/' . $checkpoint->cl_long . '/' . $filename;
            // $checkpoint->cl_name = $request->input('cl_name');
            // $checkpoint->cl_lat = $request->input('cl_lat');
            // $checkpoint->cl_long = $request->input('cl_long');
            $checkpoint->cl_template_image = $image_path;
            $checkpoint->save();
        }


        return redirect('/manager/edit-checkpoint/result')
                ->with('Qr', $qr_code)
                ->with('success', true)
                ->with('checkpoint_name', $request->cl_name)
                ->with('lat', $checkpoint->cl_lat)
                ->with('long', $checkpoint->cl_long)
                ->with('image_path', $checkpoint->cl_template_image);
            }else{
                return redirect('/manager/edit-checkpoint/result')->with('error', 'คุณไม่มีสิทธิ์ในการแก้ไขข้อมูล');
            }
        //return redirect()->route('all-checkpoints')->with('success', 'Checkpoint updated successfully');
    }
    public function showInspectData($checkpointId, Request $request)
    {
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        $checkpoint = CheckpointListModel::findOrFail($checkpointId);

        $data = LocationDataModel::where('cl_id', $checkpointId)
            ->whereBetween('ld_timestamp', [$startDate, $endDate])
            ->orderBy('ld_timestamp', 'asc')
            ->get();

        $dataWithUsers = $data->map(function ($item) {
            $user = User::find($item->u_id);
            $item->user_name = $user ? $user->u_name : 'Unknown';
            return $item;
        });

        return view('data_aqi.inspect', compact('checkpoint', 'dataWithUsers', 'startDate', 'endDate'));
    }

    public function downloadInspectData($checkpointId, Request $request)
    {
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        $checkpoint = CheckpointListModel::findOrFail($checkpointId);

        $data = LocationDataModel::where('cl_id', $checkpointId)
            ->whereBetween('ld_timestamp', [$startDate, $endDate])
            ->orderBy('ld_timestamp', 'asc')
            ->get(['ld_timestamp', 'ld_aqi_value','ld_hu_value',
        'ld_tp_value',
        'ld_pr_value',
        'ld_ws_value',
        'ld_wd_value', 'ld_image_title', 'u_id', 'cl_id']);

        $dataWithUsers = $data->map(function ($item) {
            $user = User::find($item->u_id);
            $item->u_id = $user ? $user->u_name : 'Unknown';
            return $item;
        });
        $dataWithCheckpointName = $dataWithUsers->map(function ($item) {
            $checkpoint = CheckpointListModel::find($item->cl_id);
            $item->cl_id = $checkpoint ? $checkpoint->cl_name : 'Unknown';
            return $item;
        });
        $data_image_path = LocationDataModel::where('cl_id', $checkpointId)
        ->whereBetween('ld_timestamp', [$startDate, $endDate])
        ->orderBy('ld_timestamp', 'asc')
        ->get(['ld_image_path']);

        $export = new LocationDataExport($dataWithCheckpointName);
        //Excel::download($export, $checkpoint->cl_name . '.' . $startDate . '-' . $endDate . '.xlsx');
        $excelPath = '/temp/'.$checkpoint->cl_name . '.' . $startDate . '-' . $endDate . '.xlsx';
        Excel::store($export, $excelPath);        $zip = new ZipController();
        $file = $zip->createZip($data_image_path, $checkpoint->cl_name, $startDate, $endDate, $excelPath);
        Storage::delete($excelPath);

    return $file;

    }
    public function downloadOnlyInspectData($id)
    {
        $Location = LocationDataModel::find($id);
        $checkpoint = CheckpointListModel::find($Location->cl_id);
        $data_image_path = $Location->ld_image_path;
        $export = new LocationDataExport($Location);
        $excelPath = '/temp/inspect/'.$checkpoint->cl_name .'141'. '.xlsx';
        Excel::store($export, $excelPath);
        $zip = new ZipController();
        $file = $zip->createZipOnlyInspect($data_image_path, $checkpoint->cl_name, $excelPath);
        Storage::delete($excelPath);
        //$data->get(['ld_timestamp', 'ld_aqi_value', 'ld_image_title', 'u_id', 'cl_id']);
        //$user = User::find($data->u_id);
        //$data->u_id = $user ? $user->u_name : 'Unknown';
        //$data->cl_id = $checkpoint ? $checkpoint->cl_name : 'Unknown';
        //$data_array = array(['u_id' => $data->u_id,'ld_timestamp' => $data->ld_timestamp]);
        // $datetimeFormat = 'Y-m-d H:i:s';
        // $date = new \DateTime();
        // $date->setTimestamp($data->ld_timestamp);
        // $date->format( $datetimeFormat);
        //Excel::download($export, $checkpoint->cl_name . '.' . $startDate . '-' . $endDate . '.xlsx');
        //$excelPath = '/temp/'.$checkpoint->cl_name . '.' . $date . '.xlsx';

    return $file;

    }

    public function showSearchForm()
    {
        return view('aqi.search_aqi');
    }
    public function showSearchResult(Request $request)
    {
        $latitude = $request->input('latitude');
        $longitude = $request->input('longitude');

        // เพิ่มบรรทัดนี้เพื่อเรียกใช้ฟังก์ชัน getNearbyCheckpoints
        $nearbyCheckpoints = $this->getNearbyCheckpoints($latitude, $longitude, 5); // 0.1 km = 100 meters

        return view('data_aqi.search-result', compact('latitude', 'longitude', 'nearbyCheckpoints'));
    }
    private function getNearbyCheckpoints($latitude, $longitude, $radius)
    {
        $checkpoints = CheckpointListModel::selectRaw("*,
            (6371 * acos(cos(radians(?)) * cos(radians(cl_lat)) * cos(radians(cl_long) - radians(?)) + sin(radians(?)) * sin(radians(cl_lat)))) AS distance",
            [$latitude, $longitude, $latitude])
            ->having('distance', '<=', $radius)
            ->orderBy('distance')
            ->get();

        foreach ($checkpoints as $checkpoint) {
            $latestData = LocationDataModel::where('cl_id', $checkpoint->cl_id)
                ->orderBy('ld_timestamp', 'desc')
                ->first();

            $checkpoint->latest_image = $latestData ? $latestData->ld_image_path : null;
            //$checkpoint->template_image = CheckpointListModel::where('')->first();
        }

        return $checkpoints;
    }
    public function showCheckpointDetails($checkpointId, Request $request)
    {
        $checkpoint = CheckpointListModel::findOrFail($checkpointId);
        $latestData = LocationDataModel::where('cl_id', $checkpointId)
            ->orderBy('ld_timestamp', 'desc')
            ->first();

        return view('data_aqi.result', compact('checkpoint', 'latestData'));
    }
    public function search(Request $request)
    {
        $validated = $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        $latitude = $validated['latitude'];
        $longitude = $validated['longitude'];

        return view('aqi.aqi_area', compact('latitude', 'longitude'));
    }
    public function showAreaResult()
    {
        $aqi_data = session('aqi_data');
        $area = session('searched_area');
        $latitude = session('latitude');
        $longitude = session('longitude');

        if (!$aqi_data) {
            return redirect()->route('search.aqi')->with('error', 'กรุณาค้นหาข้อมูล AQI ก่อน');
        }

        return view('aqi.aqi_area', compact('aqi_data', 'area', 'latitude', 'longitude'));
    }

    private function getAQIData($latitude, $longitude)
    {
        // TODO: เชื่อมต่อกับ API จริงเพื่อดึงข้อมูล AQI ตามพิกัด
        // ในที่นี้เป็นเพียงการจำลองข้อมูล
        return [
            'aqi' => rand(0, 500),
            'status' => ['Good', 'Moderate', 'Unhealthy for Sensitive Groups', 'Unhealthy', 'Very Unhealthy', 'Hazardous'][rand(0, 5)],
        ];
    }

    private function getAreaNameFromCoordinates($latitude, $longitude)
    {
        // TODO: ใช้ Reverse Geocoding API เพื่อแปลงพิกัดเป็นชื่อสถานที่
        // ในที่นี้เป็นเพียงการจำลองข้อมูล
        return "พื้นที่ใกล้ $latitude, $longitude";
    }

}
