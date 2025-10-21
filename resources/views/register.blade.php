@extends('layouts.main')

@section('title', 'Registro')

@section('content')
<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow-lg p-4" style="width: 100%; max-width: 400px; border-radius: 12px;">
        <h3 class="text-center mb-4">Crear cuenta</h3>

        <form method="POST" action="{{ route('register.custom') }}">
            @csrf

            <!-- Nombre -->
            <div class="mb-3">
                <label for="name" class="form-label">Nombre completo</label>
                <input type="text" name="name" id="name"
                        class="form-control @error('name') is-invalid @enderror"
                        placeholder="Juan Pérez" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Email -->
            <div class="mb-3">
                <label for="email" class="form-label">Correo electrónico</label>
                <input type="email" name="email" id="email"
                        class="form-control @error('email') is-invalid @enderror"
                        placeholder="usuario@correo.com" required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Contraseña -->
            <div class="mb-3">
                <label for="password" class="form-label">Contraseña</label>
                <input type="password" name="password" id="password"
                        class="form-control @error('password') is-invalid @enderror"
                        placeholder="••••••••" required>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Confirmar contraseña -->
            <div class="mb-3">
                <label for="confirmpassword" class="form-label">Confirmar contraseña</label>
                <input type="password" name="confirmpassword" id="confirmpassword"
                        class="form-control @error('confirmpassword') is-invalid @enderror"
                        placeholder="••••••••" required>
                @error('confirmpassword')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Términos -->
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" id="terms" required>
                <label class="form-check-label" for="terms">
                    Acepto los <a href="#" class="text-primary text-decoration-none">términos y condiciones</a>
                </label>
            </div>

            <!-- Botón -->
            <button type="submit" class="btn btn-primary w-100">Registrarme</button>

            <!-- Enlace de inicio de sesión -->
            <div class="text-center mt-3">
                <small>¿Ya tienes cuenta? <a href="{{ url('signin') }}">Inicia sesión</a></small>
            </div>
        </form>
    </div>
</div>
@endsection
