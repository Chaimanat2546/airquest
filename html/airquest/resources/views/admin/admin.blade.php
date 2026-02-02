@extends('layouts.layout')

@section('content')
<style>
    .div-admin-home {
        margin-top: 50px;
        text-align: center;
    }

    .btn-new-manager,
.btn-manage {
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

.btn-new-manager::after,
.btn-manage::after {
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

.btn-new-manager:hover::after,
.btn-manage:hover::after {
    transform: scale(4);
}

.btn-new-manager:hover,
.btn-manage:hover {
    border-color: #666666;
    background: #292929;
}

.div-admin-home {
    margin-top: 50px;
    text-align: center;
}

.div-admin-home > div {
    margin-bottom: 20px;
}
</style>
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
                            <button class="btn-new-manager" onclick="redirectToManagerRegis()">
                                <i class="fa-solid fa-user" style="color: #ffffff;"></i>
                                &nbsp;
                                <b>ลงทะเบียนผู้จัดการคนใหม่</b>
                            </button>
                        </div>
                        <!-- button Manage manager -->
                        <div>
                            <button class="btn-manage" onclick="redirectToManagerList()">
                                <i class="fa-solid fa-screwdriver-wrench" style="color: #ffffff;"></i>
                                &nbsp;
                                <b>จัดการรายชื่อผู้จัดการ</b>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


@endsection
