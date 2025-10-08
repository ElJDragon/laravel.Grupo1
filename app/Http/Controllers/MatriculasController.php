<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Matriculas;
use App\Models\Estudiante;
use App\Models\Cursos;

class MatriculasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $matriculas = Matriculas::all();
        return view('Matriculas.index', compact('matriculas'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $estudiantes = Estudiante::all();
        $cursos = Cursos::all();
        return view('Matriculas.create', compact('estudiantes', 'cursos'));

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $matricula = new Matriculas();
        $matricula->CED_CLI = $request->input('CED_CLI');
        $matricula->ID_CUR = $request->input('ID_CUR');
        $matricula->save();
        return redirect()->route('matriculas.index')->with('success', 'Matrícula creada correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $matricula = Matriculas::findOrFail($id);
        return view('Matriculas.show', compact('matricula'));

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $matricula = Matriculas::findOrFail($id);
        return view('Matriculas.edit', compact('matricula'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $matricula = Matriculas::findOrFail($id);
        $matricula->CED_CLI = $request->input('CED_CLI');
        $matricula->ID_CUR = $request->input('ID_CUR');
        $matricula->save();
        return redirect()->route('matriculas.index')->with('success', 'Matrícula actualizada correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $matricula = Matriculas::findOrFail($id);
        $matricula->delete();
        return redirect()->route('matriculas.index')->with('success', 'Matrícula eliminada correctamente.');
    }
}
