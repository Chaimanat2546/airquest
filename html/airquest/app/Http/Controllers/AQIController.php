<?php

namespace App\Http\Controllers;
use App\Models\CheckpointListModel;
use App\Models\User;
use App\Models\LocationDataModel;
use Illuminate\Http\Request;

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

        $checkpoints = $query->get();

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

    public function editCheckpoint($checkpointId)
    {
        $checkpoint = CheckpointListModel::findOrFail($checkpointId);
        return view('manager.edit-checkpoint', compact('checkpoint'));
    }

    public function updateCheckpoint(Request $request, $checkpointId)
    {
        $checkpoint = CheckpointListModel::findOrFail($checkpointId);

        $validated = $request->validate([
            'cl_name' => 'required|string|max:255',
            'cl_lat' => 'required|numeric',
            'cl_long' => 'required|numeric',
        ]);

        $checkpoint->update($validated);

        return redirect()->route('all-checkpoints')->with('success', 'Checkpoint updated successfully');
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
