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
          ['วัน-เดือน-ปี', '<?php echo $value_unit ?>'],
        <?php echo $data;?>
        ]);

        var options = {
          title: 'กราฟแสดงความสัมพันธ์ของ<?php echo $y ?> และ <?php echo $value_name ?>',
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
    <form action="{{ url('inspect/chart/'.$ld_id.'?start_date='.$startDate.'&end_date='.$endDate.'') }}" method="POST" class="graph-selector">
        @csrf
        <select class="selector" name="value_select" style="" id="">
            @if($value == "aqi")
            <option value="aqi" selected>AQI</option>
            @else
            <option value="aqi">AQI</option>
            @endif
            @if($value == "tp")
            <option value="tp" selected>Temperature</option>
            @else
            <option value="tp">Temperature</option>
            @endif
            @if($value == "hu")
            <option value="hu" selected>Humidity</option>
            @else
            <option value="hu">Humidity</option>
            @endif
            @if($value == "pr")
            <option value="pr" selected>Atmospher Pressure</option>
            @else
            <option value="pr">Atmospher Pressure</option>
            @endif
            @if($value == "ws")
            <option value="ws" selected>Wind Speed</option>
            @else
            <option value="ws">Wind Speed</option>
            @endif
            @if($value == "wd")
            <option value="wd" selected>Wind Direction</option>
            @else
            <option value="wd">Wind Direction</option>
            @endif
        </select>
    <select class="selector" name="type_select" id=""class="type-select">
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
    <select class="selector" name="group_select" id="">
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
    <select class="selector" name="group_select" id="" style="margin-top: 30px">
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
    </div>
</form>

    @else
    <h1>ไม่มีข้อมูลในบันทึก กรุณาเลือกวันใหม่อีกครั้ง</h1>
    @endif
    <button class="btn-filled" onclick="window.location.href='{{url('/inspect/chart/compare/'.$ld_id.'?start_date='.$startDate.'&end_date='.$endDate)}}'" style="margin-top:10%; max-width:50%;"><p>กราฟเปรียบเทียบ</p></button>
    <button class="btn-hollow" onclick="window.location.href='{{url('/checkpoint-details/'.$ld_id)}}'" style="margin-top:2%;     max-width:50%;"><p>ย้อนกลับ</p></button>
</div>
    @endsection
