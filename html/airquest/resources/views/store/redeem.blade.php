@extends('layouts.layout')
@section('title')
Store | Air Quest
@endsection
@section('content')
        <form action="{{url('airquest/redeem/'.$u_id.'/'.$token)}}" method="POST">
            @csrf
        <input type="text" id="u_id" name="u_id" value="{{$u_id}}" hidden>
        <input type="text" id="token" name="token" value="{{$token}}" hidden>
        <label for="">ใส่จำนวนคะแนนที่ต้องการแลก :</label><br>
        <input type="number" class="point-amount" min="1" name="redeem_point">
        <br>
        <button type="submit" class="submit-redeem">Confirm</button>
        <button type="button"></button>
        </form>
@endsection
