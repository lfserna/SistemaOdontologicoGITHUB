<?php

namespace App\Modulos\HistoriasClinicas\Controllers;

use App\Http\Controllers\Controller;
use App\Modulos\HistoriasClinicas\Requests\SyncAntecedentesRequest;
use App\Modulos\HistoriasClinicas\Services\HistoriaClinicaService;
use Illuminate\Http\RedirectResponse;

class HistoriaAntecedenteController extends Controller
{
    public function __construct(private readonly HistoriaClinicaService $historiaClinicaService)
    {
    }

    public function store(SyncAntecedentesRequest $request, int $pacienteId): RedirectResponse
    {
        $clienteId = (int) session('tenant.cliente_id');
        $paciente = $this->historiaClinicaService->cargarContextoPaciente($pacienteId, $clienteId);

        $this->historiaClinicaService->guardarAntecedentes($paciente, $request->validated('antecedentes'));

        return redirect()
            ->route('historias_clinicas.show', [$pacienteId, 'open_section' => 'antecedentes'])
            ->with('success', 'Antecedentes médicos actualizados correctamente.');
    }
}
