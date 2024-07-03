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
    .qr-frame{
        padding: 8px;
        border-radius: 25px;
        border: 7px solid black;
        background-color: #fff;
        width: fit-content;
    }
    .btn-back{
        width: auto;
        padding: 15px 120px;
    }

</style>
<div class="page">
<h2 class="text-center">กรุณาแสดง Qr code นี้ให้ร้านค้าที่ท่านต้องการแลกคะแนนทำการสแกน</h2>
<br>
<div class="qr-frame">{!!$Qr!!}</div>
<a href="{{url('airquest/role-checker')}}" class="btn-back btn-history" >BACK</a>
</div>
@endsection
