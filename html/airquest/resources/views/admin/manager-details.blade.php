@extends('layouts.layout')

@section('content')
<div class="store-regis">
    <div class="content-store-list">
        <h1>รายละเอียดผู้จัดการ</h1>
        <form id="manager-form" action="{{ route('admin.update-manager', $manager->u_id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-grid">
                <div class="form-group">
                    <label for="u_name" class="header-text-store"><b>ชื่อ</b></label>
                    <div class="input-group">
                        <input type="text" id="u_name" name="u_name" value="{{ $manager->u_name }}" readonly required>
                        <button type="button" class="edit-btn" data-field="u_name"><i class="fas fa-pencil-alt edit-icon"></i></button>
                    </div>
                </div>

                <div class="form-group">
                    <label for="rg_id" class="header-text-store"><b>จังหวัด</b></label>
                    <div class="input-group">
                        <select id="rg_id" name="rg_id">
                            @foreach($regions as $region)
                            <option value="{{ $region->rg_id }}" {{ $manager->rg_id == $region->rg_id ? 'selected' : '' }}>
                                {{ $region->rg_name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="u_username" class="header-text-store"><b>Username</b></label>
                    <div class="input-group">
                        <input type="text" id="u_username" value="{{ $manager->u_username }}" disabled>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password" class="header-text-store"><b>Password</b></label>
                    <div class="input-group password-field">
                        <input type="password" name="password" id="password" placeholder="••••••••">
                        <button type="button" class="edit-btn" data-field="password">
                            <i class="fas fa-pencil-alt edit-icon"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="action-buttons">
                <button type="button" class="btn-lock" onclick="toggleLock('{{ $manager->u_id }}')">
                    @if($manager->u_status == 0)
                    <i class="fas fa-lock"></i> ล็อค
                    @else
                    <i class="fas fa-lock-open"></i> ปลดล็อค
                    @endif
                </button>
                <button type="submit" id="save-btn" class="btn-store-regis">
                    <i class="fas fa-save"></i> บันทึก
                </button>
            </div>
        </form>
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
    .form-grid {
        display: grid;
        gap: 10px;
    }
    .form-group {
        margin-bottom: 5px;
    }
    .header-text-store {
        font-size: 16px;
        color: #333;
        margin-bottom: 5px;
        display: block;
    }
    .input-group {
        display: flex;
        align-items: center;
    }
    input[type="text"],
    input[type="password"],
    select {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 4px;
        font-size: 16px;
    }
    .edit-btn {
        background: none;
        border: none;
        color: #007bff;
        cursor: pointer;
        margin-left: 10px;
    }
    .action-buttons {
        display: flex;
        justify-content: center;
        flex-direction: column ;
        margin-top: 30px;
    }
    .btn-lock,
    .btn-store-regis {
        padding: 12px 24px;
        border: 2px solid #2c2c2c;
        background-color: #1a1a1a;
        color: #ffffff;
        font-size: 1rem;
        cursor: pointer;
        border-radius: 30px;
        transition: all 0.3s ease;
        outline: none;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .btn-lock:hover,
    .btn-store-regis:hover {
        background-color: #333;
    }
    .btn-lock i,
    .btn-store-regis i {
        margin-right: 8px;
    }
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    function toggleLock(managerId) {
        $.ajax({
            url: '/admin/toggle-lock/' + managerId,
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.status === 'success') {
                    location.reload();
                } else {
                    alert('Error toggling lock status');
                }
            },
            error: function(xhr) {
                alert('An error occurred');
            }
        });
    }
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
