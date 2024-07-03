@extends('layouts.layout')

@section('title')
AQI in area | AirQuest
@endsection

@section('content')
<?php
setlocale(LC_ALL, 'th_TH');
$today = new DateTime();
$formattedDate = $today->format('j ') . thai_month_name($today->format('n')) ;
$formattedTime = $today->format('H:i น.');
$formattedDateTime = $formattedDate . ' ' . $formattedTime;
function thai_month_name($month_number) {
    $thai_month_names = array(
        "1" => "มกราคม",
        "2" => "กุมภาพันธ์",
        "3" => "มีนาคม",
        "4" => "เมษายน",
        "5" => "พฤษภาคม",
        "6" => "มิถุนายน",
        "7" => "กรกฎาคม",
        "8" => "สิงหาคม",
        "9" => "กันยายน",
        "10" => "ตุลาคม",
        "11" => "พฤศจิกายน",
        "12" => "ธันวาคม"
    );
    return $thai_month_names[$month_number];
}
?>

    <link rel="stylesheet" href="{{ asset('airquest/assets/css/aqi_area.css') }}">


    <form id="coordinates-form">
    <input type="hidden" id="latitude" value="{{ $latitude ?? '' }}">

    <input type="hidden" id="longitude" value="{{ $longitude ?? '' }}">
    </form>

    <div id="aqi-display">
            <p id="location"></p>
            <div class="aqi">
                <div id="aqi-value"></div>
                <div id="aqi-level" class="aqi-level"></div>
            </div>
            <div class="date">
                <p class="date-time" font-size="18px"><?php echo 'ข้อมูลวันที่ ' . $formattedDate . ' , ' . $formattedTime; ?></p>
            </div>

            <div class="recommendation"></div>
            <button class="back-button" onclick="window.location.href='/search_AQI'">กลับ</button>
    </div>
    <script src="{{ asset('airquest/assets/script/aqi_area.js') }}"></script>

@endsection
