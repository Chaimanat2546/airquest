@extends('layouts.layout')
@section('title')
Not Enuogh Points | Air Quest
@endsection
@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/store-redeem.css') }}">
<script src="https://kit.fontawesome.com/a87b92189d.js" crossorigin="anonymous"></script>
@if(Session::get('error')=='NotEnoughPoints')
        <div class="result-box">
            <div class="content-box">
                <div class="wrong">
                    <i class="fa-solid fa-circle-xmark"></i>
                </div>
                <h1 class="txt-alert">ล้มเหลว</h1>
                <p>ขออภัยค่ะ, {{Session::get('user_name')}} มีคะแนนคงเหลือไม่เพียงพอที่จะแลก<p>
                <button onclick="window.location.href='{{url('/role-checker')}}'" class="btn-filled" ><p>หน้าหลัก</p></button>
            </div>
        </div>
@elseif(Session::get('error')=='InvalidToken')
        <div class="result-box">
            <div class="content-box">
                <div class="wrong">
                    <i class="fa-solid fa-circle-xmark"></i>
                </div>
                <h1 class="txt-alert">ล้มเหลว</h1>
                <p>ขออภัยค่ะ, รหัสยืนยันของ {{Session::get('user_name')}} ไม่ถูกต้อง กรุณารีเฟรชหน้า Qr code ก่อนทำการสแกนอีกครั้งค่ะ<p>
                <button onclick="window.location.href='{{url('/role-checker')}}'" class="btn-filled" ><p>หน้าหลัก</p></button>
            </div>
        </div>
@elseif(Session::get('error')=='InvalidRedeemPoint')
        <div class="result-box">
            <div class="content-box">
                <div class="wrong">
                    <i class="fa-solid fa-circle-xmark"></i>
                </div>
                <h1 class="txt-alert">ล้มเหลว</h1>
                <p>ขออภัยค่ะ, รหัสยืนยันของ {{Session::get('user_name')}} ไม่ถูกต้อง กรุณารีเฟรชหน้า Qr code ก่อนทำการสแกนอีกครั้งค่ะ<p>
                <button onclick="window.location.href='{{url('/role-checker')}}'" class="btn-filled" ><p>หน้าหลัก</p></button>
            </div>
        </div>
@elseif(Session::get('success') == true)
<div class="result-box">
    <div class="content-box">
        <div class="correct">
            <i class="fa-solid fa-circle-check"></i>
        </div>
        <h1 class="txt-alert">สำเร็จ</h1>
        <p>ยินดีด้วยค่ะ คะแนนจำนวน {{Session::get('points')}} คะแนน ได้ถูกแลกโดย {{Session::get('user_name')}} แล้ว<p>
            <button onclick="window.location.href='{{url('/redeemed_list')}}'" class="btn-filled" style="padding: 10px 40px"><p>ต่อไป</p></button>

    </div>
</div>
@else
<div class="result-box">
    <div class="content-box">
        <div class="wrong">
            <i class="fa-solid fa-circle-xmark"></i>
        </div>
        <h1 class="txt-alert">ล้มเหลว</h1>
        <p>ขออภัยค่ะ, มีบางอย่างไม่ถูกต้อง กรุณาสแกนใหม่อีกครั้งค่ะ<p>
        <button onclick="window.location.href='{{url('/role-checker')}}'" class="btn-filled" ><p>หน้าหลัก</p></button>
    </div>
</div>
@endif


@endsection
