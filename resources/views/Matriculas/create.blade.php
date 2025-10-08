@extends('layouts.app')
@section('content')
<h1>Crear Matrícula</h1>
<form action="{{ route('matriculas.store') }}" method="POST" class="form-group">
    @csrf
    
    <select name="CED_CLI" id="CED_CLI" class="form-control"
        onchange="console.log('Selected student ID:', this.value);">
        <option value="" disabled selected>Seleccione un Estudiante</option>
        @foreach($estudiantes as $estudiante)
            <option value="{{ $estudiante->CED_CLI }}">{{ $estudiante->NOM_CLI }} {{ $estudiante->APE_CLI }}</option>
        @endforeach
    </select><br>
    <select name="ID_CUR" id="ID_CUR" class="form-control"
        onchange="console.log('Selected course ID:', this.value);">
        <option value="" disabled selected>Seleccione un Curso</option>
        @foreach($cursos as $curso)
            <option value="{{ $curso->ID_CUR }}">{{ $curso->NOM_CUR }}</option>
        @endforeach
    </select><br>
    <button type="submit" class="btn btn-primary">Guardar</button>
</form>
<li>
    <a href="{{ route('matriculas.index') }}">Volver</a>
</li>
@endsection
@section('Crud', 'Crear Matrícula')
