@extends('layouts.layout')

@section('content')
<div class="frame-reset">


    <form action="{{ url('airquest/manager/edit-store/'. $user->u_id .'/reset-point/process') }}" method="POST">
        @csrf
        @method('PUT')
        <div>
            <p>{{$user->u_points}}</p>
            <input type="text" name="token" class="input-field" placeholder="Enter token" required>
        </div>
        <div>
        </div>
        <button type="submit" onclick="window.history.back()">Reset Points</button>
    </form>
</div>
@endsection
