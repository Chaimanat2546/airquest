@extends('layouts.layout')
@section('title')
Wrong location | Air Quest
@endsection
@section('content')
<div>
    <h1> Sorry, but your location was invalid. </h1>
    <a class="btn-redeem" href="{{ url('/') }}">
        &nbsp;
        <b>HOME</b>
    </a>
</div>
@endsection
