<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>EjemploSeg - @yield('title', 'Acceso')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-aurora-bg text-aurora-text antialiased min-h-screen font-sans selection:bg-aurora-primary selection:text-white">

    <div class="min-h-screen flex flex-col items-center justify-center p-6 relative overflow-hidden">
        <!-- Modern glowing orbs for Midnight Aurora theme -->
        <div class="absolute top-[-20%] left-[-10%] w-96 h-96 bg-aurora-secondary/30 rounded-full mix-blend-screen filter blur-[128px] animate-pulse pointer-events-none"></div>
        <div class="absolute bottom-[-20%] right-[-10%] w-96 h-96 bg-aurora-primary/30 rounded-full mix-blend-screen filter blur-[128px] animate-pulse pointer-events-none" style="animation-delay: 2s;"></div>

        <a href="/" class="text-4xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-aurora-primary to-aurora-secondary mb-10 tracking-tight hover:scale-105 transition-transform duration-300 z-10">
            EjemploSeg
        </a>

        <div class="w-full max-w-md bg-white/5 backdrop-blur-xl border border-white/10 rounded-2xl shadow-[0_8px_32px_0_rgba(0,0,0,0.36)] p-10 z-10 relative overflow-hidden">
            <!-- Top glow effect on card -->
            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-transparent via-aurora-primary to-transparent opacity-50"></div>

            @if(session('success'))
                <div class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 px-4 py-3 rounded-xl mb-6 flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 13l4 4L19 7"></path></svg>
                    <span class="font-medium text-sm">{{ session('success') }}</span>
                </div>
            @endif

            <div class="relative z-10">
                @yield('content')
            </div>
        </div>
    </div>

</body>
</html>
