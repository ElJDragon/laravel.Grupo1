@extends('layouts.app')
@section('content')

<div class="container mt-4">
    <h1>Lista de Estudiantes</h1>
    <a href="{{ route('estudiantes.create') }}" class="btn btn-primary mb-3">Crear Estudiante</a>
    <input type="text" class="form-control mb-3" placeholder="Buscar Estudiante..." id="Buscador" name="Buscador">
    
    <table class="table">
        <thead>
            <tr>
                <th scope="col">Cédula</th>
                <th scope="col">Nombre</th>
                <th scope="col">Apellido</th>
                <th scope="col">Dirección</th>
                <th scope="col">Teléfono</th>
                <th scope="col">Acciones</th>
            </tr>
        </thead>

        <tbody>
            @forelse($estudiantes as $estudiante)
            <tr>
                <td>{{ $estudiante->CED_CLI }}</td>
                <td>{{ $estudiante->NOM_CLI }}</td>
                <td>{{ $estudiante->APE_CLI }}</td>
                <td>{{ $estudiante->DIR_CLI }}</td>
                <td>{{ $estudiante->NUM_CLI }}</td>
                <td>
                    <a href="{{ route('estudiantes.edit', $estudiante->CED_CLI) }}" class="btn btn-sm btn-primary">Editar</a>
                    <form action="{{ route('estudiantes.destroy', $estudiante->CED_CLI) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro de eliminar este estudiante?')">Eliminar</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7">No hay alumnos registrados</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <a href="{{ route('home') }}" class="btn btn-secondary mt-3">Volver</a>
</div>

<script>
document.getElementById('Buscador').addEventListener('keyup', function() {
    let filter = this.value.toUpperCase();
    let rows = document.querySelectorAll('tbody tr');
    
    rows.forEach(row => {
        let text = row.textContent || row.innerText;
        row.style.display = text.toUpperCase().includes(filter) ? '' : 'none';
    });
});
</script>
@endsection
