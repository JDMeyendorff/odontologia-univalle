@extends('layouts.guest')

@section('title', 'Iniciar sesión')

@section('content')
    <main class="auth-card">
        <h1>Odontología Univalle</h1>

        <p class="subtitle">
            Inicia sesión para acceder al sistema.
        </p>

        @if ($errors->any())
            <div class="error" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.store') }}">
            @csrf

            <label for="email">Correo electrónico</label>

            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                autocomplete="username"
                required
                autofocus
            >

            <label for="password">Contraseña</label>

            <input
                type="password"
                id="password"
                name="password"
                autocomplete="current-password"
                required
            >

            <label class="remember">
                <input type="checkbox" name="remember" value="1">
                Recordarme
            </label>

            <button type="submit">
                Iniciar sesión
            </button>
        </form>
    </main>
@endsection