@extends('layouts.layout')
@section('title')
Redeemed List | AirQuest
@endsection
@section('content')
<!-- content -->
<div>
    <div class="mess-store-page">
        <p><b>ชื่อร้าน :</b></p>
        <p> {{ Auth::user()->u_name }}</p>
    </div>
    <div class="div-redeemed">
        <div>
            <!-- header -->
            <div class="header-redeem">
                <p><b>ประวัติการแลกคะแนน</b></p>
            </div>
        </div>
        <div class="scrollbar">
            <div class="redeem-table">
                <table>
                    <tbody>
                        @foreach ($redeemedList as $redeem)
                        <p>{{ $redeem->user->u_name }} เมื่อ {{ $redeem->tr_timestamp }} จำนวน  {{ $redeem->tr_points_redeemed }} คะแนน</p>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="btn-back">
        <!-- button home -->
        <button class="back-button" onclick="window.location.href='/airquest/store'">Back</button>

    </div>
</div>

@endsection
