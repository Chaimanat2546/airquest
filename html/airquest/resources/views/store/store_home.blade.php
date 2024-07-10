@extends('layouts.layout')
@section('title')
Store Home | AirQuest
@endsection
@section('content')
<style>
    .store-page {
        display: flex;
        flex-direction: column;
        align-items: center;
        min-height: 100vh;
        padding: 1rem;
        background-color: #f0f4f8;
    }
    .store-card {
        background-color: white;
        border-radius: 1rem;
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
        padding: 2rem;
        width: 100%;
        max-width: 500px;
    }
    .store-header {
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 2rem;
    }
    .store-header i {
        font-size: 1.5rem;
        margin-right: 0.75rem;
        color: #FFA500;
    }
    .store-header p {
        font-size: 1.25rem;
        font-weight: bold;
        color: #333;
    }
    .points-section {
        text-align: center;
        margin-bottom: 2.5rem;
    }
    .points-title {
        font-size: 1.5rem;
        font-weight: bold;
        margin-bottom: 1.5rem;
        color: #333;
    }
    .points-container {
        width: 180px;
        height: 180px;
        border-radius: 50%;
        background: linear-gradient(145deg, #ffffff, #e6e6e6);
        box-shadow:
            8px 8px 16px #d1d1d1,
            -8px -8px 16px #ffffff;
        display: flex;
        justify-content: center;
        align-items: center;
        margin: 0 auto;
        position: relative;
        overflow: hidden;
    }
    .points-container::before {
        content: '';
        position: absolute;
        width: 200%;
        height: 200%;
        background: conic-gradient(
            from 0deg,
            transparent 0deg 320deg,
            #FFA500 320deg 360deg
        );
        animation: rotate 4s linear infinite;
    }
    .points-container::after {
        content: '';
        position: absolute;
        inset: 8px;
        background: white;
        border-radius: 50%;
        box-shadow: inset 0 0 10px rgba(0,0,0,0.1);
    }
    .point-value {
        font-size: 3rem;
        font-weight: bold;
        color: #333;
        position: relative;
        z-index: 1;
    }
    .point-label {
        font-size: 1rem;
        color: #666;
        margin-top: 0.5rem;
    }
    .store-buttons {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }
    .store-button {
        padding: 15px 30px;
        border: 2px solid #2c2c2c;
        background-color: #1a1a1a;
        color: #ffffff;
        font-size: 1.2rem;
        cursor: pointer;
        border-radius: 25px;
        transition: all 0.4s ease;
        outline: none;
        position: relative;
        overflow: hidden;
        font-weight: bold;
        width: 100%;
        margin-top: 20px;
        text-decoration: none;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .store-button::after {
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
    .store-button:hover::after {
        transform: scale(4);
    }
    .store-button:hover {
        border-color: #666666;
        background: #292929;
    }
    .store-button i {
        margin-right: 0.75rem;
        font-size: 1.25rem;
    }

    @keyframes rotate {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    /* Media queries for responsiveness */
    @media (max-width: 480px) {
        .store-card {
            padding: 1.5rem;
        }
        .points-container {
            width: 150px;
            height: 150px;
        }
        .point-value {
            font-size: 2.5rem;
        }
        .store-button {
            padding: 12px 24px;
            font-size: 1rem;
        }
    }
</style>

<div class="store-page">
    <div class="store-card">
        <div class="store-header">
            <i class="fa-solid fa-shop"></i>
            <p>ร้านค้า</p>
        </div>

        <div class="points-section">
            <div class="points-title">คะแนนจากการรับแลก</div>
            <div class="points-container">
                <div class="point-value">
                    {{ Auth::user()->u_points }}
                    <div class="point-label">คะแนน</div>
                </div>
            </div>
        </div>

        <div class="store-buttons">
            <a href="/store/qr-scanner" class="store-button">
                <i class="fa-solid fa-gift"></i>
                สแกนแลกคะแนน
            </a>
            <a href="#" onclick="redirectToRedeemedList()" class="store-button">
                <i class="fa-solid fa-clock-rotate-left"></i>
                ประวัติการแลก
            </a>
            <a href="#" onclick="redirectToFillToken()" class="store-button">
                <i class="fa-solid fa-mobile-screen-button"></i>
                รับรหัสแลกคะแนน
            </a>
        </div>
    </div>
</div>

<script>
    function redirectToRedeemedList() {
        // Add your redirection logic here
    }

    function redirectToFillToken() {
        // Add your redirection logic here
    }
</script>
@endsection
