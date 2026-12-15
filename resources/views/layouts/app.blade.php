<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Panel') - Odontología Univalle</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100 font-sans text-slate-800 antialiased">
    <header class="border-b border-slate-200 bg-white shadow-sm">
        <div class="mx-auto flex max-w-7xl flex-col gap-4 px-6 py-4 lg:flex-row lg:items-center lg:justify-between">
            <a href="{{ route('dashboard') }}"
               class="shrink-0 text-lg font-bold tracking-tight text-teal-800">
                Odontología Univalle
            </a>

            <nav class="flex flex-wrap items-center gap-2" aria-label="Navegación principal">
                @php
                    $navigationItems = [
                        ['label' => 'Inicio', 'route' => 'dashboard'],
                        ['label' => 'Pacientes', 'route' => 'patients.index'],
                        ['label' => 'Agenda', 'route' => 'appointments.index'],
                        ['label' => 'Odontólogos', 'route' => 'dentists.index'],
                        ['label' => 'Especialidades', 'route' => 'specialties.index'],
                        ['label' => 'Consultorios', 'route' => 'offices.index'],
                        ['label' => 'Tratamientos', 'route' => 'treatments.index'],
                    ];
                @endphp

                @foreach ($navigationItems as $item)
                    <a
                        href="{{ route($item['route']) }}"
                        @if (request()->routeIs($item['route'])) aria-current="page" @endif
                        class="rounded-lg px-3 py-2 text-sm font-medium transition
                            {{ request()->routeIs($item['route'])
                                ? 'bg-teal-100 text-teal-900'
                                : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                @csrf

                <button
                    type="submit"
                    class="rounded-lg bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-200 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:ring-offset-2">
                    Cerrar sesión
                </button>
            </form>
        </div>
    </header>

    <main class="mx-auto w-full max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        @yield('content')
    </main>
</body>
</html>
