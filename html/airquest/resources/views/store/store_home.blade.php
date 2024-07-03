@extends('layouts.layout')
@section('title')
Store Home | AirQuest
@endsection
@section('content')
<style>
    .btn-redeem-point {
        text-align: center;
        border-radius: 17px;
        width: 340px;
        height: 70px;
        display: flex;
        margin: auto;
        justify-content: center;
        align-items: center;
        color: black;
        font-size: 30px;
        font-family: serif;
        border: none;
        background: #B3D6C0;
        cursor: pointer;
        transition: background-color 0.3s;
        margin-bottom: 12%;
    }

    .page {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
    }

    .points-container {
        text-align: center;
        font-family: Arial, sans-serif;
    }

    .txt-point {
        font-size: 36px;
        font-weight: bold;
        margin-bottom: 22px;
        margin-top: 24px;
    }

    .point-value {
        font-size: 96px;
        font-weight: bold;
        position: relative;
        display: inline-block;
        color: #000;
        padding: 0%
    }

    .points-container {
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
    }
</style>
<!-- content -->
<div class="page">
    <div class="mess-store-page">
        <p><b>ยินดีต้อนรับเจ้าของร้าน</b></p>
        <p> {{ Auth::user()->u_name }}</p>
    </div>
    <div class="txt-point">คะแนนของคุณ</div>
    <div class="points-container">
        <div class="point-value">{{ Auth::user()->u_points }}</div>
    </div>
    <div class="div-btn-store">
        <!-- button redeem -->
        <div>
            <a class="btn-history" href="{{ url('airquest/store/qr-scanner')  }}" style="text-decoration: none;">
                <i class="fa-solid fa-gift" style="color: #ffffff;"></i>
                &nbsp;
                <b>สแกนแลกคะแนน</b>
            </a>
        </div>
        <!-- button history -->
        <div>
            <button class="btn-history" onclick="redirectToRedeemedList()" style="margin-top: 40px">
                <i class="fa-solid fa-clock-rotate-left" style="color: #ffffff;"></i>
                &nbsp;
                <b>History</b>
            </button>
        </div>
        <div>
            <button class="btn-history" onclick="redirectToFillToken()" style="margin-top: 40px" title="รับรหัสเพื่อใช้แลกคะแนนกับผู็จัดการ">
                <b>รับรหัสแลกคะแนน</b>
            </button>
        </div>
    </div>
</div>
@endsection
