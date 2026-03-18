@extends('superheroes.layout')
@section('content')
<h1>Editar Superhéroe</h1>
<form action="{{ route('superheroes.update', $superhero->id) }}" method="POST">
    @csrf @method('PUT')
    <div class="form-group">
        <label>Nombre Real</label>
        <input type="text" name="real_name" value="{{ $superhero->real_name }}" class="form-control" required>
    </div>
    <div class="form-group">
        <label>Nombre de Héroe</label>
        <input type="text" name="hero_name" value="{{ $superhero->hero_name }}" class="form-control" required>
    </div>
    <div class="form-group">
        <label>URL de la Foto</label>
        <input type="url" name="photo_url" value="{{ $superhero->photo_url }}" class="form-control" required>
    </div>
    <div class="form-group">
        <label>Información Adicional</label>
        <textarea name="additional_info" class="form-control" rows="3">{{ $superhero->additional_info }}</textarea>
    </div>
    <button class="btn btn-warning">Actualizar</button>
    <a href="{{ route('superheroes.index') }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection