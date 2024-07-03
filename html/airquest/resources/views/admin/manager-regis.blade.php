@extends('layouts.layout')

@section('content')
<div class="manager-regis">
    <div class="content-manager-regis">

        <form action="{{ url('/airquest/admin/create-manager/process') }}" method="POST">
            @csrf

            <div class="header-text">
                <p><b>กรุณาใส่ชื่อผู้จัดการ </b></p>
            </div>
            <div class="div-input">
                <input type="text" class="name" name="u_name" placeholder="Name" required>
            </div>
            <div class="select-region">
                <div class="header-text">
                    <p><b>เลือกจังหวัด</b></p>
                </div>
                <div class="div-input">
                    <select id="region" name="region">
                        @foreach ($regions as $region)
                        <option value="{{$region->rg_id}}">{{$region->rg_name}}</option>

                        @endforeach

                    </select>

                </div>
                <div class="header-text">
                    <p><b>กรุณาใส่รหัสผ่านของท่าน</b></p>
                    <p style="color: red;font-size:16px">{{ Session::get('error')}}</p>
                </div>


                <div class="div-input">
                    <input id="password"  type="password" class="password form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">

                    @error('password')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                </div>
            </div>
            <div class="btn-confirm">
                <button class="btn-manage-regis" type="submit">ยืนยัน</button>
            </div>
        </form>

    </div>

</div>
@endsection
