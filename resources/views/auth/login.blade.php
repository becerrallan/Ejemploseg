@extends('layouts.guest')
@section('content')
    <div class="text-center mb-8">
        <h2 class="text-2xl font-semibold text-aurora-text mb-2">Bienvenido de vuelta</h2>
        <p class="text-aurora-muted text-sm">Ingrese a su cuenta de EjemploSeg</p>
    </div>

    <form action="{{ route('login') }}" method="POST" class="space-y-5">
        @csrf
        <div>
            <label for="email" class="block text-sm font-medium text-aurora-muted mb-1.5">Correo electrónico</label>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus
                   class="w-full px-4 py-3 bg-aurora-bg/50 border border-aurora-border rounded-xl focus:ring-2 focus:ring-aurora-primary focus:border-aurora-primary outline-none text-aurora-text placeholder-aurora-muted/50 transition-all duration-300" placeholder="su@correo.com">
            @error('email') <p class="text-red-400 text-xs mt-1.5 font-medium">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="password" class="block text-sm font-medium text-aurora-muted mb-1.5">Contraseña</label>
            <input type="password" name="password" required
                   class="w-full px-4 py-3 bg-aurora-bg/50 border border-aurora-border rounded-xl focus:ring-2 focus:ring-aurora-primary focus:border-aurora-primary outline-none text-aurora-text placeholder-aurora-muted/50 transition-all duration-300" placeholder="••••••••">
        </div>
        
        <label class="flex items-center cursor-pointer group w-max">
            <input type="checkbox" name="remember" class="w-4 h-4 rounded-sm border-aurora-border text-aurora-primary focus:ring-aurora-primary bg-aurora-bg transition-colors">
            <span class="ml-3 text-sm text-aurora-muted group-hover:text-aurora-text transition-colors">Recordarme</span>
        </label>

        <button type="submit" 
                class="w-full py-3.5 px-4 bg-gradient-to-r from-aurora-primary to-aurora-secondary hover:opacity-90 text-white font-medium rounded-xl shadow-[0_0_15px_rgba(99,102,241,0.3)] transform hover:-translate-y-0.5 transition-all duration-300 mt-6">
            Acceder
        </button>

        <p class="text-center text-sm text-aurora-muted mt-6">
            ¿Aún no tiene cuenta?
            <a href="{{ route('register') }}" class="font-medium text-aurora-primary hover:text-aurora-secondary transition-colors hover:underline">Regístrese aquí</a>
        </p>
    </form>
@endsection
