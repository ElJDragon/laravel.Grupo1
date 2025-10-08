<?php

namespace App\Http\Controllers;

use App\Models\Estudiante;
use Illuminate\Http\Request;

class EstudianteController extends Controller
{
    // Mostrar lista
    public function index()
    {
        $estudiantes = Estudiante::all();
        return view('estudiantes.index', compact('estudiantes'));
    }

    // Mostrar formulario de creación
    public function create()
    {
        return view('estudiantes.create');
    }

    // Guardar en la BD
    public function store(Request $request)
    {
        $request->validate([
            'CED_CLI' => 'required|unique:estudiantes,CED_CLI', 
            'NOM_CLI' => 'required',
            'APE_CLI' => 'required',
            'COR_CLI' => 'required|email|unique:estudiantes,COR_CLI',
            'DIR_CLI' => 'nullable|string|max:200',
            'NUM_CLI' => 'nullable|string|max:20',
            'FECHA_REGISTRO' => 'nullable|date',
        ]);

        // Checkbox ACTIVO puede no venir en el request si está desmarcado
        $data = $request->all();
        $data['ACTIVO'] = $request->has('ACTIVO') ? 1 : 0;

        Estudiante::create($data);

        return redirect()->route('estudiantes.index')
                         ->with('success', 'Estudiante creado correctamente.');
    }

    // Mostrar formulario de edición
    public function edit($CED_CLI)
    {
        $estudiante = Estudiante::findOrFail($CED_CLI);
        return view('estudiantes.edit', compact('estudiante'));
    }

    // Actualizar en la BD
    public function update(Request $request, $CED_CLI)
    {
        $estudiante = Estudiante::findOrFail($CED_CLI);

        $request->validate([
            'NOM_CLI' => 'required',
            'APE_CLI' => 'required',
            'COR_CLI' => "required|email|unique:estudiantes,COR_CLI,$CED_CLI,CED_CLI",
            'DIR_CLI' => 'nullable|string|max:200',
            'NUM_CLI' => 'nullable|string|max:20',
            'FECHA_REGISTRO' => 'nullable|date',
        ]);

        $data = $request->all();
        $data['ACTIVO'] = $request->has('ACTIVO') ? 1 : 0;

        $estudiante->update($data);

        

        return redirect()->route('estudiantes.index')
                         ->with('success', 'Estudiante actualizado correctamente.');
    }

    // Eliminar
    public function destroy($CED_CLI)
    {
        $estudiante = Estudiante::findOrFail($CED_CLI);
        $estudiante->delete();

        return redirect()->route('estudiantes.index')
                         ->with('success', 'Estudiante eliminado correctamente.');
    }
}