@extends('layouts.guest')

@section('title', 'Setup inicial')

@section('content')
    <div class="card">
        <h1>Setup inicial</h1>
        <p>Crea el primer cliente, sucursal y usuario administrador.</p>

        @if ($errors->any())
            <div class="alert alert-error">
                <ul style="margin:0;padding-left:18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('seguridad.setup.store') }}">
            @csrf

            <div class="row two">
                <div>
                    <label for="cliente_codigo">Codigo cliente</label>
                    <input id="cliente_codigo" name="cliente_codigo" value="{{ old('cliente_codigo') }}" required>
                </div>
                <div>
                    <label for="cliente_nombre">Nombre cliente</label>
                    <input id="cliente_nombre" name="cliente_nombre" value="{{ old('cliente_nombre') }}" required>
                </div>
            </div>

            <label for="cliente_email">Email cliente</label>
            <input id="cliente_email" name="cliente_email" type="email" value="{{ old('cliente_email') }}">

            <div class="row two">
                <div>
                    <label for="sucursal_codigo">Codigo sucursal</label>
                    <input id="sucursal_codigo" name="sucursal_codigo" value="{{ old('sucursal_codigo') }}" required>
                </div>
                <div>
                    <label for="sucursal_nombre">Nombre sucursal</label>
                    <input id="sucursal_nombre" name="sucursal_nombre" value="{{ old('sucursal_nombre') }}" required>
                </div>
            </div>

            <div class="row two">
                <div>
                    <label for="usuario_nombres">Nombres usuario</label>
                    <input id="usuario_nombres" name="usuario_nombres" value="{{ old('usuario_nombres') }}" required>
                </div>
                <div>
                    <label for="usuario_apellidos">Apellidos usuario</label>
                    <input id="usuario_apellidos" name="usuario_apellidos" value="{{ old('usuario_apellidos') }}" required>
                </div>
            </div>

            <div class="row two">
                <div>
                    <label for="usuario_username">Username</label>
                    <input id="usuario_username" name="usuario_username" value="{{ old('usuario_username') }}" required>
                </div>
                <div>
                    <label for="usuario_email">Email usuario</label>
                    <input id="usuario_email" name="usuario_email" type="email" value="{{ old('usuario_email') }}">
                </div>
            </div>

            <div class="row two">
                <div>
                    <label for="usuario_password">Contrasena</label>
                    <input id="usuario_password" name="usuario_password" type="password" required>
                </div>
                <div>
                    <label for="usuario_password_confirmation">Confirmar contrasena</label>
                    <input id="usuario_password_confirmation" name="usuario_password_confirmation" type="password" required>
                </div>
            </div>

            <button class="btn" type="submit">Crear setup inicial</button>
        </form>

        <a class="small-link" href="{{ route('seguridad.login.form') }}">Volver al login</a>
    </div>
@endsection
