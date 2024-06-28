@extends('layouts.layout')
@section('title')
Store Home | AirQuest
@endsection
@section('content')
<style>
    .page{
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
                <div >
                    <a class="btn-redeem" href="{{ url('/store/qr-scanner') }}">
                        <i class="fa-solid fa-gift" style="color: #ffffff;"></i>
                        &nbsp;
                        <b>สแกนแลกคะแนน</b>
                    </a>
                </div>
                <!-- button history -->
                <div >
                    <button class="btn-history" onclick="redirectToRedeemedList()">
                        <i class="fa-solid fa-clock-rotate-left" style="color: #ffffff;"></i>
                        &nbsp;
                        <b>History</b>
                    </button>
                </div>
            </div>
        </div>
@endsection



