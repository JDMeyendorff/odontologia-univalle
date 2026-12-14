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

    <section class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
        <h1 class="text-2xl font-semibold text-gray-900">
            Bienvenido, {{ auth()->user()->name }}
        </h1>

        <p class="mt-3 text-gray-600">
            Has iniciado sesión correctamente en el sistema.
        </p>

        <p class="mt-4 text-gray-700">
            Tu rol:
            <span class="ml-1 inline-flex rounded-full bg-blue-100 px-3 py-1 text-sm font-medium text-blue-800">
                {{ $roleLabels[auth()->user()->role] ?? 'Sin rol asignado' }}
            </span>
        </p>

        <p class="mt-4 text-gray-600">
            Desde aquí podrás acceder a las funcionalidades
            correspondientes a tu perfil.
        </p>
    </section>
@endsection