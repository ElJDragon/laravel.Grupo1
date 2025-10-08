@extends('layouts.app')

@section('title', 'Inicio')

@section('content')
    <h1>Sistema matriculas</h1>
    <ul>
        <li>
            <a href="{{ route('estudiantes.index') }}">Ver Estudiantes</a>
        </li>
        <li>
            <a href="{{ route('cursos.index') }}">Ver Cursos</a>
        </li>
    </ul>
    <h2>Matriculas</h2>
    <ul>
        <li>
            <a href="{{ route('matriculas.index') }}">Ver Matrículas</a>
        </li>
    </ul>
@endsection