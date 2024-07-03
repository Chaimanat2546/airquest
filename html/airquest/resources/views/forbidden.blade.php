@extends('layouts.layout')
@section('title')
403 FORBIDDEN | Air Quest
@endsection
@section('content')
<h1>403</h1>
<h2>Forbidden</h2>
<h3>You don't have permission to go to this page</h3>
<a href="{{url('airquest/role-checker')}}" class="btn-next btn-history" style="text-decoration: none;" >BACK</a>
@endsection
