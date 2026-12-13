<?php

namespace App\Http\Controllers;

use App\Models\Office;
use Illuminate\Http\Request;

class OfficeController extends Controller
{
    public function index()
    {
        $offices = Office::orderBy('number', 'asc')->get();
        return view('offices.index', compact('offices'));
    }

    public function create()
    {
        return view('offices.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'number' => 'required|string|max:20|unique:offices',
            'location' => 'nullable|string|max:120',
        ]);

        $validated['is_active'] = true;
        Office::create($validated);

        return redirect()->route('offices.index')->with('success', 'Consultorio creado exitosamente.');
    }

    public function edit(Office $office)
    {
        return view('offices.edit', compact('office'));
    }

    public function update(Request $request, Office $office)
    {
        $validated = $request->validate([
            'number' => 'required|string|max:20|unique:offices,number,' . $office->id,
            'location' => 'nullable|string|max:120',
            'is_active' => 'boolean'
        ]);

        $office->update([
            'number' => $validated['number'],
            'location' => $validated['location'] ?? null,
            'is_active' => $request->has('is_active') ? true : false,
        ]);

        return redirect()->route('offices.index')->with('success', 'Consultorio actualizado.');
    }

    public function destroy(Office $office)
    {
        $office->update(['is_active' => false]);
        return redirect()->route('offices.index')->with('success', 'Consultorio desactivado (historial conservado).');
    }
}