@extends('layouts.app')

@section('content')
<h1>Crear Estudiante</h1>
<form action="{{ route('estudiantes.store') }}" method="POST" class="form-group">
    @csrf
    <input type="number" name="CED_CLI" placeholder="Cédula" required class="form-control"><br>
    <input type="text" name="NOM_CLI" placeholder="Nombre" required class="form-control"><br>
    <input type="text" name="APE_CLI" placeholder="Apellido" required class="form-control"><br>
    <input type="email" name="COR_CLI" placeholder="Correo" required class="form-control"><br>
    <input type="text" name="DIR_CLI" placeholder="Dirección" class="form-control"><br>
    <input type="date" name="FECHA_REGISTRO" class="form-control"><br>
    <button type="submit" class="btn btn-primary">Guardar</button>
</form>

<li>
    <a href="{{ route('estudiantes.index') }}">Volver</a>
</li>
@endsection
@section('Crud', 'Crear Estudiante')