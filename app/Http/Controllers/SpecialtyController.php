<?php

namespace App\Http\Controllers;

use App\Models\Specialty;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SpecialtyController extends Controller
{
    public function index()
    {
        $specialties = Specialty::withCount('dentists')
            ->orderBy('name')
            ->get();

        return view('specialties.index', compact('specialties'));
    }

    public function create()
    {
        return view('specialties.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:80',
                Rule::unique('specialties', 'name'),
            ],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        Specialty::create($validated);

        return redirect()
            ->route('specialties.index')
            ->with('success', 'Especialidad creada exitosamente.');
    }

    public function edit(Specialty $specialty)
    {
        return view('specialties.edit', compact('specialty'));
    }

    public function update(Request $request, Specialty $specialty)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:80',
                Rule::unique('specialties', 'name')
                    ->ignore($specialty->id),
            ],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $specialty->update($validated);

        return redirect()
            ->route('specialties.index')
            ->with('success', 'Especialidad actualizada correctamente.');
    }

    public function destroy(Specialty $specialty)
    {
        if ($specialty->dentists()->exists()) {
            return redirect()
                ->route('specialties.index')
                ->with('error', 'No se puede eliminar esta especialidad porque tiene odontólogos asociados.');
        }

        $specialty->delete();

        return redirect()
            ->route('specialties.index')
            ->with('success', 'Especialidad eliminada correctamente.');
    }
}
