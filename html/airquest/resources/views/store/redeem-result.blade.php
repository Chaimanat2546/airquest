@extends('layouts.layout')
@section('title')
Not Enuogh Points | Air Quest
@endsection
@section('content')
@if(Session::get('error')=='NotEnoughPoints')
        <h1>ขออภัยค่ะ, {{Session::get('user_name')}} มีคะแนนคงเหลือไม่เพียงพอที่จะแลก</h1>
@endif
@if(Session::get('error')=='InvalidToken')
        <h1>ขออภัยค่ะ, รหัสยืนยันของ {{Session::get('user_name')}} ไม่ถูกต้อง กรุณารีเฟรชหน้า Qr code ก่อนทำการแสกนอีกครั้งค่ะ</h1>
@endif
@if(Session::get('error')=='InvalidRedeemPoint')
        <h1>ขออภัยค่ะ, รหัสยืนยันของ {{Session::get('user_name')}} ไม่ถูกต้อง กรุณารีเฟรชหน้า Qr code ก่อนทำการแสกนอีกครั้งค่ะ</h1>
@endif
@if(Session::get('success') == true)
<h1>ยินดีด้วยค่ะ คะแนนจำนวน {{Session::get('points')}} ได้ถูกแลกโดย {{Session::get('user_name')}} แล้ว</h1>
@endif
<a href="{{url('airquest/role-checker')}}" class="btn-next btn-history" >BACK</a>
@endsection
