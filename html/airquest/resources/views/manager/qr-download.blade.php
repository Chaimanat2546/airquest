@extends('layouts.layout')
@section('title')
Download Qr Code | Air Quest
@endsection
@section('content')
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
    <h1><div id="checkpoint_name">{{Session::get('checkpoint_name')}}</div></h1>
    <h2>QR code เพื่อใช้ในการเช็คอิน</h2>
    <img id="qr-code" src="data:image/png;base64, {!! base64_encode(Session::get('Qr')) !!}" alt="Qr code">
    <button id="download-btn" class="btn-history">ดาวน์โหลด QR Code</button>
    @endif

    <button id="download-btn" class="btn-history" onclick="redirectToCheckpointList()" style="margin-top:10px;">Back</button>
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
