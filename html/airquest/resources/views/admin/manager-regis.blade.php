@extends('layouts.layout')

@section('content')
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manager Registration</title>
    <style>
        .manager-regis {
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            padding: 40px;
            width: 100%;
            max-width: 400px;
        }
        .content-manager-regis {
            text-align: center;
        }
        .header-text {
            margin-bottom: 20px;
        }
        .header-text p {
            font-size: 18px;
            color: #333;
            margin: 10px 0;
        }
        .div-input {
            margin-bottom: 20px;
        }
        input[type="text"],
        input[type="password"],
        select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
            transition: border-color 0.3s ease;
        }
        input[type="text"]:focus,
        input[type="password"]:focus,
        select:focus {
            border-color: #007bff;
            outline: none;
        }
        .btn-manage-regis {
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
            width: 100%;
            margin-top: 50px;
        }
        .btn-manage-regis::after {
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
        .btn-manage-regis:hover::after {
            transform: scale(4);
        }
        .btn-manage-regis:hover {
            border-color: #666666;
            background: #292929;
        }
        .error-message {
            color: #ff0000;
            font-size: 14px;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="manager-regis">
        <div class="content-manager-regis">
            <form action="{{ route('store_regis') }}" method="POST">
                @csrf
                <div class="header-text">
                    <p><b>กรุณาใส่ชื่อผู้จัดการที่ต้องการสร้าง</b></p>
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
                </div>
                <div class="header-text">
                    <p><b>กรุณาใส่รหัสผ่านของท่าน</b></p>
                    @if(Session::has('error'))
                    <p class="error-message">{{ Session::get('error') }}</p>
                    @endif
                </div>
                <div class="div-input">
                    <input id="password" type="password" class="password" name="password" required autocomplete="current-password">
                    @error('password')
                    <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                <div class="btn-confirm">
                    <button class="btn-manage-regis" type="submit">ยืนยัน</button>
                </div>
            </form>
        </div>
    </div>
@endsection
