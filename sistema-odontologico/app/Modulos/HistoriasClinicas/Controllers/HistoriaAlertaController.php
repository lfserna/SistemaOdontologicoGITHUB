<?php

namespace App\Modulos\HistoriasClinicas\Controllers;

use App\Http\Controllers\Controller;
use App\Modulos\HistoriasClinicas\Requests\StoreAlertaRequest;
use App\Modulos\HistoriasClinicas\Services\HistoriaClinicaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class HistoriaAlertaController extends Controller
{
    public function __construct(private readonly HistoriaClinicaService $historiaClinicaService)
    {
    }

    public function store(StoreAlertaRequest $request, int $pacienteId): RedirectResponse
    {
        $clienteId = (int) session('tenant.cliente_id');
        $paciente = $this->historiaClinicaService->cargarContextoPaciente($pacienteId, $clienteId);

        $this->historiaClinicaService->crearAlerta($paciente, $request->validated());

        return redirect()
            ->route('historias_clinicas.show', [$pacienteId, 'open_section' => 'alertas'])
            ->with('success', 'Alerta registrada correctamente.');
    }

    public function update(StoreAlertaRequest $request, int $pacienteId, int $id): RedirectResponse
    {
        $clienteId = (int) session('tenant.cliente_id');
        $paciente = $this->historiaClinicaService->cargarContextoPaciente($pacienteId, $clienteId);

        $this->historiaClinicaService->actualizarAlerta($paciente, $id, $request->validated());

        return redirect()
            ->route('historias_clinicas.show', [$pacienteId, 'open_section' => 'alertas'])
            ->with('success', 'Alerta actualizada correctamente.');
    }

    public function cambiarEstado(Request $request, int $pacienteId, int $id): RedirectResponse
    {
        $data = $request->validate([
            'activa' => ['required', 'boolean'],
        ]);

        $clienteId = (int) session('tenant.cliente_id');
        $paciente = $this->historiaClinicaService->cargarContextoPaciente($pacienteId, $clienteId);

        $this->historiaClinicaService->cambiarEstadoAlerta($paciente, $id, (bool) $data['activa']);

        return redirect()
            ->route('historias_clinicas.show', [$pacienteId, 'open_section' => 'alertas'])
            ->with('success', 'Estado de alerta actualizado.');
    }
}
