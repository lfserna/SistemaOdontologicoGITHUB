@php
    $contacto = old('contacto_emergencia_nombre') !== null
        ? [
            'nombre' => old('contacto_emergencia_nombre'),
            'telefono' => old('contacto_emergencia_telefono'),
            'parentesco' => old('contacto_emergencia_parentesco'),
            'observaciones' => old('contacto_emergencia_observaciones'),
        ]
        : [
            'nombre' => $paciente->contactosEmergencia[0]->nombre ?? '',
            'telefono' => $paciente->contactosEmergencia[0]->telefono ?? '',
            'parentesco' => $paciente->contactosEmergencia[0]->parentesco ?? '',
            'observaciones' => $paciente->contactosEmergencia[0]->observaciones ?? '',
        ];
@endphp

<section class="ui-section">
    <h3 class="ui-section-title"><span class="ui-section-index">1</span>Datos personales</h3>
    <div class="ui-grid ui-grid-3">
        <div class="ui-field">
            <label>Nombres *</label>
            <input name="nombres" value="{{ old('nombres', $paciente->nombres) }}" required>
            @error('nombres')<small class="error-text">{{ $message }}</small>@enderror
        </div>
        <div class="ui-field">
            <label>Primer apellido *</label>
            <input name="primer_apellido" value="{{ old('primer_apellido', $paciente->primer_apellido) }}" required>
            @error('primer_apellido')<small class="error-text">{{ $message }}</small>@enderror
        </div>
        <div class="ui-field">
            <label>Segundo apellido</label>
            <input name="segundo_apellido" value="{{ old('segundo_apellido', $paciente->segundo_apellido) }}">
            @error('segundo_apellido')<small class="error-text">{{ $message }}</small>@enderror
        </div>
        <div class="ui-field">
            <label>Fecha de nacimiento</label>
            <input type="date" name="fecha_nacimiento" value="{{ old('fecha_nacimiento', optional($paciente->fecha_nacimiento)->format('Y-m-d')) }}">
            @error('fecha_nacimiento')<small class="error-text">{{ $message }}</small>@enderror
        </div>
        <div class="ui-field">
            <label>Sexo *</label>
            <select name="sexo_id" required>
                <option value="">Seleccionar...</option>
                @foreach($sexos as $sexo)
                    <option value="{{ $sexo->id }}" @selected((int) old('sexo_id', $paciente->sexo_id) === (int) $sexo->id)>{{ $sexo->nombre }}</option>
                @endforeach
            </select>
            @error('sexo_id')<small class="error-text">{{ $message }}</small>@enderror
        </div>
        <div class="ui-field">
            <label>Estado civil</label>
            <select name="estado_civil_id">
                <option value="">Seleccionar...</option>
                @foreach($estadosCiviles as $estadoCivil)
                    <option value="{{ $estadoCivil->id }}" @selected((int) old('estado_civil_id', $paciente->estado_civil_id) === (int) $estadoCivil->id)>{{ $estadoCivil->nombre }}</option>
                @endforeach
            </select>
            @error('estado_civil_id')<small class="error-text">{{ $message }}</small>@enderror
        </div>
    </div>
</section>

<section class="ui-section">
    <h3 class="ui-section-title"><span class="ui-section-index">2</span>Identificacion</h3>
    <div class="ui-grid ui-grid-3">
        <div class="ui-field">
            <label>Tipo de identificacion *</label>
            <select name="tipo_identificacion_id" required>
                <option value="">Seleccionar...</option>
                @foreach($tiposIdentificacion as $tipo)
                    <option value="{{ $tipo->id }}" @selected((int) old('tipo_identificacion_id', $paciente->tipo_identificacion_id) === (int) $tipo->id)>
                        {{ $tipo->nombre }} ({{ $tipo->codigo }})
                    </option>
                @endforeach
            </select>
            @error('tipo_identificacion_id')<small class="error-text">{{ $message }}</small>@enderror
        </div>
        <div class="ui-field">
            <label>Numero de identificacion *</label>
            <input name="numero_identificacion" value="{{ old('numero_identificacion', $paciente->numero_identificacion) }}" required>
            @error('numero_identificacion')<small class="error-text">{{ $message }}</small>@enderror
        </div>
        <div class="ui-field">
            <label>Codigo paciente</label>
            <input value="{{ $paciente->codigo_paciente ?: 'Se genera automaticamente' }}" disabled>
        </div>
    </div>
</section>

<section class="ui-section">
    <h3 class="ui-section-title"><span class="ui-section-index">3</span>Contacto</h3>
    <div class="ui-grid ui-grid-3">
        <div class="ui-field">
            <label>Telefono</label>
            <input name="telefono" value="{{ old('telefono', $paciente->telefono) }}">
        </div>
        <div class="ui-field">
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email', $paciente->email) }}">
            @error('email')<small class="error-text">{{ $message }}</small>@enderror
        </div>
        <div class="ui-field">
            <label>Direccion</label>
            <input name="direccion" value="{{ old('direccion', $paciente->direccion) }}">
        </div>
        <div class="ui-field">
            <label>Barrio / Vereda</label>
            <input name="barrio_vereda" value="{{ old('barrio_vereda', $paciente->barrio_vereda) }}">
        </div>
        <div class="ui-field">
            <label>Ciudad</label>
            <input name="ciudad" value="{{ old('ciudad', $paciente->ciudad) }}">
        </div>
    </div>
</section>

<section class="ui-section">
    <h3 class="ui-section-title"><span class="ui-section-index">4</span>Informacion complementaria</h3>
    <div class="ui-grid ui-grid-3">
        <div class="ui-field">
            <label>Ocupacion</label>
            <input name="ocupacion" value="{{ old('ocupacion', $paciente->ocupacion) }}">
        </div>
        <div class="ui-field">
            <label>Regimen de salud</label>
            <input name="regimen_salud" value="{{ old('regimen_salud', $paciente->regimen_salud) }}">
        </div>
        <div class="ui-field">
            <label>EPS</label>
            <input name="eps" value="{{ old('eps', $paciente->eps) }}">
        </div>
        <div class="ui-field">
            <label>Subsidio</label>
            <input name="subsidio" value="{{ old('subsidio', $paciente->subsidio) }}">
        </div>
    </div>
</section>

<section class="ui-section">
    <h3 class="ui-section-title"><span class="ui-section-index">5</span>Responsable y acompanante</h3>
    <div class="ui-grid ui-grid-3">
        <div class="ui-field">
            <label>Acompanante nombre</label>
            <input name="acompanante_nombre" value="{{ old('acompanante_nombre', $paciente->acompanante_nombre) }}">
        </div>
        <div class="ui-field">
            <label>Acompanante telefono</label>
            <input name="acompanante_telefono" value="{{ old('acompanante_telefono', $paciente->acompanante_telefono) }}">
        </div>
        <div class="ui-field">
            <label>Responsable nombre</label>
            <input name="responsable_nombre" value="{{ old('responsable_nombre', $paciente->responsable_nombre) }}">
        </div>
        <div class="ui-field">
            <label>Responsable telefono</label>
            <input name="responsable_telefono" value="{{ old('responsable_telefono', $paciente->responsable_telefono) }}">
        </div>
        <div class="ui-field">
            <label>Parentesco</label>
            <input name="parentesco" value="{{ old('parentesco', $paciente->parentesco) }}">
        </div>
    </div>
</section>

<section class="ui-section">
    <h3 class="ui-section-title"><span class="ui-section-index">6</span>Contacto de emergencia</h3>
    <div class="ui-grid ui-grid-3">
        <div class="ui-field">
            <label>Nombre</label>
            <input name="contacto_emergencia_nombre" value="{{ $contacto['nombre'] }}">
        </div>
        <div class="ui-field">
            <label>Telefono</label>
            <input name="contacto_emergencia_telefono" value="{{ $contacto['telefono'] }}">
        </div>
        <div class="ui-field">
            <label>Parentesco</label>
            <input name="contacto_emergencia_parentesco" value="{{ $contacto['parentesco'] }}">
        </div>
        <div class="ui-field ui-col-full">
            <label>Observaciones</label>
            <textarea name="contacto_emergencia_observaciones" rows="2">{{ $contacto['observaciones'] }}</textarea>
        </div>
    </div>
</section>

<section class="ui-section">
    <h3 class="ui-section-title"><span class="ui-section-index">7</span>Observaciones</h3>
    <div class="ui-field">
        <textarea name="observaciones" rows="4">{{ old('observaciones', $paciente->observaciones) }}</textarea>
    </div>
</section>
