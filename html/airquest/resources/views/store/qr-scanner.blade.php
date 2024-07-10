@extends('layouts.layout')
    @section('title')
    QR Code Scanner | AirQuest
    @endsection
    @section('content')
    <style>
        .box {
            display: flex;
            justify-content: center;
            align-items: flex-start;  /* Changed from center to flex-start */
            padding-top: 10vh;  /* Added padding to the top */
            min-height: 100vh;
            background-color: #f0f0f0;

        }
        .scanner-container {
            text-align: center;
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        #reader {
            width: 300px;
            margin: 0 auto;
            border: 2px solid #007bff;
            border-radius: 10px;
            overflow: hidden;
        }
        #result {
            margin-top: 20px;
            font-weight: bold;
            color: #007bff;
        }
        .btn-next {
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

  .btn-next::after {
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

  .btn-next:hover::after {
    transform: scale(4);
  }

  .btn-next:hover {
    border-color: #666666;
    background: #292929;
  }


    </style>

        <meta charset="UTF-8">
        <script src="https://cdnjs.cloudflare.com/ajax/libs/html5-qrcode/2.3.4/html5-qrcode.min.js" integrity="sha512-k/KAe4Yff9EUdYI5/IAHlwUswqeipP+Cp5qnrsUjTPCgl51La2/JhyyjNciztD7mWNKLSXci48m7cctATKfLlQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <div class="box">
        <div class="scanner-container">
                <h2>Scan QR Code</h2>
                <div id="reader"></div>
                <div id="result"></div>
            <button class="btn-next btn-history" onclick="window.location.href='/role-checker'">ยกเลิก</button>
            </div>
        </div>

        <script>

             const scanner = new Html5QrcodeScanner('reader',{
                qrbox: {
                     width: 250,
                    height: 250,

              },
                fps: 20,
             });

            scanner.render(onScanSuccess);

            function success(decodedText, decodedResult) {
                document.getElementById('result').innerHTML = decodedText;
             }
             function error(err) {
             }
            //domReady(function () {
    // If found your qr code
        function onScanSuccess(decodeText, decodeResult) {
        // Redirect to the scanned URL
            window.location.href = decodeText;
        }

        //let htmlscanner = new Html5QrcodeScanner("reader", { fps: 10, qrbox: 250 });
        //htmlscanner.render(onScanSuccess);
        //});
        </script>
@endsection
