<div class="card" style="margin-bottom:12px;">
    <div style="display:flex;justify-content:space-between;gap:10px;align-items:center;flex-wrap:wrap;">
        <div>
            <h1 style="margin:0 0 4px;">Citas</h1>
            <p class="muted" style="margin:0;">Gestion central de agenda, listado y calendario clinico.</p>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
            <a href="{{ route('citas.index') }}" class="btn {{ ($active ?? '') === 'agenda' ? '' : 'btn-secondary' }}">Ver agenda</a>
            <a href="{{ route('citas.listado') }}" class="btn {{ ($active ?? '') === 'listado' ? '' : 'btn-secondary' }}">Ver listado</a>
            <a href="{{ route('citas.calendario') }}" class="btn {{ ($active ?? '') === 'calendario' ? '' : 'btn-secondary' }}">Ver calendario</a>
            @permiso('citas.crear')
            <a href="{{ route('citas.create') }}" class="btn">+ Nueva cita</a>
            @endpermiso
        </div>
    </div>
</div>
