@extends('layouts.layout')

@section('title')
Search Result | AirQuest
@endsection

@section('content')
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<link rel="stylesheet" href="{{ asset('assets/css/search_result.css') }}">
<div class="title" >
    <h1 id="title">ตำแหน่งที่ใกล้ที่สุด</h1>
    <div class="coordinates">
        <p class="coordinates">ละติจูด : {{ $latitude }}</p>
        <p class="coordinates">ลองจิจูด : {{ $longitude }}</p>
    </div>
</div>
<div class="main">
    <div class="main-data">

        @forelse ($nearbyCheckpoints as $checkpoint)
        @php
            $path = $checkpoint->latest_image ?? 'none';
        @endphp
        <div class="data-container" onclick="showCheckpointDetails('{{ $checkpoint->cl_id }}', '{{ $checkpoint->cl_lat }}', '{{ $checkpoint->cl_long }}', '{{ $checkpoint->latest_image }}')">
            @if($path != 'none')
            <img id="photo" src="{{ asset($checkpoint->latest_image) }}" alt="Checkpoint Image">
            @else
            <p>ไม่มีข้อมูลในบันทึก</p>
            @endif
            <div class="text">
                <p id="lat">ละติจูด: {{ $checkpoint->cl_lat }}</p>
                <p id="lon">ลองจิจูด: {{ $checkpoint->cl_long }}</p>
                <p id="distance">ระยะห่าง: {{ number_format($checkpoint->distance, 2) }} กม.</p>
            </div>
        </div>
        @empty
        <div class="text-none">
            <p id="none">ไม่พบจุดตรวจสอบในระยะ 5 กิโลเมตร</p>
        </div>
        @endforelse
    </div>

    <div class="button">
        <button class="back-button" onclick="window.location.href='/search-data'">ย้อนกลับ</button>
    </div>
</div>
<script>
function showCheckpointDetails(checkpointId, lat, lon, imagePath) {
    window.location.href = `/checkpoint-details/${checkpointId}?lat=${lat}&lon=${lon}&image=${imagePath}`;
}
</script>
@endsection
