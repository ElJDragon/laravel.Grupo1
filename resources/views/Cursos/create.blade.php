@extends('layouts.app')

@section('content')
<h1>Crear Curso</h1>
<form action="{{ route('cursos.store') }}" method="POST" class="form-group">
    @csrf
    <input type="text" name="ID_CUR" placeholder="ID CURSO" required class="form-control"><br>
    <input type="text" name="NOM_CUR" placeholder="NOMBRE DEL CURSO" required class="form-control"><br>

    <button type="submit" class="btn btn-primary">Guardar</button>
</form>

<li>
    <a href="{{ route('cursos.index') }}">Volver</a>
</li>
@endsection
@section('Crud', 'Crear Curso')