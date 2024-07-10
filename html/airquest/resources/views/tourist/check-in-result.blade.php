@extends('layouts.layout')
@section('title')
Check-in Result | Air Quest
@endsection
@section('content')
<style>
    body, html {
        margin: 0;
        padding: 0;
        font-family: 'Kanit', sans-serif;
        background-color: #F5F7FA;
        color: #333;
    }
    .page {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: flex-start;
        min-height: 100vh;
        padding: 20px;
        box-sizing: border-box;
    }
    .card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        padding: 20px;
        width: 100%;
        max-width: 400px;
        margin-bottom: 20px;
    }
    .success-message {
        background-color: #4CD985;
        color: white;
        padding: 15px;
        border-radius: 10px;
        font-weight: bold;
        margin-bottom: 20px;
        text-align: center;
    }
    .imageframe {
        width: 100%;
        height: auto;
        border-radius: 10px;
        margin-bottom: 15px;
    }
    .image-information-content p {
        margin: 10px 0;
        font-size: 14px;
    }
    .environmental-data {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
        margin-top: 20px;
    }
    .env-item {
        text-align: center;
        padding: 10px;
        border-radius: 10px;
        background-color: #F0F4F8;
    }
    .env-value {
        font-size: 24px;
        font-weight: bold;
        color: #2D3748;
    }
    .env-label {
        font-size: 12px;
        color: #718096;
    }
    .points-container {
        background: #4CD985;
        width: 120px;
        height: 120px;
        border-radius: 50%;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        margin: 20px auto;
        box-shadow: 0 4px 6px rgba(76, 217, 133, 0.4);
    }
    .point-value {
        font-size: 40px;
        font-weight: bold;
        color: white;
    }
    .txt-point {
        font-size: 14px;
        color: white;
    }
    .btn-history{
    padding: 15px 30px;
    border: 2px solid #2c2c2c;
    background-color: #1a1a1a;
    color: #ffffff;
    font-size: 1.2rem;
    cursor: pointer;
    border-radius: 30px;
    transition: all 0.4s ease;
    outline: none;
    position: relative;
    overflow: hidden;
    font-weight: bold;
    width: 100%;
  }

  .btn-history::after {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: radial-gradient(
      circle,
      rgba(255, 255, 255, 0.25) 0%,
      rgba(255, 255, 255, 0) 70%
    );
    transform: scale(0);
    transition: transform 0.5s ease;
  }

  .btn-history:hover::after {
    transform: scale(4);
  }

  .btn-history:hover {
    border-color: #666666;
    background: #292929;
  }
    .error {
        background-color: #FED7D7;
        color: #9B2C2C;
        padding: 20px;
        border-radius: 10px;
        text-align: center;
        width: 100%;
        max-width: 400px;
        margin: 20px auto;
    }
    .text-error {
        font-size: 18px;
        margin: 0;
    }
</style>
<div class="page">
    @if(Session::get('error'))
        <div class="error">
            <h2 class="text-error">
                @if(Session::get('error') == 'AlreadyCheckIn')
                    ขออภัย คุณเคย checked in ที่นี่แล้ว
                @elseif(Session::get('error') == 'WrongLocation')
                    ขออภัย ตำแหน่งของคุณไม่ถูกต้อง
                @elseif(Session::get('error') == 'WrongUserLocation')
                    ขออภัย คุณอยู่ห่างจากจุด check in มากเกินไป
                @endif
            </h2>
        </div>
    @elseif(Session::get('success') == true)
        <div class="success-message">
            <p>Check-in สำเร็จที่ {{ Session::get('checkpoint_name')}}</p>
        </div>

        <div class="card">
            <img class="imageframe" src="{{ Session::get('image_path') }}" alt="Check-in Location">
            <div class="image-information-content">
                <p><strong>ผู้ถ่ายภาพ:</strong> {{ Session::get('photographer') }}</p>
                <p><strong>วัน/เวลา:</strong> {{ Session::get('datetime') }}</p>
                <p><strong>พิกัด:</strong> {{ Session::get('lat') }}, {{ Session::get('long') }}</p>
            </div>
            <div class="environmental-data">
                <div class="env-item">
                    <div class="env-value">{{ Session::get('aqi') }}</div>
                    <div class="env-label">AQI</div>
                </div>
                <div class="env-item">
                    <div class="env-value">{{ Session::get('hu') }}%</div>
                    <div class="env-label">ความชื้น</div>
                </div>
                <div class="env-item">
                    <div class="env-value">{{ Session::get('tp') }}°C</div>
                    <div class="env-label">อุณหภูมิ</div>
                </div>
            </div>
        </div>

        <div class="points-container">
            <div class="point-value">2</div>
            <div class="txt-point">POINTS</div>
        </div>
    @endif

    <button class="btn-history" onclick="window.location.href='/role-checker'">ตกลง</button>
</div>
@endsection
