@extends('layouts.layout')
@section('title')
Search for location| AirQuest
@endsection
@section('content')
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<link rel="stylesheet" href="{{ asset('airquest/assets/css/search_AQI.css') }}">
<script>
    async function init() {
        await customElements.whenDefined('gmp-map');

        const map = document.querySelector('gmp-map');
        const marker = document.querySelector('gmp-advanced-marker');
        const placePicker = document.querySelector('gmpx-place-picker');
        const infowindow = new google.maps.InfoWindow();
        let currentMarker = null;

        map.innerMap.setOptions({
            fullscreenControl: false,
            mapTypeControl: false,
            scrollwheel: true,
            draggable: true,
            panControl: false,
            streetViewControl: false
        });

        map.innerMap.addListener('click', (e) => {
            if (currentMarker) {
                currentMarker.setMap(null);
            }

            currentMarker = new google.maps.Marker({
                position: e.latLng,
                map: map.innerMap,
                draggable: true // เพิ่มตัวเลือกนี้เพื่อให้สามารถเคลื่อนย้ายหมุดได้
            });

            // เพิ่มเหตุการณ์ dragend เพื่อแสดงพิกัดใหม่เมื่อเคลื่อนย้ายหมุด
            google.maps.event.addListener(currentMarker, 'dragend', function() {
                const lat = currentMarker.getPosition().lat();
                const lng = currentMarker.getPosition().lng();
                console.log('Latitude:', lat, 'Longitude:', lng);
            });

            google.maps.event.addListener(currentMarker, 'click', function() {
                const lat = currentMarker.getPosition().lat();
                const lng = currentMarker.getPosition().lng();
                console.log('Latitude:', lat, 'Longitude:', lng);
            });
        });
        const searchButton = document.querySelector('.button-container button');
        searchButton.addEventListener('click', handleSearchButtonClick);

        function sendCoordinatesToServer(lat, lng) {

            const form = document.createElement('form');
            form.method = 'POST';
            form.action = "{{ url('/airquest/search_AQI') }}";

            const latField = document.createElement('input');
            latField.type = 'hidden';
            latField.name = 'latitude';
            latField.value = lat;

            const lngField = document.createElement('input');
            lngField.type = 'hidden';
            lngField.name = 'longitude';
            lngField.value = lng;

            const csrfField = document.createElement('input');
            csrfField.type = 'hidden';
            csrfField.name = '_token';
            csrfField.value = '{{ csrf_token() }}';

            form.appendChild(latField);
            form.appendChild(lngField);
            form.appendChild(csrfField);

            document.body.appendChild(form);
            form.submit();
        }

        function handleSearchButtonClick() {
            if (currentMarker) {
                const lat = currentMarker.getPosition().lat().toFixed(5);
                const lng = currentMarker.getPosition().lng().toFixed(5);
                sendCoordinatesToServer(lat, lng);
            } else {
                console.log('Please place a marker on the map first.');
                alert('กรุณาวางหมุดบนแผนที่ก่อนทำการค้นหา');
            }
        }
        placePicker.addEventListener('gmpx-placechange', () => {
            const place = placePicker.value;

            if (!place.location) {
                window.alert(
                    "No details available for input: '" + place.name + "'"
                );
                infowindow.close();
                marker.position = null;
                return;
            }

            if (place.viewport) {
                map.innerMap.fitBounds(place.viewport);
            } else {
                map.center = place.location;
                map.zoom = 17;
            }
        });

    }

    document.addEventListener('DOMContentLoaded', init);
</script>
<script type="module" src="https://unpkg.com/@googlemaps/extended-component-library@0.6"></script>
<gmpx-api-loader key="AIzaSyCOPsuUPXxru7LpotKKc3i2Ahfy21l7s04" solution-channel="GMP_GE_mapsandplacesautocomplete_v1"></gmpx-api-loader>
<main class="container">
    <h1 id="title">ค้นหาสถานที่สำหรับดูคุณภาพอากาศ</h1>
    <div class="map-container">
        <div class="map">
            <div slot="control-block-start-inline-start" class="place-picker-container">
                <gmpx-place-picker placeholder="ใส่ข้อมูลสถานที่"></gmpx-place-picker>
            </div>
            <gmp-map center="40.749933,-73.98633" zoom="13" map-id="DEMO_MAP_ID">
                <gmp-advanced-marker></gmp-advanced-marker>
            </gmp-map>
        </div>
    </div>
</main>
<div class="button-container">
    <button role="button" id="submit" class="button">ค้นหา</button>
</div>
<div class="button-container">
    <button role="button" id="cancel" class="button" onclick="window.location.href='/tourist'">ยกเลิก</button>
</div>
@endsection
