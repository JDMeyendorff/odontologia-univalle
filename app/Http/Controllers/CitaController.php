<?php

namespace App\Http\Controllers;

use App\Http\Requests\CancelarCitaRequest;
use App\Http\Requests\ReprogramarCitaRequest;
use App\Http\Requests\StoreCitaRequest;
use App\Models\Cita;
use App\Models\Consultorio;
use App\Models\Estado;
use App\Models\Odontologo;
use App\Models\Paciente;
use App\Models\Tratamiento;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Http\Request;

class CitaController extends Controller
{
    public function index(Request $request): View
{
    $validated = $request->validate([
        'fecha' => ['nullable', 'date'],
        'id_odontologo' => ['nullable', 'integer'],
        'numero_consultorio' => ['nullable', 'integer'],
        'id_estado' => ['nullable', 'integer'],
    ]);

    // Por defecto muestra las citas del día actual; si envían fecha, filtra por esa fecha
    $fechaFiltro = $validated['fecha'] ?? now()->toDateString();

    $citas = Cita::query()
        ->with(['paciente', 'odontologo', 'consultorio', 'estado', 'tratamientos'])
        ->whereDate('fecha', $fechaFiltro)
        ->when(!empty($validated['id_odontologo']), function ($q) use ($validated) {
            $q->where('id_odontologo', (int) $validated['id_odontologo']);
        })
        ->when(!empty($validated['numero_consultorio']), function ($q) use ($validated) {
            $q->where('numero_consultorio', (int) $validated['numero_consultorio']);
        })
        ->when(!empty($validated['id_estado']), function ($q) use ($validated) {
            $q->where('id_estado', (int) $validated['id_estado']);
        })
        ->orderBy('hora', 'asc')
        ->orderByRaw('hora_fin IS NULL, hora_fin ASC')
        ->orderBy('codigo_cita', 'asc')
        ->get();

    return view('citas.index', [
        'citas' => $citas,
        'fechaFiltro' => $fechaFiltro,
        'odontologos' => Odontologo::orderBy('nombre')->get(),
        'consultorios' => Consultorio::orderBy('numero')->get(),
        'estados' => Estado::orderBy('id_estado')->get(),
    ]);
}

    public function create(): View
    {
        return view('citas.create', [
            'pacientes' => Paciente::orderBy('nombre')->get(),
            'odontologos' => Odontologo::orderBy('nombre')->get(),
            'consultorios' => Consultorio::orderBy('numero')->get(),
            'estados' => Estado::orderBy('id_estado')->get(),
            'tratamientos' => Tratamiento::orderBy('nombre')->get(),
        ]);
    }

    public function store(StoreCitaRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        if ($this->hayConflictoHorario(
            $validated['fecha'],
            $validated['hora'],
            $validated['id_odontologo'],
            $validated['numero_consultorio']
        )) {
            return back()
                ->withInput()
                ->withErrors(['hora' => 'Ya existe una cita activa en esa fecha y hora para el odontólogo o consultorio seleccionado.']);
        }

        DB::transaction(function () use ($validated) {
            $costoTotal = $validated['costo_total'] ?? 0;

            if (!empty($validated['tratamientos']) && !isset($validated['costo_total'])) {
                $ids = collect($validated['tratamientos'])->pluck('id_tratamiento');
                $costoTotal = Tratamiento::whereIn('id_tratamiento', $ids)->sum('costo');
            }

        $cita = Cita::create([
            'codigo_cita' => $codigoCita,
            'fecha' => $validated['fecha'],
            'hora' => $validated['hora'],
            'costo_total' => $costoTotal,
            'id_paciente' => $validated['id_paciente'],
            'id_odontologo' => $validated['id_odontologo'],
            'numero_consultorio' => $validated['numero_consultorio'],
            'id_estado' => $validated['id_estado'],
]);

            if (!empty($validated['tratamientos'])) {
                $pivotData = [];
                foreach ($validated['tratamientos'] as $item) {
                    if (!empty($item['id_tratamiento'])) {
                        $pivotData[$item['id_tratamiento']] = [
                            'detalles' => $item['detalles'] ?? null,
                        ];
                    }
                }
                $cita->tratamientos()->sync($pivotData);
            }
        });

        return redirect()->route('citas.index')->with('success', 'Cita creada correctamente.');
    }

    public function editReprogramar(int $codigoCita): View
    {
        $cita = Cita::findOrFail($codigoCita);

        return view('citas.reprogramar', [
            'cita' => $cita,
            'odontologos' => Odontologo::orderBy('nombre')->get(),
            'consultorios' => Consultorio::orderBy('numero')->get(),
            'estados' => Estado::orderBy('id_estado')->get(),
        ]);
    }

    public function reprogramar(ReprogramarCitaRequest $request, int $codigoCita): RedirectResponse
    {
        $cita = Cita::findOrFail($codigoCita);
        $validated = $request->validated();

        $idOdontologo = $validated['id_odontologo'] ?? $cita->id_odontologo;
        $numeroConsultorio = $validated['numero_consultorio'] ?? $cita->numero_consultorio;

        if ($this->hayConflictoHorario(
            $validated['fecha'],
            $validated['hora'],
            $idOdontologo,
            $numeroConsultorio,
            $cita->codigo_cita
        )) {
            return back()
                ->withInput()
                ->withErrors(['hora' => 'No se puede reprogramar: hay conflicto de horario con otra cita.']);
        }

        $cita->update([
            'fecha' => $validated['fecha'],
            'hora' => $validated['hora'],
            'id_odontologo' => $idOdontologo,
            'numero_consultorio' => $numeroConsultorio,
            'id_estado' => $validated['id_estado'] ?? $cita->id_estado,
        ]);

        return redirect()->route('citas.index')->with('success', 'Cita reprogramada correctamente.');
    }

    public function cancelar(CancelarCitaRequest $request, int $codigoCita): RedirectResponse
    {
        $cita = Cita::findOrFail($codigoCita);
        $validated = $request->validated();

        $idEstadoCancelada = $validated['id_estado']
            ?? Estado::whereRaw('LOWER(nombre) LIKE ?', ['%cancel%'])->value('id_estado');

        if (!$idEstadoCancelada) {
            return back()->withErrors([
                'estado' => 'No se encontró un estado de cancelación en tbl_estados.',
            ]);
        }

        $cita->update(['id_estado' => $idEstadoCancelada]);

        return redirect()->route('citas.index')->with('success', 'Cita cancelada correctamente.');
    }

    private function hayConflictoHorario(
        string $fecha,
        string $hora,
        int $idOdontologo,
        int $numeroConsultorio,
        ?int $excluirCodigoCita = null
    ): bool {
        $estadoCanceladaId = Estado::whereRaw('LOWER(nombre) LIKE ?', ['%cancel%'])->value('id_estado');

        return Cita::query()
            ->whereDate('fecha', $fecha)
            ->where('hora', $hora)
            ->when($estadoCanceladaId, fn ($q) => $q->where('id_estado', '!=', $estadoCanceladaId))
            ->when($excluirCodigoCita, fn ($q) => $q->where('codigo_cita', '!=', $excluirCodigoCita))
            ->where(function ($q) use ($idOdontologo, $numeroConsultorio) {
                $q->where('id_odontologo', $idOdontologo)
                    ->orWhere('numero_consultorio', $numeroConsultorio);
            })
            ->exists();
    }
    private function generarCodigoCitaAleatorio(): int
    {
    do {
        $codigo = random_int(100000, 999999);
    } while (Cita::where('codigo_cita', $codigo)->exists());
        return $codigo;
    }

    private function generarCodigoCitaOrdenado(): int
    {
        $ultimoCodigo = Cita::lockForUpdate()->max('codigo_cita');
        return ($ultimoCodigo ?? 0) + 1;
    }
}