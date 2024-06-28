<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TouristCheckpointController extends Controller
{
    public function showLocation($lat, $log)
    {
        if (!is_numeric($lat) || !is_numeric($log)) {
            abort(400, 'Invalid latitude or longitude');
        }

        $latitude = (float) $lat;
        $longitude = (float) $log;

        return view('tourist.check-in', compact('latitude', 'longitude'));
    }
}
