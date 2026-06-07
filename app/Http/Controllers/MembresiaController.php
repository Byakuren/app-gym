<?php

namespace App\Http\Controllers;

use App\Models\Membresia;
use Illuminate\Http\Request;

class MembresiaController extends Controller
{
    public function index()
    {
        $membresias = Membresia::all();
        return view('membresias.index', compact('membresias'));
    }

    public function create()
    {
        return view('membresias.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tipo' => 'required|in:mensual,trimestral,anual,clase suelta',
            'precio' => 'required|numeric|min:0',
            'cantidad_clases' => 'nullable|integer|min:0',
        ]);

        Membresia::create($request->all());

        return redirect()->route('membresias.index')
            ->with('success', 'Membresía creada correctamente');
    }

    public function edit(Membresia $membresia)
    {
        return view('membresias.edit', compact('membresia'));
    }

    public function update(Request $request, Membresia $membresia)
    {
        $request->validate([
            'tipo' => 'required|in:mensual,trimestral,anual,clase suelta',
            'precio' => 'required|numeric|min:0',
            'cantidad_clases' => 'nullable|integer|min:0',
        ]);

        $membresia->update($request->all());

        return redirect()->route('membresias.index')
            ->with('success', 'Membresía actualizada correctamente');
    }

    public function destroy(Membresia $membresia)
    {
        $membresia->delete();

        return redirect()->route('membresias.index')
            ->with('success', 'Membresía eliminada correctamente');
    }
}