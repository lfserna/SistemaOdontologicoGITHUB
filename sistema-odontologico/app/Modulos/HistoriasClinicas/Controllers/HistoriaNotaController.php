<?php

namespace App\Modulos\HistoriasClinicas\Controllers;

use App\Http\Controllers\Controller;
use App\Modulos\HistoriasClinicas\Requests\StoreNotaRequest;
use App\Modulos\HistoriasClinicas\Services\HistoriaClinicaService;
use App\Modulos\Seguridad\Models\Usuario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class HistoriaNotaController extends Controller
{
    public function __construct(private readonly HistoriaClinicaService $historiaClinicaService)
    {
    }

    public function store(StoreNotaRequest $request, int $pacienteId): RedirectResponse
    {
        $actor = Auth::user();
        abort_unless($actor instanceof Usuario, 403);

        $clienteId = (int) session('tenant.cliente_id');
        $paciente = $this->historiaClinicaService->cargarContextoPaciente($pacienteId, $clienteId);

        $this->historiaClinicaService->crearNota($paciente, $request->validated(), (int) $actor->id);

        return redirect()
            ->route('historias_clinicas.show', [$pacienteId, 'open_section' => 'notas'])
            ->with('success', 'Nota clínica registrada correctamente.');
    }
}
