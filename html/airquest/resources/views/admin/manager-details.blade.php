@extends('layouts.layout')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/manager-details.css') }}">
<div class="store-regis">
    <div class="content-store-list">
        <form id="manager-form" action="{{ route('admin.update-manager', $manager->u_id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="div-name">
                <div class="header-text-store">
                    <p><b>ชื่อ</b></p>
                </div>
                <div class="result-box-data">
                    <input type="text" id="u_name" name="u_name" value="{{ $manager->u_name }}" readonly required>
                    <button type="button" class="edit-btn" data-field="u_name"><i class="fas fa-pencil-alt edit-icon"></i></button>
                </div>
            </div>

            <div class="div-username">
                <div class="header-text-store">
                    <p><b>จังหวัด</b></p>
                </div>
                <div class="result-box-data">
                    <select id="rg_id" name="rg_id">
                        @foreach($regions as $region)
                            <option value="{{ $region->rg_id }}" {{ $manager->rg_id == $region->rg_id ? 'selected' : '' }}>
                                {{ $region->rg_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="div-username">
                <div class="header-text-store">
                    <p><b>Username</b></p>
                </div>
                <div class="result-box-data">
                    <input type="text" id="u_username" value="{{ $manager->u_username }}" disabled>
                </div>
            </div>

            <div class="div-password">
                <div class="header-text-store">
                    <p><b>Password</b></p>
                </div>
                <div class="result-box-data password-field">
                    <input type="password" id="password" name="password" placeholder="••••••••" readonly>
                    <button type="button" class="edit-btn" data-field="password">
                        <i class="fas fa-pencil-alt edit-icon"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>
    <div class="btn-confirm">
        <button type="submit" id="save-btn" class="btn-store-regis">
            <b>บันทึก</b>
        </button>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $('.edit-btn').click(function() {
        var field = $(this).data('field');
        $('#' + field).prop('readonly', false).prop('disabled', false).focus();
        $(this).hide();
    });

    $('#manager-form').submit(function(e) {
        e.preventDefault();
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                alert('บันทึกข้อมูลเรียบร้อยแล้ว');
                window.location.href = '{{ route("admin.admin") }}';
            },
            error: function(xhr) {
                var errorMessage = 'เกิดข้อผิดพลาดในการบันทึกข้อมูล';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                }
                alert(errorMessage);
            }
        });
    });
});
</script>
@endsection
