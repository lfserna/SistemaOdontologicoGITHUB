<?php

namespace App\Modulos\Configuracion\Controllers;

use App\Http\Controllers\Controller;
use App\Modulos\Configuracion\Requests\UpdateEstadosOdontogramaRequest;
use App\Modulos\Configuracion\Requests\UpdateNomenclaturaDentalRequest;
use App\Modulos\Configuracion\Requests\UpdateSuperficiesDentalesRequest;
use App\Modulos\Configuracion\Services\ConfiguracionClinicaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ConfiguracionClinicaController extends Controller
{
    public function __construct(private readonly ConfiguracionClinicaService $configuracionClinicaService)
    {
    }

    public function index(): View
    {
        $clienteId = (int) session('tenant.cliente_id');

        return view('configuracion.clinica.index', $this->configuracionClinicaService->dataIndex($clienteId));
    }

    public function disponibilidadIndex(): View
    {
        $clienteId = (int) session('tenant.cliente_id');

        return view('configuracion.disponibilidad.index', [
            'modoDisponibilidadCitas' => $this->configuracionClinicaService->obtenerModoDisponibilidadCitas($clienteId),
        ]);
    }

    public function updateNomenclatura(UpdateNomenclaturaDentalRequest $request): RedirectResponse
    {
        $clienteId = (int) session('tenant.cliente_id');
        $payload = $request->validated();
        $nomenclatura = 'PERSONALIZADO';

        $this->configuracionClinicaService->guardarNomenclatura($clienteId, $nomenclatura);
        $this->configuracionClinicaService->guardarPiezasNomenclaturaPersonalizada($clienteId, (array) ($payload['piezas'] ?? []));

        return back()->with('success', 'Nomenclatura dental actualizada correctamente.');
    }

    public function updateEstados(UpdateEstadosOdontogramaRequest $request): RedirectResponse
    {
        $clienteId = (int) session('tenant.cliente_id');
        $this->configuracionClinicaService->guardarEstados($clienteId, (array) $request->validated('estados'));

        return back()->with('success', 'Estados del odontograma actualizados correctamente.');
    }

    public function updateSuperficies(UpdateSuperficiesDentalesRequest $request): RedirectResponse
    {
        $clienteId = (int) session('tenant.cliente_id');
        $this->configuracionClinicaService->guardarSuperficies($clienteId, (array) $request->validated('superficies'));

        return back()->with('success', 'Superficies dentales actualizadas correctamente.');
    }

    public function updateDisponibilidadCitas(Request $request): RedirectResponse
    {
        $clienteId = (int) session('tenant.cliente_id');
        $payload = $request->validate([
            'modo_disponibilidad_citas' => ['required', 'in:GLOBAL,POR_DOCTOR,POR_ESPECIALIDAD,POR_DOCTOR_Y_ESPECIALIDAD'],
        ]);

        $this->configuracionClinicaService->guardarModoDisponibilidadCitas(
            $clienteId,
            (string) $payload['modo_disponibilidad_citas']
        );

        return redirect()->route('configuracion.disponibilidad.index')
            ->with('success', 'Disponibilidad de citas actualizada correctamente.');
    }
}
