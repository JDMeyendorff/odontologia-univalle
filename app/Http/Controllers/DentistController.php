<?php

namespace App\Http\Controllers;

use App\Models\Dentist;
use App\Models\Specialty;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class DentistController extends Controller
{
    public function index()
    {
        $dentists = Dentist::with('specialties')
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        return view('dentists.index', compact('dentists'));
    }

    public function create()
    {
        $specialties = Specialty::orderBy('name')->get();

        return view('dentists.create', compact('specialties'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:80'],
            'last_name' => ['required', 'string', 'max:80'],
            'professional_license' => [
                'required',
                'string',
                'max:60',
                Rule::unique('dentists', 'professional_license'),
            ],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'hire_date' => ['nullable', 'date'],
            'specialties' => ['nullable', 'array'],
            'specialties.*' => [
                'required',
                'integer',
                'distinct',
                'exists:specialties,id',
            ],
        ]);

        DB::transaction(function () use ($validated) {
            $specialtyIds = $validated['specialties'] ?? [];

            unset($validated['specialties']);

            $dentist = Dentist::create([
                ...$validated,
                'is_active' => true,
            ]);

            $dentist->specialties()->sync($specialtyIds);
        });

        return redirect()
            ->route('dentists.index')
            ->with('success', 'Odontólogo registrado exitosamente.');
    }

    public function edit(Dentist $dentist)
    {
        $specialties = Specialty::orderBy('name')->get();

        $dentistSpecialties = $dentist->specialties()
            ->pluck('specialties.id')
            ->all();

        return view('dentists.edit', compact(
            'dentist',
            'specialties',
            'dentistSpecialties'
        ));
    }

    public function update(Request $request, Dentist $dentist)
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:80'],
            'last_name' => ['required', 'string', 'max:80'],
            'professional_license' => [
                'required',
                'string',
                'max:60',
                Rule::unique('dentists', 'professional_license')
                    ->ignore($dentist->id),
            ],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'hire_date' => ['nullable', 'date'],
            'is_active' => ['sometimes', 'boolean'],
            'specialties' => ['nullable', 'array'],
            'specialties.*' => [
                'required',
                'integer',
                'distinct',
                'exists:specialties,id',
            ],
        ]);

        $specialtyIds = $validated['specialties'] ?? [];

        unset($validated['specialties']);

        DB::transaction(function () use ($dentist, $validated, $specialtyIds, $request) {
            $dentist->update([
                ...$validated,
                'is_active' => $request->boolean('is_active'),
            ]);

            $dentist->specialties()->sync($specialtyIds);
        });

        return redirect()
            ->route('dentists.index')
            ->with('success', 'Odontólogo actualizado correctamente.');
    }

    public function destroy(Dentist $dentist)
    {
        $dentist->update(['is_active' => false]);

        return redirect()
            ->route('dentists.index')
            ->with('success', 'Odontólogo desactivado correctamente. El historial se conserva.');
    }
}
