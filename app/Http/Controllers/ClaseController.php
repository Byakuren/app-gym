<?php

namespace App\Http\Controllers;

use App\Models\Clase;
use App\Models\Instructor;
use Illuminate\Http\Request;

class ClaseController extends Controller
{
    public function index()
    {
        $clases = Clase::with('instructor')->get();
        return view('clases.index', compact('clases'));
    }

    public function create()
    {
        $instructores = Instructor::all();
        return view('clases.create', compact('instructores'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'tipo' => 'required|string|max:255',
            'instructor_id' => 'required|exists:instructores,id',
            'dias' => 'required|array|min:1',
            'dias.*' => 'in:Lunes,Martes,Miércoles,Jueves,Viernes,Sábado,Domingo',
            'horario' => 'required|date_format:H:i',
            'cupo_maximo' => 'required|integer|min:1',
        ]);

        $diasHorario = implode(', ', $request->dias) . ' - ' . $request->horario;

        Clase::create([
            'nombre' => $request->nombre,
            'tipo' => $request->tipo,
            'instructor_id' => $request->instructor_id,
            'dias_horario' => $diasHorario,
            'cupo_maximo' => $request->cupo_maximo,
        ]);

        return redirect()->route('clases.index')
            ->with('success', 'Clase creada correctamente');
    }

    public function edit(Clase $clase)
    {
        $instructores = Instructor::all();
        return view('clases.edit', compact('clase', 'instructores'));
    }

    public function update(Request $request, Clase $clase)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'tipo' => 'required|string|max:255',
            'instructor_id' => 'required|exists:instructores,id',
            'dias' => 'required|array|min:1',
            'dias.*' => 'in:Lunes,Martes,Miércoles,Jueves,Viernes,Sábado,Domingo',
            'horario' => 'required|date_format:H:i',
            'cupo_maximo' => 'required|integer|min:1',
        ]);

        $diasHorario = implode(', ', $request->dias) . ' - ' . $request->horario;

        $clase->update([
            'nombre' => $request->nombre,
            'tipo' => $request->tipo,
            'instructor_id' => $request->instructor_id,
            'dias_horario' => $diasHorario,
            'cupo_maximo' => $request->cupo_maximo,
        ]);

        return redirect()->route('clases.index')
            ->with('success', 'Clase actualizada correctamente');
    }

    public function destroy(Clase $clase)
    {
        $clase->delete();
        return redirect()->route('clases.index')
            ->with('success', 'Clase eliminada correctamente');
    }
}