@extends('layouts.master')

@section('header')
    @parent
@endsection

@section('content')
    <h1 class="mt-4">Lista de Peliculas</h1>
    <ul>
        <li><a href=/filmout/oldFilms>Pelis antiguas</a></li>
        <li><a href=/filmout/newFilms>Pelis nuevas</a></li>
        <li><a href=/filmout/filmsByYear>Pelis por año</a></li>
        <li><a href=/filmout/filmsByGenre>Pelis por género</a></li>
        <li><a href=/filmout/sortFilms>Pelis ordenadas por año</a></li>
        <li><a href=/filmout/countFilms>Contador de pelis</a></li>
    </ul>

    <h2 class="mt-4">Crear película</h2>

    <!-- Error sent by ValidateUrl middleware or by createFilm -->
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form action="{{ route('createFilm') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="name">Nombre</label>
            <input type="text" class="form-control" id="name" name="name" required>
        </div>
        <div class="form-group">
            <label for="year">Año</label>
            <input type="number" class="form-control" id="year" name="year" required>
        </div>
        <div class="form-group">
            <label for="genre">Género</label>
            <input type="text" class="form-control" id="genre" name="genre" required>
        </div>
        <div class="form-group">
            <label for="country">País</label>
            <input type="text" class="form-control" id="country" name="country" required>
        </div>
        <div class="form-group">
            <label for="duration">Duración (min)</label>
            <input type="number" class="form-control" id="duration" name="duration" required>
        </div>
        <div class="form-group">
            <label for="img_url">URL imagen</label>
            <input type="text" class="form-control" id="img_url" name="img_url" required>
        </div>
        <button type="submit" class="btn btn-primary mb-4">Crear</button>
    </form>
@endsection

@section('footer')
    @parent
@endsection
