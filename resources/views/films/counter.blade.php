@extends('layouts.master')

@section('header')
    @parent
@endsection

@section('content')
<h1>{{$title}}</h1>

<div align="center">
    <p>Hay un total de <strong>{{$count}}</strong> películas.</p>
</div>
@endsection

@section('footer')
    @parent
@endsection
