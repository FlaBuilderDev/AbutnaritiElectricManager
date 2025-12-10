<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Abutnariti Electric Manager | Soluciones Energéticas</title>
    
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
                    },
                    fontFamily: {
                        sans: ['Figtree', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <style>
        .glow-text {
            text-shadow: 0 0 30px rgba(37, 99, 235, 0.5);
        }
        .glass-nav {
            background: rgba(15, 23, 42, 0.7);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
    </style>
</head>
<body class="antialiased bg-midnight text-slate-300 selection:bg-accent selection:text-white overflow-x-hidden">

    <nav class="fixed w-full z-50 glass-nav transition-all duration-300">
        <div class="max-w-7xl mx-auto px-6 h-20 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <x-application-logo class="block h-9 w-auto" />
                <span class="text-lg sm:text-xl font-bold tracking-wide text-white">Abutnariti<span class="text-accent">Electric Manager</span></span>
            </div>

            <div class="hidden md:flex gap-8 text-sm font-medium">
                <a href="#inicio" class="hover:text-white transition-colors">Inicio</a>
                <a href="#servicios" class="hover:text-white transition-colors">Servicios</a>
                <a href="#proyectos" class="hover:text-white transition-colors">Proyectos</a>
                <a href="#nosotros" class="hover:text-white transition-colors">Empresa</a>
            </div>

            <div class="flex items-center gap-4">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="group px-5 py-2 text-sm font-bold text-white bg-card border border-slate-700 rounded-full hover:border-accent hover:bg-accent/10 transition-all flex items-center gap-2">
                            <span>Panel</span>
                            <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform"></i>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-medium hover:text-white transition">Acceso</a>
                        <a href="#contacto" class="hidden sm:block px-5 py-2.5 text-sm font-bold text-white bg-accent rounded-full hover:bg-blue-500 shadow-lg shadow-blue-600/20 transition-transform hover:scale-105">
                            Pedir Presupuesto
                        </a>
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <section id="inicio" class="relative min-h-screen flex items-center justify-center pt-20 overflow-hidden">
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[800px] h-[500px] bg-accent/20 rounded-full blur-[120px] -z-10"></div>
        
        <div class="max-w-5xl mx-auto px-6 text-center z-10">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-900/30 border border-blue-500/30 text-blue-400 text-xs font-bold uppercase tracking-wider mb-8">
                <span class="w-2 h-2 rounded-full bg-blue-400 animate-pulse"></span>
                Disponible 24/7 para urgencias
            </div>
            
            <h1 class="text-5xl sm:text-7xl font-bold text-white leading-tight mb-6">
                Ingeniería Eléctrica <br />
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-cyan-300 glow-text">Del Futuro</span>
            </h1>
            
            <p class="text-xl text-slate-400 max-w-2xl mx-auto mb-10 leading-relaxed">
                Expertos en instalaciones de alta tensión, energía solar fotovoltaica y domótica avanzada. Transformamos espacios con energía eficiente y segura.
            </p>
            
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="#contacto" class="w-full sm:w-auto px-8 py-4 bg-accent text-white font-bold rounded-xl shadow-xl shadow-blue-600/20 hover:bg-blue-500 transition-all flex items-center justify-center gap-2">
                    <i data-lucide="phone-call" class="w-5 h-5"></i>
                    Llamar Ahora
                </a>
                <a href="#servicios" class="w-full sm:w-auto px-8 py-4 bg-card border border-slate-700 text-white font-bold rounded-xl hover:bg-slate-700 transition-all flex items-center justify-center gap-2">
                    Ver Servicios
                    <i data-lucide="chevron-down" class="w-5 h-5"></i>
                </a>
            </div>

            <div class="mt-16 grid grid-cols-2 md:grid-cols-4 gap-8 border-t border-slate-800 pt-8">
                <div>
                    <p class="text-3xl font-bold text-white">15+</p>
                    <p class="text-sm text-slate-500">Años Experiencia</p>
                </div>
                <div>
                    <p class="text-3xl font-bold text-white">500+</p>
                    <p class="text-sm text-slate-500">Proyectos</p>
                </div>
                <div>
                    <p class="text-3xl font-bold text-white">100%</p>
                    <p class="text-sm text-slate-500">Garantía</p>
                </div>
                <div>
                    <p class="text-3xl font-bold text-white">24h</p>
                    <p class="text-sm text-slate-500">Asistencia</p>
                </div>
            </div>
        </div>
    </section>

    <section id="servicios" class="py-24 bg-card/30 relative">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-blue-500 font-bold tracking-wide uppercase text-sm mb-2">Nuestros Servicios</h2>
                <h3 class="text-3xl md:text-4xl font-bold text-white">Soluciones Integrales</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                
                <div class="md:col-span-2 bg-card border border-slate-700 rounded-2xl p-8 hover:border-accent/50 transition-colors group relative overflow-hidden">
                    <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                        <i data-lucide="sun" class="w-32 h-32 text-accent"></i>
                    </div>
                    <div class="bg-orange-500/10 w-12 h-12 rounded-lg flex items-center justify-center mb-6 text-orange-500">
                        <i data-lucide="zap" class="w-6 h-6"></i>
                    </div>
                    <h4 class="text-2xl font-bold text-white mb-2">Energía Solar Fotovoltaica</h4>
                    <p class="text-slate-400 max-w-md">Instalación completa de placas solares para autoconsumo industrial y residencial. Reduce tu factura hasta un 70%.</p>
                </div>

                <div class="bg-card border border-slate-700 rounded-2xl p-8 hover:border-accent/50 transition-colors">
                    <div class="bg-blue-500/10 w-12 h-12 rounded-lg flex items-center justify-center mb-6 text-blue-500">
                        <i data-lucide="lightbulb" class="w-6 h-6"></i>
                    </div>
                    <h4 class="text-xl font-bold text-white mb-2">Iluminación LED</h4>
                    <p class="text-slate-400 text-sm">Estudios lumínicos y modernización de sistemas para máximo ahorro.</p>
                </div>

                <div class="bg-card border border-slate-700 rounded-2xl p-8 hover:border-accent/50 transition-colors">
                    <div class="bg-green-500/10 w-12 h-12 rounded-lg flex items-center justify-center mb-6 text-green-500">
                        <i data-lucide="battery-charging" class="w-6 h-6"></i>
                    </div>
                    <h4 class="text-xl font-bold text-white mb-2">Cargadores V.E.</h4>
                    <p class="text-slate-400 text-sm">Puntos de recarga para vehículos eléctricos en garajes comunitarios y privados.</p>
                </div>

                <div class="md:col-span-2 bg-card border border-slate-700 rounded-2xl p-8 hover:border-accent/50 transition-colors group">
                    <div class="bg-purple-500/10 w-12 h-12 rounded-lg flex items-center justify-center mb-6 text-purple-500">
                        <i data-lucide="factory" class="w-6 h-6"></i>
                    </div>
                    <h4 class="text-2xl font-bold text-white mb-2">Mantenimiento Industrial</h4>
                    <p class="text-slate-400 max-w-md">Gestión preventiva y correctiva de cuadros eléctricos, automatismos y líneas de producción.</p>
                </div>

            </div>
        </div>
    </section>

    <section class="py-20 relative overflow-hidden">
        <div class="absolute inset-0 bg-accent/10 -skew-y-3 transform origin-bottom-right"></div>
        <div class="max-w-4xl mx-auto px-6 text-center relative z-10">
            <h2 class="text-3xl md:text-5xl font-bold text-white mb-6">¿Listo para empezar tu proyecto?</h2>
            <p class="text-lg text-slate-300 mb-8">Ofrecemos presupuestos detallados sin compromiso en menos de 24 horas.</p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="#contacto" class="px-8 py-4 bg-white text-midnight font-bold rounded-xl hover:bg-slate-200 transition shadow-lg">
                    Contactar Ahora
                </a>
                <a href="tel:+34645525252" class="px-8 py-4 border border-slate-600 text-white font-bold rounded-xl hover:bg-slate-800 transition flex items-center justify-center gap-2">
                    <i data-lucide="phone" class="w-5 h-5"></i>
                    +34 645 525 252
                </a>
            </div>
        </div>
    </section>

    <footer id="contacto" class="bg-midnight border-t border-slate-800 pt-16 pb-8">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
            
            <div class="col-span-1 md:col-span-2">
                <div class="flex items-center gap-2 mb-4">
                    <x-application-logo class="block h-8 w-auto" />
                    <span class="text-xl font-bold text-white">Abutnariti<span class="text-accent">Electric Manager</span></span>
                </div>
                <p class="text-slate-400 max-w-sm">
                    Llevamos la energía donde la necesitas. Profesionales cualificados comprometidos con la calidad y la seguridad en cada instalación.
                </p>
            </div>

            <div>
                <h4 class="text-white font-bold mb-4">Contacto</h4>
                <ul class="space-y-3 text-slate-400">
                    <li class="flex items-center gap-2">
                        <i data-lucide="map-pin" class="w-4 h-4 text-accent"></i>
                        Calle Principal, 123
                    </li>
                    <li class="flex items-center gap-2">
                        <i data-lucide="phone" class="w-4 h-4 text-accent"></i>
                        +34 645 525 252
                    </li>
                    <li class="flex items-center gap-2">
                        <i data-lucide="mail" class="w-4 h-4 text-accent"></i>
                        <span class="text-sm">info@abutnaritielectricmanager.com</span>
                    </li>
                </ul>
            </div>

            <div>
                <h4 class="text-white font-bold mb-4">Legal</h4>
                <ul class="space-y-3 text-slate-400 text-sm">
                    <li><a href="#" class="hover:text-accent">Aviso Legal</a></li>
                    <li><a href="#" class="hover:text-accent">Privacidad</a></li>
                    <li><a href="#" class="hover:text-accent">Cookies</a></li>
                </ul>
            </div>
        </div>
        
        <div class="text-center text-slate-600 text-sm pt-8 border-t border-slate-800">
            &copy; {{ date('Y') }} Abutnariti Electric Manager. Todos los derechos reservados.
        </div>
    </footer>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>