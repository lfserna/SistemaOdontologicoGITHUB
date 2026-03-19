<?php

namespace App\Support;

use App\Modulos\Configuracion\Models\ConfiguracionCliente;

class TenantTheme
{
    private const DEFAULT_THEME = [
        'page_background' => '#f3f7fb',
        'card_background' => '#ffffff',
        'card_border' => '#dbe6f2',
        'card_title' => '#15324b',
        'body_text' => '#0f172a',
        'muted_text' => '#52647a',
        'link_text' => '#0a7aa8',
        'link_hover' => '#08658d',
        'page_hero_gradient_from' => '#ffffff',
        'page_hero_gradient_to' => '#eef6ff',
        'page_hero_border' => '#d8e5f2',
        'navbar_background' => '#ffffff',
        'navbar_border' => '#dbe6f2',
        'navbar_button_background' => '#f8fbff',
        'navbar_button_border' => '#cfe0ee',
        'navbar_button_icon' => '#34536e',
        'sidebar_gradient_from' => '#0b1f31',
        'sidebar_gradient_to' => '#102b42',
        'sidebar_text' => '#deecfa',
        'sidebar_muted' => '#9fb8ce',
        'sidebar_line' => '#31516a',
        'sidebar_hover_background' => '#17344d',
        'sidebar_group_background' => '#122e45',
        'sidebar_active_background' => '#1b4f74',
        'sidebar_active_text' => '#ffffff',
        'sidebar_active_icon' => '#ffffff',
        'sidebar_active_border' => '#22b3f2',
        'sidebar_brand_background' => '#16314a',
        'btn_primary_background' => '#0a7aa8',
        'btn_primary_text' => '#ffffff',
        'btn_primary_hover' => '#08658d',
        'btn_secondary_background' => '#64748b',
        'btn_secondary_text' => '#ffffff',
        'btn_secondary_hover' => '#475569',
        'btn_light_background' => '#e2e8f0',
        'btn_light_text' => '#1e293b',
        'btn_light_hover' => '#cbd5e1',
        'btn_warning_background' => '#b45309',
        'btn_warning_text' => '#ffffff',
        'btn_warning_hover' => '#92400e',
        'btn_danger_background' => '#dc2626',
        'btn_danger_text' => '#ffffff',
        'btn_danger_hover' => '#b91c1c',
        'input_background' => '#fbfdff',
        'input_border' => '#c9d9ea',
        'input_text' => '#0f172a',
        'input_focus_border' => '#4da9db',
        'input_focus_ring' => '#d9effa',
        'label_text' => '#31465c',
        'table_head_background' => '#f8fbff',
        'table_head_text' => '#405669',
        'table_border' => '#d7e1ee',
        'table_row_hover' => '#f8fbff',
    ];

    private const SECTIONS = [
        [
            'title' => 'Menu lateral',
            'description' => 'Controla el degradado, el bloque de marca y el estado activo de cada opcion del sidebar.',
            'fields' => [
                ['key' => 'sidebar_gradient_from', 'label' => 'Sidebar degradado superior'],
                ['key' => 'sidebar_gradient_to', 'label' => 'Sidebar degradado inferior'],
                ['key' => 'sidebar_brand_background', 'label' => 'Panel de marca del sidebar'],
                ['key' => 'sidebar_text', 'label' => 'Texto principal del sidebar'],
                ['key' => 'sidebar_muted', 'label' => 'Texto secundario del sidebar'],
                ['key' => 'sidebar_line', 'label' => 'Bordes y divisores del sidebar'],
                ['key' => 'sidebar_hover_background', 'label' => 'Fondo hover del menu'],
                ['key' => 'sidebar_group_background', 'label' => 'Fondo de grupos abiertos'],
                ['key' => 'sidebar_active_background', 'label' => 'Fondo de opcion activa'],
                ['key' => 'sidebar_active_text', 'label' => 'Texto de opcion activa'],
                ['key' => 'sidebar_active_icon', 'label' => 'Icono de opcion activa'],
                ['key' => 'sidebar_active_border', 'label' => 'Borde de opcion activa'],
            ],
        ],
        [
            'title' => 'Botones y acciones',
            'description' => 'Define el color de botones principales, secundarios, claros, advertencias y acciones destructivas.',
            'fields' => [
                ['key' => 'btn_primary_background', 'label' => 'Boton principal fondo'],
                ['key' => 'btn_primary_text', 'label' => 'Boton principal texto'],
                ['key' => 'btn_primary_hover', 'label' => 'Boton principal hover'],
                ['key' => 'btn_secondary_background', 'label' => 'Boton secundario fondo'],
                ['key' => 'btn_secondary_text', 'label' => 'Boton secundario texto'],
                ['key' => 'btn_secondary_hover', 'label' => 'Boton secundario hover'],
                ['key' => 'btn_light_background', 'label' => 'Boton claro fondo'],
                ['key' => 'btn_light_text', 'label' => 'Boton claro texto'],
                ['key' => 'btn_light_hover', 'label' => 'Boton claro hover'],
                ['key' => 'btn_warning_background', 'label' => 'Boton de advertencia fondo'],
                ['key' => 'btn_warning_text', 'label' => 'Boton de advertencia texto'],
                ['key' => 'btn_warning_hover', 'label' => 'Boton de advertencia hover'],
                ['key' => 'btn_danger_background', 'label' => 'Boton peligro fondo'],
                ['key' => 'btn_danger_text', 'label' => 'Boton peligro texto'],
                ['key' => 'btn_danger_hover', 'label' => 'Boton peligro hover'],
            ],
        ],
        [
            'title' => 'Formularios',
            'description' => 'Ajusta el contraste de campos, etiquetas y estados de enfoque.',
            'fields' => [
                ['key' => 'label_text', 'label' => 'Etiquetas de formulario'],
                ['key' => 'input_background', 'label' => 'Fondo de campos'],
                ['key' => 'input_border', 'label' => 'Borde de campos'],
                ['key' => 'input_text', 'label' => 'Texto de campos'],
                ['key' => 'input_focus_border', 'label' => 'Borde al enfocar'],
                ['key' => 'input_focus_ring', 'label' => 'Halo al enfocar'],
            ],
        ],
        [
            'title' => 'Tablas y contenedores',
            'description' => 'Define tarjetas, encabezados de tabla, bordes y realce de filas.',
            'fields' => [
                ['key' => 'card_background', 'label' => 'Fondo de tarjetas'],
                ['key' => 'card_border', 'label' => 'Borde de tarjetas'],
                ['key' => 'card_title', 'label' => 'Titulos de tarjetas'],
                ['key' => 'table_head_background', 'label' => 'Encabezado de tabla fondo'],
                ['key' => 'table_head_text', 'label' => 'Encabezado de tabla texto'],
                ['key' => 'table_border', 'label' => 'Bordes de tabla'],
                ['key' => 'table_row_hover', 'label' => 'Hover de filas'],
            ],
        ],
        [
            'title' => 'Fondos, navbar y texto',
            'description' => 'Cubre la lectura general, la barra superior, enlaces y el hero de cada pagina.',
            'fields' => [
                ['key' => 'page_background', 'label' => 'Fondo general de la aplicacion'],
                ['key' => 'page_hero_gradient_from', 'label' => 'Hero superior inicio'],
                ['key' => 'page_hero_gradient_to', 'label' => 'Hero superior cierre'],
                ['key' => 'page_hero_border', 'label' => 'Borde del hero'],
                ['key' => 'navbar_background', 'label' => 'Navbar fondo'],
                ['key' => 'navbar_border', 'label' => 'Navbar borde'],
                ['key' => 'navbar_button_background', 'label' => 'Boton hamburguesa fondo'],
                ['key' => 'navbar_button_border', 'label' => 'Boton hamburguesa borde'],
                ['key' => 'navbar_button_icon', 'label' => 'Boton hamburguesa icono'],
                ['key' => 'body_text', 'label' => 'Texto principal'],
                ['key' => 'muted_text', 'label' => 'Texto secundario'],
                ['key' => 'link_text', 'label' => 'Enlaces'],
                ['key' => 'link_hover', 'label' => 'Enlaces hover'],
            ],
        ],
    ];

    private const TIMEZONE_OPTIONS = [
        'Sudamerica' => [
            'America/La_Paz' => 'Bolivia - America/La_Paz (UTC-4)',
            'America/Lima' => 'Peru - America/Lima (UTC-5)',
            'America/Bogota' => 'Colombia - America/Bogota (UTC-5)',
            'America/Santiago' => 'Chile - America/Santiago',
            'America/Argentina/Buenos_Aires' => 'Argentina - Buenos Aires',
            'America/Sao_Paulo' => 'Brasil - America/Sao_Paulo',
        ],
        'Norteamerica y UTC' => [
            'America/New_York' => 'USA Este - America/New_York',
            'America/Chicago' => 'USA Central - America/Chicago',
            'UTC' => 'UTC',
        ],
    ];

    public static function defaults(): array
    {
        return self::DEFAULT_THEME;
    }

    public static function sections(): array
    {
        return self::SECTIONS;
    }

    public static function timezoneOptions(): array
    {
        return self::TIMEZONE_OPTIONS;
    }

    public static function resolve(?ConfiguracionCliente $configuracion): array
    {
        $theme = self::DEFAULT_THEME;

        if ($configuracion) {
            $theme = array_merge($theme, self::legacyOverrides($configuracion));

            if (is_array($configuracion->colores_ui)) {
                $theme = array_merge($theme, array_intersect_key($configuracion->colores_ui, self::DEFAULT_THEME));
            }
        }

        return $theme;
    }

    public static function legacyColumnsFromTheme(array $theme): array
    {
        return [
            'color_primario' => $theme['btn_primary_background'],
            'color_secundario' => $theme['link_hover'],
            'color_sidebar' => $theme['sidebar_gradient_from'],
            'color_sidebar_activo' => $theme['sidebar_active_background'],
        ];
    }

    private static function legacyOverrides(ConfiguracionCliente $configuracion): array
    {
        $overrides = [];

        if ($configuracion->color_primario) {
            $overrides['btn_primary_background'] = $configuracion->color_primario;
            $overrides['link_text'] = $configuracion->color_primario;
        }

        if ($configuracion->color_secundario) {
            $overrides['btn_primary_hover'] = $configuracion->color_secundario;
            $overrides['link_hover'] = $configuracion->color_secundario;
            $overrides['sidebar_active_border'] = $configuracion->color_secundario;
        }

        if ($configuracion->color_sidebar) {
            $overrides['sidebar_gradient_from'] = $configuracion->color_sidebar;
            $overrides['sidebar_gradient_to'] = $configuracion->color_sidebar;
        }

        if ($configuracion->color_sidebar_activo) {
            $overrides['sidebar_active_background'] = $configuracion->color_sidebar_activo;
            $overrides['sidebar_active_border'] = $configuracion->color_sidebar_activo;
        }

        return $overrides;
    }
}