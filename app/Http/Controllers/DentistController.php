<?php

namespace App\Http\Controllers;

use App\Models\Dentist;
use App\Models\Specialty; 
use Illuminate\Http\Request;

class DentistController extends Controller
{
    /**
     * Muestra la lista de todos los odontólogos.
     */
    public function index()
    {
        
        $dentists = Dentist::with('specialties')->get();
        return view('dentists.index', compact('dentists'));
    }

    /**
     * Muestra el formulario para crear un nuevo odontólogo.
     */
    public function create()
    {
        
        $specialties = Specialty::all();
        return view('dentists.create', compact('specialties'));
    }

    /**
     * Guarda un nuevo odontólogo 
     */
    public function store(Request $request)
    {
        // Validamos que los datos 
        $validated = $request->validate([
            'first_name' => 'required|string|max:80',
            'last_name' => 'required|string|max:80',
            'professional_license' => 'required|string|max:60|unique:dentists',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:150',
            'hire_date' => 'nullable|date',
            'specialties' => 'nullable|array', // El array de especialidades
            'specialties.*' => 'exists:specialties,id'
        ]);

        // Creamos el odontólogo
        $dentist = Dentist::create([
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'professional_license' => $validated['professional_license'],
            'phone' => $validated['phone'] ?? null,
            'email' => $validated['email'] ?? null,
            'hire_date' => $validated['hire_date'] ?? null,
            'is_active' => true, 
        ]);

        // Si el usuario seleccionó especialidades, las guardamos en la tabla pivote
        if (!empty($validated['specialties'])) {
            $dentist->specialties()->attach($validated['specialties']);
        }

        return redirect()->route('dentists.index')
            ->with('success', 'Odontólogo registrado exitosamente.');
    }

    
    public function show(string $id)
    {
        //
    }

    /**
     *  formulario editar un odontólogo.
     */
    public function edit(Dentist $dentist)
    {
        $specialties = Specialty::all();
        
        $dentistSpecialties = $dentist->specialties->pluck('id')->toArray();
        
        return view('dentists.edit', compact('dentist', 'specialties', 'dentistSpecialties'));
    }

    /**
     * Actualizacion datos de odontólogo.
     */
    public function update(Request $request, Dentist $dentist)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:80',
            'last_name' => 'required|string|max:80',
            'professional_license' => 'required|string|max:60|unique:dentists,professional_license,' . $dentist->id,
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:150',
            'hire_date' => 'nullable|date',
            'is_active' => 'boolean',
            'specialties' => 'nullable|array',
            'specialties.*' => 'exists:specialties,id'
        ]);

        // Actualizacion de datos
        $dentist->update([
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'professional_license' => $validated['professional_license'],
            'phone' => $validated['phone'] ?? null,
            'email' => $validated['email'] ?? null,
            'hire_date' => $validated['hire_date'] ?? null,
            'is_active' => $request->has('is_active') ? true : false, // Checkbox
        ]);

        
        $dentist->specialties()->sync($validated['specialties'] ?? []);

        return redirect()->route('dentists.index')
            ->with('success', 'Odontólogo actualizado correctamente.');
    }

    
    public function destroy(Dentist $dentist)
    {
        
        $dentist->update(['is_active' => false]);

        return redirect()->route('dentists.index')
            ->with('success', 'Odontólogo desactivado correctamente (el historial se conserva).');
    }
}