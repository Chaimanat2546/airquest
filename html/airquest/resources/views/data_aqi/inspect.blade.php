@extends('layouts.layout')

@section('title')
    Inspect Checkpoint Data | AirQuest
@endsection

<link rel="stylesheet" href="{{ asset('assets/css/inspect.css') }}">

@section('content')
@php
    use Carbon\Carbon;
    $adjustedEndDate = Carbon::parse($endDate)->subDay()->format('Y-m-d');
@endphp

<div class="inspect-data">
    <div class="head">
        <p class="texts" id="latlon">ละติจูด : {{ $checkpoint->cl_lat }} , ลองจิจูด : {{ $checkpoint->cl_long }}</p>
        <h1 id="title">ข้อมูลของจุดตรวจ</h1>
        <p class="texts">ช่วงเวลา: {{ $startDate }} ถึง {{ $adjustedEndDate }}</p>
    </div>
    <div class="box">
        <div class="main-data">
            @if(count($dataWithUsers) > 0)
                @foreach($dataWithUsers as $item)
                <div class="data-container" onclick="showInspectResult('{{ $item->ld_id }}', '{{ $item->ld_timestamp }}', '{{ $item->user_name }}', '{{ $item->ld_aqi_value }}', '{{ $item->ld_image_path }}', '{{ $checkpoint->cl_lat }}', '{{ $checkpoint->cl_long }}')">
                    <img id="photo" src="{{ asset($item->ld_image_path) }}" alt="Checkpoint Image" >
                    <div class="text">
                        <p id="timestamp"><strong>วันและเวลา :</strong> {{ $item->ld_timestamp }} น.</p>
                        <p id="user"><strong>ผู้ถ่ายภาพ :</strong> {{ $item->user_name }}</p>
                        <p id="aqi"><strong>ค่า AQI :</strong> {{ $item->ld_aqi_value }}</p>
                    </div>
                </div>
                @endforeach
            @else
                <div class="data-container" style="width:350px; height:280px;">
                    <p>ไม่พบข้อมูลที่ตรงกัน</p>
                </div>
            @endif
        </div>

        <div class="button">
            <button class="back-button" onclick="window.history.back()">ย้อนกลับ</button>
        </div>
    </div>
</div>

<script>
function showInspectResult(ldId, timestamp, userName, aqiValue, imagePath, lat, lon) {
    window.location.href = `/inspect-result/${ldId}?timestamp=${encodeURIComponent(timestamp)}&user=${encodeURIComponent(userName)}&aqi=${aqiValue}&image=${encodeURIComponent(imagePath)}&lat=${lat}&lon=${lon}`;
}
</script>

@endsection
