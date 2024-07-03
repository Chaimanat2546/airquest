@extends('layouts.layout')

@section('title')
Edit Checkpoint | AirQuest
@endsection

@section('content')
<style>
    .page{
        display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    }
    .edit-checkpoint {
        padding: 20px;
        max-width: 500px;
        margin: 0 auto;
    }
    .form-group {
        margin-bottom: 15px;
    }
    .form-group label {
        display: block;
        margin-bottom: 5px;
    }
    .form-group input {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 4px;
    }
    .button {
        display: inline-block;
        align-items: center;
        background-color: #74992e;
        color: white;
        padding: 10px 15px;
        text-decoration: none;
        border-radius: 5px;
        border: none;
        cursor: pointer;
    }
    #img-view{
        display:flex;
    width: 320px;
    height: 150px;
    border: 2px dashed #ffffff;

    background-position: center;
    background-size: cover;
    align-items: center;
    justify-content: center;

}
</style>
<div class="page">
<div class="edit-checkpoint">
    <h1>แก้ไขข้อมูลจุดเช็คอิน</h1>

    <form action="{{ route('update.checkpoint', ['checkpointId' => $checkpoint->cl_id]) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="cl_name">ชื่อจุดเช็คอิน</label>
            <input type="text" id="cl_name" name="cl_name" value="{{ $checkpoint->cl_name }}" required>
        </div>

        <div class="form-group">
            <label for="cl_lat">ละติจูด:</label>
            <input type="number" id="cl_lat" name="cl_lat" value="{{ $checkpoint->cl_lat }}" step="any" required>
        </div>

        <div class="form-group">
            <label for="cl_long">ลองจิจูด:</label>
            <input type="number" id="cl_long" name="cl_long" value="{{ $checkpoint->cl_long }}" step="any" required>
        </div>
        <div class="header-text">
            <label>ภาพตัวอย่าง</label>
        </div>
        <div id="drop-area">
            <label for="input-image">
                <input type="file" id="input-image" accept="image/*" name="upload-image" hidden>
                <div id="img-view" style="background-image: url('{{asset($checkpoint->cl_template_image)}}')">
                    <i class="fa-solid fa-upload" style="font-size: 40px"></i><br>
                        <p>เปลี่ยนรูปภาพ</p>
                </div>
            </label>
        </div>

        <button type="submit" class="button">บันทึกการเปลี่ยนแปลง</button>
    </form>
</div>
</div>
<script>
        let drop_area = document.getElementById('drop-area');
    let image_input = document.getElementById('input-image');
    let img = document.getElementById('img');
    let img_view = document.getElementById('img-view');

    image_input.addEventListener("change", uploadImage);
    function uploadImage(){
        let img_path = URL.createObjectURL(image_input.files[0]);
        img_view.style.backgroundImage = `url(${img_path})`;
        img_view.style.backgroundSize = 'cover';
        img_view.style.backgroundRepeat = 'no-repeat';
        img_view.style.backgroundPosition = 'center';
        img_view.textContent = "";
        img_view.style.border = 0;
    }
    drop_area.addEventListener("dragover",function(ev){
        ev.preventDefault();
    });
    drop_area.addEventListener("drop",function(ev){
        ev.preventDefault();
        image_input.files = ev.dataTransfer.files;
        uploadImage()
    });
</script>
@endsection
