<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        @yield('title')
    </title>

    <link rel="icon" href="https://scontent.futp1-1.fna.fbcdn.net/v/t39.30808-6/447898712_1832135380618002_1505824327257369628_n.jpg?_nc_cat=105&ccb=1-7&_nc_sid=5f2048&_nc_eui2=AeHr7nenAGU9zB67QdCMuQAcXVo-SIrdu3ZdWj5Iit27dpvUbjEJ47306pmI9SOPJeOT9JitVBfkEqIL_svDViKY&_nc_ohc=0fg0wBsQR9wQ7kNvgEmk8X2&_nc_ht=scontent.futp1-1.fna&oh=00_AYCDKOPNkaoMOPICsVtToHE5SMPimIQU-yxRVmdUN5JAPg&oe=6667D2FC">
    <link rel="stylesheet" href="{{asset('airquest/assets/css/store_home.css')}}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="{{asset('airquest/assets/css/redeem_list.css')}}">
    <link rel="stylesheet" href="{{asset('airquest/assets/css/manager_regis.css')}}">
    <link rel="stylesheet" href="{{asset('airquest/assets/css/admin.css')}}">
    <link rel="stylesheet" href="{{asset('airquest/assets/css/store-regis.css')}}">




</head>
@if(Auth::check())
<body>
    <div class="store-home-page">
        <!-- navbar -->
        <div class="top-bar" style="z-index: 999">
            <div class="hamburger">
                <i class="fa-solid fa-bars"></i>
            </div>
        </div>
        <!-- navbar -->
        <nav class="navbar" style="z-index: 999">
            <div class="nav-content">
                <div class="nav-profile">
                    <!-- Waiting to edit the picture -->

                    @if(Auth::user()->u_role_id == 'T')
                    <img src="{{ Auth::user()->u_avatar }}" alt="Profile Picture" class="profile-pic" style="width: 40px; height: 40px;">
                    @elseif(Auth::user()->u_role_id == 'S')
                    <img src="{{ asset('airquest/assets/image/user_profile_icon/store.png') }}" alt="Profile Picture" class="profile-pic" style="width: 40px; height: 40px;">
                    @elseif(Auth::user()->u_role_id == 'M')
                    <img src="{{ asset('airquest/assets/image/user_profile_icon/manager.png') }}" alt="Profile Picture" class="profile-pic" style="width: 40px; height: 40px;">
                    @elseif(Auth::user()->u_role_id == 'A')
                    <img src="{{ asset('airquest/assets/image/user_profile_icon/admin.png') }}" alt="Profile Picture" class="profile-pic" style="width: 40px; height: 40px;">
                    @endif

                    <span class="username">{{ Auth::user()->u_name }}</span>
                    <i class="fa-solid fa-chevron-down profile-arrow" id="dropdown-logout"></i>
                    <div class="dropdown-content">
                        <form id="logout-form" action="{{ url('/airquest/logout') }}" method="POST" class="d-none">
                            @csrf
                            <button type="submit" class="btn btn-link logout-btn">ออกจากระบบ</button>
                        </form>
                    </div>
                </div>
                <div class="nav-home">
                    <a href="{{url('/airquest/role-checker')}}" class="home-link">หน้าหลัก</a>
                </div>

                <div class="nav-download">
                    @if (Auth::user()->u_role_id== 'T')
                    <a href="{{ url('airquest/search-data') }}" class="download-link">ดู / ดาวน์โหลดข้อมูลพื้นที่ที่ต้องการ</a>
                    @elseif (Auth::user()->u_role_id== 'S')
                    <a href="" class="aqi-link">Redeem point</a>
                    @endif
                </div>


                <div class="nav-checkAQI">
                    @if (Auth::user()->u_role_id== 'T')
                    <a href="{{url('airquest/search_AQI')}}" class="aqi-link">ตรวจสอบค่าคุณภาพอากาศ</a>
                    @elseif (Auth::user()->u_role_id== 'S')
                    <a href="" class="aqi-link">History</a>
                    @endif
                </div>

            </div>
        </nav>
        <main>
            @yield('content')
        </main>
    </div>
    @endif
    <script>
        document.querySelector('.hamburger').addEventListener('click', function() {
            document.querySelector('.navbar').classList.toggle('open');
        });
        // dropdown profile
        document.querySelector('.profile-arrow').addEventListener('click', function() {
            document.querySelector('.dropdown-content').classList.toggle('show');
        });
        document.querySelector('.username').addEventListener('click', function() {
            document.querySelector('.dropdown-content').classList.toggle('show');
        });
        document.querySelector('.profile-pic').addEventListener('click', function() {
            document.querySelector('.dropdown-content').classList.toggle('show');
        });

        function redirectToRedeemedList() {
            window.location.href = '/airquest/redeemed_list';
        }

        function redirectToAqiSearch() {
            window.location.href = '/airquest/search_AQI';
        }

        function redirectToManagerRegis() {
            window.location.href = '/airquest/admin/create-manager/form';
        }

        function redirectToStoreRegister() {
            window.location.href = '/airquest/admin/create-manager/process';
        }
        function redirectToManagerList() {
            window.location.href = '/airquest/admin/manage-manager';
        }
        function redirectToStoreList(){
            window.location.href = '/airquest/manager/store-list';
        }
        function redirectToCheckpointList(){
            window.location.href = '/airquest/manager/checkpoint-list';
        }
        function redirectToCreateStore() {
            window.location.href = '/airquest/manager/create-store/form';
        }
        function redirectToCreateCheckpoint() {
            window.location.href = '/airquest/manager/create-checkpoint/form';
        }

        function redirectToEditStore(){
            window.location.href = '/airquest/manager/edit-store/form';
        }
        function redirectToManagerHistory(){
            window.location.href = '/airquest/manager/store-list/manager-history';
        }
        function redirectToRoleChecker(){
            window.location.href = '/airquest/role-checker';
        }
        function redirectToToken(){
            window.location.href = '/airquest/manager/edit-store/reset-points'
        }
        function redirectToFillToken(){
            window.location.href = '/airquest/store/store-home/token'
        }
    </script>
</body>

</html>
