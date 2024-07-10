@extends('layouts.layout')
@section('title')
Store | Air Quest
@endsection
@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/store-redeem.css') }}">
<div class="point-amount-box">
    <div class="point-amount">
        <form action="{{url('/redeem/'.$u_id.'/'.$token)}}" method="POST">
            @csrf
        <input type="text" id="u_id" name="u_id" value="{{$u_id}}" hidden>
        <input type="text" id="token" name="token" value="{{$token}}" hidden>
        <label for="">จำนวนคะแนนที่ต้องการแลก</label><br>
        <input type="number" class="input" min="1" name="redeem_point" placeholder="ใส่จำนวนคะแนน" style="margin-top:10px;">
        <br>
        <button type="submit" class="btn-filled" style="">ยืนยัน</button>

        </form>
        <button type="button" class="btn-hollow" onclick="window.location.href='{{url('/role-checker')}}'">ยกเลิก</button>
    </div>
    </div>
@endsection
