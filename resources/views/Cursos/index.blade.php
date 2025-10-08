
@extends('layouts.app')
@section('content')

<div class="container mt-4">

    <h1>Lista de Cursos</h1>
    <a href="{{ route('cursos.create') }}" class="btn btn-primary mb-3">Crear Curso</a>
    <table class="table">
        <thead>
            <th scope="col">ID Curso</th>
            <th scope="col">Nombre del curso</th>
        </thead>

        <tbody>
            @forelse($cursos as $curso)
            <tr>
                <td scope="row">{{ $curso->ID_CUR }}</td>
                <td scope="row">{{ $curso->NOM_CUR }}</td>
                <td scope="row">
                    <a href="{{ route('cursos.edit', $curso->ID_CUR) }}" class="btn btn-sm btn-primary">Editar</a>
                    <form action="{{ route('cursos.destroy', $curso->ID_CUR) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro de eliminar este curso?')">Eliminar</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5">No hay cursos registrados</td>
            </tr>
            @endforelse
        </tbody>
    </table>
            <li>
            <a href="{{ route('home') }}">Volver</a>
        </li>
</div>
@endsection