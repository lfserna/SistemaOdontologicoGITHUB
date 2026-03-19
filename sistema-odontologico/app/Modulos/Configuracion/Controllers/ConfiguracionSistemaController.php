<?php

namespace App\Modulos\Configuracion\Controllers;

use App\Http\Controllers\Controller;
use App\Modulos\Clientes\Models\Cliente;
use App\Modulos\Configuracion\Models\ConfiguracionCliente;
use App\Modulos\Configuracion\Models\ClienteEstiloSistema;
use App\Modulos\Seguridad\Models\Usuario;
use App\Support\TenantTheme;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ConfiguracionSistemaController extends Controller
{
    private const SUGGESTED_PRESETS = [
        'costa_pacifico' => [
            'nombre' => 'Costa Pacifico',
            'descripcion' => 'Turquesa profundo y azules limpios para un estilo corporativo fresco.',
            'theme' => [
                'sidebar_gradient_from' => '#0F3B57',
                'sidebar_gradient_to' => '#14506F',
                'sidebar_brand_background' => '#1A5F84',
                'sidebar_text' => '#E0F2FE',
                'sidebar_muted' => '#B7DFF5',
                'sidebar_line' => '#2A6C8F',
                'sidebar_hover_background' => '#1B5F80',
                'sidebar_group_background' => '#174D6B',
                'sidebar_active_background' => '#0EA5C6',
                'sidebar_active_text' => '#FFFFFF',
                'sidebar_active_icon' => '#FFFFFF',
                'sidebar_active_border' => '#67E8F9',
                'page_background' => '#F4FBFF',
                'page_hero_gradient_from' => '#FFFFFF',
                'page_hero_gradient_to' => '#E6F6FB',
                'page_hero_border' => '#CCE8F2',
                'card_background' => '#FFFFFF',
                'card_border' => '#D4E7F2',
                'card_title' => '#10324A',
                'body_text' => '#0F172A',
                'muted_text' => '#4B6478',
                'link_text' => '#0D7BA8',
                'link_hover' => '#0A6287',
                'navbar_background' => '#FFFFFF',
                'navbar_border' => '#D5E6EF',
                'navbar_button_background' => '#F0F9FF',
                'navbar_button_border' => '#C5DEEA',
                'navbar_button_icon' => '#28526D',
                'btn_primary_background' => '#0D7BA8',
                'btn_primary_text' => '#FFFFFF',
                'btn_primary_hover' => '#0A6287',
                'btn_secondary_background' => '#3F6E8F',
                'btn_secondary_text' => '#FFFFFF',
                'btn_secondary_hover' => '#2F556F',
                'btn_light_background' => '#E6F3FA',
                'btn_light_text' => '#12334A',
                'btn_light_hover' => '#CFE8F4',
                'btn_warning_background' => '#B45309',
                'btn_warning_text' => '#FFFFFF',
                'btn_warning_hover' => '#92400E',
                'btn_danger_background' => '#D94848',
                'btn_danger_text' => '#FFFFFF',
                'btn_danger_hover' => '#B91C1C',
                'input_background' => '#FBFEFF',
                'input_border' => '#C3DBE8',
                'input_text' => '#0F172A',
                'input_focus_border' => '#38BDF8',
                'input_focus_ring' => '#E0F2FE',
                'label_text' => '#28445A',
                'table_head_background' => '#F2FAFF',
                'table_head_text' => '#36556B',
                'table_border' => '#D8E7F0',
                'table_row_hover' => '#F0F9FF',
            ],
        ],
        'atardecer_clinico' => [
            'nombre' => 'Atardecer Clinico',
            'descripcion' => 'Naranja cobre y tonos petroleo para un contraste calido y elegante.',
            'theme' => [
                'sidebar_gradient_from' => '#2F3B4F', 'sidebar_gradient_to' => '#3F4960', 'sidebar_brand_background' => '#4F5B73',
                'sidebar_text' => '#F8FAFC', 'sidebar_muted' => '#CFD8E3', 'sidebar_line' => '#5D6A83',
                'sidebar_hover_background' => '#4C586F', 'sidebar_group_background' => '#414D63', 'sidebar_active_background' => '#D97706',
                'sidebar_active_text' => '#FFFFFF', 'sidebar_active_icon' => '#FFFFFF', 'sidebar_active_border' => '#F59E0B',
                'page_background' => '#FFF7ED', 'page_hero_gradient_from' => '#FFFAF5', 'page_hero_gradient_to' => '#FDE7C3',
                'page_hero_border' => '#F6D5A6', 'card_background' => '#FFFFFF', 'card_border' => '#EDD9C5',
                'card_title' => '#52311A', 'body_text' => '#2F241D', 'muted_text' => '#6E5A4A',
                'link_text' => '#B45309', 'link_hover' => '#92400E', 'navbar_background' => '#FFFAF5',
                'navbar_border' => '#EDD8C4', 'navbar_button_background' => '#FFF2E3', 'navbar_button_border' => '#E9CFB4',
                'navbar_button_icon' => '#6A4A2D', 'btn_primary_background' => '#C2410C', 'btn_primary_text' => '#FFFFFF',
                'btn_primary_hover' => '#9A3412', 'btn_secondary_background' => '#6B7280', 'btn_secondary_text' => '#FFFFFF',
                'btn_secondary_hover' => '#4B5563', 'btn_light_background' => '#F8EAD8', 'btn_light_text' => '#5B3A1E',
                'btn_light_hover' => '#EFD8BD', 'btn_warning_background' => '#D97706', 'btn_warning_text' => '#FFFFFF',
                'btn_warning_hover' => '#B45309', 'btn_danger_background' => '#DC2626', 'btn_danger_text' => '#FFFFFF',
                'btn_danger_hover' => '#B91C1C', 'input_background' => '#FFFDFB', 'input_border' => '#E5CDB3',
                'input_text' => '#2F241D', 'input_focus_border' => '#F59E0B', 'input_focus_ring' => '#FEF3C7',
                'label_text' => '#6B4D34', 'table_head_background' => '#FFF2E0', 'table_head_text' => '#6D4B31',
                'table_border' => '#ECD7C3', 'table_row_hover' => '#FFF7ED',
            ],
        ],
        'bosque_sereno' => [
            'nombre' => 'Bosque Sereno',
            'descripcion' => 'Verdes oscuros y menta suave para una identidad calmada y moderna.',
            'theme' => [
                'sidebar_gradient_from' => '#1D3B31', 'sidebar_gradient_to' => '#275046', 'sidebar_brand_background' => '#2F6254',
                'sidebar_text' => '#ECFDF5', 'sidebar_muted' => '#B5DFCF', 'sidebar_line' => '#3B7260',
                'sidebar_hover_background' => '#2F6254', 'sidebar_group_background' => '#285546', 'sidebar_active_background' => '#0F766E',
                'sidebar_active_text' => '#FFFFFF', 'sidebar_active_icon' => '#FFFFFF', 'sidebar_active_border' => '#34D399',
                'page_background' => '#ECFDF5', 'page_hero_gradient_from' => '#F8FFFB', 'page_hero_gradient_to' => '#D1FAE5',
                'page_hero_border' => '#B8EBD2', 'card_background' => '#FFFFFF', 'card_border' => '#CFE8DD',
                'card_title' => '#134235', 'body_text' => '#102A23', 'muted_text' => '#45695B',
                'link_text' => '#0F766E', 'link_hover' => '#0B5E58', 'navbar_background' => '#F6FFFA',
                'navbar_border' => '#D4EADF', 'navbar_button_background' => '#E8F9F1', 'navbar_button_border' => '#C3E6D7',
                'navbar_button_icon' => '#245448', 'btn_primary_background' => '#0F766E', 'btn_primary_text' => '#FFFFFF',
                'btn_primary_hover' => '#0B5E58', 'btn_secondary_background' => '#4B6B63', 'btn_secondary_text' => '#FFFFFF',
                'btn_secondary_hover' => '#36534C', 'btn_light_background' => '#DFF5EB', 'btn_light_text' => '#184439',
                'btn_light_hover' => '#C7EBDC', 'btn_warning_background' => '#B45309', 'btn_warning_text' => '#FFFFFF',
                'btn_warning_hover' => '#92400E', 'btn_danger_background' => '#DC2626', 'btn_danger_text' => '#FFFFFF',
                'btn_danger_hover' => '#B91C1C', 'input_background' => '#FCFFFD', 'input_border' => '#BCDFCE',
                'input_text' => '#123027', 'input_focus_border' => '#22C55E', 'input_focus_ring' => '#DCFCE7',
                'label_text' => '#2F5B4F', 'table_head_background' => '#EAF9F1', 'table_head_text' => '#2F5B4F',
                'table_border' => '#D0E9DD', 'table_row_hover' => '#F0FDF4',
            ],
        ],
        'noche_neon' => [
            'nombre' => 'Noche Neon',
            'descripcion' => 'Azules oscuros y acento cian para un estilo vibrante y tecnologico.',
            'theme' => [
                'sidebar_gradient_from' => '#0B1220', 'sidebar_gradient_to' => '#111C2F', 'sidebar_brand_background' => '#17233A',
                'sidebar_text' => '#E2E8F0', 'sidebar_muted' => '#94A3B8', 'sidebar_line' => '#2A3956',
                'sidebar_hover_background' => '#1E2E4A', 'sidebar_group_background' => '#192742', 'sidebar_active_background' => '#06B6D4',
                'sidebar_active_text' => '#082F49', 'sidebar_active_icon' => '#082F49', 'sidebar_active_border' => '#67E8F9',
                'page_background' => '#E0F2FE', 'page_hero_gradient_from' => '#F0F9FF', 'page_hero_gradient_to' => '#BAE6FD',
                'page_hero_border' => '#93C5FD', 'card_background' => '#F8FAFC', 'card_border' => '#CBD5E1',
                'card_title' => '#0F172A', 'body_text' => '#0F172A', 'muted_text' => '#475569',
                'link_text' => '#0284C7', 'link_hover' => '#0369A1', 'navbar_background' => '#F8FAFC',
                'navbar_border' => '#CBD5E1', 'navbar_button_background' => '#E2E8F0', 'navbar_button_border' => '#94A3B8',
                'navbar_button_icon' => '#0F172A', 'btn_primary_background' => '#0284C7', 'btn_primary_text' => '#FFFFFF',
                'btn_primary_hover' => '#0369A1', 'btn_secondary_background' => '#334155', 'btn_secondary_text' => '#FFFFFF',
                'btn_secondary_hover' => '#1E293B', 'btn_light_background' => '#E2E8F0', 'btn_light_text' => '#0F172A',
                'btn_light_hover' => '#CBD5E1', 'btn_warning_background' => '#F59E0B', 'btn_warning_text' => '#FFFFFF',
                'btn_warning_hover' => '#D97706', 'btn_danger_background' => '#DC2626', 'btn_danger_text' => '#FFFFFF',
                'btn_danger_hover' => '#B91C1C', 'input_background' => '#FFFFFF', 'input_border' => '#94A3B8',
                'input_text' => '#0F172A', 'input_focus_border' => '#38BDF8', 'input_focus_ring' => '#BAE6FD',
                'label_text' => '#334155', 'table_head_background' => '#E2E8F0', 'table_head_text' => '#1E293B',
                'table_border' => '#CBD5E1', 'table_row_hover' => '#F1F5F9',
            ],
        ],
        'arena_solar' => [
            'nombre' => 'Arena Solar',
            'descripcion' => 'Tonos arena, miel y azul gris para una interfaz luminosa y amable.',
            'theme' => [
                'sidebar_gradient_from' => '#7C5A3A', 'sidebar_gradient_to' => '#9A6B43', 'sidebar_brand_background' => '#B07D50',
                'sidebar_text' => '#FFF7ED', 'sidebar_muted' => '#F1D7B8', 'sidebar_line' => '#C08C5F',
                'sidebar_hover_background' => '#A06F46', 'sidebar_group_background' => '#8F643F', 'sidebar_active_background' => '#F59E0B',
                'sidebar_active_text' => '#FFFFFF', 'sidebar_active_icon' => '#FFFFFF', 'sidebar_active_border' => '#FCD34D',
                'page_background' => '#FFF8F0', 'page_hero_gradient_from' => '#FFFFFF', 'page_hero_gradient_to' => '#FDE7C7',
                'page_hero_border' => '#F3D3A4', 'card_background' => '#FFFFFF', 'card_border' => '#EAD8C2',
                'card_title' => '#5E4126', 'body_text' => '#33261C', 'muted_text' => '#75604F',
                'link_text' => '#C97A13', 'link_hover' => '#A35E0A', 'navbar_background' => '#FFFDF9',
                'navbar_border' => '#E8D8C4', 'navbar_button_background' => '#FFF1DE', 'navbar_button_border' => '#E6CDAE',
                'navbar_button_icon' => '#6E5034', 'btn_primary_background' => '#D97706', 'btn_primary_text' => '#FFFFFF',
                'btn_primary_hover' => '#B45309', 'btn_secondary_background' => '#6B7280', 'btn_secondary_text' => '#FFFFFF',
                'btn_secondary_hover' => '#4B5563', 'btn_light_background' => '#F8E8D4', 'btn_light_text' => '#5F452D',
                'btn_light_hover' => '#EFD9BA', 'btn_warning_background' => '#F59E0B', 'btn_warning_text' => '#FFFFFF',
                'btn_warning_hover' => '#D97706', 'btn_danger_background' => '#DC2626', 'btn_danger_text' => '#FFFFFF',
                'btn_danger_hover' => '#B91C1C', 'input_background' => '#FFFDF9', 'input_border' => '#E2CDB4',
                'input_text' => '#33261C', 'input_focus_border' => '#F59E0B', 'input_focus_ring' => '#FEF3C7',
                'label_text' => '#6E5034', 'table_head_background' => '#FFF4E5', 'table_head_text' => '#6E5034',
                'table_border' => '#E8D7C1', 'table_row_hover' => '#FFF7ED',
            ],
        ],
        'uva_nocturna' => [
            'nombre' => 'Uva Nocturna',
            'descripcion' => 'Morados profundos y rosas oscuros con contraste alto para una identidad sobria.',
            'theme' => [
                'sidebar_gradient_from' => '#2E1F3A', 'sidebar_gradient_to' => '#412A52', 'sidebar_brand_background' => '#53356A',
                'sidebar_text' => '#F5EEFF', 'sidebar_muted' => '#D7C7EB', 'sidebar_line' => '#6A4C82',
                'sidebar_hover_background' => '#5A3C72', 'sidebar_group_background' => '#4A315F', 'sidebar_active_background' => '#A855F7',
                'sidebar_active_text' => '#FFFFFF', 'sidebar_active_icon' => '#FFFFFF', 'sidebar_active_border' => '#E9D5FF',
                'page_background' => '#FAF7FF', 'page_hero_gradient_from' => '#FFFFFF', 'page_hero_gradient_to' => '#EADCFB',
                'page_hero_border' => '#D9C4F2', 'card_background' => '#FFFFFF', 'card_border' => '#E4D8F0',
                'card_title' => '#3E2852', 'body_text' => '#24192E', 'muted_text' => '#6C5A7D',
                'link_text' => '#9333EA', 'link_hover' => '#7E22CE', 'navbar_background' => '#FDFCFF',
                'navbar_border' => '#E4DBEE', 'navbar_button_background' => '#F4ECFB', 'navbar_button_border' => '#D9C8EA',
                'navbar_button_icon' => '#4C3561', 'btn_primary_background' => '#9333EA', 'btn_primary_text' => '#FFFFFF',
                'btn_primary_hover' => '#7E22CE', 'btn_secondary_background' => '#64748B', 'btn_secondary_text' => '#FFFFFF',
                'btn_secondary_hover' => '#475569', 'btn_light_background' => '#EFE5F8', 'btn_light_text' => '#4E3563',
                'btn_light_hover' => '#E3D2F3', 'btn_warning_background' => '#C2410C', 'btn_warning_text' => '#FFFFFF',
                'btn_warning_hover' => '#9A3412', 'btn_danger_background' => '#BE123C', 'btn_danger_text' => '#FFFFFF',
                'btn_danger_hover' => '#9F1239', 'input_background' => '#FEFCFF', 'input_border' => '#DCCEEB',
                'input_text' => '#24192E', 'input_focus_border' => '#C084FC', 'input_focus_ring' => '#F3E8FF',
                'label_text' => '#5E4B70', 'table_head_background' => '#F6F0FC', 'table_head_text' => '#573D6D',
                'table_border' => '#E6DAF0', 'table_row_hover' => '#FAF5FF',
            ],
        ],
        'coral_minimal' => [
            'nombre' => 'Coral Minimal',
            'descripcion' => 'Corales suaves, neutros limpios y grises azulados para una interfaz clara.',
            'theme' => [
                'sidebar_gradient_from' => '#475569', 'sidebar_gradient_to' => '#64748B', 'sidebar_brand_background' => '#7B8799',
                'sidebar_text' => '#F8FAFC', 'sidebar_muted' => '#D7E0EA', 'sidebar_line' => '#95A2B4',
                'sidebar_hover_background' => '#6C7A8D', 'sidebar_group_background' => '#5B687B', 'sidebar_active_background' => '#F97360',
                'sidebar_active_text' => '#FFFFFF', 'sidebar_active_icon' => '#FFFFFF', 'sidebar_active_border' => '#FDBA74',
                'page_background' => '#FFF8F7', 'page_hero_gradient_from' => '#FFFFFF', 'page_hero_gradient_to' => '#FFE1DB',
                'page_hero_border' => '#F8C7BD', 'card_background' => '#FFFFFF', 'card_border' => '#E8D9D5',
                'card_title' => '#384454', 'body_text' => '#1F2937', 'muted_text' => '#667281',
                'link_text' => '#EA580C', 'link_hover' => '#C2410C', 'navbar_background' => '#FFFFFF',
                'navbar_border' => '#E7DCDA', 'navbar_button_background' => '#FFF0EC', 'navbar_button_border' => '#F5CDC3',
                'navbar_button_icon' => '#4C5A6A', 'btn_primary_background' => '#F97360', 'btn_primary_text' => '#FFFFFF',
                'btn_primary_hover' => '#EA580C', 'btn_secondary_background' => '#64748B', 'btn_secondary_text' => '#FFFFFF',
                'btn_secondary_hover' => '#475569', 'btn_light_background' => '#FDEAE5', 'btn_light_text' => '#5B6777',
                'btn_light_hover' => '#F9D8D0', 'btn_warning_background' => '#F59E0B', 'btn_warning_text' => '#FFFFFF',
                'btn_warning_hover' => '#D97706', 'btn_danger_background' => '#DC2626', 'btn_danger_text' => '#FFFFFF',
                'btn_danger_hover' => '#B91C1C', 'input_background' => '#FFFFFF', 'input_border' => '#DFD1CD',
                'input_text' => '#1F2937', 'input_focus_border' => '#FB7185', 'input_focus_ring' => '#FFE4E6',
                'label_text' => '#596778', 'table_head_background' => '#FFF3F0', 'table_head_text' => '#586577',
                'table_border' => '#E8DBD7', 'table_row_hover' => '#FFF7F5',
            ],
        ],
        'oceano_gris' => [
            'nombre' => 'Oceano Gris',
            'descripcion' => 'Azules acero y grises claros para una sensacion institucional y sobria.',
            'theme' => [
                'sidebar_gradient_from' => '#243447', 'sidebar_gradient_to' => '#334E68', 'sidebar_brand_background' => '#486581',
                'sidebar_text' => '#F0F4F8', 'sidebar_muted' => '#BCCCDC', 'sidebar_line' => '#627D98',
                'sidebar_hover_background' => '#3E5975', 'sidebar_group_background' => '#344E68', 'sidebar_active_background' => '#3B82F6',
                'sidebar_active_text' => '#FFFFFF', 'sidebar_active_icon' => '#FFFFFF', 'sidebar_active_border' => '#93C5FD',
                'page_background' => '#F5F7FA', 'page_hero_gradient_from' => '#FFFFFF', 'page_hero_gradient_to' => '#D9E2EC',
                'page_hero_border' => '#C5D1DD', 'card_background' => '#FFFFFF', 'card_border' => '#D9E2EC',
                'card_title' => '#243B53', 'body_text' => '#102A43', 'muted_text' => '#627D98',
                'link_text' => '#2563EB', 'link_hover' => '#1D4ED8', 'navbar_background' => '#FFFFFF',
                'navbar_border' => '#D9E2EC', 'navbar_button_background' => '#EEF2F6', 'navbar_button_border' => '#C5D1DD',
                'navbar_button_icon' => '#334E68', 'btn_primary_background' => '#2563EB', 'btn_primary_text' => '#FFFFFF',
                'btn_primary_hover' => '#1D4ED8', 'btn_secondary_background' => '#64748B', 'btn_secondary_text' => '#FFFFFF',
                'btn_secondary_hover' => '#475569', 'btn_light_background' => '#E7EDF3', 'btn_light_text' => '#334E68',
                'btn_light_hover' => '#D8E2EA', 'btn_warning_background' => '#D97706', 'btn_warning_text' => '#FFFFFF',
                'btn_warning_hover' => '#B45309', 'btn_danger_background' => '#DC2626', 'btn_danger_text' => '#FFFFFF',
                'btn_danger_hover' => '#B91C1C', 'input_background' => '#FFFFFF', 'input_border' => '#C7D3E0',
                'input_text' => '#102A43', 'input_focus_border' => '#60A5FA', 'input_focus_ring' => '#DBEAFE',
                'label_text' => '#486581', 'table_head_background' => '#F0F4F8', 'table_head_text' => '#334E68',
                'table_border' => '#D9E2EC', 'table_row_hover' => '#F8FAFC',
            ],
        ],
    ];

    public function index(): RedirectResponse
    {
        return $this->canAccessColors()
            ? redirect()->route('configuracion.sistema.colores.index')
            : redirect()->route('configuracion.sistema.zona-horaria.index');
    }

    public function colorsIndex(): View
    {
        $clienteId = (int) session('tenant.cliente_id');
        $config = $this->resolveConfig($clienteId);
        $styles = $this->ensureStyles($clienteId, $config);
        $this->ensureSuggestedStyles($clienteId);

        $styles = ClienteEstiloSistema::query()
            ->where('cliente_id', $clienteId)
            ->orderBy('nombre')
            ->get();

        $activeStyle = $styles->firstWhere('es_activo', true) ?? $styles->first();
        $currentUser = Auth::user();
        $isSuperAdmin = $currentUser instanceof Usuario && $currentUser->isSuperAdmin();

        return view('configuracion.sistema.colors', [
            'config' => $config,
            'theme' => $activeStyle?->colores_ui ?? TenantTheme::resolve($config),
            'defaultTheme' => TenantTheme::defaults(),
            'themeSections' => TenantTheme::sections(),
            'styles' => $styles,
            'selectedStyle' => $activeStyle,
            'activeStyle' => $activeStyle,
            'availableClients' => $isSuperAdmin
                ? Cliente::query()->where('id', '!=', $clienteId)->orderBy('nombre_comercial')->get(['id', 'nombre_comercial'])
                : collect(),
            'isSuperAdmin' => $isSuperAdmin,
            'canAccessColors' => $this->canAccessColors(),
            'canEditColors' => $this->canManageColors(),
            'canAccessTimezone' => $this->canAccessTimezone(),
            'canEditTimezone' => $this->canManageTimezone(),
        ]);
    }

    public function updateColors(Request $request): RedirectResponse
    {
        $clienteId = (int) session('tenant.cliente_id');
        $styles = $this->ensureStyles($clienteId, $this->resolveConfig($clienteId));
        $style = $styles->firstWhere('es_activo', true) ?? $styles->first();

        if (! $style instanceof ClienteEstiloSistema) {
            abort(404);
        }

        $data = $this->validateThemePayload($request, true);
        $theme = array_replace(TenantTheme::defaults(), $data['theme']);

        $style->fill([
            'nombre' => $data['nombre'],
            'descripcion' => $data['descripcion'] ?? null,
            'colores_ui' => $theme,
        ]);
        $style->save();

        return redirect()
            ->route('configuracion.sistema.colores.index')
            ->with('success', 'Estilo activo actualizado correctamente.');
    }

    public function storeStyle(Request $request): RedirectResponse
    {
        $clienteId = (int) session('tenant.cliente_id');
        $data = $request->validate([
            'nombre' => ['required', 'string', 'max:120'],
            'descripcion' => ['nullable', 'string', 'max:180'],
        ]);

        $config = $this->resolveConfig($clienteId);
        $styles = $this->ensureStyles($clienteId, $config);
        $activeStyle = $styles->firstWhere('es_activo', true) ?? $styles->first();

        $style = ClienteEstiloSistema::query()->create([
            'cliente_id' => $clienteId,
            'nombre' => $data['nombre'],
            'descripcion' => $data['descripcion'] ?? null,
            'colores_ui' => $activeStyle?->colores_ui ?? TenantTheme::resolve($config),
            'es_activo' => false,
            'creado_por' => Auth::id(),
        ]);

        return redirect()
            ->route('configuracion.sistema.colores.index')
            ->with('success', 'Nuevo estilo creado correctamente.');
    }

    public function activateStyle(int $style): RedirectResponse
    {
        $clienteId = (int) session('tenant.cliente_id');
        $styleModel = $this->findStyleForCliente($clienteId, $style);

        $this->activateStyleModel($styleModel);

        return redirect()
            ->route('configuracion.sistema.colores.index')
            ->with('success', 'Estilo aplicado correctamente.');
    }

    public function destroyStyle(int $style): RedirectResponse
    {
        $clienteId = (int) session('tenant.cliente_id');
        $styleModel = $this->findStyleForCliente($clienteId, $style);
        $remainingStyles = ClienteEstiloSistema::query()
            ->where('cliente_id', $clienteId)
            ->where('id', '!=', $styleModel->id)
            ->orderBy('nombre')
            ->get();

        if ($remainingStyles->isEmpty()) {
            throw ValidationException::withMessages([
                'style' => 'Debes conservar al menos un estilo por cliente.',
            ]);
        }

        $wasActive = $styleModel->es_activo;
        $styleModel->delete();

        if ($wasActive) {
            $this->activateStyleModel($remainingStyles->first());
        }

        return redirect()
            ->route('configuracion.sistema.colores.index')
            ->with('success', 'Estilo eliminado correctamente.');
    }

    public function copyStyle(Request $request, int $style): RedirectResponse
    {
        if (! $this->isSuperAdmin()) {
            abort(403);
        }

        $sourceClienteId = (int) session('tenant.cliente_id');
        $data = $request->validate([
            'cliente_destino_id' => ['required', 'integer', 'exists:clientes,id'],
            'source_choice' => ['nullable', 'string', 'max:80'],
            'nombre' => ['nullable', 'string', 'max:120'],
            'descripcion' => ['nullable', 'string', 'max:180'],
            'activar' => ['nullable', 'boolean'],
        ]);

        $sourceChoice = trim((string) ($data['source_choice'] ?? ''));
        $sourceTheme = null;
        $sourceName = null;

        if (str_starts_with($sourceChoice, 'style:')) {
            $sourceStyleId = (int) substr($sourceChoice, strlen('style:'));
            $sourceStyle = $this->findStyleForCliente($sourceClienteId, $sourceStyleId);
            $sourceTheme = is_array($sourceStyle->colores_ui) ? $sourceStyle->colores_ui : [];
            $sourceName = $sourceStyle->nombre;
        } else {
            $sourceStyle = $this->findStyleForCliente($sourceClienteId, $style);
            $sourceTheme = is_array($sourceStyle->colores_ui) ? $sourceStyle->colores_ui : [];
            $sourceName = $sourceStyle->nombre;
        }

        $newStyle = ClienteEstiloSistema::query()->create([
            'cliente_id' => (int) $data['cliente_destino_id'],
            'nombre' => $data['nombre'] ?: (($sourceName ?: 'Estilo').' (copia)'),
            'descripcion' => $data['descripcion'] ?: ('Copiado desde '.session('tenant.cliente_nombre', 'cliente actual').'.'),
            'colores_ui' => array_replace(TenantTheme::defaults(), $sourceTheme ?? []),
            'es_activo' => false,
            'creado_por' => Auth::id(),
        ]);

        if ((bool) ($data['activar'] ?? false)) {
            $this->activateStyleModel($newStyle);
        }

        return redirect()
            ->route('configuracion.sistema.colores.index')
            ->with('success', 'Estilo copiado correctamente al cliente destino.');
    }

    public function timezoneIndex(): View
    {
        $clienteId = (int) session('tenant.cliente_id');
        $config = $this->resolveConfig($clienteId);

        return view('configuracion.sistema.timezone', [
            'config' => $config,
            'timezoneOptions' => TenantTheme::timezoneOptions(),
            'canAccessColors' => $this->canAccessColors(),
            'canEditColors' => $this->canManageColors(),
            'canAccessTimezone' => $this->canAccessTimezone(),
            'canEditTimezone' => $this->canManageTimezone(),
        ]);
    }

    public function updateTimezone(Request $request): RedirectResponse
    {
        $clienteId = (int) session('tenant.cliente_id');

        $data = $request->validate([
            'zona_horaria' => ['required', 'string', 'timezone'],
        ]);

        ConfiguracionCliente::query()->updateOrCreate(
            ['cliente_id' => $clienteId],
            [
                'zona_horaria' => $data['zona_horaria'],
            ]
        );

        config(['app.timezone' => $data['zona_horaria']]);
        date_default_timezone_set($data['zona_horaria']);

        return back()->with('success', 'Zona horaria actualizada correctamente.');
    }

    public function resetTheme(): RedirectResponse
    {
        $clienteId = (int) session('tenant.cliente_id');
        $config = $this->resolveConfig($clienteId);
        $styles = $this->ensureStyles($clienteId, $config);
        $activeStyle = $styles->firstWhere('es_activo', true) ?? $styles->first();

        if ($activeStyle) {
            $activeStyle->colores_ui = TenantTheme::defaults();
            $activeStyle->save();
        }

        $this->persistTheme($clienteId, TenantTheme::defaults());

        return back()->with('success', 'Colores del sistema restablecidos a los valores predeterminados.');
    }

    private function resolveConfig(int $clienteId): ConfiguracionCliente
    {
        return ConfiguracionCliente::query()->firstOrCreate(
            ['cliente_id' => $clienteId],
            [
                'zona_horaria' => config('app.timezone'),
                'colores_ui' => TenantTheme::defaults(),
                ...TenantTheme::legacyColumnsFromTheme(TenantTheme::defaults()),
            ]
        );
    }

    private function persistTheme(int $clienteId, array $theme): void
    {
        ConfiguracionCliente::query()->updateOrCreate(
            ['cliente_id' => $clienteId],
            [
                'colores_ui' => $theme,
                ...TenantTheme::legacyColumnsFromTheme($theme),
            ]
        );
    }

    private function validateThemePayload(Request $request, bool $requireMetadata = false): array
    {
        $rules = ['theme' => ['required', 'array']];

        if ($requireMetadata) {
            $rules['nombre'] = ['required', 'string', 'max:120'];
            $rules['descripcion'] = ['nullable', 'string', 'max:180'];
        }

        foreach (array_keys(TenantTheme::defaults()) as $key) {
            $rules['theme.'.$key] = ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'];
        }

        return $request->validate($rules);
    }

    private function ensureSuggestedStyles(int $clienteId): Collection
    {
        if ($clienteId !== 1) {
            return new Collection();
        }

        foreach (self::SUGGESTED_PRESETS as $key => $preset) {
            $marker = '[preset:'.$key.']';

            $existing = ClienteEstiloSistema::query()
                ->where('cliente_id', $clienteId)
                ->where('descripcion', 'like', $marker.'%')
                ->first();

            if ($existing) {
                continue;
            }

            ClienteEstiloSistema::query()->create([
                'cliente_id' => $clienteId,
                'nombre' => $preset['nombre'],
                'descripcion' => $marker.' '.$preset['descripcion'],
                'colores_ui' => array_replace(TenantTheme::defaults(), $preset['theme']),
                'es_activo' => false,
                'creado_por' => Auth::id(),
            ]);
        }

        return ClienteEstiloSistema::query()
            ->where('cliente_id', $clienteId)
            ->where(function ($query): void {
                foreach (array_keys(self::SUGGESTED_PRESETS) as $key) {
                    $query->orWhere('descripcion', 'like', '[preset:'.$key.']%');
                }
            })
            ->orderBy('nombre')
            ->get();
    }

    private function ensureStyles(int $clienteId, ConfiguracionCliente $config): Collection
    {
        $styles = ClienteEstiloSistema::query()
            ->where('cliente_id', $clienteId)
            ->orderBy('nombre')
            ->get();

        if ($styles->isEmpty()) {
            $style = ClienteEstiloSistema::query()->create([
                'cliente_id' => $clienteId,
                'nombre' => 'Estilo principal',
                'descripcion' => 'Estilo base del cliente.',
                'colores_ui' => TenantTheme::resolve($config),
                'es_activo' => true,
                'creado_por' => Auth::id(),
            ]);

            $this->persistTheme($clienteId, $style->colores_ui);

            return new Collection([$style]);
        }

        $activeStyle = $styles->firstWhere('es_activo', true);

        if (! $activeStyle) {
            $activeStyle = $styles->first();
            if ($activeStyle) {
                $this->activateStyleModel($activeStyle);
                $styles = ClienteEstiloSistema::query()
                    ->where('cliente_id', $clienteId)
                    ->orderBy('nombre')
                    ->get();
            }
        }

        return $styles;
    }

    private function findStyleForCliente(int $clienteId, int $styleId): ClienteEstiloSistema
    {
        return ClienteEstiloSistema::query()
            ->where('cliente_id', $clienteId)
            ->findOrFail($styleId);
    }

    private function activateStyleModel(ClienteEstiloSistema $style): void
    {
        ClienteEstiloSistema::query()
            ->where('cliente_id', $style->cliente_id)
            ->where('id', '!=', $style->id)
            ->update(['es_activo' => false]);

        if (! $style->es_activo) {
            $style->es_activo = true;
            $style->save();
        }

        $this->persistTheme($style->cliente_id, array_replace(TenantTheme::defaults(), $style->colores_ui ?? []));
    }

    private function isSuperAdmin(): bool
    {
        $user = Auth::user();

        return $user instanceof Usuario && $user->isSuperAdmin();
    }

    private function canManageColors(): bool
    {
        $user = Auth::user();

        return $user instanceof Usuario && $user->hasAnyPermission([
            'seguridad.administrar',
            'configuracion.editar',
            'configuracion.sistema.editar',
            'configuracion.sistema.colores.editar',
        ]);
    }

    private function canAccessColors(): bool
    {
        $user = Auth::user();

        return $user instanceof Usuario && $user->hasAnyPermission([
            'seguridad.administrar',
            'configuracion.editar',
            'configuracion.sistema.ver',
            'configuracion.sistema.editar',
            'configuracion.sistema.colores.editar',
        ]);
    }

    private function canManageTimezone(): bool
    {
        $user = Auth::user();

        return $user instanceof Usuario && $user->hasAnyPermission([
            'seguridad.administrar',
            'configuracion.editar',
            'configuracion.sistema.editar',
            'configuracion.sistema.zona_horaria.editar',
            'seguridad.configuracion.timezone',
        ]);
    }

    private function canAccessTimezone(): bool
    {
        $user = Auth::user();

        return $user instanceof Usuario && $user->hasAnyPermission([
            'seguridad.administrar',
            'configuracion.editar',
            'configuracion.sistema.ver',
            'configuracion.sistema.editar',
            'configuracion.sistema.zona_horaria.editar',
            'seguridad.configuracion.timezone',
        ]);
    }
}
