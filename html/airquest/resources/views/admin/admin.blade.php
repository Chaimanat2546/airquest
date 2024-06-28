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
