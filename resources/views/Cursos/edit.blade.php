@extends('layouts.app')

@section('content')
<h1>Editar Curso</h1>
<form action="{{ route('cursos.update', $curso->ID_CUR) }}" method="POST" class="form-group">
    @csrf
    @method('PUT')
    <input type="text" name="ID_CUR" value="{{ $curso->ID_CUR }}" required class="form-control"><br>
    <input type="text" name="NOM_CUR" value="{{ $curso->NOM_CUR }}" required class="form-control"><br>

    <button type="submit" class="btn btn-primary">Guardar</button>
</form>

<li>
    <a href="{{ route('cursos.index') }}">Volver</a>
</li>
@endsection
@section('Crud', 'Editar Curso')