@extends('layouts.layout')
@section('title')
Check-in Successfully | Air Quest
@endsection
@section('content')
<style>
.page{
    margin: 0;
    padding: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
}
.point-value{
    font-size: 96px;
    font-weight: bold;
    position: relative;
    display: inline-block;
    color: #000;
    padding: 0%
}

.points-container{
    position: relative;
    width: 220px;
    height: 220px;
    border-radius: 50%;
    border: 11px dashed #54FF84;
    display: flex;
    flex-shrink: 0;
    flex-direction: column;
    justify-content: center;
    align-items: center;
}
</style>
<div class="page">
@if (Session::get('hasData')==true)
<div>
    <h2> Check-in Succesfully at {{ Session::get('checkpoint_name')}}</h2>
    <h1> Thankyou !! </h1>
</div>
<div><h1 class="aqi-value">AQI : {{ Session::get('aqi') }}</h1></div>
<div class="image-data-frame">
    <div class="imageframe">
        <img src="{{ Session::get('image_path') }}" alt="" style="width:800px; height:400px;">
    </div>
    <div class="image-information-content">
        <p>Photographer : {{ Session::get('photographer') }}</p>
        <p>Datetime : {{ Session::get('datetime') }}</p>
        <p>latitude, longitude : {{ Session::get('lat') }}, {{ Session::get('long') }}</p>
    </div>
</div>
<div class="points-container">
    <div class="point-value">2</div>
    <div class="txt-point">POINTS</div>
</div>
@endif
<a href="{{url('/role-checker')}}" class="btn-history" >HOME</a>
</div>
@endsection
