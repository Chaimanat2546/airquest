@extends('layouts.layout')

@section('title')
Edit Checkpoint | AirQuest
@endsection

@section('content')
<div class="edit-checkpoint">
    <h1>แก้ไขข้อมูลจุดเช็๋คอิน</h1>

    <form action="{{ route('update.checkpoint', ['checkpointId' => $checkpoint->cl_id]) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="cl_name">ชื่อจุดตรวจ:</label>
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

        <button type="submit" class="button">บันทึกการเปลี่ยนแปลง</button>
    </form>
</div>

<style>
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
</style>
@endsection
