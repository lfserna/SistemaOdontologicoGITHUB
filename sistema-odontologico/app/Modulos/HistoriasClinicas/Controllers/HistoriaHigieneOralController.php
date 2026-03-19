<?php

namespace App\Modulos\HistoriasClinicas\Controllers;

use App\Http\Controllers\Controller;
use App\Modulos\HistoriasClinicas\Requests\UpsertHigieneOralRequest;
use App\Modulos\HistoriasClinicas\Services\HistoriaClinicaService;
use Illuminate\Http\RedirectResponse;

class HistoriaHigieneOralController extends Controller
{
    public function __construct(private readonly HistoriaClinicaService $historiaClinicaService)
    {
    }

    public function store(UpsertHigieneOralRequest $request, int $pacienteId): RedirectResponse
    {
        $clienteId = (int) session('tenant.cliente_id');
        $paciente = $this->historiaClinicaService->cargarContextoPaciente($pacienteId, $clienteId);

        $this->historiaClinicaService->guardarHigieneOral($paciente, $request->validated());

        return redirect()
            ->route('historias_clinicas.show', [$pacienteId, 'open_section' => 'higiene'])
            ->with('success', 'Higiene oral guardada correctamente.');
    }
}
