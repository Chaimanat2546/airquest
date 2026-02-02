@extends('layouts.layout')

@section('title')
Checkpoint Details | AirQuest
@endsection

@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/result.css') }}">
<div class="details">
    <div class="checkpoint-details">
        @php
            $path = $latestData->ld_image_path ?? 'none';
        @endphp
        @if( $path != 'none')
        <img id="image" src="{{ asset($latestData->ld_image_path ?? 'path/to/default/image.jpg') }}" alt="Checkpoint Image" class="checkpoint-image">
        @else
        <p>ไม่มีข้อมูลในบันทึก</p>
        @endif
        @if( $path != 'none')
        <div class="details-container">
            @if($latestData)
                <p id="aqi-valua"><strong>ค่า AQI ล่าสุด : {{ $latestData->ld_aqi_value }}</strong></p>
            @else
                <p>ไม่มีข้อมูล AQI ล่าสุด</p>
            @endif
        </div>
    </div>
    <div class="date-inputs">
        <h1 id="title">กรุณาเลือกระยะเวลาที่ต้องการ</h1>
        <div class="date">
            <label for="start-date">วันที่เริ่มต้น :</label>
            <input type="date" id="start-date" name="start_date">
        </div>
        <div class="date">
            <label for="end-date">วันที่สิ้นสุด :</label>
            <input type="date" id="end-date" name="end_date">
        </div>
        @endif
    </div>
    <div class="buttons">

        <button class="button" id="showMoreData">แสดงข้อมูลของจุดเช็คอิน</button>
        <button class="button" id="downloadAllData">บันทึกข้อมูลทั้งหมด</button>
        <button class="button" id="showChart">ดูข้อมูลเชิงสถิติ</button>

        <button class="button" onclick="window.location.href='{{ url()->previous() }}'">ย้อนกลับ</button>
    </div>
</div>



<!-- sssssssssssssssssssssssssssssssssssssssssssssssssssssssssss -->

<script>
document.addEventListener('DOMContentLoaded', function() {
    const startDateInput = document.getElementById('start-date');
    const endDateInput = document.getElementById('end-date');

    // กำหนดวันที่สูงสุดเป็นวันปัจจุบัน
    const today = new Date().toISOString().split('T')[0];
    startDateInput.max = today;
    endDateInput.max = today;

    // อัพเดทค่า min ของ end date เมื่อ start date เปลี่ยน
    startDateInput.addEventListener('change', function() {
        endDateInput.min = this.value;
        if (endDateInput.value && endDateInput.value < this.value) {
            endDateInput.value = this.value;
        }
    });

    // อัพเดทค่า max ของ start date เมื่อ end date เปลี่ยน
    endDateInput.addEventListener('change', function() {
        startDateInput.max = this.value;
        if (startDateInput.value && startDateInput.value > this.value) {
            startDateInput.value = this.value;
        }
    });
    const showMoreDataButton = document.getElementById('showMoreData');
    showMoreDataButton.addEventListener('click', function() {
        const startDate = document.getElementById('start-date').value;
        let endDate = document.getElementById('end-date').value;

        if (startDate && endDate) {
            // เพิ่มวันที่สิ้นสุดขึ้น 1 วัน
            let endDateObj = new Date(endDate);
            endDateObj.setDate(endDateObj.getDate() + 1);

            // แปลงกลับเป็นรูปแบบ YYYY-MM-DD
            const adjustedEndDate = endDateObj.toISOString().split('T')[0];

            const checkpointId = '{{ $checkpoint->cl_id }}';
            window.location.href = `/inspect/${checkpointId}?start_date=${startDate}&end_date=${adjustedEndDate}`;
        } else {
            alert('กรุณาเลือกวันที่เริ่มต้นและวันที่สิ้นสุด');
        }
    });
    const downloadAllDataButton = document.getElementById('downloadAllData');
    downloadAllDataButton.addEventListener('click', function() {
        const startDate = document.getElementById('start-date').value;
        let endDate = document.getElementById('end-date').value;

        if (startDate && endDate) {
            // เพิ่มวันที่สิ้นสุดขึ้น 1 วัน
            let endDateObj = new Date(endDate);
            endDateObj.setDate(endDateObj.getDate() + 1);

            // แปลงกลับเป็นรูปแบบ YYYY-MM-DD
            const adjustedEndDate = endDateObj.toISOString().split('T')[0];

            const checkpointId = '{{ $checkpoint->cl_id }}';
            window.location.href = `/inspect/download/${checkpointId}?start_date=${startDate}&end_date=${adjustedEndDate}`;
        } else {
            alert('กรุณาเลือกวันที่เริ่มต้นและวันที่สิ้นสุด');
        }
    });
    const showChartButton = document.getElementById('showChart');
    showChartButton.addEventListener('click', function() {
        const startDate = document.getElementById('start-date').value;
        let endDate = document.getElementById('end-date').value;

        if (startDate && endDate) {
            let endDateObj = new Date(endDate);
            endDateObj.setDate(endDateObj.getDate());

            // แปลงกลับเป็นรูปแบบ YYYY-MM-DD
            const adjustedEndDate = endDateObj.toISOString().split('T')[0];

            const checkpointId = '{{ $checkpoint->cl_id }}';
            window.location.href = `/inspect/chart/${checkpointId}?start_date=${startDate}&end_date=${adjustedEndDate}`;
        } else {
            alert('กรุณาเลือกวันที่เริ่มต้นและวันที่สิ้นสุด');
        }
    });
});
</script>
@endsection
