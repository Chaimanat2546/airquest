@extends('layouts.layout')
@section('content')
<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
    <script type="text/javascript">
      google.charts.load('current', {'packages':['corechart']});
      google.charts.setOnLoadCallback(drawChart);

      function drawChart() {
        var data = google.visualization.arrayToDataTable([
          ['วัน-เดือน-ปี', 'ค่า AQI (US)','ความชื้นสัมพัทธ์ (%)' , 'อุณหภูมิ (ºC)', 'ความกดอากาศ (hPa)', 'ความเร็วลม (m/s)', 'ทิศทางลม (°)'],
        <?php echo $data;?>


        ]);

        var options = {
          title: 'กราฟแสดงความสัมพันธ์ของวันที่ ค่า AQI และ อุณหภูมิ',
          curveType: 'function',
          legend: { position: 'bottom' }
        };

        var chart = new google.visualization.LineChart(document.getElementById('curve_chart'));

        chart.draw(data, options);
      }
    </script>
    <div id="curve_chart" style="width: 900px; height: 500px"></div>
@endsection
