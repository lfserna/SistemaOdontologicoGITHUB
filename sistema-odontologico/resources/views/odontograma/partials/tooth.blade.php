@php
    $surfaceIds = $surfaceIds ?? [];
    $surfaceLabels = $surfaceLabels ?? [];

    $codigo = (string) $pieza->codigo;
    $codigoMostrado = (string) ($pieza->codigo_mostrado ?? $pieza->codigo);
    $nombreMostrado = (string) ($pieza->nombre_mostrado ?? $pieza->nombre);
    $primerDigito = substr($codigo, 0, 1);
    $ultimoDigito = substr($codigo, -1);
    $esSuperior = in_array($primerDigito, ['1', '2', '5', '6'], true);
    $superficieInternaCodigo = $esSuperior ? 'P' : 'L';
    $superficieInternaNombre = $esSuperior ? 'Palatina' : 'Lingual';
    $esIncisal = in_array($ultimoDigito, ['1', '2', '3'], true);
    $superficieMasticatoriaCodigo = $esIncisal ? 'I' : 'O';
    $superficieMasticatoriaNombre = $esIncisal ? 'Incisal' : 'Oclusal';

    $surfaceMeta = static function (string $codigoBase, string $nombreBase) use ($surfaceIds, $surfaceLabels): array {
        $label = $surfaceLabels[$codigoBase] ?? [];

        return [
            'id' => $surfaceIds[$codigoBase] ?? '',
            'codigo_base' => $codigoBase,
            'codigo_mostrado' => (string) ($label['codigo'] ?? $codigoBase),
            'nombre_mostrado' => (string) ($label['nombre'] ?? $nombreBase),
        ];
    };

    $superficieMasticatoria = $surfaceMeta($superficieMasticatoriaCodigo, $superficieMasticatoriaNombre);
    $superficieMesial = $surfaceMeta('M', 'Mesial');
    $superficieDistal = $surfaceMeta('D', 'Distal');
    $superficieVestibular = $surfaceMeta('V', 'Vestibular');
    $superficieInterna = $surfaceMeta($superficieInternaCodigo, $superficieInternaNombre);
@endphp

<button
    type="button"
    class="odo-tooth"
    data-piece-id="{{ $pieza->id }}"
    data-piece-code="{{ $codigoMostrado }}"
    data-piece-name="{{ $nombreMostrado }}"
    title="{{ $codigoMostrado }} · {{ $nombreMostrado }}"
>
    <span class="odo-tooth-code odo-tooth-code--top">{{ $codigoMostrado }}</span>
    <svg viewBox="0 0 100 120" class="odo-tooth-svg" aria-hidden="true">
        <rect x="18" y="18" width="64" height="84" rx="18" class="odo-tooth-outline" />
        <polygon points="50,16 69,32 50,48 31,32" class="odo-surface odo-surface-top" data-surface-id="{{ $superficieMasticatoria['id'] }}" data-surface-code="{{ $superficieMasticatoria['codigo_base'] }}" data-surface-code-label="{{ $superficieMasticatoria['codigo_mostrado'] }}" data-surface-name="{{ $superficieMasticatoria['nombre_mostrado'] }}"></polygon>
        <polygon points="18,34 40,50 40,85 18,102" class="odo-surface odo-surface-left" data-surface-id="{{ $superficieMesial['id'] }}" data-surface-code="{{ $superficieMesial['codigo_base'] }}" data-surface-code-label="{{ $superficieMesial['codigo_mostrado'] }}" data-surface-name="{{ $superficieMesial['nombre_mostrado'] }}"></polygon>
        <polygon points="82,34 60,50 60,85 82,102" class="odo-surface odo-surface-right" data-surface-id="{{ $superficieDistal['id'] }}" data-surface-code="{{ $superficieDistal['codigo_base'] }}" data-surface-code-label="{{ $superficieDistal['codigo_mostrado'] }}" data-surface-name="{{ $superficieDistal['nombre_mostrado'] }}"></polygon>
        <polygon points="40,50 60,50 60,72 40,72" class="odo-surface odo-surface-front" data-surface-id="{{ $superficieVestibular['id'] }}" data-surface-code="{{ $superficieVestibular['codigo_base'] }}" data-surface-code-label="{{ $superficieVestibular['codigo_mostrado'] }}" data-surface-name="{{ $superficieVestibular['nombre_mostrado'] }}"></polygon>
        <polygon points="40,74 60,74 68,100 32,100" class="odo-surface odo-surface-back" data-surface-id="{{ $superficieInterna['id'] }}" data-surface-code="{{ $superficieInterna['codigo_base'] }}" data-surface-code-label="{{ $superficieInterna['codigo_mostrado'] }}" data-surface-name="{{ $superficieInterna['nombre_mostrado'] }}"></polygon>
        <text x="50" y="67" text-anchor="middle" class="odo-tooth-symbol" data-role="symbol"></text>
    </svg>
    <span class="odo-tooth-name odo-tooth-name--bottom" title="{{ $nombreMostrado }}">{{ $nombreMostrado }}</span>
</button>
