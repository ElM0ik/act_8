@extends('superheroes.layout')
@section('content')
<h1>{{ $superhero->hero_name }}</h1>
<img src="{{ $superhero->photo_url }}" width="200" class="mb-3 rounded">
<p><strong>Nombre Real:</strong> {{ $superhero->real_name }}</p>
<p><strong>Información:</strong> {{ $superhero->additional_info }}</p>
<a href="{{ route('superheroes.index') }}" class="btn btn-secondary">← Volver</a>
<a href="{{ route('superheroes.edit', $superhero->id) }}" class="btn btn-warning">Editar</a>
@endsection