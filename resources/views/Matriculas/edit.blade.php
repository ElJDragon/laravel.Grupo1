@extends('layouts.app')
@section('content')
<h1>Editar Matrícula</h1>
<form action="{{ route('matriculas.update', $matricula->ID_MAT) }}" method="POST" class="form-group">
    @csrf
    @method('PUT')
    <input type="text" name="ID_MAT" value="{{ $matricula->ID_MAT }}" required class="form-control" readonly><br>
    <input type="text" name="CED_CLI" value="{{ $matricula->CED_CLI }}" required class="form-control"><br>
    <input type="text" name="ID_CUR" value="{{ $matricula->ID_CUR }}" required class="form-control"><br>
    <button type="submit" class="btn btn-primary">Guardar</button>
</form>
<li>
    <a href="{{ route('matriculas.index') }}">Volver</a>
</li>
@endsection
@section('Crud', 'Editar Matrícula')
