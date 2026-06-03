<?php

namespace App\Http\Controllers;

use App\Models\AdultoMayor;
use Illuminate\Http\Request;

class AdultosMayoresController extends Controller
{
    public function index()
    {
        $adultos = AdultoMayor::all();

        return view('adultos_mayores.index', compact('adultos'));
    }

    public function create()
    {
        return view('adultos_mayores.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|max:255',
            'edad' => 'required|integer',
            'ciudad' => 'required|max:255',
        ]);

        AdultoMayor::create([
            'nombre' => $request->nombre,
            'edad' => $request->edad,
            'ciudad' => $request->ciudad,
            'historia_corta' => $request->historia_corta,
            'fecha_nacimiento' => $request->fecha_nacimiento,
            'activo' => $request->has('activo')
        ]);

        return redirect()
            ->route('adultos-mayores.index')
            ->with('success', 'Adulto mayor creado correctamente');
    }

    public function show(AdultoMayor $adultos_mayore)
    {
        return view('adultos_mayores.show', compact('adultos_mayore'));
    }

    public function edit(AdultoMayor $adultos_mayore)
    {
        return view('adultos_mayores.edit', compact('adultos_mayore'));
    }

    public function update(Request $request, AdultoMayor $adultos_mayore)
    {
        $request->validate([
            'nombre' => 'required|max:255',
            'edad' => 'required|integer',
            'ciudad' => 'required|max:255',
        ]);

        $adultos_mayore->update([
            'nombre' => $request->nombre,
            'edad' => $request->edad,
            'ciudad' => $request->ciudad,
            'historia_corta' => $request->historia_corta,
            'fecha_nacimiento' => $request->fecha_nacimiento,
            'activo' => $request->has('activo')
        ]);

        return redirect()
            ->route('adultos-mayores.index')
            ->with('success', 'Registro actualizado correctamente');
    }

    public function destroy(AdultoMayor $adultos_mayore)
    {
        $adultos_mayore->delete();

        return redirect()
            ->route('adultos-mayores.index')
            ->with('success', 'Registro eliminado correctamente');
    }
}