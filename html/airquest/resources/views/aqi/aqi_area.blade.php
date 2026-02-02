@extends('layouts.layout')

@section('title')
AQI in area | AirQuest
@endsection

@section('content')
<?php
// ตั้งค่า locale เป็นภาษาไทย
setlocale(LC_ALL, 'th_TH.utf8');

// ตั้งค่า timezone เป็นประเทศไทย
date_default_timezone_set('Asia/Bangkok');

$today = new DateTime();
$formattedDate = $today->format('j ') . thai_month_name($today->format('n')) . ' ' . ($today->format('Y') + 543);
$formattedTime = $today->format('H:i น.');
$formattedDateTime = $formattedDate . ' ' . $formattedTime;

function thai_month_name($month_number)
{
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
<link rel="stylesheet" href="{{ asset('assets/css/aqi_area.css') }}">
<script src="https://kit.fontawesome.com/2412bed399.js" crossorigin="anonymous"></script>

<form id="coordinates-form">
    <input type="hidden" id="latitude" value="{{ $latitude ?? '' }}">

    <input type="hidden" id="longitude" value="{{ $longitude ?? '' }}">
</form>

<div id="display">
    <h1 id="location"></h1>
    <div class="date">
        <p class="date-time" font-size="18px"><?php echo $formattedDate . ' , ' . $formattedTime; ?></p>
    </div>
    <div class="icon">
        <div id="weather-icon"></div>
    </div>
    <div class="box">
        <div id="aqi-level" class="aqi-level"></div>
        <div class="dashbord">
            <div class="group">
                <p>AQI</p>
                <div id="aqi-value"></div>
            </div>
            <div class="group">
                <p><i class="fa-solid fa-temperature-low"></i></p>
                <div id="tp"></div>
            </div>
            <div class="group">
                <p><i class="fa-solid fa-wind"></i></p>
                <div id="ws"></div>
            </div>
        </div>
        <div class="recommendation"></div>
    </div>
    <div class="button-container">
        <button class="button" onclick="window.location.href='/tourist'"><i class="fa-solid fa-house"></i></button>
    </div>
</div>
</div>
<script src="{{ asset('assets/script/aqi_area.js') }}"></script>

@endsection
