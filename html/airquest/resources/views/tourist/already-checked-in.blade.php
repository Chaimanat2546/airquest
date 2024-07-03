@extends('layouts.layout')
@section('title')
Already Check-in | Air Quest
@endsection
@section('content')
<div>
    <h1> Sorry, but you already checked in at this place. </h1>
    <a class="btn-redeem" href="{{ url('airquest/') }}">
        &nbsp;
        <b>HOME</b>
    </a>
</div>
@endsection
