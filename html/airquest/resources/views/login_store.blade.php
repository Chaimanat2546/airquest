<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Providers | AirQuest</title>
    <link rel="icon" href="https://scontent.futp1-1.fna.fbcdn.net/v/t39.30808-6/447898712_1832135380618002_1505824327257369628_n.jpg?_nc_cat=105&ccb=1-7&_nc_sid=5f2048&_nc_eui2=AeHr7nenAGU9zB67QdCMuQAcXVo-SIrdu3ZdWj5Iit27dpvUbjEJ47306pmI9SOPJeOT9JitVBfkEqIL_svDViKY&_nc_ohc=0fg0wBsQR9wQ7kNvgEmk8X2&_nc_ht=scontent.futp1-1.fna&oh=00_AYCDKOPNkaoMOPICsVtToHE5SMPimIQU-yxRVmdUN5JAPg&oe=6667D2FC">
    <link rel="stylesheet" href="{{asset('airquest/assets/css/login.css')}}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />

</head>

<body>
    <div class="login-page">
        <div class="logo-air-quest">
            <img src="assets/image/div_logo_airquest.png" alt="">
            <!-- /*logo air quest */ -->
        </div>
        <div class="login-store-button">
            <p style="color: red;font-size:16px">{{ Session::get('error')}}</p>
            <form method="POST" action="{{ url('/airquest/login') }}">
                @csrf
                <!-- /*frame button login */ -->
                <div class="div-user">
                    <!-- input username -->
                    <p>Username</p>
                    <i class="fa-solid fa-envelope"></i>
                    <input id="u_username" type="text" class="lb-username form-control @error('u_username') is-invalid @enderror" name="u_username" value="{{ old('u_username') }}" required autocomplete="u_username" autofocus>

                    @error('u_username')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                    @enderror


                </div>
                <div class="div-pass">
                    <!-- input password -->
                    <p><label for="u_password" class="col-md-4 col-form-label text-md-end">{{ __('Password') }}</label></p>
                    <i class="fa-solid fa-key"></i>
                    <input id="password" type="password" class="lb-password form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">

                    @error('password')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                    @enderror

                </div>

                <div>
                    <!-- button login -->
                    <button class="btn-login" type="submit"><b>Login</b></button>
                </div>
                <div class="logo-buu">
                    <img src="assets/image/buu.png" alt="">
                    <!-- /*logo BUU */ -->
                </div>
            </form>
        </div>


    </div>
</body>
<style>

</style>
<script>
    function redirectToStoreHome() {
        window.location.href = '/store_home';
    }
</script>

</html>
