@extends('layouts.layout')
<style>
    .frame-token {
        height: 100%;
        width: 100%;
        background: gainsboro;
        margin-top: 10%;
        border-radius: 10px;
        padding: 5%;
        box-shadow: #00000040 0 5px 2px;

    }

    .frame-token p {
        font-size: large;
    }
</style>
@section('content')
<div class="frame-token">
    <form action=""></form>
    <div>
        <p>Tokenของคุณคือ : {{$store_token}}</p>
    </div>
</div>
@endsection