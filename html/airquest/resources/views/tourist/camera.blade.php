@extends('layouts.layout')
@section('title')
Open Camera | Air Quest
@endsection
@section('content')
    <style>
        .page{
        display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    }
        #btn-snap{
            padding: 50px;
            background-color: lightblue;
            color: #fff;
            text-decoration: none;
            display: inline-block;

        }
        #btn-confirm{
            padding: 1px;
            background-color: lightblue;
            color: #fff;
            text-decoration: none;
            border-radius: 360px;
            writing-mode: vertical-rl;
            text-orientation: mixed;

        }
        #btn-cancel{
            padding: 1px;
            background-color: lightblue;
            color: #fff;
            text-decoration: none;
            border-radius: 360px;
            writing-mode: vertical-rl;
            text-orientation: mixed;

        }
        #txt-confirm{
            position: absolute;
            right:0;
            writing-mode: vertical-rl;
        text-orientation: mixed;
display: none;
z-index: 1;
        }
        #img{
            max-width: 100%;
            height: auto;
            transform: rotate(90deg);
            z-index: 0;
        }
        #img-field{
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 50px;
            width:800px; height:600px;
        }
        #btn-snap{
            border-radius: 360px;
        }
        #btn-snap:hover{
            cursor: pointer;
        }
        .btn-zone{
            margin-top:50px;
        }

    </style>
    <div class="page">

        <div id="img-field">
            <label id="btn-snap" for="capture">เปิดกล้องถ่ายภาพ</label>
        <p><img src="" id="img" alt="from phone" style="" hidden><p id="txt-confirm">Use this picture to check-in?</p></p></div>
        <form action="{{url('airquest/tourist/check-in/'. $latitude .'/' . $longitude)}}" method="POST" id="img-form" enctype="multipart/form-data">
            @csrf
        <input type="file" id="capture" accept="image/*" name="upload-image" capture hidden>

        <div class="btn-zone">
        <button id="btn-cancel" type="reset" hidden><i class="fa-solid fa-xmark fa-rotate-90" style="font-size: 80px"></i></button>
        <button id="btn-confirm" type="submit" hidden><i class="fa-solid fa-check fa-rotate-90" style="font-size: 80px"></i></button>
        </div>
    </form>
</div>
    <!--a href="{{url('airquest/tourist/check-in/'. $latitude .'/' .$longitude. '/' . Auth::user()->u_id)}}">TEST</a-->
        <script>
            document.addEventListener('DOMContentLoaded', (ev)=>{
                let input = document.getElementById('capture');
                let img = document.getElementById('img');
                let snap = document.getElementById('btn-snap');
                let btn_confirm = document.getElementById('btn-confirm');
                let btn_cancel = document.getElementById('btn-cancel');
                let txt_confirm = document.getElementById('txt-confirm');
                let form = document.getElementById('img-form');

                input.addEventListener('change',(ev)=>{
                    console.dir(input.files[0]);
                    if(input.files && input.files[0] &&input.files[0].type.indexOf("image/") > -1){

                        img.src = window.URL.createObjectURL(input.files[0]);
                        img.style.display = 'block';
                        snap.style.display = 'none';
                        btn_confirm.style.display = 'inline-block';
                        btn_cancel.style.display = 'inline-block';
                        txt_confirm.style.display = 'inline-block';
                    }
                });
                btn_cancel.addEventListener('click', (ev) => {
                img.style.display = 'none';
                snap.style.display = 'inline-block';
                btn_confirm.style.display = 'none';
                btn_cancel.style.display = 'none';
                txt_confirm.style.display = 'none';


            });
            });
        </script>
@endsection
