@extends('superheroes.layout')
@section('content')
<h1>Registrar Superhéroe</h1>
<form action="{{ route('superheroes.store') }}" method="POST">
    @csrf
    <div class="form-group">
        <label>Nombre Real</label>
        <input type="text" name="real_name" class="form-control" required>
    </div>
    <div class="form-group">
        <label>Nombre de Héroe</label>
        <input type="text" name="hero_name" class="form-control" required>
    </div>
    <div class="form-group">
        <label>URL de la Foto</label>
        <input type="url" name="photo_url" class="form-control" required>
    </div>
    <div class="form-group">
        <label>Información Adicional</label>
        <textarea name="additional_info" class="form-control" rows="3"></textarea>
    </div>
    <button class="btn btn-success">Guardar</button>
    <a href="{{ route('superheroes.index') }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection