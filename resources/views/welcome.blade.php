<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'KanbanPro') }}</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .glass-nav {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }
        .hero-glow {
            background: radial-gradient(circle at 50% 50%, rgba(99, 102, 241, 0.15) 0%, rgba(255, 255, 255, 0) 50%);
        }
    </style>
</head>
<body class="font-sans antialiased bg-gray-50 text-slate-800 selection:bg-indigo-500 selection:text-white">
    <div class="relative min-h-screen flex flex-col overflow-hidden">
        
        <!-- Background Elements -->
        <div class="fixed inset-0 pointer-events-none">
            <div class="absolute top-[-10%] right-[-5%] w-[500px] h-[500px] rounded-full bg-purple-200/40 blur-[100px]"></div>
            <div class="absolute bottom-[-10%] left-[-5%] w-[600px] h-[600px] rounded-full bg-indigo-200/40 blur-[100px]"></div>
        </div>

        <!-- Navigation -->
        <nav class="fixed w-full z-50 glass-nav border-b border-indigo-50/50 transition-all duration-300">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-20 items-center">
                    <div class="flex items-center gap-3 group cursor-pointer">
                        <div class="bg-gradient-to-br from-indigo-600 to-violet-600 text-white p-2 rounded-xl shadow-lg shadow-indigo-200 group-hover:shadow-indigo-300 transition-all duration-300 group-hover:-rotate-3">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2"></path></svg>
                        </div>
                        <span class="text-2xl font-bold tracking-tight text-slate-900">Kanban<span class="text-indigo-600">Pro</span></span>
                    </div>
                    <div class="flex items-center gap-6">
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ url('/dashboard') }}" class="font-medium text-slate-600 hover:text-indigo-600 transition-colors">Dashboard</a>
                            @else
                                <a href="{{ route('login') }}" class="font-medium text-slate-600 hover:text-indigo-600 transition-colors hidden sm:block">Iniciar Sesión</a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="px-6 py-2.5 bg-slate-900 text-white font-medium rounded-full hover:bg-slate-800 transition-all shadow-lg hover:shadow-xl hover:-translate-y-0.5">
                                        Comenzar Gratis
                                    </a>
                                @endif
                            @endauth
                        @endif
                    </div>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <main class="flex-grow pt-32 pb-20 relative z-10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                
                <h1 class="text-6xl md:text-7xl lg:text-8xl font-bold tracking-tight text-slate-900 mb-8 leading-[1.1]">
                    Organiza tu trabajo <br>
                    <span class="bg-clip-text text-transparent bg-gradient-to-r from-indigo-600 via-violet-600 to-purple-600">sin límites.</span>
                </h1>
                
                <p class="mt-6 text-xl text-slate-600 max-w-2xl mx-auto mb-12 leading-relaxed">
                    La plataforma definitiva para equipos ágiles. Gestiona tareas, colabora en tiempo real y alcanza tus objetivos con una interfaz diseñada para fluir.
                </p>
                
                <div class="flex flex-col sm:flex-row justify-center gap-4 mb-20">
                    <a href="{{ route('register') }}" class="px-8 py-4 bg-indigo-600 text-white text-lg font-bold rounded-2xl hover:bg-indigo-700 transition-all shadow-xl shadow-indigo-200 hover:shadow-2xl hover:shadow-indigo-300 hover:-translate-y-1">
                        Crear Cuenta Gratis
                    </a>
                    <a href="#features" class="px-8 py-4 bg-white text-slate-700 border border-slate-200 text-lg font-bold rounded-2xl hover:bg-slate-50 transition-all shadow-sm hover:shadow-md hover:-translate-y-1">
                        Descubrir Más
                    </a>
                </div>

                <!-- Abstract Dashboard Preview -->
                <div class="relative max-w-5xl mx-auto rounded-3xl p-2 bg-white/40 border border-white/50 backdrop-blur-sm shadow-2xl shadow-indigo-100/50 transform hover:scale-[1.01] transition-transform duration-700">
                    <img src="https://images.unsplash.com/photo-1611224885990-ab7363d1f2a9?q=80&w=2839&auto=format&fit=crop" alt="App Interface" class="rounded-2xl shadow-inner border border-slate-100/50 w-full h-auto object-cover opacity-90">
                    <div class="absolute inset-0 bg-gradient-to-t from-gray-50 via-transparent to-transparent h-1/3 bottom-0 rounded-b-2xl"></div>
                </div>
            </div>

            <!-- Features Grid -->
            <div id="features" class="py-32 relative">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center mb-20">
                        <h2 class="text-3xl md:text-4xl font-bold text-slate-900 mb-4">Potencia tu flujo de trabajo</h2>
                        <p class="text-lg text-slate-500">Herramientas simples pero poderosas para equipos modernos.</p>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <!-- Card 1 -->
                        <div class="group p-8 rounded-3xl bg-white border border-slate-100 shadow-lg shadow-slate-100/50 hover:shadow-xl hover:shadow-indigo-100/50 hover:border-indigo-100 transition-all duration-300">
                            <div class="w-16 h-16 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-600 mb-6 group-hover:scale-110 transition-transform duration-300">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                            </div>
                            <h3 class="text-xl font-bold text-slate-900 mb-3">Tableros Flexibles</h3>
                            <p class="text-slate-600 leading-relaxed">Personaliza columnas, etiquetas y flujos. Adapta el tablero a tu metodología, no al revés.</p>
                        </div>

                        <!-- Card 2 -->
                        <div class="group p-8 rounded-3xl bg-white border border-slate-100 shadow-lg shadow-slate-100/50 hover:shadow-xl hover:shadow-purple-100/50 hover:border-purple-100 transition-all duration-300">
                            <div class="w-16 h-16 bg-purple-50 rounded-2xl flex items-center justify-center text-purple-600 mb-6 group-hover:scale-110 transition-transform duration-300">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            </div>
                            <h3 class="text-xl font-bold text-slate-900 mb-3">Automatización</h3>
                            <p class="text-slate-600 leading-relaxed">Deja que el sistema trabaje por ti. Mueve tarjetas, asigna responsables y envía notificaciones automáticamente.</p>
                        </div>

                        <!-- Card 3 -->
                        <div class="group p-8 rounded-3xl bg-white border border-slate-100 shadow-lg shadow-slate-100/50 hover:shadow-xl hover:shadow-emerald-100/50 hover:border-emerald-100 transition-all duration-300">
                            <div class="w-16 h-16 bg-emerald-50 rounded-2xl flex items-center justify-center text-emerald-600 mb-6 group-hover:scale-110 transition-transform duration-300">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            </div>
                            <h3 class="text-xl font-bold text-slate-900 mb-3">Equipos Conectados</h3>
                            <p class="text-slate-600 leading-relaxed">Comentarios, menciones y actividad en tiempo real. Mantén a todos en la misma página.</p>
                        </div>
                    </div>
                </div>
            </div>
        </main>

    </div>
</body>
</html>
