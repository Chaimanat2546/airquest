@extends('layouts.layout')
<style>

    .button-type1 {
        height: 50px;
        width: 300px;
        position: relative;
        background-color: black;
        cursor: pointer;
        border: 2px solid black;
        overflow: hidden;
        border-radius: 30px;
        color: whitesmoke;
        transition: all 0.5s ease-in-out;
        text-align: center;
    }

    .button-type2 {
        height: 50px;
        width: 300px;
        position: relative;
        background-color: white;
        cursor: pointer;
        border: 2px solid black;
        overflow: hidden;
        border-radius: 30px;
        color: black;
        transition: all 0.5s ease-in-out;
        text-align: center;
    }


    .btn-txt {
        z-index: 1;
        font-weight: 800;
        /*letter-spacing: 4px;*/
    }

    .button-type1::after {
        position: absolute;
        left: 0;
        top: 0;
        transition: all 0.5s ease-in-out;
        background-color: #333;
        border-radius: 30px;
        visibility: hidden;
        height: 10px;
        width: 10px;
        z-index: -1;
    }

    .button-type2::after {
        content: "";
        position: absolute;
        left: 0;
        top: 0;
        transition: all 0.5s ease-in-out;
        background-color: #333;
        border-radius: 30px;
        visibility: hidden;
        height: 10px;
        width: 10px;
        z-index: -1;
    }

    .button-type1:hover {
        box-shadow: 1px 1px 200px black;
        color: whitesmoke;
        border: none;
    }

    .button-type2:hover {
        box-shadow: 1px 1px 200px black;
        color: black;
        border: none;
    }

    .button-type1:hover::after {
        visibility: visible;
        transform: scale(100) translateX(2px);
    }

    .button-type2:hover::after {
        visibility: visible;
        transform: scale(100) translateX(2px);
    }


    .div-manager-home {
        margin: auto;
        width: 100%;
        height: 225px;
        margin-top: 20%;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 2rem;

    }

    @media only screen and (max-width: 767px) {

        .button-type1 {
            height: 50px;
            width: 340px;
            position: relative;
            background-color: black;
            cursor: pointer;
            border: 2px solid black;
            overflow: hidden;
            border-radius: 30px;
            color: whitesmoke;
            transition: all 0.5s ease-in-out;
        }

        .button-type2 {
            height: 50px;
            width: 340px;
            position: relative;
            background-color: white;
            cursor: pointer;
            border: 2px solid black;
            overflow: hidden;
            border-radius: 30px;
            color: black;
            transition: all 0.5s ease-in-out;
            text-align: center;

        }

        .button-type1:hover::after {
            visibility: visible;
            transform: scale(100) translateX(2px);
        }

        .button-type2:hover::after {
            visibility: visible;
            transform: scale(100) translateX(2px);
        }

        .button-type1:hover {
            box-shadow: 1px 1px 200px black;
            color: whitesmoke;
            border: none;
        }

        .button-type2:hover {
            box-shadow: 1px 1px 200px black;
            color: black;
            border: none;
        }

        .div-manager-home {
            margin: auto;
            width: 100%;
            height: 225px;
            margin-top: 40%;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 20%;
        }

        .div-manager-home b {
            font-size: 1rem;
        }
    }
</style>
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header"></div>
                <div class="card-body">
                    @if (session('status'))
                    <div class="alert alert-success" role="alert">
                        {{ session('status') }}
                    </div>
                    @endif
                    <div class="div-manager-home">
                        <!-- button rg new manager -->
                        <div>
                            <button class="button-type1" onclick="redirectToCreateStore()">
                                <span class="btn-txt"><i class="fa-solid fa-store" style="color: #ffffff;"></i>
                                    &nbsp;
                                    <b>ลงทะเบียนร้านค้าใหม่</b></span>
                            </button>

                        </div>
                        <div>
                            <button class="button-type2" onclick="redirectToCreateCheckpoint()">
                                <span class="btn-txt"><i class="fa-solid fa-location-dot" style="color: #000000;"></i>
                                    &nbsp;
                                    <b>ลงทะเบียนจุดเช็คอินใหม่</b></span>
                            </button>
                        </div>
                        <!-- button Manage manager -->
                        <div>
                            <button class="button-type1" onclick="redirectToStoreList()">
                                <span class="btn-txt"><i class="fa-solid fa-screwdriver-wrench" style="color: #ffffff;"></i>
                                    &nbsp;
                                    <b>จัดการรายชื่อร้านค้า</b></span>
                            </button>

                        </div>
                        <div>
                            <button class="button-type2" onclick="redirectToCheckpointList()">
                                <span class="btn-txt"><i class="fa-solid fa-location-dot" style="color: #000000;"></i>
                                    &nbsp;
                                    <b>จัดการจุดเช็คอิน</b></span>
                            </button>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



@endsection
