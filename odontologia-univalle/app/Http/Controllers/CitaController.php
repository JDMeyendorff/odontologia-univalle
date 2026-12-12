<?php

namespace App\Http\Controllers;

use App\Http\Requests\CancelarCitaRequest;
use App\Http\Requests\ReprogramarCitaRequest;
use App\Http\Requests\StoreCitaRequest;
use App\Models\Cita;
use App\Models\Estado;
use App\Models\Tratamiento;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class CitaController extends Controller
{
    public function store(StoreCitaRequest $request): JsonResponse
    {
        $validated = $request->validated();

        if ($this->hayConflictoHorario(
            $validated['fecha'],
            $validated['hora'],
            $validated['id_odontologo'],
            $validated['numero_consultorio']
        )) {
            return response()->json([
                'message' => 'Ya existe una cita activa en esa fecha y hora para el odontólogo o consultorio seleccionado.',
            ], 422);
        }

        $cita = DB::transaction(function () use ($validated) {
            $costoTotal = $validated['costo_total'] ?? 0;

            if (!empty($validated['tratamientos']) && !isset($validated['costo_total'])) {
                $ids = collect($validated['tratamientos'])->pluck('id_tratamiento');
                $costoTotal = Tratamiento::whereIn('id_tratamiento', $ids)->sum('costo');
            }

            $cita = Cita::create([
                'codigo_cita' => $validated['codigo_cita'],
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
                    $pivotData[$item['id_tratamiento']] = [
                        'detalles' => $item['detalles'] ?? null,
                    ];
                }
                $cita->tratamientos()->sync($pivotData);
            }

            return $cita->load(['paciente', 'odontologo', 'consultorio', 'estado', 'tratamientos']);
        });

        return response()->json([
            'message' => 'Cita creada correctamente.',
            'data' => $cita,
        ], 201);
    }

    public function reprogramar(ReprogramarCitaRequest $request, int $codigoCita): JsonResponse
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
            return response()->json([
                'message' => 'No se puede reprogramar: hay conflicto de horario con otra cita.',
            ], 422);
        }

        $cita->update([
            'fecha' => $validated['fecha'],
            'hora' => $validated['hora'],
            'id_odontologo' => $idOdontologo,
            'numero_consultorio' => $numeroConsultorio,
            'id_estado' => $validated['id_estado'] ?? $cita->id_estado,
        ]);

        return response()->json([
            'message' => 'Cita reprogramada correctamente.',
            'data' => $cita->fresh(['paciente', 'odontologo', 'consultorio', 'estado', 'tratamientos']),
        ]);
    }

    public function cancelar(CancelarCitaRequest $request, int $codigoCita): JsonResponse
    {
        $cita = Cita::findOrFail($codigoCita);
        $validated = $request->validated();

        $idEstadoCancelada = $validated['id_estado']
            ?? Estado::whereRaw('LOWER(nombre) LIKE ?', ['%cancel%'])->value('id_estado');

        if (!$idEstadoCancelada) {
            return response()->json([
                'message' => 'No se encontró un estado de cancelación en tbl_estados. Envía id_estado explícitamente.',
            ], 422);
        }

        $cita->update([
            'id_estado' => $idEstadoCancelada,
        ]);

        return response()->json([
            'message' => 'Cita cancelada correctamente.',
            'data' => $cita->fresh(['paciente', 'odontologo', 'consultorio', 'estado']),
        ]);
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
}