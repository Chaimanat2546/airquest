@extends('layouts.layout')
<style>
    .manager-his {
        width: 60%;
        margin: auto;
        margin-top: 2%;
        border-radius: 10px;
        border: black solid 2px;
        padding: 3%;
        text-align: center;
        max-height: 60%;
        overflow-y: auto;

    }
    .manager-his::-webkit-scrollbar {
            display: none;
        }

    .text-his {
        text-align: center;
        margin-top: 3%;
        font-size: 1.5rem;

    }

    .manager-his h1 {
        margin-top: 2%;
        margin-bottom: 2%;
    }

    .button-back {
        cursor: pointer;
        position: relative;
        padding: 10px 10px;
        font-size: 15px;
        width: 100px;
        border-radius: 4px;
        background: black;
        color: white;
        border: black 2px solid;
        transition: width 0.5s;
        margin-top: -10%;
    }

    .button-back:hover {
        cursor: pointer;
        position: relative;
        padding: 10px 10px;
        font-size: 15px;
        width: 100px;
        border-radius: 4px;
        background: white;
        color: black;
        border: black 2px solid;
        transition: width 0.5s;
        margin-top: -10%;
    }

    #back {
        margin: auto;
        margin-top: 3%;
        align-items: center;
        text-align: center;
        display: flex;
        justify-content: center;
    }

    @media only screen and (max-width: 767px) {
        .manager-his {
            width: 80%;
            margin: auto;
            border-radius: 10px;
            border: black solid 2px;
            padding: 4%;
            text-align: center;
            margin-top: 3%;
            max-height: 70%;
            overflow-y: auto;
            margin-bottom: 3%;

        }
        .manager-his::-webkit-scrollbar {
            display: none;
        }


        .text-his {
            text-align: center;
            margin-top: 8%;
            font-size: 1.5rem;
        }

        .manager-his h1 {
            margin-top: 2%;
            margin-bottom: 2%;
        }

        .button-back {
            cursor: pointer;
            position: relative;
            padding: 10px 10px;
            font-size: 15px;
            width: 100px;
            border-radius: 4px;
            background: black;
            color: white;
            border: black 2px solid;
            transition: width 0.5s;
            margin-top: -10%;
        }

        .button-back:hover {
            cursor: pointer;
            position: relative;
            padding: 10px 10px;
            font-size: 15px;
            width: 100px;
            border-radius: 4px;
            background: white;
            color: black;
            border: black 2px solid;
            transition: width 0.5s;
            margin-top: -10%;
        }

        #back {
            margin: auto;
            margin-top: 8%;
            align-items: center;
            text-align: center;
            display: flex;
            justify-content: center;
        }
    }
</style>
@section('content')
<link rel="stylesheet" href="{{asset('assets/CSS/manager_history.css')}}">


<div class="text-his">
    <p><b>ประวัติการแลกคะแนน</b></p>

</div>
<div class="manager-his">
    <table>
        <tbody>
            @foreach ($storeHistory as $redeem)
            <p style="font-size: 95%;">
                ได้รับ {{$redeem->sr_points_redeemed}} คะแนน เมื่อ {{$redeem->sr_timestamp}} จากการแลกกับ {{ $redeem->user->u_name }}
            </p>
            <h1>
                <hr>
            </h1>
            @endforeach
        </tbody>
    </table>
</div>
<div>

    <button class="button-back" id="back" type="button" onclick="javascript:history.back()" class="btn-back">
        <p>
            ย้อนกลับ

        </p>
    </button>

</div>






@endsection