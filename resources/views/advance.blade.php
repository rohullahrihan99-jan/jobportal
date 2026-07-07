@extends('layouts.app')




@section('content')


<h1 style="border:2px solid red" >this is a  advance page </h1>
@if (count($people) > 0)
@foreach ($people as $porsen)
<li>{{ $porsen }}</li>
    
@endforeach

    
@endif




@endsection