@extends('layouts.layout')

@section('title')
All Checkpoints | AirQuest
@endsection

@section('content')
<style>
    .all-checkpoints {
        padding: 20px;
        & #title{
            margin: 10px;
            font-size: 2rem;
        }
    }
    .search-form {
        margin-top: 5px;
        margin-bottom: 20px;
    }
    .search-form input {
        padding: 10px;
        width: 250px;
    }
    .search-form button {
        background-color: #007bff;
        width: 35px;
        height: 35px;
        color: black;
        background-color: gainsboro;
        cursor: pointer;
        border-radius: 50%;
    }
    .search-icon{
        width: 20px;
        height: 20px;
    }
    .checkpoints-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 20px;
    }
    .checkpoint-card {
        border: 1px solid #ddd;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .checkpoint-image {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }
    .checkpoint-details {
        padding: 15px;
        display: grid;
        text-align: center;
        & p{
            margin: 5px;
        }
    }
    .button {
        display: inline-block;
        background-color: #74992e;
        color: white;
        padding: 10px 15px;
        text-decoration: none;
        border-radius: 5px;
        margin-top: 10px;
    }
    .form-group {
        margin-bottom: 15px;
    }
    .form-group label {
        display: block;
        margin-bottom: 5px;
    }
    .form-group input {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 4px;
    }

</style>
<link rel="stylesheet" href="{{ asset('airquest/assets/css/result.css') }}">
<div class="all-checkpoints">
    <h1>จุดเช็คอินทั้งหมด</h1>

    <form action="{{ url('airquest/manager/checkpoint-list') }}" method="GET" class="search-form">
        <input type="text" name="search" placeholder="ค้นหาตามชื่อ, ละติจูด, หรือลองจิจูด" value="{{ $search ?? '' }}">
        <button type="submit">
            <svg class="search-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
        </button>
    </form>

    <div class="checkpoints-grid">
        @foreach($checkpointsData as $data)
        <div class="checkpoint-card">
            <img src="{{ asset("/airquest/" .$data['checkpoint']->cl_template_image ?? 'airquest\assets\image\div_logo_airquest.png') }}" alt="Checkpoint Image" class="checkpoint-image">

            <div class="checkpoint-details">
                <h3>{{ $data['checkpoint']->cl_name }}</h3>
                <p><strong>ละติจูด:</strong> {{ $data['checkpoint']->cl_lat }}</p>
                <p><strong>ลองจิจูด:</strong> {{ $data['checkpoint']->cl_long }}</p>
                <p><strong>ค่า AQI ล่าสุด:</strong> {{ $data['latest_aqi'] ?? 'ไม่มีข้อมูล' }}</p>
                <a href="{{ route('download-qrcode-process', ['id' => $data['checkpoint']->cl_id]) }}" class="button">ดาวน์โหลด Qr code</a>
                <a href="{{ route('edit.checkpoint', ['checkpointId' => $data['checkpoint']->cl_id]) }}" class="button">แก้ไขข้อมูล</a>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
