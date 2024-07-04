@extends('layouts.layout')
@section('title')
Check-in Result | Air Quest
@endsection
@section('content')
<style>
    .page{
        margin: 0;
        padding: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
    }
    .point-value{
        font-size: 96px;
        font-weight: bold;
        position: relative;
        display: inline-block;
        color: #000;
        padding: 0%
    }

    .points-container{
        position: relative;
        width: 220px;
        height: 220px;
        border-radius: 50%;
        border: 11px dashed #54FF84;
        display: flex;
        flex-shrink: 0;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        margin-top: 30px;
        margin-bottom: 20px;
        color: rgba(0, 0, 0, 0.51);

font-family: Inter;
font-size: 13px;
font-style: normal;
font-weight: 800;
line-height: normal;
    }
    .image-data-frame{
        width: 344px;
        height: 344px;
        background: rgba(196, 204, 199, 0.36);
        box-shadow: 0px 4px 4px 0px rgba(0, 0, 0, 0.25);
        flex-shrink: 0;
        align-content: center;
    justify-content: center;
    justify-items: center;
    display: grid;

    }
    .imageframe{
        width: 297px;
        height: 186px;
        flex-shrink: 0;
        box-shadow: 0px 4px 4px 0px rgba(0, 0, 0, 0.25) inset;
    }
    .image-information-content p {
    margin: 10px;
}
.aqi-value {
    color: rgba(0, 0, 0, 0.51);
    font-family: Inter;
    font-size: 50px;
    font-style: normal;
    font-weight: 800;
    line-height: normal;
}
.image-data-frame {
    color: rgba(0, 0, 0, 0.51);
    font-family: Inter;
    font-size: 13px;
    font-style: normal;
    font-weight: 800;
    line-height: normal;
}
    </style>
    <div class="page">
@if(Session::get('error') == 'AlreadyCheckIn')
<div>
    <h1> ขออภัย, คุณเคย checked in ที่นี่แล้ว </h1>
</div>
@endif
@if(Session::get('error') == 'WrongLocation')
<div>
    <h1> ขออภัย, ตำแหน่งของคุณไม่ถูกต้อง. </h1>
</div>
@endif
@if(Session::get('error') == 'WrongUserLocation')
<div>
    <h1> ขออภัย, คุณอยู่ห่างจากจุด check in มากเกินไป. </h1>
</div>
@endif
@if (Session::get('success')==true)
<div>
    <p style="color: green;">Check-in สำเร็จที่ {{ Session::get('checkpoint_name')}}</p>
</div>
<div><h1 class="aqi-value">AQI : {{ Session::get('aqi') }}</h1></div>
<div class="image-data-frame">
        <img class="imageframe" src="{{ "/airquest/" . Session::get('image_path') }}" alt="">
    <div class="image-information-content">
        <p>ผู้ถ่ายภาพ : {{ Session::get('photographer') }}</p>
        <p>วัน/เวลา : {{ Session::get('datetime') }}</p>
        <p>ละติจูด, ลองจิจูด : {{ Session::get('lat') }}, {{ Session::get('long') }}</p>
    </div>
</div>
<div class="points-container">
    <div class="point-value">2</div>
    <div class="txt-point">POINTS</div>
</div>
@endif
<a href="{{url('/role-checker')}}" class="btn-history" >HOME</a>
</div>
@endsection
