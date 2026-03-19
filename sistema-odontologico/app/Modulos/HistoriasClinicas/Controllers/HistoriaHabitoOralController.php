<?php

namespace App\Modulos\HistoriasClinicas\Controllers;

use App\Http\Controllers\Controller;
use App\Modulos\HistoriasClinicas\Requests\UpsertHabitoOralRequest;
use App\Modulos\HistoriasClinicas\Services\HistoriaClinicaService;
use Illuminate\Http\RedirectResponse;

class HistoriaHabitoOralController extends Controller
{
    public function __construct(private readonly HistoriaClinicaService $historiaClinicaService)
    {
    }

    public function store(UpsertHabitoOralRequest $request, int $pacienteId): RedirectResponse
    {
        $clienteId = (int) session('tenant.cliente_id');
        $paciente = $this->historiaClinicaService->cargarContextoPaciente($pacienteId, $clienteId);

        $this->historiaClinicaService->guardarHabitosOrales($paciente, $request->validated());

        return redirect()
            ->route('historias_clinicas.show', [$pacienteId, 'open_section' => 'habitos'])
            ->with('success', 'Hábitos orales guardados correctamente.');
    }
}
