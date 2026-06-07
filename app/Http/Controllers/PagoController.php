<?php

namespace App\Http\Controllers;

use App\Models\Pago;
use App\Models\Inscripcion;
use Illuminate\Http\Request;

class PagoController extends Controller
{
    public function index()
    {
        $pagos = Pago::with('inscripcion.socio')->get();
        return view('pagos.index', compact('pagos'));
    }

    public function create()
    {
        $inscripciones = Inscripcion::with(['socio', 'membresia'])->get();
        return view('pagos.create', compact('inscripciones'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'inscripcion_id' => 'required|exists:inscripciones,id',
            'fecha_pago' => 'required|date',
            'medio_pago' => 'required|in:efectivo,transferencia,tarjeta',
        ]);

        $inscripcion = Inscripcion::with('membresia')->findOrFail($request->inscripcion_id);
        $monto = $inscripcion->membresia->precio;

        Pago::create([
            'inscripcion_id' => $request->inscripcion_id,
            'monto' => $monto,
            'fecha_pago' => $request->fecha_pago,
            'medio_pago' => $request->medio_pago,
        ]);

        return redirect()->route('pagos.index')
            ->with('success', 'Pago registrado correctamente');
    }

    public function edit(Pago $pago)
    {
        $inscripciones = Inscripcion::with(['socio', 'membresia'])->get();
        return view('pagos.edit', compact('pago', 'inscripciones'));
    }

    public function update(Request $request, Pago $pago)
    {
        $request->validate([
            'inscripcion_id' => 'required|exists:inscripciones,id',
            'fecha_pago' => 'required|date',
            'medio_pago' => 'required|in:efectivo,transferencia,tarjeta',
        ]);

        $inscripcion = Inscripcion::with('membresia')->findOrFail($request->inscripcion_id);
        $monto = $inscripcion->membresia->precio;

        $pago->update([
            'inscripcion_id' => $request->inscripcion_id,
            'monto' => $monto,
            'fecha_pago' => $request->fecha_pago,
            'medio_pago' => $request->medio_pago,
        ]);

        return redirect()->route('pagos.index')
            ->with('success', 'Pago actualizado correctamente');
    }

    public function destroy(Pago $pago)
    {
        $pago->delete();
        return redirect()->route('pagos.index')
            ->with('success', 'Pago eliminado correctamente');
    }
}