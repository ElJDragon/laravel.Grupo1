<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cursos;

class CursosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cursos = Cursos::all();
        return view('Cursos.index', compact('cursos'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Cursos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $curso = new Cursos();
        $curso->ID_CUR = $request->input('ID_CUR');
        $curso->NOM_CUR = $request->input('NOM_CUR');
        $curso->save();
        return redirect()->route('cursos.index')->with('success', 'Curso creado correctamente.');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $curso = Cursos::findOrFail($id);
        return view('Cursos.show', compact('curso'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $curso = Cursos::findOrFail($id);
        return view('Cursos.edit', compact('curso'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $curso = Cursos::findOrFail($id);
        $curso->NOM_CUR = $request->input('NOM_CUR');
        $curso->save();
        return redirect()->route('cursos.index')->with('success', 'Curso actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $curso = Cursos::findOrFail($id);
        $curso->delete();
        return redirect()->route('cursos.index')->with('success', 'Curso eliminado correctamente.');
    }
}
