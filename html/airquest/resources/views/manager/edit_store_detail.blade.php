@extends('layouts.layout')

@section('content')
<link rel="stylesheet" href="{{asset('assets/CSS/edit_store_detail.css')}}">
<div class="store-regis">
    <div class="content-store-list">
        <div>
            <form action="{{ route('store.update', ['id' => $store->u_id]) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="div-name">
                    <div class="header-text-store">
                        <p><b>ชื่อร้านค้า</b></p>
                    </div>
                    <div class="result-box-data">
                        <input type="text" id="name" name="name" value="{{ $store->u_name }}" readonly>
                        <i class="fa-solid fa-pen-to-square" onclick="editField('name')"></i>
                    </div>
                </div>
                <div class="div-username">
                    <div class="header-text-store">
                        <p><b>Username</b></p>
                    </div>
                    <div class="result-box-data">
                        <p>{{ $store->u_username }}</p>
                    </div>
                </div>
                <div class="div-password">
                    <div class="header-text-store">
                        <p><b>Password</b></p>
                    </div>
                    <div class="result-box-data">
                        <input type="text" id="password1" name="password" value="" readonly>
                        <i class="fa-solid fa-pen-to-square" onclick="editField('password1')"></i>
                    </div>
                </div>
                <div class="div-point">
                    <div class="header-store-list">
                        <p><b>คะแนน</b></p>
                        <div class="result-box-data">
                            <p>{{ $store->u_points}}</p>
                        </div>
                        <button class="btn-reset">รีเซ็ต</button>
                    </div>
                    <div>
                        
                        <button type="button" onclick="window.location.href = '{{ route('store.history', $store->u_id) }}';" class="btn-history-store">
                            <i class="fa-solid fa-clock-rotate-left" style="color: black;"></i> ดูประวัติการแลกคะแนน
                        </button>

                    </div>

                </div>
                <div>
                    <button class="btn-store-edit" type="submit">
                        <b>ยืนยัน</b>
                    </button>
                </div>
                <!-- เพิ่มฟิลด์อื่น ๆ ตามต้องการ -->
            </form>
        </div>
    </div>
</div>
<script>
    function editField(fieldId) {
        var field = document.getElementById(fieldId);
        field.removeAttribute('readonly');
        field.focus();
    }
</script>

@endsection