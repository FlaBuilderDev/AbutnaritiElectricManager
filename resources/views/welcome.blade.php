<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Abutnariti Electric Manager | Software de Gestión</title>
    
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:300,400,500,600,700,800&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        midnight: '#0f172a',
                        card: '#1e293b',
                        accent: '#2563eb', // Blue-600
                        secondary: '#64748b' // Slate-500
                    },
                    fontFamily: {
                        sans: ['Figtree', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="antialiased bg-midnight text-slate-300 selection:bg-accent selection:text-white">

    <nav class="fixed w-full z-50 bg-midnight/90 backdrop-blur border-b border-slate-800">
        <div class="max-w-7xl mx-auto px-6 h-20 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="bg-accent p-2 rounded-lg flex items-center justify-center shadow-lg shadow-blue-500/20">
                    <svg class="w-5 h-5 text-white fill-current" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>
                
                <span class="text-lg sm:text-xl font-bold tracking-wide text-white">
                    Abutnariti<span class="text-accent">Electric Manager</span>
                </span>
            </div>

            <div class="flex items-center gap-4">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="font-bold text-white bg-accent px-5 py-2 rounded-lg hover:bg-blue-600 transition flex items-center gap-2">
                            <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                            Ir al Panel
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-semibold text-white hover:text-accent transition">
                            Iniciar Sesión
                        </a>
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <section class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden">
        <div class="max-w-4xl mx-auto px-6 text-center relative z-10">
            
            <div class="inline-block mb-6 px-4 py-1.5 rounded-full bg-blue-900/30 border border-blue-500/30 text-blue-400 text-sm font-semibold">
                Proyecto Final de Ciclo - Desarrollo Web
            </div>

            <h1 class="text-4xl md:text-6xl font-bold text-white mb-6 leading-tight">
                Gestión Integral para <br/>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-cyan-300">Empresas de Instalaciones</span>
            </h1>
            
            <p class="text-lg text-slate-400 max-w-2xl mx-auto mb-10 leading-relaxed">
                <strong>Abutnariti Electric Manager</strong> es una aplicación web tipo CRM/ERP diseñada para digitalizar la gestión diaria de una PYME. Soluciona la pérdida de papeles, agiliza los presupuestos y ofrece control total sobre las obras.
            </p>
            
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                @auth
                    <a href="{{ url('/dashboard') }}" class="px-8 py-4 bg-accent text-white font-bold rounded-xl shadow-lg hover:bg-blue-600 transition flex items-center justify-center gap-2">
                        Acceder a la Aplicación
                        <i data-lucide="arrow-right" class="w-5 h-5"></i>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-8 py-4 bg-accent text-white font-bold rounded-xl shadow-lg hover:bg-blue-600 transition flex items-center justify-center gap-2">
                        Acceder al Sistema
                        <i data-lucide="log-in" class="w-5 h-5"></i>
                    </a>
                @endauth
                <a href="#funcionalidades" class="px-8 py-4 bg-card border border-slate-700 text-white font-bold rounded-xl hover:bg-slate-800 transition">
                    Ver Funcionalidades
                </a>
            </div>
        </div>
        
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[800px] h-[600px] bg-accent/5 rounded-full blur-[120px] -z-10"></div>
    </section>

    <section id="funcionalidades" class="py-24 bg-card/30">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-accent font-bold uppercase tracking-wider mb-2 text-sm">Módulos del Sistema</h2>
                <h3 class="text-3xl font-bold text-white">¿Qué permite hacer la aplicación?</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                
                <div class="bg-card p-8 rounded-2xl border border-slate-700 hover:border-accent/50 transition group">
                    <div class="w-12 h-12 bg-blue-500/10 rounded-lg flex items-center justify-center text-blue-400 mb-6">
                        <i data-lucide="users" class="w-6 h-6"></i>
                    </div>
                    <h4 class="text-xl font-bold text-white mb-3">Gestión de Clientes</h4>
                    <p class="text-slate-400 text-sm leading-relaxed">
                        Base de datos unificada para dar de alta, editar y consultar la información de contacto de todos los clientes de la empresa.
                    </p>
                </div>

                <div class="bg-card p-8 rounded-2xl border border-slate-700 hover:border-accent/50 transition group">
                    <div class="w-12 h-12 bg-orange-500/10 rounded-lg flex items-center justify-center text-orange-400 mb-6">
                        <i data-lucide="file-text" class="w-6 h-6"></i>
                    </div>
                    <h4 class="text-xl font-bold text-white mb-3">Generador de Presupuestos</h4>
                    <p class="text-slate-400 text-sm leading-relaxed">
                        Creación de presupuestos seleccionando cliente y productos. Cálculo automático de totales y <strong>generación de PDF</strong> listo para enviar.
                    </p>
                </div>

                <div class="bg-card p-8 rounded-2xl border border-slate-700 hover:border-accent/50 transition group">
                    <div class="w-12 h-12 bg-green-500/10 rounded-lg flex items-center justify-center text-green-400 mb-6">
                        <i data-lucide="briefcase" class="w-6 h-6"></i>
                    </div>
                    <h4 class="text-xl font-bold text-white mb-3">Control de Trabajos (OT)</h4>
                    <p class="text-slate-400 text-sm leading-relaxed">
                        Seguimiento de instalaciones. Control de estados (Pendiente, En Curso, Finalizado), registro de horas invertidas y facturación prevista.
                    </p>
                </div>

                <div class="bg-card p-8 rounded-2xl border border-slate-700 hover:border-accent/50 transition group">
                    <div class="w-12 h-12 bg-purple-500/10 rounded-lg flex items-center justify-center text-purple-400 mb-6">
                        <i data-lucide="package" class="w-6 h-6"></i>
                    </div>
                    <h4 class="text-xl font-bold text-white mb-3">Catálogo de Productos</h4>
                    <p class="text-slate-400 text-sm leading-relaxed">
                        Módulo para gestionar el inventario de materiales eléctricos y mano de obra, manteniendo los precios siempre actualizados.
                    </p>
                </div>

                <div class="bg-card p-8 rounded-2xl border border-slate-700 hover:border-accent/50 transition group">
                    <div class="w-12 h-12 bg-red-500/10 rounded-lg flex items-center justify-center text-red-400 mb-6">
                        <i data-lucide="bar-chart-3" class="w-6 h-6"></i>
                    </div>
                    <h4 class="text-xl font-bold text-white mb-3">Panel de Control</h4>
                    <p class="text-slate-400 text-sm leading-relaxed">
                        Vista resumen con gráficas visuales y contadores (KPIs) para ver el estado del negocio y el volumen de datos de un vistazo.
                    </p>
                </div>

                 <div class="bg-card p-8 rounded-2xl border border-slate-700 hover:border-accent/50 transition group">
                    <div class="w-12 h-12 bg-cyan-500/10 rounded-lg flex items-center justify-center text-cyan-400 mb-6">
                        <i data-lucide="shield-check" class="w-6 h-6"></i>
                    </div>
                    <h4 class="text-xl font-bold text-white mb-3">Seguridad y Usuarios</h4>
                    <p class="text-slate-400 text-sm leading-relaxed">
                        Gestión de usuarios con acceso seguro para proteger la información sensible de la empresa y sus clientes.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <section class="py-20 border-t border-slate-800 bg-midnight">
        <div class="max-w-5xl mx-auto px-6 text-center">
            <h2 class="text-2xl font-bold text-white mb-10">Tecnologías Utilizadas</h2>
            
            <div class="flex flex-wrap justify-center items-center gap-8 md:gap-16 opacity-70">
                <div class="flex flex-col items-center gap-2">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/9/9a/Laravel.svg" class="h-10 w-auto" alt="Laravel">
                    <span class="text-xs text-slate-400 font-semibold">Laravel 11</span>
                </div>
                <div class="flex flex-col items-center gap-2">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/d/d5/Tailwind_CSS_Logo.svg" class="h-10 w-auto" alt="Tailwind">
                    <span class="text-xs text-slate-400 font-semibold">Tailwind CSS</span>
                </div>
                <div class="flex flex-col items-center gap-2">
                    <img src="https://www.mysql.com/common/logos/logo-mysql-170x115.png" class="h-10 w-auto bg-white rounded p-1" alt="MySQL">
                    <span class="text-xs text-slate-400 font-semibold">MySQL</span>
                </div>
                <div class="flex flex-col items-center gap-2">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/c/c2/GitHub_Invertocat_Logo.svg" class="h-10 w-auto bg-white rounded-full p-0.5" alt="GitHub">
                    <span class="text-xs text-slate-400 font-semibold">GitHub</span>
                </div>
            </div>
            
            <p class="mt-10 text-sm text-slate-500 max-w-2xl mx-auto">
                El proyecto implementa un diseño oscuro ("Dark Mode") personalizado para mejorar la usabilidad y ha sido desarrollado siguiendo el patrón MVC.
            </p>
        </div>
    </section>

    <footer class="py-8 border-t border-slate-800 text-center bg-midnight">
        <p class="text-sm text-slate-500">
            &copy; {{ date('Y') }} Abutnariti Electric Manager. Proyecto de Desarrollo de Aplicaciones Web.
        </p>
    </footer>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>