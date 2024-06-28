@extends('layouts.layout')

@section('content')
<div class="store-regis">
    @if(Session::get('success')==true)
    <div class="content-store-regis">
        <div class="icon">
            <i class="fa-solid fa-user" style="color: #ffffff;"></i>
        </div>
        <div class="div-name">
            <div class="header-text-store">
                <p><b>Name</b></p>
            </div>
            <div class="result-data">
                <p>{{Session::get('name')}}</p>
            </div>
        </div>
        <div class="div-region">
            <div class="header-text-store">
                <p><b>Region</b></p>
            </div>
            <div class="result-data">
                <p>{{Session::get('regionName')}}</p>
            </div>

        </div>
        <div class="div-username">
            <div class="header-text-store">
                <p><b>Username</b></p>
            </div>
            <div class="result-box-data">
                <p>{{Session::get('manager_username')}}</p>

            </div>

        </div>
        <div class="div-password">
            <div class="header-text-store">
                <p><b>Password</b></p>
            </div>
            <div class="result-box-data">
                <p>{{Session::get('manager_pass')}}</p>

            </div>

        </div>

    </div>
    @endif
    <div class="btn-confirm">
        <button class="btn-store-regis" onclick="redirectToManagerList()">
            <b>ยืนยัน</b>
        </button>
    </div>
</div>

@endsection