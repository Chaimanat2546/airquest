@extends('layouts.layout')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header"></div>
                <div class="card-body">
                    @if (session('status'))
                    <div class="alert alert-success" role="alert">
                        {{ session('status') }}
                    </div>
                    @endif
                    <div class="div-admin-home">
                        <!-- button rg new manager -->
                        <div>
                            <button class="btn-new-manager" onclick="redirectToCreateStore()">
                                <i class="fa-solid fa-store" style="color: #ffffff;"></i>
                                &nbsp;
                                <b>ลงทะเบียนร้านค้าใหม่</b>
                            </button>
                        </div>
                        <div>
                            <button class="btn-new-manager" onclick="redirectToCreateCheckpoint()">
                                <i class="fa-solid fa-location-dot" style="color: #ffffff;"></i>
                                &nbsp;
                                <b>ลงทะเบียนจุดเช็คอินใหม่</b>
                            </button>
                        </div>
                        <!-- button Manage manager -->
                        <div>
                            <button class="btn-manage" onclick="redirectToStoreList()">
                                <i class="fa-solid fa-screwdriver-wrench" style="color: #ffffff;"></i>
                                &nbsp;
                                <b>จัดการรายชื่อร้านค้า</b>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


@endsection
