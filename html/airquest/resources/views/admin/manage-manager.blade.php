@extends('layouts.layout')

@section('content')
<div class="store-regis">
    <div class="content-store-list">
        <h1>รายชื่อผู้จัดการ</h1>
        <div class="div-search">
            <div class="search-store-name">
                <input type="text" id="search-name" placeholder="ค้นหาชื่อผู้จัดการ">
                <button type="button" style="backgound:gray">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
            </div>
        </div>
        <div>
            <div class="header-text-store">
                <p><b>ชื่อผู้จัดการ</b></p>
            </div>
            <div class="manager-list">
                @foreach($managers as $manager)
                <div class="name" data-manager-id="{{ $manager->u_id }}">
                    {{ $manager->u_name }}
                </div>
                @endforeach
            </div>
        </div>
    </div>
    <div class="button-container">
        <button class="btn-back-to-main" onclick="backToMain()">
            <i class="fa-solid fa-home"></i> กลับหน้าหลัก
        </button>
    </div>
</div>

<style>
    .store-regis {
        font-family: 'Arial', sans-serif;
        background-color: #f4f4f4;
        padding: 20px;
        min-height: 100vh;
    }
    .content-store-list {
        background-color: #ffffff;
        border-radius: 8px;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        padding: 40px;
        max-width: 600px;
        margin: 0 auto;
    }
    h1 {
        text-align: center;
        color: #333;
        margin-bottom: 20px;
    }
    .div-search {
        margin-bottom: 20px;
    }
    .search-store-name {
        display: flex;
        gap: 10px;
    }
    .search-store-name input {
        flex-grow: 1;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 4px;
        font-size: 16px;
    }
    .search-store-name button {
        background-color: #666666;
        color: white;
        border: none;
        padding: 10px 15px;
        border-radius: 4px;
        cursor: pointer;
        transition: background-color 0.3s;
    }
    .search-store-name button:hover {
        background-color: #0056b3;
    }
    .header-text-store {
        font-size: 18px;
        color: #333;
        margin-bottom: 10px;
    }
    .manager-list {
        max-height: 400px;
        overflow-y: auto;
        border: 1px solid #ddd;
        border-radius: 4px;
    }
    .name {
        padding: 10px;
        border-bottom: 1px solid #eee;
        cursor: pointer;
        transition: background-color 0.3s;
    }
    .name:last-child {
        border-bottom: none;
    }
    .name:hover {
        background-color: #f8f9fa;
    }
    .button-container {
        text-align: center;
        margin-top: 20px;
    }
    .btn-back-to-main {
        padding: 15px 30px;
        border: 2px solid #2c2c2c;
        background-color: #1a1a1a;
        color: #ffffff;
        font-size: 1.2rem;
        cursor: pointer;
        border-radius: 30px;
        transition: all 0.4s ease;
        outline: none;
        position: relative;
        overflow: hidden;
        font-weight: bold;
    }
    .btn-back-to-main::after {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: radial-gradient(
            circle,
            rgba(255, 255, 255, 0.25) 0%,
            rgba(255, 255, 255, 0) 70%
        );
        transform: scale(0);
        transition: transform 0.5s ease;
    }
    .btn-back-to-main:hover::after {
        transform: scale(4);
    }
    .btn-back-to-main:hover {
        border-color: #666666;
        background: #292929;
    }
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // การค้นหา
    $('#search-name').on('keyup', function() {
        var query = $(this).val();
        $.ajax({
            url: "{{ route('admin.search-manager') }}",
            type: "GET",
            data: {'search': query},
            success: function(data) {
                $('.manager-list').empty();
                $.each(data, function(index, manager) {
                    $('.manager-list').append(`
                        <div class="name" data-manager-id="${manager.u_id}">
                            ${manager.u_name}
                        </div>
                    `);
                });
            }
        });
    });

    // การคลิกที่ชื่อ manager
    $(document).on('click', '.name', function() {
        var managerId = $(this).data('manager-id');
        window.location.href = "{{ url('admin/manager-details') }}/" + managerId;
    });
});

function backToMain() {
    window.location.href = "{{ route('admin.admin') }}"; // Adjust this route as needed
}
</script>
@endsection
