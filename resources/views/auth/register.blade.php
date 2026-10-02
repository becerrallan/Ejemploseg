@extends('layouts.guest')
@section('content')
    <div class="text-center mb-8">
        <h2 class="text-2xl font-semibold text-aurora-text mb-2">Crear Cuenta</h2>
        <p class="text-aurora-muted text-sm">Únase a la familia de EjemploSeg</p>
    </div>

    <form action="{{ route('register') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label for="name" class="block text-sm font-medium text-aurora-muted mb-1.5">Nombre completo</label>
            <input type="text" name="name" value="{{ old('name') }}" required autofocus
                   class="w-full px-4 py-3 bg-aurora-bg/50 border border-aurora-border rounded-xl focus:ring-2 focus:ring-aurora-primary focus:border-aurora-primary outline-none text-aurora-text placeholder-aurora-muted/50 transition-all duration-300" placeholder="Juan Pérez">
            @error('name') <p class="text-red-400 text-xs mt-1.5 font-medium">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="email" class="block text-sm font-medium text-aurora-muted mb-1.5">Correo electrónico</label>
            <input type="email" name="email" value="{{ old('email') }}" required
                   class="w-full px-4 py-3 bg-aurora-bg/50 border border-aurora-border rounded-xl focus:ring-2 focus:ring-aurora-primary focus:border-aurora-primary outline-none text-aurora-text placeholder-aurora-muted/50 transition-all duration-300" placeholder="su@correo.com">
            @error('email') <p class="text-red-400 text-xs mt-1.5 font-medium">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="password" class="block text-sm font-medium text-aurora-muted mb-1.5">Contraseña</label>
            <input type="password" name="password" required
                   class="w-full px-4 py-3 bg-aurora-bg/50 border border-aurora-border rounded-xl focus:ring-2 focus:ring-aurora-primary focus:border-aurora-primary outline-none text-aurora-text placeholder-aurora-muted/50 transition-all duration-300" placeholder="••••••••">
        </div>
        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-aurora-muted mb-1.5">Confirmar contraseña</label>
            <input type="password" name="password_confirmation" required
                   class="w-full px-4 py-3 bg-aurora-bg/50 border border-aurora-border rounded-xl focus:ring-2 focus:ring-aurora-primary focus:border-aurora-primary outline-none text-aurora-text placeholder-aurora-muted/50 transition-all duration-300" placeholder="••••••••">
        </div>
        
        <button type="submit" 
                class="w-full py-3.5 px-4 bg-gradient-to-r from-aurora-primary to-aurora-secondary hover:opacity-90 text-white font-medium rounded-xl shadow-[0_0_15px_rgba(99,102,241,0.3)] transform hover:-translate-y-0.5 transition-all duration-300 mt-6">
            Registrarme
        </button>
        
        <p class="text-center text-sm text-aurora-muted mt-6">
            ¿Ya tiene cuenta?
            <a href="{{ route('login') }}" class="font-medium text-aurora-primary hover:text-aurora-secondary transition-colors hover:underline">Inicie sesión aquí</a>
        </p>
    </form>
@endsection
