@extends('superheroes.layout')
@section('content')
<h1>🦸 Lista de Superhéroes</h1>
<a href="{{ route('superheroes.create') }}" class="btn btn-primary mb-3">+ Nuevo Superhéroe</a>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Foto</th><th>Nombre Héroe</th><th>Nombre Real</th><th>Acciones</th>
        </tr>
    </thead>
    <tbody>
    @foreach($superheroes as $hero)
        <tr>
            <td><img src="{{ $hero->photo_url }}" width="60" height="60" style="object-fit:cover;border-radius:50%"></td>
            <td>{{ $hero->hero_name }}</td>
            <td>{{ $hero->real_name }}</td>
            <td>
                <a href="{{ route('superheroes.show', $hero->id) }}" class="btn btn-info btn-sm">Ver</a>
                <a href="{{ route('superheroes.edit', $hero->id) }}" class="btn btn-warning btn-sm">Editar</a>
                <form action="{{ route('superheroes.destroy', $hero->id) }}" method="POST" style="display:inline">
                    @csrf @method('DELETE')
                    <button onclick="return confirm('¿Eliminar?')" class="btn btn-danger btn-sm">Eliminar</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
@endsection