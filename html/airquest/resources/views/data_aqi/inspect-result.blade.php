@extends('layouts.layout')

@section('title')
Inspect Result | AirQuest
@endsection

<link rel="stylesheet" href="{{ asset('airquest/assets/css/inspect-result.css') }}">

@section('content')
<div class="inspect-result">
    <h1 id="title">รายละเอียดข้อมูล</h1>
    <div class="data-details">

        <div class="info">
            <img id="photo" src="{{ asset($data['ld_image_path']) }}" alt="Checkpoint Image">
            <div class="text">
                <p><strong>ผู้ถ่ายภาพ :</strong> {{ $data['user_name'] }}</p>
                <p><strong>วันและเวลา :</strong> {{ $data['ld_timestamp'] }} น.</p>
                <p><strong>ละติจูด :</strong> {{ $data['cl_lat'] }}</p>
                <p><strong>ลองจิจูด :</strong> {{ $data['cl_long'] }}</p>
                <p><strong>ค่า AQI :</strong> {{ $data['ld_aqi_value'] }}</p>
            </div>

        </div>
    </div>
    <div class="buttons">
        <button class="button">บันทึกข้อมูล</button>
        <button class="button" onclick="window.history.back()">ย้อนกลับ</button>
    </div>

</div>
@endsection
