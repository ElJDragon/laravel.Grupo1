@extends('layouts.app')
@section('content')
<h1>Matriculas</h1>
<a href="{{ route('matriculas.create') }}" class="btn btn-primary mb-3">Crear Nueva Matrícula</a>
<input type="text" class="form-control mb-3" placeholder="Cedula" id="Buscador" name="Buscador">
<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID Matrícula</th>
            <th>Cédula del Estudiante</th>
            <th>ID del Curso</th>
            <th>Fecha de Matrícula</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($matriculas as $matricula)
        <tr>
            <td>{{ $matricula->ID_MAT }}</td>
            <td>{{ $matricula->CED_CLI }}</td>
            <td>{{ $matricula->ID_CUR }}</td>
            <td>{{ $matricula->FECHA_MAT}}</td>
            <td>
                <a href="{{ route('matriculas.edit', $matricula->ID_MAT) }}" class="btn btn-warning">Editar</a>
                <form action="{{ route('matriculas.destroy', $matricula->ID_MAT) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('¿Estás seguro de que deseas eliminar esta matrícula?')">Eliminar</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>

</table>
<li>
    <a href="{{ route('home') }}">Volver</a>
</li>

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
@section('Crud', 'Matrículas')
