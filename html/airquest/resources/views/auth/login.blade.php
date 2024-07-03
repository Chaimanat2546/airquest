<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | AirQuest</title>
    <link rel="icon" href="https://scontent.futp1-1.fna.fbcdn.net/v/t39.30808-6/447898712_1832135380618002_1505824327257369628_n.jpg?_nc_cat=105&ccb=1-7&_nc_sid=5f2048&_nc_eui2=AeHr7nenAGU9zB67QdCMuQAcXVo-SIrdu3ZdWj5Iit27dpvUbjEJ47306pmI9SOPJeOT9JitVBfkEqIL_svDViKY&_nc_ohc=0fg0wBsQR9wQ7kNvgEmk8X2&_nc_ht=scontent.futp1-1.fna&oh=00_AYCDKOPNkaoMOPICsVtToHE5SMPimIQU-yxRVmdUN5JAPg&oe=6667D2FC">
    <link rel="stylesheet" href="assets/app.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
</head>

<body>
    <div class="login_page">
        <div class="logo_air_quest">
            <img src="assets/image/div_logo_airquest.png" alt="">
            <!-- /*logo airquest */ -->
        </div>
        <div class="login_button">
            <!-- /*frame buttonlogin */ -->
            <form method="POST" action="{{ route('login') }}">
                @csrf
            <div class="div_google">

                <button type="button" class="btn_google" onclick="window.location.href= 'auth/google'">
                <i class="fa-brands fa-google-plus-g" style="color: #ffffff;"></i>
                    &nbsp;
                    CONTINUE WITH GOOGLE</button>
                <!-- /*login facebook */ -->
            </div>
            </form>
            <div class="div_providers">

                <button class="btn_prov" onclick="redirectToLogin()">
                    <!-- <div class="icon_face"> -->
                    <i class="fa-solid fa-store" style="color: #ffffff;"></i>
                    <!-- </div> -->
                    &nbsp;
                    FOR PROVIDERS
                </button>
                <!-- /*login providers */ -->
            </div>
            <div class="logo_buu_pageStore">
                <img src="assets/image/buu.png" alt="">
                <!-- /*logo BUU */ -->
            </div>
        </div>

    </div>
</body>
<style>
    .icon_face {
        font-size: xx-large;
    }
</style>
<script>
    function redirectToLogin() {
        window.location.href = '/airquest/login-store';
    }
</script>

</html>
