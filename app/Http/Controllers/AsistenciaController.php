<?php

namespace App\Http\Controllers;

use App\Models\Asistencia;
use App\Models\Socio;
use App\Models\Clase;
use App\Models\Inscripcion;
use Illuminate\Http\Request;

class AsistenciaController extends Controller
{
    public function index()
    {
        $asistencias = Asistencia::with(['socio', 'clase'])->get();

        return view('asistencias.index', compact('asistencias'));
    }

    public function create()
    {
        $socios = Socio::all();
        $clases = Clase::all();

        return view('asistencias.create', compact('socios', 'clases'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'socio_id' => 'required|exists:socios,id',
            'clase_id' => 'required|exists:clases,id',
            'hora_entrada' => 'required|date',
            'hora_salida' => 'nullable|date|after:hora_entrada',
        ]);

        $inscripcion = Inscripcion::where('socio_id', $request->socio_id)
            ->where('estado', 'activa')
            ->whereDate('fecha_vencimiento', '>=', now())
            ->exists();

        if (!$inscripcion) {
            return redirect()->back()
                ->with('error', 'El socio no tiene membresía vigente')
                ->withInput();
        }

        Asistencia::create($request->all());

        return redirect()->route('asistencias.index')
            ->with('success', 'Asistencia registrada correctamente');
    }

    public function edit(Asistencia $asistencia)
    {
        $socios = Socio::all();
        $clases = Clase::all();

        return view('asistencias.edit', compact('asistencia', 'socios', 'clases'));
    }

    public function update(Request $request, Asistencia $asistencia)
    {
        $request->validate([
            'socio_id' => 'required|exists:socios,id',
            'clase_id' => 'required|exists:clases,id',
            'hora_entrada' => 'required|date',
            'hora_salida' => 'nullable|date|after:hora_entrada',
        ]);

        $asistencia->update($request->all());

        return redirect()->route('asistencias.index')
            ->with('success', 'Asistencia actualizada correctamente');
    }

    public function destroy(Asistencia $asistencia)
    {
        $asistencia->delete();

        return redirect()->route('asistencias.index')
            ->with('success', 'Asistencia eliminada correctamente');
    }
}