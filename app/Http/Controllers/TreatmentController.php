<?php

namespace App\Http\Controllers;

use App\Models\Treatment;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TreatmentController extends Controller
{
    public function index()
    {
        $treatments = Treatment::orderBy('name')->get();

        return view('treatments.index', compact('treatments'));
    }

    public function create()
    {
        return view('treatments.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('treatments', 'name'),
            ],
            'description' => ['nullable', 'string'],
            'base_price' => [
                'required',
                'numeric',
                'min:0',
                'decimal:0,2',
                'max:9999999999.99',
            ],
            'estimated_duration_minutes' => [
                'nullable',
                'integer',
                'min:1',
                'max:65535',
            ],
        ]);

        Treatment::create([
            ...$validated,
            'is_active' => true,
        ]);

        return redirect()
            ->route('treatments.index')
            ->with('success', 'Tratamiento creado exitosamente.');
    }

    public function edit(Treatment $treatment)
    {
        return view('treatments.edit', compact('treatment'));
    }

    public function update(Request $request, Treatment $treatment)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('treatments', 'name')->ignore($treatment->id),
            ],
            'description' => ['nullable', 'string'],
            'base_price' => [
                'required',
                'numeric',
                'min:0',
                'decimal:0,2',
                'max:9999999999.99',
            ],
            'estimated_duration_minutes' => [
                'nullable',
                'integer',
                'min:1',
                'max:65535',
            ],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $treatment->update([
            ...$validated,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('treatments.index')
            ->with('success', 'Tratamiento actualizado correctamente.');
    }

    public function destroy(Treatment $treatment)
    {
        $treatment->update(['is_active' => false]);

        return redirect()
            ->route('treatments.index')
            ->with('success', 'Tratamiento desactivado correctamente. El historial se conserva.');
    }
}
