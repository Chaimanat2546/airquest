@extends('layouts.layout')
@section('title')
Create Checkpoint result | Air Quest
@endsection
@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/checkpoint.css') }}">
<div class="page">
@if (Session::get('success') == true)
    <h1 style= "color: rgb(3, 138, 3);">สร้างจุดเช็คอินสำเร็จ</h1>
    <div class="result-container" style="margin:10px;">
        <div class="result-box">
        <img src="{{asset(Session::get('image_path'))  }}" alt="ภาพตัวอย่างของจุดเช็คอิน" style="width: 300px; height:180px;">
        <span>ชื่อจุดเช็คอิน : <p id="checkpoint_name">{{ Session::get('checkpoint_name') }}</p></span>
        <p>latitude, longitude : {{ Session::get('lat') }}, {{ Session::get('long') }}</p>
        </div>
        <div class="qr-box">
        <h2>QR code เพื่อใช้ในการเช็คอิน</h2>
        <img id="qr-code" src="data:image/png;base64, {!! base64_encode(Session::get('Qr')) !!}" alt="Qr code">
        <button id="download-btn" class="btn-hollow"><p>ดาวน์โหลด QR Code</p></button>
    </div>

    @else
    <div class="result-container" style="width: 90%">

    @endif
    <button onclick="window.location.href='{{url('/role-checker')}}'" class="btn-filled" >หน้าหลัก</button>
    </div></div>
<script>
    document.getElementById('download-btn').addEventListener('click', function() {
            var qrCodeImage = document.getElementById('qr-code');
            var link = document.createElement('a');
            var name = document.getElementById("checkpoint_name").innerHTML;
            link.href = qrCodeImage.src;
            link.download = name +'.png';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        });
</script>
@endsection
