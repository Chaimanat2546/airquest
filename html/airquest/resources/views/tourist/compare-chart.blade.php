@extends('layouts.layout')
@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/search_result.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/chart.css') }}">
<style>
  </style>
<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
    <script type="text/javascript">
      google.charts.load('current', {'packages':['corechart']});
      google.charts.setOnLoadCallback(drawChart);

      function drawChart() {
        if(<?php echo $has_data;?> != false){
        var data = google.visualization.arrayToDataTable([
          ['วัน-เดือน-ปี', <?php echo $value_unit ?>],
        <?php echo $data;?>
        ]);

        var options = {
          title: 'กราฟแสดงความสัมพันธ์ของ<?php echo $y ?> <?php echo $value_name ?>',
          curveType: 'function',
          legend: { position: 'bottom' }
        };

        var chart = new google.visualization.LineChart(document.getElementById('curve_chart'));

        chart.draw(data, options);
        }
        window.addEventListener('resize', drawChart);
      }
    </script>
    <div class="graph-container">

    @if($has_data != false)
    <div class="graph-box">
    <div id="curve_chart" style="width: 100%; height: 100%;"></div>
    <form action="{{ url('inspect/chart/compare/'.$ld_id.'?start_date='.$startDate.'&end_date='.$endDate.'') }}" method="POST">
        @csrf
        <select name="value_select_1" id="">
            @if($value[0] == "aqi")
            <option value="aqi" selected>AQI</option>
            @else
            <option value="aqi">AQI</option>
            @endif
            @if($value[0] == "tp")
            <option value="tp" selected>Temperature</option>
            @else
            <option value="tp">Temperature</option>
            @endif
            @if($value[0] == "hu")
            <option value="hu" selected>Humidity</option>
            @else
            <option value="hu">Humidity</option>
            @endif
            @if($value[0] == "pr")
            <option value="pr" selected>Atmospher Pressure</option>
            @else
            <option value="pr">Atmospher Pressure</option>
            @endif
            @if($value[0] == "ws")
            <option value="ws" selected>Wind Speed</option>
            @else
            <option value="ws">Wind Speed</option>
            @endif
            @if($value[0] == "wd")
            <option value="wd" selected>Wind Direction</option>
            @else
            <option value="wd">Wind Direction</option>
            @endif
        </select>
        <select name="value_select_2" id="">
            @if($value[1] == "aqi")
            <option value="aqi" selected>AQI</option>
            @else
            <option value="aqi">AQI</option>
            @endif
            @if($value[1] == "tp")
            <option value="tp" selected>Temperature</option>
            @else
            <option value="tp">Temperature</option>
            @endif
            @if($value[1] == "hu")
            <option value="hu" selected>Humidity</option>
            @else
            <option value="hu">Humidity</option>
            @endif
            @if($value[1] == "pr")
            <option value="pr" selected>Atmospher Pressure</option>
            @else
            <option value="pr">Atmospher Pressure</option>
            @endif
            @if($value[1] == "ws")
            <option value="ws" selected>Wind Speed</option>
            @else
            <option value="ws">Wind Speed</option>
            @endif
            @if($value[1] == "wd")
            <option value="wd" selected>Wind Direction</option>
            @else
            <option value="wd">Wind Direction</option>
            @endif
        </select>
        <select name="value_select_3" id="">
            @if($value[2] == "aqi")
            <option value="aqi" selected>AQI</option>
            @else
            <option value="aqi">AQI</option>
            @endif
            @if($value[2] == "tp")
            <option value="tp" selected>Temperature</option>
            @else
            <option value="tp">Temperature</option>
            @endif
            @if($value[2] == "hu")
            <option value="hu" selected>Humidity</option>
            @else
            <option value="hu">Humidity</option>
            @endif
            @if($value[2] == "pr")
            <option value="pr" selected>Atmospher Pressure</option>
            @else
            <option value="pr">Atmospher Pressure</option>
            @endif
            @if($value[2] == "ws")
            <option value="ws" selected>Wind Speed</option>
            @else
            <option value="ws">Wind Speed</option>
            @endif
            @if($value[2] == "wd")
            <option value="wd" selected>Wind Direction</option>
            @else
            <option value="wd">Wind Direction</option>
            @endif
        </select>
    <select name="type_select" id="" class="type-select">
        @if($type == "avg")
        <option value="avg" selected>avg</option>
        @else
        <option value="avg">avg</option>
        @endif
        @if($type == "max")
        <option value="max" selected>max</option>
        @else
        <option value="max">max</option>
        @endif
        @if($type == "min")
        <option value="min" selected>min</option>
        @else
        <option value="min">min</option>
        @endif
    </select>
    @if($group != 't' && $group != 'h')
    <select name="group_select" id="">
        @if($group == "d")
        <option value="d" selected>day</option>
        @else
        <option value="d">day</option>
        @endif
        @if($group == "m")
        <option value="m" selected>month</option>
        @else
        <option value="m" >month</option>
        @endif
        @if($group == "y")
        <option value="y" selected>year</option>
        @else
        <option value="y" >year</option>
        @endif
    </select>
    @else
    <select name="group_select" id="">
    @if($group == "t")
        <option value="t" selected>all time</option>
        @else
        <option value="t" >all time</option>
        @endif
        @if($group == "h")
        <option value="h" selected>hour</option>
        @else
        <option value="h" >hour</option>
        @endif
    </select>
    @endif
    <button class="btn-hollow"><p>แสดงข้อมูล</p></button>

</form>
</div>

    @else
    <h1>ไม่มีข้อมูลในบันทึก กรุณาเลือกวันใหม่อีกครั้ง</h1>
    @endif
    <button class="btn-filled" onclick="window.location.href='{{url('/inspect/chart/'.$ld_id.'?start_date='.$startDate.'&end_date='.$endDate)}}'" style="margin-top:10%; max-width:50%;">ย้อนกลับ</button>
    </div>
    @endsection
