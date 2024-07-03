@extends('layouts.layout')
@section('title')
Create Checkpoint result | Air Quest
@endsection
@section('content')
<div class="page">
    @if (Session::get('error') == 'คุณไม่มีสิทธิ์ในการแก้ไขข้อมูล')
        <h1>ขออภัย จุดเช็คอินนี้อยู่นอกพื้นที่ของคุณ</h1>
    @endif
@if (Session::get('success') == true)
    <h1>แก้ไขข้อมูลจุดเช็คอินสำเร็จ</h1>
    <h2>ชื่อจุดเช็คอิน : <div id="checkpoint_name">{{ Session::get('checkpoint_name') }}</div></h2>
    <h2>latitude, longitude : {{ Session::get('lat') }}, {{ Session::get('long') }}</h2>
    <h2>ภาพตัวอย่าง : </h2>
    <img src="{{asset(Session::get('image_path'))  }}" alt="ภาพตัวอย่างของจุดเช็คอิน" style="width: 300px; height:180px;">
    <h2>QR code เพื่อใช้ในการเช็คอิน</h2>
    <img id="qr-code" src="data:image/png;base64, {!! base64_encode(Session::get('Qr')) !!}" alt="Qr code">
    <button id="download-btn" class="btn-history">ดาวน์โหลด QR Code</button>



@endif
<a href="{{url('airquest/role-checker')}}" class="btn-next btn-history" >หน้าหลัก</a>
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
