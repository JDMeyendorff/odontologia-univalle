@extends('layouts.app')

@section('title', 'Panel principal')

@section('content')
    @php
        $roleLabels = [
            'admin' => 'Administrador',
            'reception' => 'Recepción',
            'dentist' => 'Odontólogo',
        ];
    @endphp

    <section class="panel">
        <h1>Bienvenido, {{ auth()->user()->name }}</h1>

        <p>
            Has iniciado sesión correctamente en el sistema.
        </p>

        <p>
            Tu rol:
            <span class="role">
                {{ $roleLabels[auth()->user()->role] ?? 'Sin rol asignado' }}
            </span>
        </p>

        <p>
            Desde aquí podrás acceder a las funcionalidades
            correspondientes a tu perfil.
        </p>
    </section>
@endsection