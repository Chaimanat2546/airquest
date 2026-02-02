@extends('layouts.layout')
@section('title')
Redeemed List | AirQuest
@endsection
@section('content')
<style>
    .main-content {
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
    }
.display{
    width: 80%;
    height: 550px;
    background-color: #F9F9F9;
    text-align: center;
    border-radius: 10px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.12), 0 1px 2px rgba(0, 0, 0, 0.24);

}
.mess-store-page{
    display: flex;
    justify-content: left;
    align-items: center;
    margin: 3%;
    font-size: .8em;
    margin-top: 2rem;
}
.list-name{
    width: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    margin-top: 3%;
}
.div-redeemed {
    width: 80%;
    max-height: 450px;
    overflow-y: auto;
    margin-top: 20px;
    padding: 10px;
    background-color: #ffffff;
    border-radius: 8px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.12), 0 1px 2px rgba(0, 0, 0, 0.24);
}

.div-redeemed::-webkit-scrollbar {
    width: 8px;
}

.div-redeemed::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 4px;
}

.div-redeemed::-webkit-scrollbar-thumb {
    background: #888;
    border-radius: 4px;
}

.div-redeemed::-webkit-scrollbar-thumb:hover {
    background: #555;
}

.div-redeemed p {
    padding: 10px;
    border-bottom: 1px solid #e0e0e0;
    margin: 0;
    text-align: left;
    font-size: 0.9em;
    color: #333;
}

.div-redeemed p:last-child {
    border-bottom: none;
}
.back-button {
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
    margin-top: 20px;
  }
  .back-button::after {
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

  .back-button:hover::after {
    transform: scale(4);
  }

  .back-button:hover {
    border-color: #666666;
    background: #292929;
  }
</style>
<!-- content -->
 <div class="main-content">
    <div class="mess-store-page">
        <p><i class="fa-solid fa-shop"></i>&nbsp;</p>
        <p> {{ Auth::user()->u_name }}</p>
    </div>
 <div class="display">
    <div class="list-name">
        <div class="header-redeem">
            <p><b>ประวัติการแลกคะแนน</b></p>
        </div>
        <div class="div-redeemed">
            <div class="scrollbar">
                <div class="redeem-table">
                    <table>
                        <tbody>
                            @foreach ($redeemedList as $redeem)
                            <p>{{ $redeem->user->u_name }} เมื่อ {{ $redeem->tr_timestamp }} จำนวน  {{ $redeem->tr_points_redeemed }} คะแนน</p>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>
    <div class="btn-back">
        <!-- button home -->
        <button class="back-button" onclick="window.location.href='/store'">Back</button>

    </div>
 </div>



@endsection
