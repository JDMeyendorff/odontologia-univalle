<?php

namespace App\Http\Controllers;

use App\Models\Office;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OfficeController extends Controller
{
    public function index()
    {
        $offices = Office::orderBy('number')->get();

        return view('offices.index', compact('offices'));
    }

    public function create()
    {
        return view('offices.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'number' => [
                'required',
                'string',
                'max:20',
                Rule::unique('offices', 'number'),
            ],
            'location' => ['nullable', 'string', 'max:120'],
        ]);

        Office::create([
            ...$validated,
            'is_active' => true,
        ]);

        return redirect()
            ->route('offices.index')
            ->with('success', 'Consultorio creado exitosamente.');
    }

    public function edit(Office $office)
    {
        return view('offices.edit', compact('office'));
    }

    public function update(Request $request, Office $office)
    {
        $validated = $request->validate([
            'number' => [
                'required',
                'string',
                'max:20',
                Rule::unique('offices', 'number')->ignore($office->id),
            ],
            'location' => ['nullable', 'string', 'max:120'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $office->update([
            'number' => $validated['number'],
            'location' => $validated['location'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('offices.index')
            ->with('success', 'Consultorio actualizado correctamente.');
    }

    public function destroy(Office $office)
    {
        $office->update(['is_active' => false]);

        return redirect()
            ->route('offices.index')
            ->with('success', 'Consultorio desactivado correctamente. El historial se conserva.');
    }
}
