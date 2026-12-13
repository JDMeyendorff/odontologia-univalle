<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Odontología Univalle')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col">
    <nav class="bg-red-700 text-white shadow">
        <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
            <a href="{{ route('patients.index') }}" class="font-bold text-lg tracking-wide">
                Odontología Univalle
            </a>
            <div class="flex items-center gap-4 text-sm">
                <a href="{{ route('patients.index') }}" class="hover:underline font-medium">Pacientes</a>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl w-full mx-auto px-4 py-6 flex-1">
        @if (session('success'))
            <div class="mb-4 rounded-lg bg-emerald-50 border border-emerald-300 text-emerald-800 px-4 py-3 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if (session('warning'))
            <div class="mb-4 rounded-lg bg-amber-50 border border-amber-300 text-amber-800 px-4 py-3 text-sm">
                {{ session('warning') }}
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>