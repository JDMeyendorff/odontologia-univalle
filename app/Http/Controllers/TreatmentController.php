<?php

namespace App\Http\Controllers;

use App\Models\Treatment;
use Illuminate\Http\Request;

class TreatmentController extends Controller
{
    public function index()
    {
        $treatments = Treatment::orderBy('name', 'asc')->get();
        return view('treatments.index', compact('treatments'));
    }

    public function create()
    {
        return view('treatments.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:treatments',
            'description' => 'nullable|string',
            'base_price' => 'required|numeric|min:0',
            'estimated_duration_minutes' => 'nullable|integer|min:1',
        ]);

        $validated['is_active'] = true;
        Treatment::create($validated);

        return redirect()->route('treatments.index')->with('success', 'Tratamiento creado exitosamente.');
    }

    public function edit(Treatment $treatment)
    {
        return view('treatments.edit', compact('treatment'));
    }

    public function update(Request $request, Treatment $treatment)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:treatments,name,' . $treatment->id,
            'description' => 'nullable|string',
            'base_price' => 'required|numeric|min:0',
            'estimated_duration_minutes' => 'nullable|integer|min:1',
            'is_active' => 'boolean'
        ]);

        $treatment->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'base_price' => $validated['base_price'],
            'estimated_duration_minutes' => $validated['estimated_duration_minutes'] ?? null,
            'is_active' => $request->has('is_active') ? true : false,
        ]);

        return redirect()->route('treatments.index')->with('success', 'Tratamiento actualizado.');
    }

    public function destroy(Treatment $treatment)
    {
        $treatment->update(['is_active' => false]);
        return redirect()->route('treatments.index')->with('success', 'Tratamiento desactivado (historial conservado).');
    }
}