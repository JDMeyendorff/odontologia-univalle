<?php

namespace App\Http\Controllers;

use App\Models\Specialty;
use Illuminate\Http\Request;

class SpecialtyController extends Controller
{
    /**
     * Muestra la lista de especialidades.
     */
    public function index()
    {
        $specialties = Specialty::orderBy('name', 'asc')->get();
        return view('specialties.index', compact('specialties'));
    }

    /**
     * Muestra el formulario para crear una nueva especialidad.
     */
    public function create()
    {
        return view('specialties.create');
    }

    /**
     * Guarda una nueva especialidad en la base de datos.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:80|unique:specialties',
            'description' => 'nullable|string|max:255',
        ]);

        Specialty::create($validated);

        return redirect()->route('specialties.index')
            ->with('success', 'Especialidad creada exitosamente.');
    }

    /**
     * Muestra el formulario para editar una especialidad.
     */
    public function edit(Specialty $specialty)
    {
        return view('specialties.edit', compact('specialty'));
    }

    /**
     * Actualiza la especialidad en la base de datos.
     */
    public function update(Request $request, Specialty $specialty)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:80|unique:specialties,name,' . $specialty->id,
            'description' => 'nullable|string|max:255',
        ]);

        $specialty->update($validated);

        return redirect()->route('specialties.index')
            ->with('success', 'Especialidad actualizada correctamente.');
    }

    /**
     * Elimina una especialidad 
     */
    public function destroy(Specialty $specialty)
    {
        try {
            $specialty->delete();
            return redirect()->route('specialties.index')
                ->with('success', 'Especialidad eliminada.');
        } catch (\Exception $e) {
            return redirect()->route('specialties.index')
                ->with('error', 'No se puede eliminar porque tiene odontólogos asociados.');
        }
    }
}