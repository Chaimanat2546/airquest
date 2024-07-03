@extends('layouts.layout')

@section('content')
<link rel="stylesheet" href="{{asset('airquest/assets/css/store_list.css')}}">
<div class="store-regis">
    <div class="content-store-list">
        <div class="div-search">
            <form action="{{ url('airquest/manager/store-list/result') }}" method="GET">
                <div class="search-store-name">
                    <input type="text" name="search" placeholder="ค้นหาชื่อร้านค้า.." id="store-search-input" value="{{ request('search') }}">
                    <button type="submit">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </button>
                </div>
            </form>
        </div>
        <div>
            <div class="header-text-store">
                <p><b>ชื่อร้านค้า</b></p>
            </div>
            <div class="scrollbar">
                <div class="store-list">
                    <form action="{{ url('airquest/manager/edit-store/form') }}" method="GET" id="store-select-form" >
                        <input type="hidden" id="selected_store_id" name="store_id">
                        @foreach ($userStore as $store)
                        <div class="store-item" onclick="selectStore(event, '{{ $store->u_id}}')">
                            <label for="store_{{ $store->u_id }}">{{ $store->u_name }}</label>
                        </div>
                        @endforeach
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    function selectStore(event, storeId) {
        event.preventDefault();
        document.getElementById('selected_store_id').value = storeId;
        document.getElementById('store-select-form').submit();
    }
</script>

@endsection
