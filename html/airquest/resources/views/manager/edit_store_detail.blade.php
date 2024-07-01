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
                        <i class="fas fa-pencil-alt edit-icon" onclick="editField('name')"></i>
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
                        <input type="text" id="password1" name="password" placeholder="••••••••" value="" readonly>
                        <i class="fas fa-pencil-alt edit-icon" onclick="editField('password1')"></i>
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
                    <div class="div-btn-lock">
                        <button class="btn-lock" type="button" onclick="toggleLock({{ $store->u_id }})" name="lock">
                            @if($store->u_status == 0)
                            <i class="fa-solid fa-lock"></i>
                            @else
                            <i class="fa-solid fa-lock-open"></i>
                            @endif
                        </button>
                    </div>

                </div>
                <div class="btn-confirm">
                    <button type="submit" id="save-btn" class="btn-store-regis">
                        <b>บันทึก</b>
                    </button>
                </div>
                <!-- เพิ่มฟิลด์อื่น ๆ ตามต้องการ -->
            </form>
        </div>
    </div>
</div>
<style>
    .btn-confirm{
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 15%;
    }
    .btn-store-regis {
        padding: 10px 20px;
        background-color: #4CAF50;
        color: white;
        border: none;
        border-radius: 4px;
        cursor: pointer;
    }

    .div-btn-lock {
        margin-top: 4%;
        height: 2.5rem;
        display: flex;
        align-items: center;
        text-align: center;
        justify-content: center;
    }

    .div-btn-lock i {
        font-size: large;
    }

    .btn-lock {
        border-radius: 10px;
        width: 20%;
        margin: 2rem;
        height: 100%;
        background: white;
        border: none;
        box-shadow: #00000040 0 5px 2px;

    }
</style>
<script>
    function editField(fieldId) {
        var field = document.getElementById(fieldId);
        field.removeAttribute('readonly');
        field.focus();
    }

    function toggleLock(storeId) {
        fetch(`/store/toggle-lock/${storeId}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    location.reload();
                } else {
                    alert('Error toggling lock status');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred');
            });
    }
</script>

@endsection