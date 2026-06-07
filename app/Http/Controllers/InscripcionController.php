<?php

namespace App\Http\Controllers;

use App\Models\Inscripcion;
use App\Models\Socio;
use App\Models\Membresia;
use Illuminate\Http\Request;

class InscripcionController extends Controller
{
    public function index()
    {
        $inscripciones = Inscripcion::with(['socio', 'membresia'])->get();
        return view('inscripciones.index', compact('inscripciones'));
    }

    public function create()
    {
        $socios = Socio::all();
        $membresias = Membresia::all();
        return view('inscripciones.create', compact('socios', 'membresias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'socio_id' => 'required|exists:socios,id',
            'membresia_id' => 'required|exists:membresias,id',
            'fecha_inicio' => 'required|date',
            'fecha_vencimiento' => 'required|date|after:fecha_inicio',
            'estado' => 'required|in:activa,vencida,cancelada',
        ]);

        $existe = Inscripcion::where('socio_id', $request->socio_id)
            ->where('estado', 'activa')
            ->exists();

        if ($existe) {
            return redirect()->back()
                ->with('error', 'El socio ya tiene una inscripción activa')
                ->withInput();
        }

        Inscripcion::create($request->all());

        return redirect()->route('inscripciones.index')
            ->with('success', 'Inscripción creada correctamente');
    }

    public function edit(Inscripcion $inscripcion)
    {
        $socios = Socio::all();
        $membresias = Membresia::all();
        return view('inscripciones.edit', compact('inscripcion', 'socios', 'membresias'));
    }

    public function update(Request $request, Inscripcion $inscripcion)
    {
        $request->validate([
            'socio_id' => 'required|exists:socios,id',
            'membresia_id' => 'required|exists:membresias,id',
            'fecha_inicio' => 'required|date',
            'fecha_vencimiento' => 'required|date|after:fecha_inicio',
            'estado' => 'required|in:activa,vencida,cancelada',
        ]);

        $inscripcion->update($request->all());

        return redirect()->route('inscripciones.index')
            ->with('success', 'Inscripción actualizada correctamente');
    }

    public function destroy(Inscripcion $inscripcion)
    {
        $inscripcion->delete();

        return redirect()->route('inscripciones.index')
            ->with('success', 'Inscripción eliminada correctamente');
    }
}