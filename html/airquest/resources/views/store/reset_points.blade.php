@extends('layouts.layout')

@section('content')
<div class="frame-reset">
    

    <form action="{{ route('reset', ['id' => $user->u_id]) }}" method="POST">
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