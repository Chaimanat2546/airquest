<?php

namespace App\Http\Controllers\excel;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ExcelController extends Controller
{
    //
    public function exportAreaData($data, $checkpoint, $startDate, $endDate){
        $dataArray = $data;
        $checkpoint_name = $checkpoint->cl_name;
        return Excel::download($dataArray, $checkpoint_name . '.' . $startDate . '-' . $endDate . '.xlsx');
    }

}
