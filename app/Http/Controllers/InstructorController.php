<?php

namespace App\Http\Controllers;

use App\Models\Instructor;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class InstructorController extends Controller
{
    public function index()
    {
        $instructores = Instructor::all();
        return view('instructores.index', compact('instructores'));
    }

    public function create()
    {
        return view('instructores.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'especialidad' => 'required|string|max:255',
            'email' => 'required|email|unique:instructores',
            'telefono' => 'required|string|max:255',
            'activo' => 'sometimes|in:0,1',
        ]);

        Instructor::create($request->all());

        return redirect()->route('instructores.index')
            ->with('success', 'Instructor creado correctamente');
    }

    public function edit(Instructor $instructor)
    {
        return view('instructores.edit', compact('instructor'));
    }

    public function update(Request $request, Instructor $instructor)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'especialidad' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('instructores')->ignore($instructor->id),
            ],
            'telefono' => 'required|string|max:255',
            'activo' => 'sometimes|in:0,1',
        ]);

        $instructor->update($request->all());

        return redirect()->route('instructores.index')
            ->with('success', 'Instructor actualizado correctamente');
    }

    public function destroy(Instructor $instructor)
    {
        $instructor->delete();
        return redirect()->route('instructores.index')
            ->with('success', 'Instructor eliminado correctamente');
    }
}