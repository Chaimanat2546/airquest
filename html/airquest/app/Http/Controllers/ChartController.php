<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\LocationDataModel;

class ChartController extends Controller
{
    public function aqiChart(){
        $result = DB::select("SELECT ld_timestamp, ld_aqi_value, ld_hu_value, ld_tp_value, ld_pr_value, ld_ws_value, ld_wd_value FROM `aq_location_data` WHERE cl_id = 36");
        $data = "";
        foreach($result as $row){
            $data .= "[ '".date('d-m-Y', strtotime($row->ld_timestamp))."', ".$row->ld_aqi_value.", ". $row->ld_hu_value.", ". $row->ld_tp_value.", ". $row->ld_pr_value.", ". $row->ld_ws_value.", ". $row->ld_wd_value." ],";
        }
        return view('tourist.aqi-chart',compact('data'));
    }

    public function aqiAvgChart(){
        $result = DB::select("SELECT DATE(ld_timestamp) AS date, AVG(ld_aqi_value) AS avg_aqi_value FROM aq_location_data WHERE cl_id = 36 GROUP BY DATE(ld_timestamp);");
        $data = "";
        foreach($result as $row){
            $data .= "[ '".$row->date."',". $row->avg_aqi_value." ],";
        }
        $value_name = "ค่า AQI โดยเฉลี่ย";
        $value_unit = "AQI (us)";
        $value = "aqi";
        $type = "avg";
        return view('tourist.aqi-avg-chart',compact('data', 'value_name', 'value_unit', 'value', 'type'));
    }
    public function customChart(Request $request){
        $value = $request->input('value_select');
        $type = $request->input('type_select');
        if($value == 'aqi'){
            $value_unit = "AQI (us)";
            if($type == 'avg'){
                $value_name = "ค่า AQI โดยเฉลี่ย";
            }else if($type == 'max'){
                $value_name = "ค่า AQI สูงสุด";
            }else if($type == 'min'){
                $value_name = "ค่า AQI ต่ำสุด";
            }

        }
        else if($value == 'tp'){
            $value_unit = "อุณหภูมิ (ºC)";
            if($type == 'avg'){
                $value_name = "อุณหภูมิโดยเฉลี่ย";
            }else if($type == 'max'){
                $value_name = "อุณหภูมิสูงสุด";
            }else if($type == 'min'){
                $value_name = "อุณหภูมิต่ำสุด";
            }
        }
        else if($value == 'hu'){
                $value_unit = "ความชื้นสัมพัทธ์ (%)";
                if($type == 'avg'){
                    $value_name = "ความชื้นสัมพัทธ์โดยเฉลี่ย";
                }else if($type == 'max'){
                    $value_name = "ความชื้นสัมพัทธ์สูงสุด";
                }else if($type == 'min'){
                    $value_name = "ความชื้นสัมพัทธ์ต่ำสุด";
                }
        }
        else if($value == 'pr'){
                $value_unit = "ความกดอากาศ (hPa)";
                if($type == 'avg'){
                    $value_name = "ความกดอากาศโดยเฉลี่ย";
                }else if($type == 'max'){
                    $value_name = "ความกดอากาศสูงสุด";
                }else if($type == 'min'){
                    $value_name = "ความกดอากาศต่ำสุด";
                }
        }
        else if($value == 'ws'){
                $value_unit = "ความเร็วลม (m/s)";
                if($type == 'avg'){
                    $value_name = "ความเร็วลมโดยเฉลี่ย";
                }else if($type == 'max'){
                    $value_name = "ความเร็วลมสูงสุด";
                }else if($type == 'min'){
                    $value_name = "ความเร็วลมต่ำสุด";
                }
        }
        else if($value == 'wd'){
                $value_unit = "ทิศทางลม (°)";
                if($type == 'avg'){
                    $value_name = "ทิศทางลมโดยเฉลี่ย";
                }else if($type == 'max'){
                    $value_name = "ทิศทางลมสูงสุด";
                }else if($type == 'min'){
                    $value_name = "ทิศทางลมต่ำสุด";
                }
        }
        $result = DB::select("SELECT DATE(ld_timestamp) AS date, ".$type."(ld_".$value."_value) AS result_value FROM aq_location_data WHERE cl_id = 36 GROUP BY DATE(ld_timestamp);");
        $data = "";
        foreach($result as $row){
                $data .= "[ '".$row->date."',". $row->result_value." ],";
        }
        return view('tourist.aqi-avg-chart',compact('data', 'value_name', 'value_unit', 'value', 'type'));

    }
    public function customChartByDate($ld_id,Request $request){
        $value = $request->input('value_select');
        $type = $request->input('type_select');
        $group = $request->input('group_select');
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');
        $y = "วันที่";
        $has_data = true;
        $data = "";
        if($value == ""){
            $value = 'aqi';
        }
        if($type == ""){
            $type = 'avg';
        }
        if($group == ""){
            if($startDate == $endDate ){
            $group = 't';
        }else{
            $group = 'd';
        }
        }
        if($value == 'aqi'){
            $value_unit = "AQI (us)";
            if($type == 'avg'){
                $value_name = "ค่า AQI โดยเฉลี่ย";
            }else if($type == 'max'){
                $value_name = "ค่า AQI สูงสุด";
            }else if($type == 'min'){
                $value_name = "ค่า AQI ต่ำสุด";
            }

        }
        else if($value == 'tp'){
            $value_unit = "อุณหภูมิ (ºC)";
            if($type == 'avg'){
                $value_name = "อุณหภูมิโดยเฉลี่ย";
            }else if($type == 'max'){
                $value_name = "อุณหภูมิสูงสุด";
            }else if($type == 'min'){
                $value_name = "อุณหภูมิต่ำสุด";
            }
        }
        else if($value == 'hu'){
                $value_unit = "ความชื้นสัมพัทธ์ (%)";
                if($type == 'avg'){
                    $value_name = "ความชื้นสัมพัทธ์โดยเฉลี่ย";
                }else if($type == 'max'){
                    $value_name = "ความชื้นสัมพัทธ์สูงสุด";
                }else if($type == 'min'){
                    $value_name = "ความชื้นสัมพัทธ์ต่ำสุด";
                }
        }
        else if($value == 'pr'){
                $value_unit = "ความกดอากาศ (hPa)";
                if($type == 'avg'){
                    $value_name = "ความกดอากาศโดยเฉลี่ย";
                }else if($type == 'max'){
                    $value_name = "ความกดอากาศสูงสุด";
                }else if($type == 'min'){
                    $value_name = "ความกดอากาศต่ำสุด";
                }
        }
        else if($value == 'ws'){
                $value_unit = "ความเร็วลม (m/s)";
                if($type == 'avg'){
                    $value_name = "ความเร็วลมโดยเฉลี่ย";
                }else if($type == 'max'){
                    $value_name = "ความเร็วลมสูงสุด";
                }else if($type == 'min'){
                    $value_name = "ความเร็วลมต่ำสุด";
                }
        }
        else if($value == 'wd'){
                $value_unit = "ทิศทางลม (°)";
                if($type == 'avg'){
                    $value_name = "ทิศทางลมโดยเฉลี่ย";
                }else if($type == 'max'){
                    $value_name = "ทิศทางลมสูงสุด";
                }else if($type == 'min'){
                    $value_name = "ทิศทางลมต่ำสุด";
                }
        }
        if($startDate == $endDate){
            if($group == 't'){
            $y = "เวลา";
            $result = DB::select("SELECT TIME(ld_timestamp) AS date, ".$type."(ld_".$value."_value) AS result_value FROM aq_location_data WHERE cl_id = ".$ld_id." AND DATE(ld_timestamp) = '".$startDate."' GROUP BY TIME(ld_timestamp);");
            $data = "";
            foreach($result as $row){
                    $data .= "[ '".$row->date."',". $row->result_value." ],";
            }
            if($data == ""){
                $has_data = false;
            }
            }else if($group == 'h'){
                $y = "เวลาทุก 1 ชั่วโมง";
                $result = DB::select("SELECT DATE_FORMAT(ld_timestamp, '%H:00น.') AS date, ".$type."(ld_".$value."_value) AS result_value FROM aq_location_data WHERE cl_id = ".$ld_id." AND DATE(ld_timestamp) = '".$startDate."' GROUP BY DATE_FORMAT(ld_timestamp, '%H:00น.');");
                $data = "";
                foreach($result as $row){
                        $data .= "[ '".$row->date."',". $row->result_value." ],";
                }
                if($data == ""){
                    $has_data = false;
                }
            }
        }else{
            if($group == 'm'){
                $y = "เดือน";
                $result = DB::select("SELECT DATE_FORMAT(ld_timestamp, '%Y-%m') AS date, ".$type."(ld_".$value."_value) AS result_value FROM aq_location_data WHERE cl_id = ".$ld_id." AND DATE(ld_timestamp) BETWEEN '".$startDate."' AND '".$endDate."' GROUP BY DATE_FORMAT(ld_timestamp, '%Y-%m');");
                $data = "";
                foreach($result as $row){
                        $data .= "[ '".$row->date."',". $row->result_value." ],";
                }
            }else if($group == 'd'){
                $y = "วันที่";
                $result = DB::select("SELECT DATE(ld_timestamp) AS date, ".$type."(ld_".$value."_value) AS result_value FROM aq_location_data WHERE cl_id = ".$ld_id." AND DATE(ld_timestamp) BETWEEN '".$startDate."' AND '".$endDate."' GROUP BY DATE(ld_timestamp);");
                $data = "";
                foreach($result as $row){
                    $data .= "[ '".$row->date."',". $row->result_value." ],";
                }
            }else if($group == 'y'){
                $y = "ปี";
                $result = DB::select("SELECT DATE_FORMAT(ld_timestamp, '%Y') AS date, ".$type."(ld_".$value."_value) AS result_value FROM aq_location_data WHERE cl_id = ".$ld_id." AND DATE(ld_timestamp) BETWEEN '".$startDate."' AND '".$endDate."' GROUP BY DATE_FORMAT(ld_timestamp, '%Y');");
                $data = "";
                foreach($result as $row){
                    $data .= "[ '".$row->date."',". $row->result_value." ],";
                }
            }

        }
        if($data == ""){
            $has_data = false;
        }
        return view('tourist.chart-by-date',compact('data', 'value_name', 'value_unit', 'group', 'value', 'type', 'ld_id', 'startDate', 'endDate', 'y', 'has_data'));

    }

    public function compareChart($ld_id,Request $request){
        $value_1 = $request->input('value_select_1');
        $value_2 = $request->input('value_select_2');
        $value_3 = $request->input('value_select_3');
        $type = $request->input('type_select');
        $group = $request->input('group_select');
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');
        $y = "วันที่";
        $has_data = true;
        $data = "";
        if($value_1 == ""){
            $value_1 = 'aqi';
        }
        if($value_2 == ""){
            $value_2 = 'tp';
        }
        if($value_3 == ""){
            $value_3 = 'hu';
        }
        if($type == ""){
            $type = 'avg';
        }
        if($group == ""){
            if($startDate == $endDate ){
            $group = 't';
        }else{
            $group = 'd';
        }
        }
        $result_1 = $this->getValueUnit($value_1, $type);
        $result_2 = $this->getValueUnit($value_2, $type);
        $result_3 = $this->getValueUnit($value_3, $type);
        $value[] = $value_1;
        $value[] = $value_2;
        $value[] = $value_3;
        $value_name = $result_1[1]." " .$result_2[1]." และ".$result_3[1];
        $value_unit = "'".$result_1[0]."','".$result_2[0]."','".$result_3[0]."'";

        if($startDate == $endDate){
            if($group == 't'){
            $y = "เวลา";
            $result = DB::select("SELECT TIME(ld_timestamp) AS date, ".$type."(ld_".$value_1."_value) AS result_value_1, ".$type."(ld_".$value_2."_value) AS result_value_2, ".$type."(ld_".$value_3."_value) AS result_value_3 FROM aq_location_data WHERE cl_id = ".$ld_id." AND DATE(ld_timestamp) = '".$startDate."' GROUP BY TIME(ld_timestamp);");
            $data = "";
            foreach($result as $row){
                    $data .= "[ '".$row->date."',". $row->result_value_1.",". $row->result_value_2.",". $row->result_value_3." ],";
            }
            if($data == ""){
                $has_data = false;
            }
            }else if($group == 'h'){
                $y = "เวลาทุก 1 ชั่วโมง";
                $result = DB::select("SELECT DATE_FORMAT(ld_timestamp, '%H:00น.') AS date, ".$type."(ld_".$value_1."_value) AS result_value_1, ".$type."(ld_".$value_2."_value) AS result_value_2, ".$type."(ld_".$value_3."_value) AS result_value_3 FROM aq_location_data WHERE cl_id = ".$ld_id." AND DATE(ld_timestamp) = '".$startDate."' GROUP BY DATE_FORMAT(ld_timestamp, '%H:00น.');");
                $data = "";
                foreach($result as $row){
                    $data .= "[ '".$row->date."',". $row->result_value_1.",". $row->result_value_2.",". $row->result_value_3." ],";
                }
                if($data == ""){
                    $has_data = false;
                }
            }
        }else{
            if($group == 'm'){
                $y = "เดือน";
                $result = DB::select("SELECT DATE_FORMAT(ld_timestamp, '%Y-%m') AS date, ".$type."(ld_".$value_1."_value) AS result_value_1, ".$type."(ld_".$value_2."_value) AS result_value_2, ".$type."(ld_".$value_3."_value) AS result_value_3 FROM aq_location_data WHERE cl_id = ".$ld_id." AND DATE(ld_timestamp) BETWEEN '".$startDate."' AND '".$endDate."' GROUP BY DATE_FORMAT(ld_timestamp, '%Y-%m');");
                $data = "";
                foreach($result as $row){
                    $data .= "[ '".$row->date."',". $row->result_value_1.",". $row->result_value_2.",". $row->result_value_3." ],";
                }
            }else if($group == 'd'){
                $y = "วันที่";
                $result = DB::select("SELECT DATE(ld_timestamp) AS date, ".$type."(ld_".$value_1."_value) AS result_value_1, ".$type."(ld_".$value_2."_value) AS result_value_2, ".$type."(ld_".$value_3."_value) AS result_value_3 FROM aq_location_data WHERE cl_id = ".$ld_id." AND DATE(ld_timestamp) BETWEEN '".$startDate."' AND '".$endDate."' GROUP BY DATE(ld_timestamp);");
                $data = "";
                foreach($result as $row){
                    $data .= "[ '".$row->date."',". $row->result_value_1.",". $row->result_value_2.",". $row->result_value_3." ],";
                }
            }else if($group == 'y'){
                $y = "ปี";
                $result = DB::select("SELECT DATE_FORMAT(ld_timestamp, '%Y') AS date, ".$type."(ld_".$value_1."_value) AS result_value_1, ".$type."(ld_".$value_2."_value) AS result_value_2, ".$type."(ld_".$value_3."_value) AS result_value_3 FROM aq_location_data WHERE cl_id = ".$ld_id." AND DATE(ld_timestamp) BETWEEN '".$startDate."' AND '".$endDate."' GROUP BY DATE_FORMAT(ld_timestamp, '%Y');");
                $data = "";
                foreach($result as $row){
                    $data .= "[ '".$row->date."',". $row->result_value_1.",". $row->result_value_2.",". $row->result_value_3." ],";
                }
            }

        }
        if($data == ""){
            $has_data = false;
        }
        return view('tourist.compare-chart',compact('data', 'value_name', 'value_unit', 'group', 'value', 'type', 'ld_id', 'startDate', 'endDate', 'y', 'has_data'));

    }
    public function getValueUnit($value_1, $type){
        $result = [];
        if($value_1 == 'aqi'){
            $result[] = "AQI (us)";
            if($type == 'avg'){
                $result[] = "ค่า AQI โดยเฉลี่ย";
            }else if($type == 'max'){
                $result[] = "ค่า AQI สูงสุด";
            }else if($type == 'min'){
                $result[] = "ค่า AQI ต่ำสุด";
            }

        }
        else if($value_1 == 'tp'){
            $result[] = "อุณหภูมิ (ºC)";
            if($type == 'avg'){
                $result[] = "อุณหภูมิโดยเฉลี่ย";
            }else if($type == 'max'){
                $result[] = "อุณหภูมิสูงสุด";
            }else if($type == 'min'){
                $result[] = "อุณหภูมิต่ำสุด";
            }
        }
        else if($value_1 == 'hu'){
            $result[] = "ความชื้นสัมพัทธ์ (%)";
                if($type == 'avg'){
                    $result[] = "ความชื้นสัมพัทธ์โดยเฉลี่ย";
                }else if($type == 'max'){
                    $result[] = "ความชื้นสัมพัทธ์สูงสุด";
                }else if($type == 'min'){
                    $result[] = "ความชื้นสัมพัทธ์ต่ำสุด";
                }
        }
        else if($value_1 == 'pr'){
            $result[] = "ความกดอากาศ (hPa)";
                if($type == 'avg'){
                    $result[] = "ความกดอากาศโดยเฉลี่ย";
                }else if($type == 'max'){
                    $result[] = "ความกดอากาศสูงสุด";
                }else if($type == 'min'){
                    $result[] = "ความกดอากาศต่ำสุด";
                }
        }
        else if($value_1 == 'ws'){
            $result[] = "ความเร็วลม (m/s)";
                if($type == 'avg'){
                    $result[] = "ความเร็วลมโดยเฉลี่ย";
                }else if($type == 'max'){
                    $result[] = "ความเร็วลมสูงสุด";
                }else if($type == 'min'){
                    $result[] = "ความเร็วลมต่ำสุด";
                }
        }
        else if($value_1 == 'wd'){
            $result[] = "ทิศทางลม (°)";
                if($type == 'avg'){
                    $result[]= "ทิศทางลมโดยเฉลี่ย";
                }else if($type == 'max'){
                    $result[] = "ทิศทางลมสูงสุด";
                }else if($type == 'min'){
                    $result[] = "ทิศทางลมต่ำสุด";
                }
        }
        return $result;
    }

}
