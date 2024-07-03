@extends('layouts.layout')

@section('content')
<style>
    .points-container {
    text-align: center;
    font-family: Arial, sans-serif;
}

.txt-point {
    font-size: 36px;
    font-weight: bold;
    margin-bottom: 22px;
    margin-top: 74px;
}

.point-value {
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
.page{
    margin: 0;
    padding: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
}
.btn-check-in{
    background-color: #72FFE6;
    border-radius: 15px;
    box-shadow: #00000040 0 5px 5px;
    color: black;
    cursor: pointer;
    display: inline-block;
    padding: 15px 150px;
    text-align: center;
    text-decoration: none;
    transition: all 250ms;
    border: 0;
    font-size: 1rem;
    user-select: none;
    -webkit-user-select: none;
    touch-action: manipulation;
    margin: 10px;
    margin-top: 102px;
}
.btn-check-in:hover {
    box-shadow: rgba(44, 187, 99, .35) 0 5px 5px -14px inset, rgba(44, 187, 99, .25) 0 1px 2px, rgba(44, 187, 99, .25) 0 2px 4px, rgba(44, 187, 99, .25) 0 4px 8px, rgba(44, 187, 99, .25) 0 8px 16px, rgba(44, 187, 99, .25) 0 16px 32px;
    transform: scale(1.05) rotate(-1deg);
}
#btn-redeem {
    margin-top: 75px;
    background-color: #F3F3F3;
    padding: 15px 135px;
}
@media only screen and (max-width: 600px) {
    .btn-check-in{
        padding: 15px 122px;
        font-size: 1.5rem;
        margin-top: 72px;
    }
    #btn-redeem {
        margin-top: 55px;
        background-color: #F3F3F3;
        padding: 15px 100px;
    }
    .txt-point {
        margin-top: 34px;
    }


}
</style>
    <div class="page">
                    <div class="txt-point">คะแนนของคุณ</div>
                    <div class="points-container">
                        <div class="point-value">{{ Auth::user()->u_points }}</div>
                    </div>
                        <div>
                            <a class="btn-check-in" href="{{ url('airquest/tourist/qr-scanner') }}"> เช็คอิน </a>
                        </div>
                        <div >
                            <a class="btn-check-in" id="btn-redeem" href="{{ url('airquest/tourist/qr-generator') }}"> แลกคะแนน </a>
                        </div>
    </div>
@endsection
