@extends('layouts.guest')

@section('title', 'Login')

@section('content')
    <div class="card">
        <h1>Ingreso al sistema</h1>
        <p>Inicia sesion con tu usuario y contrasena.</p>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible">
                <div class="alert-shell">
                    <div>{{ session('success') }}</div>
                    <button type="button" class="alert-close" aria-label="Cerrar alerta">&times;</button>
                </div>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error alert-dismissible">
                <div class="alert-shell">
                    <ul style="margin:0;padding-left:18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="alert-close" aria-label="Cerrar alerta">&times;</button>
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('seguridad.login.submit') }}">
            @csrf

            <label for="username">Usuario</label>
            <input id="username" name="username" value="{{ old('username') }}" required>

            <label for="password">Contrasena</label>
            <input id="password" name="password" type="password" required>

            <button class="btn" type="submit">Entrar</button>
        </form>

        <a class="small-link" href="{{ route('seguridad.setup.form') }}">No hay usuarios? Ejecutar setup inicial</a>
    </div>
@endsection
