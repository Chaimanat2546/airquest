@extends('layouts.layout')

@section('content')
<link rel="stylesheet" href="{{ asset('airquest/assets/css/manage_manager.css') }}">
<div class="store-regis">
    <div class="content-store-list">
        <div class="div-search">
            <div class="search-store-name">
                <input type="text" id="search-name" placeholder="ค้นหาชื่อผู้จัดการ">
                <button type="button">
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
</div>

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
        window.location.href = "{{ url('airquest/admin/manager-details') }}/" + managerId;
    });
});
</script>

@endsection
