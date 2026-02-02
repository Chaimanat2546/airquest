@extends('layouts.layout')
<style>
    .frame-reset {
        display: flex;
        justify-content: center;
        align-items: center;
        margin-top: 12%;
    }


    .header-text {
        margin-top: 2rem;
        font-size: large;
    }

    .div-input {
        margin-top: 0.5rem;
    }

    .div-input input {
        border: gainsboro solid 1px;
        border-radius: 5px;
        height: 2rem;
        width: 130%;
        padding-left: 4%;
    }

    .btn-submit button {
        height: 2rem;
    }

    .btn-submit p {
        margin-top: -7px;
    }

    @media only screen and (max-width: 767px) {
        .frame-reset {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: 40%;

        }

        .header-text {
            margin-top: 2rem;
            font-size: large;
            margin-left: -17%;

        }

        .div-input {
            margin-top: 0.5rem;
        }

        .div-input input {
            border: gainsboro solid 1px;
            border-radius: 5px;
            height: 2rem;
            width: 130%;
            padding-left: 4%;
            margin-left: -17%;
        }

        .btn-submit button {
            margin-top: 2rem;
            height: 2rem;
        }

        .btn-submit p {
            margin-top: -8px;
        }

        @media only screen and (max-height: 678px) {
            .frame-reset {
                display: flex;
                justify-content: center;
                align-items: center;
                margin-top: 30%;

            }

            .header-text {
                margin-top: 2rem;
                font-size: large;
                margin-left: -14%;

            }

            .div-input {
                margin-top: 0.5rem;
            }

            .div-input input {
                border: gainsboro solid 1px;
                border-radius: 5px;
                height: 2rem;
                width: 130%;
                padding-left: 4%;
                margin-left: -14%;
            }

            .btn-submit button {
                margin-top: 2rem;
                height: 2rem;
            }

            .btn-submit p {
                margin-top: -8px;
            }

        }
    }
</style>
@section('content')

<div class="frame-reset">
    <form action="{{ route('create-store') }}" method="POST">
        @csrf

        <div class="header-text">
            <p><b>กรุณาใส่ชื่อร้านค้า </b></p>
        </div>
        <div class="div-input">
            <input type="text" class="name" name="u_name" placeholder="Name" required>
        </div>
        <div class="select-region">
            <div class="header-text">
                <p><b>กรุณาใส่รหัสผ่านของท่าน</b></p>
                <p style="color: red;font-size:13px">{{ Session::get('error')}}</p>
            </div>
            <div class="div-input">
                <input id="password" type="password" class="password form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">

                @error('password')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
                @enderror
            </div>
        </div>
        <div class="btn-submit">
            <button id="btn" class="submit">
                <p>บันทึก</p>
            </button>
        </div>
    </form>
</div>




@endsection