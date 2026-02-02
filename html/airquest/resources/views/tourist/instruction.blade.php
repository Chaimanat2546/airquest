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
    margin-top: 45px;
    margin-bottom: 50px;
    background-color: #ffffffda;
    border-radius: 25px;
    border: 1;
    width: fit-content;
    height: fit-content;
    box-shadow:#00000040 0px 5px 5px 5px;
    padding: 15px;
    display: flex;
    width: 85%;
    align-items: center;
    justify-content: center;
    flex-direction: column;
   }
   .template-image{
    margin-top: 35px;
    width: 90%;
    height: 180px;
    border-radius: 25px;
    transition:transform 0.25s ease;
   }
   .template-image:hover{
    -webkit-transform:scale(1.5); /* or some other value */
    transform:scale(2);
   }
   .buttons{
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
   }
   .btn-next {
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
    margin-top: 50px;
  }

  .btn-next::after {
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

  .btn-next:hover::after {
    transform: scale(4);
  }

  .btn-next:hover {
    border-color: #666666;
    background: #292929;
  }
</style>

<div class="page">
<div class="instruction-box">
    <h2>1.ถ่ายภาพให้ได้ใกล้เคียงกับภาพตัวอย่างมากที่สุด
        <h4>
            (ใกล้เคียงในทีนี้หมายถึงมุมกล้อง และทิศทางเท่านั้น ไม่รวมถึงองค์ประกอบอื่นๆในภาพที่อาจมีการเปลี่ยนแปลงตามกาลเวลา)
        </h4>
    </h2>
    <img class="template-image" src="{{url($image_path)}}" alt="">
</div>
<form action="{{ url('/tourist/camera/'.$lat.'/'.$long) }}" method="post">
    @csrf
    <input name="user_lat" id="user_lat">
    <input name="user_long" id="user_long">
    <div class="buttons">
        <button type="submit" class="btn-next">ต่อไป</button>
    </div>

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
