@extends('layouts.layout')
@section('title')
Download Qr Code | Air Quest
@endsection
@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/checkpoint.css') }}">
<style>
    .page{
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        text-align: center;
    }
</style>
<div class="page">

    @if (Session::get('success') == true)
    <div class="result-container">
        <p>ชื่อจุดเช็คอิน : </p>
    <h1 class="checkpoint_name" id="checkpoint_name">{{Session::get('checkpoint_name')}}</h1>
    <h2>QR code เพื่อใช้ในการเช็คอิน</h2>
    <img id="qr-code" src="data:image/png;base64, {!! base64_encode(Session::get('Qr')) !!}" alt="Qr code">
    <button id="download-btn" class="btn-hollow">ดาวน์โหลด QR Code</button>
    @else
    <div class="result-container" style="width: 90%">
    @endif

    <button id="download-btn" class="btn-filled" onclick="redirectToCheckpointList()" style="margin-top:10px;">ย้อนกลับ</button>
</div>
</div>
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
