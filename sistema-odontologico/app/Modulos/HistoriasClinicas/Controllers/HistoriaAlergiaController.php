<?php

namespace App\Modulos\HistoriasClinicas\Controllers;

use App\Http\Controllers\Controller;
use App\Modulos\HistoriasClinicas\Requests\StoreAlergiaRequest;
use App\Modulos\HistoriasClinicas\Services\HistoriaClinicaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class HistoriaAlergiaController extends Controller
{
    public function __construct(private readonly HistoriaClinicaService $historiaClinicaService)
    {
    }

    public function store(StoreAlergiaRequest $request, int $pacienteId): RedirectResponse
    {
        $clienteId = (int) session('tenant.cliente_id');
        $paciente = $this->historiaClinicaService->cargarContextoPaciente($pacienteId, $clienteId);

        $this->historiaClinicaService->crearAlergia($paciente, $request->validated());

        return redirect()
            ->route('historias_clinicas.show', [$pacienteId, 'open_section' => 'alergias'])
            ->with('success', 'Alergia registrada correctamente.');
    }

    public function update(StoreAlergiaRequest $request, int $pacienteId, int $id): RedirectResponse
    {
        $clienteId = (int) session('tenant.cliente_id');
        $paciente = $this->historiaClinicaService->cargarContextoPaciente($pacienteId, $clienteId);

        $this->historiaClinicaService->actualizarAlergia($paciente, $id, $request->validated());

        return redirect()
            ->route('historias_clinicas.show', [$pacienteId, 'open_section' => 'alergias'])
            ->with('success', 'Alergia actualizada correctamente.');
    }

    public function cambiarEstado(Request $request, int $pacienteId, int $id): RedirectResponse
    {
        $data = $request->validate([
            'activa' => ['required', 'boolean'],
        ]);

        $clienteId = (int) session('tenant.cliente_id');
        $paciente = $this->historiaClinicaService->cargarContextoPaciente($pacienteId, $clienteId);

        $this->historiaClinicaService->cambiarEstadoAlergia($paciente, $id, (bool) $data['activa']);

        return redirect()
            ->route('historias_clinicas.show', [$pacienteId, 'open_section' => 'alergias'])
            ->with('success', 'Estado de la alergia actualizado.');
    }
}
