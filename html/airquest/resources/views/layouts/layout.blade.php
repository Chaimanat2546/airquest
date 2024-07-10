<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <link rel="icon" href="https://scontent.futp1-1.fna.fbcdn.net/v/t39.30808-6/447898712_1832135380618002_1505824327257369628_n.jpg?_nc_cat=105&ccb=1-7&_nc_sid=5f2048&_nc_eui2=AeHr7nenAGU9zB67QdCMuQAcXVo-SIrdu3ZdWj5Iit27dpvUbjEJ47306pmI9SOPJeOT9JitVBfkEqIL_svDViKY&_nc_ohc=0fg0wBsQR9wQ7kNvgEmk8X2&_nc_ht=scontent.futp1-1.fna&oh=00_AYCDKOPNkaoMOPICsVtToHE5SMPimIQU-yxRVmdUN5JAPg&oe=6667D2FC">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;700&display=swap" rel="stylesheet">
    <!-- <link rel="stylesheet" href="{{asset('assets/CSS/manager-details.css')}}"> -->
    <link rel="stylesheet" href="{{asset('assets/CSS/edit_store_detail.css')}}">
    <script src="https://kit.fontawesome.com/a87b92189d.js" crossorigin="anonymous"></script>
    <link rel="icon">

    <style>
        @import url("https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap");

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Kanit', sans-serif;
            height: 100vh;
            width: 100%;
        }

        p,
        b {
            font-family: 'Kanit', sans-serif;

        }

        .container {
            max-width: 1050px;
            width: 90%;
            margin: auto;
        }

        .navbar {
            width: 100%;
            box-shadow: 0 1px 4px rgb(146 161 176 / 15%);
            position: relative;
            z-index: 10;
        }

        .nav-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 62px;
        }

        .navbar .menu-items {
            display: flex;
            align-items: center;
        }

        .navbar .nav-container li {
            list-style: none;
        }

        .navbar .nav-container a {
            text-decoration: none;
            color: #0e2431;
            font-weight: 500;
            font-size: 1.2rem;
            padding: 0.7rem;
        }

        .navbar .nav-container a:hover {
            font-weight: bolder;
        }

        .nav-container {
            display: block;
            position: relative;
            height: 60px;
        }

        .nav-container .checkbox {
            position: absolute;
            display: block;
            height: 32px;
            width: 32px;
            top: 20px;
            left: 20px;
            z-index: 5;
            opacity: 0;
            cursor: pointer;
        }

        .nav-container .hamburger-lines {
            display: block;
            height: 26px;
            width: 32px;
            position: absolute;
            top: 17px;
            left: 20px;
            z-index: 2;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .nav-container .hamburger-lines .line {
            display: block;
            height: 4px;
            width: 100%;
            border-radius: 10px;
            background: #0e2431;
        }

        .nav-container .hamburger-lines .line1 {
            transform-origin: 0% 0%;
            transition: transform 0.4s ease-in-out;
        }

        .nav-container .hamburger-lines .line2 {
            transition: transform 0.2s ease-in-out;
        }

        .nav-container .hamburger-lines .line3 {
            transform-origin: 0% 100%;
            transition: transform 0.4s ease-in-out;
        }

        .navbar .menu-items {
            padding-top: 120px;
            box-shadow: inset 0 0 2000px rgba(255, 255, 255, .5);
            background: #ffffff;
            height: 100vh;
            width: 100vw;
            transform: translate(-150%);
            display: flex;
            flex-direction: column;
            margin-left: -220px;
            padding-left: 50px;
            transition: transform 0.5s ease-in-out;
            text-align: center;
        }


        .navbar .menu-items li {
            margin-bottom: 1.2rem;
            font-size: 1.5rem;
            font-weight: 500;
        }

        .logo {
            position: absolute;
            top: -1rem;
            right: 15px;
            font-size: 1.2rem;
            color: #0e2431;
        }

        .nav-container input[type="checkbox"]:checked~.menu-items {
            transform: translateX(0);
        }

        .nav-container input[type="checkbox"]:checked~.hamburger-lines .line1 {
            transform: rotate(45deg);
        }

        .nav-container input[type="checkbox"]:checked~.hamburger-lines .line2 {
            transform: scaleY(0);
        }

        .nav-container input[type="checkbox"]:checked~.hamburger-lines .line3 {
            transform: rotate(-45deg);
        }

        .nav-container input[type="checkbox"]:checked~.logo {
            display: none;
        }

        @media only screen and (max-width: 767px) {
            .navbar {
                height: 7%;
            }

            .navbar .menu-items {
                padding-top: 120px;
                box-shadow: inset 0 0 2000px rgba(255, 255, 255, .5);
                background: gainsboro;
                height: 100vh;
                width: 100%;
                transform: translate(-150%);
                display: flex;
                flex-direction: column;
                margin-left: -40px;
                padding-left: 50px;
                transition: transform 0.5s ease-in-out;
                text-align: center;
            }
        }

        .profile-pic {
            border-radius: 50%;
            margin-right: 10px;
        }

        .username {
            font-weight: 600;
            margin-right: 10px;
        }

        .profile-arrow {
            cursor: pointer;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            right: 0;
            background-color: #f9f9f9;
            min-width: 160px;
            box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
            z-index: 1;
        }

        .dropdown-content .logout-btn {
            color: black;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
            text-align: left;
            width: 100%;
            background: none;
            border: none;
            cursor: pointer;
        }

        .dropdown-content .logout-btn:hover {
            background-color: #f1f1f1;
        }

        #dropdown-logout:hover+.dropdown-content {
            display: block;
        }

        .home-link,
        .download-link,
        .aqi-link {
            display: block;
            margin-top: 10px;
        }

        .logout-form {
            margin-top: 20px;
            text-align: center;
        }

        .logout-btn {
            background-color: #e74c3c;
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 14px;
            font-weight: 600;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .logout-btn:hover {
            background-color: #c0392b;
        }
        .btn-filled{
    padding: 10px 10px;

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
    width:100%;
    margin-top: 20px;
   }
   .btn-hollow{
    padding: 10px 10px;

    border: 2px solid #2c2c2c;
    background-color: #1a1a1a00;
    color: #000000;
    font-size: 1.2rem;
    cursor: pointer;
    border-radius: 30px;
    transition: all 0.4s ease;
    outline: none;
    position: relative;
    overflow: hidden;
    font-weight: bold;
    width:100%;
    margin-top: 20px;
   }

        @media only screen and (max-height: 688px) {
            .nav-container .hamburger-lines {
                display: block;
                height: 26px;
                width: 32px;
                position: absolute;
                top: 12px;
                left: 20px;
                z-index: 2;
                display: flex;
                flex-direction: column;
                justify-content: space-between;
            }
            .logo {
            position: absolute;
            top: -1.6rem;
            right: 15px;
            font-size: 1.2rem;
            color: #0e2431;
        }
        }
    </style>
</head>

<body>
    <nav>
        <div class="navbar">
            <div class="container nav-container">
                <input class="checkbox" type="checkbox" name="" id="" />
                <div class="hamburger-lines">
                    <span class="line line1"></span>
                    <span class="line line2"></span>
                    <span class="line line3"></span>
                </div>
                <div class="logo">
                    <a href="{{url('/role-checker')}}">
                        <h1>AirQuest</h1>
                    </a>

                </div>
                <div class="menu-items">
                    <!-- Waiting to edit the picture -->
                    @if(Auth::user()->u_role_id == 'T')
                    <img src="{{ Auth::user()->u_avatar }}" alt="Profile Picture" class="profile-pic" style="width: 40px; height: 40px;">
                    @elseif(Auth::user()->u_role_id == 'S')
                    <img src="{{ asset('assets/image/user_profile_icon/store.png') }}" alt="Profile Picture" class="profile-pic" style="width: 40px; height: 40px;">
                    @elseif(Auth::user()->u_role_id == 'M')
                    <img src="{{ asset('assets/image/user_profile_icon/manager.png') }}" alt="Profile Picture" class="profile-pic" style="width: 40px; height: 40px;">
                    @elseif(Auth::user()->u_role_id == 'A')
                    <img src="{{ asset('assets/image/user_profile_icon/admin.png') }}" alt="Profile Picture" class="profile-pic" style="width: 40px; height: 40px;">
                    @endif
                    <span class="username">{{ Auth::user()->u_name }} </span>


                    <div class="nav-home">
                        <a href="{{url('/role-checker')}}" class="home-link">หน้าหลัก</a>
                    </div>

                    <div class="nav-download">
                        @if (Auth::user()->u_role_id== 'T')
                        <a href="{{ url('/search-data') }}" class="download-link">ดู / ดาวน์โหลดข้อมูลพื้นที่ที่ต้องการ</a>
                        @elseif (Auth::user()->u_role_id== 'S')
                        <a href="" class="aqi-link">Redeem point</a>
                        @endif
                    </div>


                    <div class="nav-checkAQI">
                        @if (Auth::user()->u_role_id== 'T')
                        <a href="{{url('/search_AQI')}}" class="aqi-link">ตรวจสอบค่าคุณภาพอากาศ</a>
                        @elseif (Auth::user()->u_role_id== 'S')
                        <a href="" class="aqi-link">History</a>
                        @endif
                    </div>
                    <form action="{{ url('/logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="logout-btn">Logout</button>
                    </form>


                </div>
            </div>
        </div>
    </nav>
    <main>
        @yield('content')
    </main>
    <script>
        function redirectToRedeemedList() {
            window.location.href = '/redeemed_list';
        }

        function redirectToAqiSearch() {
            window.location.href = '/search_AQI';
        }

        function redirectToManagerRegis() {
            window.location.href = '/admin/create-manager/form';
        }

        function redirectToStoreRegister() {
            window.location.href = '/admin/create-manager/process';
        }

        function redirectToManagerList() {
            window.location.href = '/admin/manage-manager';
        }

        function redirectToStoreList() {
            window.location.href = '/manager/store-list';
        }

        function redirectToCheckpointList() {
            window.location.href = '/manager/checkpoint-list';
        }

        function redirectToCreateStore() {
            window.location.href = '/manager/create-store/form';
        }

        function redirectToCreateCheckpoint() {
            window.location.href = '/manager/create-checkpoint/form';
        }

        function redirectToEditStore() {
            window.location.href = '/manager/edit-store/form';
        }

        function redirectToManagerHistory() {
            window.location.href = '/manager/store-list/manager-history';
        }

        function redirectToRoleChecker() {
            window.location.href = '/role-checker';
        }

        function redirectToToken() {
            window.location.href = '/manager/edit-store/reset-points'
        }

        function redirectToFillToken() {
            window.location.href = '/store/store-home/token'
        }
    </script>
</body>

</html>
