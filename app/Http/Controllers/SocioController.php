<?php

namespace App\Http\Controllers;

use App\Models\Socio;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SocioController extends Controller
{
    public function index()
    {
        $socios = Socio::all();
        return view('socios.index', compact('socios'));
    }

    public function create()
    {
        return view('socios.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'documento' => 'required|unique:socios',
            'email' => 'required|email|unique:socios',
            'telefono' => 'required',
            'fecha_nacimiento' => 'required|date',
            'fecha_alta' => 'required|date',
            'activo' => 'sometimes|in:0,1',
        ]);

        Socio::create([
            'nombre' => $request->nombre,
            'documento' => $request->documento,
            'email' => $request->email,
            'telefono' => $request->telefono,
            'fecha_nacimiento' => $request->fecha_nacimiento,
            'fecha_alta' => $request->fecha_alta,
            'activo' => $request->activo,
        ]);

        return redirect()->route('socios.index')
            ->with('success', 'Socio creado correctamente');
    }

    public function edit(Socio $socio)
    {
        return view('socios.edit', compact('socio'));
    }

    public function update(Request $request, Socio $socio)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'documento' => [
                'required',
                Rule::unique('socios')->ignore($socio->id),
            ],
            'email' => [
                'required',
                'email',
                Rule::unique('socios')->ignore($socio->id),
            ],
            'telefono' => 'required',
            'fecha_nacimiento' => 'required|date',
            'fecha_alta' => 'required|date',
            'activo' => 'sometimes|in:0,1',
        ]);

        $socio->update([
            'nombre' => $request->nombre,
            'documento' => $request->documento,
            'email' => $request->email,
            'telefono' => $request->telefono,
            'fecha_nacimiento' => $request->fecha_nacimiento,
            'fecha_alta' => $request->fecha_alta,
            'activo' => $request->activo,
        ]);

        return redirect()->route('socios.index')
            ->with('success', 'Socio actualizado correctamente');
    }

    public function destroy(Socio $socio)
    {
        $socio->delete();
        return redirect()->route('socios.index')
            ->with('success', 'Socio eliminado correctamente');
    }
}