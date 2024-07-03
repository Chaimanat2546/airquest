@extends('layouts.layout')
    @section('title')
    QR Code Scanner | AirQuest
    @endsection
    @section('content')
        <meta charset="UTF-8">
        <script src="https://cdnjs.cloudflare.com/ajax/libs/html5-qrcode/2.3.4/html5-qrcode.min.js" integrity="sha512-k/KAe4Yff9EUdYI5/IAHlwUswqeipP+Cp5qnrsUjTPCgl51La2/JhyyjNciztD7mWNKLSXci48m7cctATKfLlQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <div id="reader"></div>
        <div id="result"></div>
        <a href="{{url('airquest/role-checker')}}" id="bt" class="btn-next btn-history" >BACK</a>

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
