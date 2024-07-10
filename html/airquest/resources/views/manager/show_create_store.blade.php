@extends('layouts.layout')
<style>
    .frame-reset {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        margin: auto;
        width: 80%;
        margin-top: 3%;
        padding: 20px;
        border-radius: 8px;
        border: black solid 1px;
    }

    .icon i {
        color: black;
        /* White icon color */
        font-size: 40px;
        margin-bottom: 20px;
    }
    .icon{
        text-align: center;
        margin-top: 3%;
        margin-bottom: 5%;
    }

    .div-name,
    .div-username,
    .div-password {
        margin-bottom: 20px;
        display: flex;
        justify-content: left;
        align-items: center;


    }

    .result-box-data {
        margin-left: 2%;
    }

    .header-text-store p {
        font-size: 18px;
        margin: 0;
        padding: 0;
        color: black;
        width: 10rem;
        /* Light grey text for headers */
    }

    .result-data p,
    .result-box-data p,
    .result-box-data-pass p {
        font-size: 20px;
        margin: 5px 0;
        padding: 10px;
        background-color: white;
        border: gainsboro solid 1px;
        /* Darker grey background for data boxes */
        border-radius: 5px;
        width: 18rem;


    }

    .btn-confirm {
        margin-top: 20px;
    }

    .btn-store-regis {
        background-color: #555;
        /* Medium grey background */
        color: #fff;
        /* White text */
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .btn-store-regis:hover {
        background-color: #777;
        /* Lighter grey on hover */
    }

    .btn-submit button {
        height: 2rem;
        margin-bottom: 2.5rem;
    }

    .btn-submit p {
        margin-top: -7px;
    }

    @media only screen and (max-width: 767px) {
        .frame-reset {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        margin: auto;
        width: 80%;
        height: 80%;
        margin-top: 10%;
        padding: 20px;
        border-radius: 8px;
        border: black solid 1px;
        overflow-y: auto;
    }

    .icon i {
        color: black;
        font-size: 40px;
        margin-bottom: 20px;
        text-align: center;
    }
    .icon{
        margin-top: -5rem;
        margin-bottom: 5%;
        text-align: center;
    }

    .div-name,
    .div-username,
    .div-password {
        margin-bottom: 20px;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        
    }

    .result-box-data {
        margin-left: 2%;
    }

    .header-text-store p {
        font-size: large;
        margin: 0;
        padding: 0;
        color: black;
        width: 10rem;
        margin-bottom: 0.5rem;
    }
    

    .result-data p,
    .result-box-data p,
    .result-box-data-pass p {
        font-size: 20px;
        margin: 5px 0;
        padding: 10px;
        background-color: white;
        border: gainsboro solid 1px;
        border-radius: 5px;
        width: 15rem;
    }

    .btn-confirm {
        margin-top: 20px;
    }

    .btn-store-regis {
        background-color: #555;
        color: #fff;
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .btn-store-regis:hover {
        background-color: #777;
    }

    .btn-submit button {
        height: 2rem;
        margin-bottom: 2.5rem;
        margin-top: 2rem;
    }

    .btn-submit p {
        margin-top: -7px;
    }
    }

    @media only screen and (max-height: 666px) {
        .frame-reset {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        margin: auto;
        width: 80%;
        height: 80%;
        margin-top: 10%;
        padding: 20px;
        border-radius: 8px;
        border: black solid 1px;
        overflow-y: auto;
    }

    
    .icon{
        margin-top: 3%;
        margin-bottom: 3%;
        text-align: center;
    }

    .div-name,
    .div-username,
    .div-password {
        margin-bottom: 20px;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        
    }

    .result-box-data {
        margin-left: 2%;
    }

    .header-text-store p {
        font-size: large;
        margin: 0;
        padding: 0;
        color: black;
        width: 10rem;
        margin-bottom: 0.5rem;
    }
    

    .result-data p,
    .result-box-data p,
    .result-box-data-pass p {
        font-size: 20px;
        margin: 5px 0;
        padding: 10px;
        background-color: white;
        border: gainsboro solid 1px;
        border-radius: 5px;
        width: 15rem;
    }

    

    .btn-store-regis {
        background-color: #555;
        color: #fff;
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .btn-store-regis:hover {
        background-color: #777;
    }

    .btn-submit button {
        height: 2rem;
        margin-bottom: 1rem;
        margin-top: 0.2rem;
    }

    .btn-submit p {
        margin-top: -7px;
    }
    }
</style>
@section('content')
<div class="frame-reset">
    @if(Session::get('success')==true)
    <div class="">
        <div class="icon">
            <i class="fa-solid fa-store" ></i>
        </div>
        <div class="div-name">
            <div class="header-text-store">
                <p><b>ชื่อร้านค้า</b></p>
            </div>
            <div class="result-box-data">
                <p>{{Session::get('name')}}</p>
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
    <div class="btn-submit">
        <button id="btn" class="submit" onclick="redirectToStoreList()">
            <p>ยืนยัน</p>
        </button>
    </div>
</div>

@endsection