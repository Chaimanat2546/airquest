@extends('layouts.layout')
@section('title')
Create Checkpoint | Air Quest
@endsection
@section('content')
<style>
    .header-text {
        margin-top: 2%;
        margin-bottom: 1%;
        margin-left: -15%;
    }

    .manager-regis {
        text-align: center;
        margin: auto;

    }

    #drop-area {
        display: flex;
        justify-content: center;
        align-items: center;
    }

    #img-view {
        display: flex;
        width: 360px;
        height: 150px;
        border: 2px dashed black;
        background: #f7f8ff;
        background-position: center;
        background-size: cover;
        align-items: center;
        justify-content: center;


    }

    .input-location {
        width: 12%;
        height: 2rem;
        border-radius: 5px;
        font-size: large;
        padding: 1rem;
        border: 1px solid black;
        margin: 5px;
    }

    .name {
        width: 25%;
        height: 2rem;
        border-radius: 5px;
        font-size: large;
        padding: 1rem;
        border: 1px solid black;
    }

    #password {
        width: 25%;
        height: 2rem;
        border-radius: 5px;
        font-size: large;
        padding: 1rem;
        border: 1px solid black;
    }

    .btn-submit button {
        height: 2rem;
        margin-bottom: 1rem;
    }

    .btn-submit p {
        margin-top: -7px;
    }

    @media only screen and (max-width: 767px) {
        .header-text {
            margin-top: 10%;
            margin-bottom: 1%;
            margin-left: 19%;
            text-align: left;
        }

        .manager-regis {
            text-align: center;
            margin: auto;

        }

        #drop-area {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        #img-view {
            display: flex;
            width: 260px;
            height: 150px;
            border: 2px dashed black;
            background: #f7f8ff;
            background-position: center;
            background-size: cover;
            align-items: center;
            justify-content: center;


        }

        .input-location {
            width: 30%;
            height: 2rem;
            border-radius: 5px;
            font-size: large;
            padding: 1rem;
            border: 1px solid black;
            margin: 5px;
            margin-top: 0.5rem;
        }

        .name {
            width: 65%;
            height: 2rem;
            border-radius: 5px;
            font-size: large;
            padding: 1rem;
            border: 1px solid black;
            margin-top: 0.5rem;
        }

        #password {
            width: 65%;
            height: 2rem;
            border-radius: 5px;
            font-size: large;
            padding: 1rem;
            border: 1px solid black;
            margin-top: 0.5rem;
        }

        .btn-submit button {
            height: 2rem;
            margin-bottom: 1rem;
            margin-top: 2rem;
        }

        .btn-submit p {
            margin-top: -7px;
        }

        @media only screen and (max-height: 678px) {

            .header-text {
                margin-top: 4%;
                margin-bottom: 1%;
                margin-left: 19%;
                text-align: left;
            }

            .manager-regis {
                text-align: center;
                margin: auto;

            }

            #drop-area {
                display: flex;
                justify-content: center;
                align-items: center;
            }

            #img-view {
                display: flex;
                width: 260px;
                height: 150px;
                border: 2px dashed black;
                background: #f7f8ff;
                background-position: center;
                background-size: cover;
                align-items: center;
                justify-content: center;


            }

            .input-location {
                width: 30%;
                height: 2rem;
                border-radius: 5px;
                font-size: large;
                padding: 1rem;
                border: 1px solid black;
                margin: 5px;
                margin-top: 0.5rem;
            }

            .name {
                width: 65%;
                height: 2rem;
                border-radius: 5px;
                font-size: large;
                padding: 1rem;
                border: 1px solid black;
                margin-top: 0.5rem;
            }

            #password {
                width: 65%;
                height: 2rem;
                border-radius: 5px;
                font-size: large;
                padding: 1rem;
                border: 1px solid black;
                margin-top: 0.5rem;
            }

            .btn-submit button {
                height: 2rem;
                margin-bottom: 1rem;
                margin-top: 0.5rem;
            }

            .btn-submit p {
                margin-top: -7px;
            }
        }
    }
</style>
<div class="manager-regis">
    <div class="content-manager-regis">

        <form action="{{ route('create-checkpoint') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="header-text">
                <p><b>กรุณาใส่ชื่อจุดเช็คอิน</b></p>
            </div>
            <div class="div-input">
                <input type="text" class="name" name="cl_name" placeholder="Name" value="{{ old('cl_name') }}" required>
            </div>
            <div class="header-text">
                <p><b>กรุณาใส่ที่อยู่จุดเช็คอิน</b></p>
            </div>
            @if(Session::get('error') == "มีจุดเช็คอินนี้อยู่ในระบบแล้ว")
            <p style="color: red;font-size:16px">{{ Session::get('error')}}</p>
            @endif
            @error('cl_lat')
            <span class="invalid-feedback" role="alert">
                <p style="color: red;font-size:16px">{{ $message }}</p>
            </span>
            @enderror
            <div class="justify-center">
                <input type="text" class="input-location" name="cl_lat" id="cl_lat" placeholder="ละติจูด" required>
                <input type="text" class="input-location" name="cl_long" id="cl_long" placeholder="ลองจิจูด" required>
            </div>
            <div style="margin-top: 1%;  cursor: pointer;">
                <a title="ใช้ตำแหน่งปัจจุบันของคุณ!" class="btn-get-location" onclick="getLocation()"><i class="fa-solid fa-location-crosshairs"></i> คลิ๊กที่นี่เพื่อระบุตำแหน่งปัจจุบันของคุณ</a>

            </div>

            <div class="header-text">
                <p><b>กรุณาใส่ภาพตัวอย่าง</b></p>
            </div>
            <div id="drop-area">
                <label for="input-image">
                    <input type="file" id="input-image" accept="image/*" name="upload-image" hidden>
                    <div id="img-view">
                        <i class="fa-solid fa-upload" style="font-size: 40px"></i><br>
                        <p>เลือกภาพ</p>
                    </div>
                </label>
            </div>
            @if(Session::get('error') == "มีบางอย่างผิดพลาด กรุณาตรวจสอบไฟล์ภาพ")
            <p style="color: red;font-size:16px">{{ Session::get('error')}}</p>
            @endif
            <div class="select-region">
                <div class="header-text">
                    <p><b>กรุณาใส่รหัสผ่านของท่าน</b></p>
                    @if(Session::get('error') == "รหัสผ่านไม่ถูกต้อง")
                    <p style="color: red;font-size:16px">{{ Session::get('error')}}</p>
                    @endif
                </div>
                <div class="div-input">
                    <input id="password" type="password" class="password form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">

                    @error('password')
                    <span class="invalid-feedback" role="alert">
                        <p style="color: red;font-size:16px">{{ $message }}</p>
                    </span>
                    @enderror
                </div>
            </div>
            <div class="btn-submit">
                <button id="btn" class="submit" onclick="redirectToStoreList()">
                    <p>ยืนยัน</p>
                </button>
            </div>
        </form>

    </div>

</div>
<script>
    function getLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(showPosition);
        } else {
            x.innerHTML = "Geolocation is not supported by this browser.";
        }
    }

    function showPosition(position) {
        document.getElementById("cl_lat").value = position.coords.latitude;
        document.getElementById("cl_long").value = position.coords.longitude;
    }
    // DRAG AND DROP ZONE
    let drop_area = document.getElementById('drop-area');
    let image_input = document.getElementById('input-image');
    let img = document.getElementById('img');
    let img_view = document.getElementById('img-view');

    image_input.addEventListener("change", uploadImage);

    function uploadImage() {
        let img_path = URL.createObjectURL(image_input.files[0]);
        img_view.style.backgroundImage = `url(${img_path})`;
        img_view.style.backgroundSize = 'cover';
        img_view.style.backgroundRepeat = 'no-repeat';
        img_view.style.backgroundPosition = 'center';
        img_view.textContent = "";
        img_view.style.border = 0;
    }
    drop_area.addEventListener("dragover", function(ev) {
        ev.preventDefault();
    });
    drop_area.addEventListener("drop", function(ev) {
        ev.preventDefault();
        image_input.files = ev.dataTransfer.files;
        uploadImage()
    });
</script>

@endsection