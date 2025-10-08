@extends('layouts.app')

@section('content')
    <h1>Editar Estudiante</h1>
    <form action="{{ route('estudiantes.update', $estudiante->CED_CLI) }}" method="POST" class="form-group">
        @csrf
        @method('PUT')
        <label for="CED_CLI">Cédula</label>
        <input type="text" name="CED_CLI" value="{{ $estudiante->CED_CLI }}" required readonly class="form-control"><br>
        <label for="NOM_CLI">Nombre</label>
        <input type="text" name="NOM_CLI" value="{{ $estudiante->NOM_CLI }}" required class="form-control"><br>
        <label for="APE_CLI">Apellido</label>
        <input type="text" name="APE_CLI" value="{{ $estudiante->APE_CLI }}" required class="form-control"><br>
        <label for="COR_CLI">Correo</label>
        <input type="email" name="COR_CLI" value="{{ $estudiante->COR_CLI }}" required class="form-control"><br>
        <label for="DIR_CLI">Dirección</label>
        <input type="text" name="DIR_CLI" value="{{ $estudiante->DIR_CLI }}" class="form-control"><br>
        <label for="NUM_CLI">Teléfono</label>
        <input type="text" name="NUM_CLI" value="{{ $estudiante->NUM_CLI }}" class="form-control"><br>
        <input type="date" name="FECHA_REGISTRO" value="{{ $estudiante->FECHA_REGISTRO }}" class="form-control"><br>
        <button type="submit" class="btn btn-primary">Actualizar</button>
    </form>
@endsection
@section('Crud', 'Editar Estudiante')