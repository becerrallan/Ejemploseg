@extends('layouts.plantilla')
@section('title', 'Crear Persona')

@section('content')
<div class="mb-8">
    <h2 class="text-2xl font-bold text-aurora-text mb-1">Registro de Persona</h2>
    <p class="text-aurora-muted text-sm">Ingrese los datos para registrar una nueva persona</p>
</div>

<div class="bg-aurora-card/50 backdrop-blur-md border border-aurora-border p-8 rounded-2xl shadow-lg relative max-w-2xl mx-auto">
    <form action="{{ route('personas.store') }}" method="POST" class="space-y-6 relative z-10">
        @csrf
        <div>
            <label for="nombre" class="block text-sm font-medium text-aurora-muted mb-1.5">Nombre de la persona</label>
            <input type="text" name="nombre" value="{{ old('nombre') }}" required
                   class="w-full px-4 py-3 bg-aurora-bg/50 border border-aurora-border rounded-xl focus:ring-2 focus:ring-aurora-primary focus:border-aurora-primary outline-none text-aurora-text placeholder-aurora-muted/50 transition-all duration-300">
            @error('nombre') <p class="text-red-400 text-xs mt-1.5 font-medium">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-aurora-muted mb-1.5">Correo Electrónico</label>
            <input type="email" name="email" value="{{ old('email') }}" required
                   class="w-full px-4 py-3 bg-aurora-bg/50 border border-aurora-border rounded-xl focus:ring-2 focus:ring-aurora-primary focus:border-aurora-primary outline-none text-aurora-text placeholder-aurora-muted/50 transition-all duration-300">
            @error('email') <p class="text-red-400 text-xs mt-1.5 font-medium">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-aurora-muted mb-3">Seleccione los Intereses</label>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 border border-aurora-border/50 p-5 bg-aurora-bg/30 rounded-xl">
                @foreach($intereses as $interes)
                    <label class="flex items-center cursor-pointer group">
                        <input type="checkbox" name="intereses[]" value="{{ $interes->id }}"
                               class="w-4 h-4 rounded-sm border-aurora-border text-aurora-primary focus:ring-aurora-primary bg-aurora-bg transition-colors">
                        <span class="ml-3 text-sm text-aurora-muted group-hover:text-white transition-colors">{{ $interes->nombre }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <button type="submit" 
                class="w-full py-3.5 px-4 bg-gradient-to-r from-aurora-primary to-aurora-secondary hover:opacity-90 text-white font-medium rounded-xl shadow-[0_0_15px_rgba(99,102,241,0.3)] transform hover:-translate-y-0.5 transition-all duration-300 mt-6">
            Guardar Persona
        </button>
    </form>
</div>
@endsection
