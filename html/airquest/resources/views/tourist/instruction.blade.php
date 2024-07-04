@extends('layouts.layout')
@section('title')
Instructions | Air Quest
@endsection
@section('content')
<style>
    .page{
        display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    }
   .instruction-box{
    margin-top: 35px;
    margin-bottom: 100px;
    background-color: #ffffffda;
    border-radius: 25px;
    border: 1;
    width: fit-content;
    height: fit-content;
    box-shadow: #00000040 0 5px 5px;
    padding: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
   }
   .template-image{
    margin-top: 35px;
    width: 360px;
    height: 180px;
    border-radius: 25px;
    transition:transform 0.25s ease;
   }
   .template-image:hover{
    -webkit-transform:scale(1.5); /* or some other value */
    transform:scale(2);
   }
</style>

<div class="page">
<div class="instruction-box">
    <h2>1.ถ่ายภาพให้ได้ใกล้เคียงกับภาพตัวอย่างมากที่สุด
        <h4>
            (ใกล้เคียงในทีนี้หมายถึงมุมกล้อง และทิศทางเท่านั้น ไม่รวมถึงองค์ประกอบอื่นๆในภาพที่อาจมีการเปลี่ยนแปลงตามกาลเวลา)
        </h4>
    </h2>
    <img class="template-image" src="{{url("/airquest/" .$image_path)}}" alt="">
</div>
<form action="{{ url('airquest/tourist/camera/'.$lat.'/'.$long) }}" method="post">
    @csrf
    <input name="user_lat" id="user_lat">
    <input name="user_long" id="user_long">
    <button type="submit" class="btn-next btn-history">ต่อไป</button>
</form>
</div>
<script>
    window.onload = getLocation;
        function getLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(showPosition);
        } else {
            x.innerHTML = "Geolocation is not supported by this browser.";
        }
    }

    function showPosition(position) {
        document.getElementById("user_lat").value = position.coords.latitude;
        document.getElementById("user_long").value = position.coords.longitude;
    }
</script>
@endsection
