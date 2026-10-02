<aside class="w-64 bg-aurora-card border-r border-aurora-border min-h-[calc(100vh-4rem)] relative z-10">
    <div class="p-6">
        <h3 class="text-aurora-muted text-xs tracking-wider uppercase mb-4 font-bold">
            Navegación
        </h3>
        <ul class="space-y-1.5">
            <li>
                <a href="{{ route('dashboard') }}" 
                   class="block px-4 py-2.5 rounded-xl text-aurora-text/80 hover:text-white hover:bg-aurora-primary/20 hover:border-aurora-primary/30 border border-transparent transition-all duration-300 font-medium">
                   📊 Panel Principal
                </a>
            </li>
            <li>
                <a href="{{ route('intereses.create') }}" 
                   class="block px-4 py-2.5 rounded-xl text-aurora-text/80 hover:text-white hover:bg-aurora-primary/20 hover:border-aurora-primary/30 border border-transparent transition-all duration-300 font-medium">
                   ✨ Crear Interés
                </a>
            </li>
            <li>
                <a href="{{ route('personas.create') }}" 
                   class="block px-4 py-2.5 rounded-xl text-aurora-text/80 hover:text-white hover:bg-aurora-primary/20 hover:border-aurora-primary/30 border border-transparent transition-all duration-300 font-medium">
                   👤 Crear Persona
                </a>
            </li>
        </ul>

        <div class="h-px w-full bg-aurora-border/50 my-6"></div>

        <h3 class="text-aurora-muted text-xs tracking-wider uppercase mb-4 font-bold">
            Seguridad
        </h3>
        <ul class="space-y-1.5">
            <li>
                <a href="{{ route('usuarios.index') }}" 
                   class="block px-4 py-2.5 rounded-xl text-aurora-text/80 hover:text-white hover:bg-aurora-secondary/20 hover:border-aurora-secondary/30 border border-transparent transition-all duration-300 font-medium">
                   👥 Gestión de Usuarios
                </a>
            </li>
        </ul>
    </div>
</aside>
