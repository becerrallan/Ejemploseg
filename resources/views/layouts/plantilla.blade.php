<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>EjemploSeg - @yield('title', 'Dashboard')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-aurora-bg text-aurora-text font-sans antialiased min-h-screen selection:bg-aurora-primary selection:text-white">
    
    @include('layouts.navigation')

    <div class="flex min-h-[calc(100vh-4rem)]">
        @include('layouts.sidebar')

        <main class="flex-1 p-8 bg-aurora-bg relative overflow-hidden">
            <!-- Modern subtle background glow -->
            <div class="absolute top-0 right-0 w-96 h-96 bg-aurora-primary/10 rounded-full mix-blend-screen filter blur-[100px] pointer-events-none"></div>

            <div class="relative z-10">
                @if(session('success'))
                    <div class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 px-4 py-3 mb-6 flex items-center rounded-xl max-w-4xl mx-auto shadow-sm">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 13l4 4L19 7"></path></svg>
                        <span class="font-medium text-sm">{{ session('success') }}</span>
                    </div>
                @endif

                <div class="max-w-6xl mx-auto">
                    @yield('content')
                </div>
            </div>
        </main>
    </div>
</body>
</html>
