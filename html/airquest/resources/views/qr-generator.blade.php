@extends('layouts.layout')
@section('title')
Qr Generator | Air Quest
@endsection
@section('content')
<style>
    .page{
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    }
    .text-center{
        margin: 6%;
        margin-bottom: 0;
        width: 80%;
        text-align: left;
    }
    .qr-frame{
        padding: 8px;
        border-radius: 25px;
        border: 7px solid black;
        background-color: #fff;
        width: fit-content;
    }
    .btn-back {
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
    width: 60%;
    margin-top: 25px;
  }

  .btn-back::after {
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

  .btn-back:hover::after {
    transform: scale(4);
  }

  .btn-back:hover {
    border-color: #666666;
    background: #292929;
  }



</style>
<h2 class="text-center">กรุณาแสดง Qr code นี้ให้ร้านค้า</h2>
<div class="page">

<br>
<div class="qr-frame">{!!$Qr!!}</div>
<button role="button" class="btn-back btn-history" onclick="window.location.href='/role-checker'">ยกเลิก</button>
</div>
@endsection
