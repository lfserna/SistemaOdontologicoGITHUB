<?php

namespace App\Modulos\HistoriasClinicas\Controllers;

use App\Http\Controllers\Controller;
use App\Modulos\HistoriasClinicas\Models\PacienteAlergia;
use App\Modulos\HistoriasClinicas\Models\PacienteAlerta;
use App\Modulos\HistoriasClinicas\Models\PacienteAntecedenteMedico;
use App\Modulos\HistoriasClinicas\Models\PacienteHigieneOral;
use App\Modulos\HistoriasClinicas\Requests\UpdateHistoriaClinicaRequest;
use App\Modulos\HistoriasClinicas\Services\HistoriaClinicaService;
use App\Modulos\Seguridad\Models\Usuario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class HistoriaClinicaController extends Controller
{
    public function __construct(private readonly HistoriaClinicaService $historiaClinicaService)
    {
    }

    public function show(int $pacienteId): View
    {
        $clienteId = (int) session('tenant.cliente_id');

        $paciente = $this->historiaClinicaService->cargarContextoPaciente($pacienteId, $clienteId);
        $historiaClinica = $paciente->historiaClinica;

        return view('historias_clinicas.show', [
            'paciente' => $paciente,
            'historiaClinica' => $historiaClinica,
            'tiposAntecedentes' => PacienteAntecedenteMedico::tiposCatalogo(),
            'nivelesAlergia' => PacienteAlergia::nivelesAlerta(),
            'nivelesHigiene' => PacienteHigieneOral::nivelesHigiene(),
            'frecuenciasCepillado' => PacienteHigieneOral::frecuenciasCepillado(),
            'nivelesAlertaPaciente' => PacienteAlerta::niveles(),
        ]);
    }

    public function edit(Request $request, int $pacienteId): View
    {
        $clienteId = (int) session('tenant.cliente_id');

        $paciente = $this->historiaClinicaService->cargarContextoPaciente($pacienteId, $clienteId);

        return view('historias_clinicas.edit', [
            'paciente' => $paciente,
            'historiaClinica' => $paciente->historiaClinica,
        ]);
    }

    public function update(UpdateHistoriaClinicaRequest $request, int $pacienteId): RedirectResponse
    {
        $actor = Auth::user();
        abort_unless($actor instanceof Usuario, 403);

        $clienteId = (int) session('tenant.cliente_id');
        $paciente = $this->historiaClinicaService->cargarContextoPaciente($pacienteId, $clienteId);

        $this->historiaClinicaService->actualizarResumenHistoria(
            $paciente,
            $request->validated(),
            (int) $actor->id
        );

        $contexto = [];
        $origen = (string) $request->input('origen', $request->query('origen', ''));
        $consultaId = (int) $request->input('consulta_id', $request->query('consulta_id', 0));
        $backTo = trim((string) $request->input('back_to', $request->query('back_to', '')));

        if ($origen === 'consulta' && $consultaId > 0) {
            $contexto['origen'] = 'consulta';
            $contexto['consulta_id'] = $consultaId;
            if ($backTo !== '' && str_starts_with($backTo, url('/'))) {
                $contexto['back_to'] = $backTo;
            }
        } elseif ($origen === 'consulta_create') {
            $contexto['origen'] = 'consulta_create';
            if ($backTo !== '' && str_starts_with($backTo, url('/'))) {
                $contexto['back_to'] = $backTo;
            }
        }

        return redirect()
            ->route('historias_clinicas.show', array_merge([
                'pacienteId' => $pacienteId,
                'open_section' => 'resumen',
            ], $contexto))
            ->with('success', 'Resumen de historia clínica actualizado correctamente.');
    }
}
