@extends('layouts.layout')

@section('content')
<link rel="stylesheet" href="{{asset('airquest/assets/CSS/manager_history.css')}}">
<div class="store-regis">
    <div class="content-manager-history">
        <div class="header-history-manager">
            <p><b>ประวัติการแลกคะแนน</b></p>
        </div>
        <div class="frame-history">
            <div class="scrollbar">
                <div class="redeem-table">
                    <table>
                        <tbody>
                            @foreach ($storeHistory as $redeem)
                            <p style="font-size: 95%;">
                                ได้รับ {{$redeem->sr_points_redeemed}} คะแนน เมื่อ {{$redeem->sr_timestamp}} จากการแลกกับ {{ $redeem->user->u_name }}
                            </p>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div>

        <button class="btn-redeem-manager" type="button" onclick="javascript:history.back()" class="btn-back">ย้อนกลับ</button>

    </div>
</div>
</div>



@endsection
