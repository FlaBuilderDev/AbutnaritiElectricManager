<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>@yield('title','App')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-900 text-slate-100">

    <div class="max-w-6xl mx-auto py-6 px-4">

        {{-- CABECERA GLOBAL --}}
        <header class="mb-6">
            <div class="flex items-center justify-between rounded-xl border border-slate-700 bg-slate-900/60 px-5 py-3">
                {{-- Enlace a dashboard --}}
                <a href="{{ route('dashboard') }}" class="font-semibold text-slate-100">
                    Inicio
                </a>

                {{-- Enlaces de navegación --}}
                <a href="{{ route('works.index') }}"
                    class="px-3 py-2 text-sm {{ request()->routeIs('works.*') ? 'text-white font-semibold' : 'text-slate-300' }}">
                    Trabajos
                </a>

                {{-- Lado derecho vacío (si quieres, luego ponemos más cosas) --}}
                <div></div>
            </div>
        </header>

        {{-- Contenido de cada página --}}
        @yield('content')
    </div>

</body>
</html>