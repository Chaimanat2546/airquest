@extends('layouts.layout')

@section('content')
<div class="store-regis">
    @if(Session::get('success')==true)
    <div class="content-store-regis">
        <div class="icon">
            <i class="fas fa-user-circle" style="color:#666666"></i>
        </div>
        <div class="result-item">
            <div class="header-text-store">
                <p><b>Name</b></p>
            </div>
            <div class="result-data">
                <p>{{Session::get('name')}}</p>
            </div>
        </div>
        <div class="result-item">
            <div class="header-text-store">
                <p><b>Region</b></p>
            </div>
            <div class="result-data">
                <p>{{Session::get('regionName')}}</p>
            </div>
        </div>
        <div class="result-item">
            <div class="header-text-store">
                <p><b>Username</b></p>
            </div>
            <div class="result-box-data">
                <p>{{Session::get('manager_username')}}</p>
            </div>
        </div>
        <div class="result-item">
            <div class="header-text-store">
                <p><b>Password</b></p>
            </div>
            <div class="result-box-data">
                <p>{{Session::get('manager_pass')}}</p>
            </div>
        </div>
    </div>
    @endif
    <div class="btn-confirm">
        <button class="btn-store-regis" onclick="redirectToManagerList()">
            <b>ยืนยัน</b>
        </button>
    </div>
</div>

<style>
    .store-regis {
        font-family: 'Arial', sans-serif;
        background-color: #f4f4f4;
        margin: 0;
        padding: 20px;
        display: flex;
        flex-direction: column;
        align-items: center;
        min-height: 100vh;
    }
    .content-store-regis {
        background-color: #ffffff;
        border-radius: 8px;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        padding: 40px;
        width: 100%;
        max-width: 400px;
        margin-bottom: 20px;
    }
    .icon {
        text-align: center;
        margin-bottom: 20px;
    }
    .icon i {
        font-size: 64px;
        color: #007bff;
    }
    .result-item {
        margin-bottom: 20px;
    }
    .header-text-store {
        margin-bottom: 5px;
    }
    .header-text-store p {
        font-size: 18px;
        color: #333;
        margin: 0;
    }
    .result-data, .result-box-data {
        background-color: #f8f9fa;
        border: 1px solid #e9ecef;
        border-radius: 4px;
        padding: 10px;
    }
    .result-data p, .result-box-data p {
        margin: 0;
        font-size: 16px;
        color: #495057;
    }
    .btn-store-regis {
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
        max-width: 400px;
    }
    .btn-store-regis::after {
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
    .btn-store-regis:hover::after {
        transform: scale(4);
    }
    .btn-store-regis:hover {
        border-color: #666666;
        background: #292929;
    }
</style>

@endsection
