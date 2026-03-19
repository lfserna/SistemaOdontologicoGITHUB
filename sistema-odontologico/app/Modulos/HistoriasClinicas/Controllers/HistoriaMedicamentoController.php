<?php

namespace App\Modulos\HistoriasClinicas\Controllers;

use App\Http\Controllers\Controller;
use App\Modulos\HistoriasClinicas\Requests\StoreMedicamentoRequest;
use App\Modulos\HistoriasClinicas\Services\HistoriaClinicaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class HistoriaMedicamentoController extends Controller
{
    public function __construct(private readonly HistoriaClinicaService $historiaClinicaService)
    {
    }

    public function store(StoreMedicamentoRequest $request, int $pacienteId): RedirectResponse
    {
        $clienteId = (int) session('tenant.cliente_id');
        $paciente = $this->historiaClinicaService->cargarContextoPaciente($pacienteId, $clienteId);

        $this->historiaClinicaService->crearMedicamento($paciente, $request->validated());

        return redirect()
            ->route('historias_clinicas.show', [$pacienteId, 'open_section' => 'medicamentos'])
            ->with('success', 'Medicamento registrado correctamente.');
    }

    public function update(StoreMedicamentoRequest $request, int $pacienteId, int $id): RedirectResponse
    {
        $clienteId = (int) session('tenant.cliente_id');
        $paciente = $this->historiaClinicaService->cargarContextoPaciente($pacienteId, $clienteId);

        $this->historiaClinicaService->actualizarMedicamento($paciente, $id, $request->validated());

        return redirect()
            ->route('historias_clinicas.show', [$pacienteId, 'open_section' => 'medicamentos'])
            ->with('success', 'Medicamento actualizado correctamente.');
    }

    public function cambiarEstado(Request $request, int $pacienteId, int $id): RedirectResponse
    {
        $data = $request->validate([
            'activo' => ['required', 'boolean'],
        ]);

        $clienteId = (int) session('tenant.cliente_id');
        $paciente = $this->historiaClinicaService->cargarContextoPaciente($pacienteId, $clienteId);

        $this->historiaClinicaService->cambiarEstadoMedicamento($paciente, $id, (bool) $data['activo']);

        return redirect()
            ->route('historias_clinicas.show', [$pacienteId, 'open_section' => 'medicamentos'])
            ->with('success', 'Estado del medicamento actualizado.');
    }
}
