@extends('layouts.layout')

@section('navbar')
<div class="nav-content">
    <div class="nav-profile">
        <!-- Waiting to edit the picture -->
        <img src="https://via.placeholder.com/40" alt="Profile Picture" class="profile-pic">
        <span class="username">{{ Auth::user()->u_name }}</span>
        <i class="fa-solid fa-chevron-down profile-arrow"></i>
        <div class="dropdown-content">
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
                <button type="submit" class="btn btn-link logout-btn">Logout</button>
            </form>
        </div>
    </div>
    <div class="nav-home">
        <a href="" class="home-link"> Home</a>
    </div>
    <div class="nav-download">
        <a href="" class="download-link" href="/search-data">Download or inspect specific location data</a>

    </div>
    <div class="nav-checkAQI">
        <a href="" class="aqi-link" href="/search_AQI">Check for AQI</a>
    </div>
</div>