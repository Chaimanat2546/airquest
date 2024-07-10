@extends('layouts.layout')
@section('content')
<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
    <script type="text/javascript">
      google.charts.load('current', {'packages':['corechart']});
      google.charts.setOnLoadCallback(drawChart);

      function drawChart() {
        var data = google.visualization.arrayToDataTable([
          ['วัน-เดือน-ปี', '<?php echo $value_unit ?>'],
        <?php echo $data;?>


        ]);

        var options = {
          title: 'กราฟแสดงความสัมพันธ์ของวันที่ และ <?php echo $value_name ?>',
          curveType: 'function',
          legend: { position: 'bottom' }
        };

        var chart = new google.visualization.LineChart(document.getElementById('curve_chart'));

        chart.draw(data, options);
      }
    </script>
    <form action="{{ url('/chart') }}" method="POST">
        @csrf
        <select name="value_select" id="">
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
    <button>go!</button>
</form>
    <div id="curve_chart" style="width: 900px; height: 500px"></div>
@endsection
