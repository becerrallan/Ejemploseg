<nav class="bg-aurora-card/80 backdrop-blur-md border-b border-aurora-border relative z-20">
    <div class="max-w-7xl mx-auto px-6 flex justify-between h-16 items-center">
        <a href="{{ route('dashboard') }}" class="font-bold text-2xl tracking-tight bg-clip-text text-transparent bg-gradient-to-r from-aurora-primary to-aurora-secondary hover:opacity-80 transition-opacity duration-300">
            EjemploSeg
        </a>

        <div class="flex items-center space-x-6">
            <span class="text-sm font-medium text-aurora-text/80 border-r border-aurora-border pr-6">
                {{ Auth::user()->name }}
            </span>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-sm font-medium tracking-wide text-aurora-muted hover:text-red-400 transition-colors duration-300">
                    Cerrar sesión
                </button>
            </form>
        </div>
    </div>
</nav>
