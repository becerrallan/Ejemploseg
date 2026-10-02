@extends('layouts.plantilla')
@section('title', 'Crear Interés')

@section('content')
<div class="mb-8">
    <h2 class="text-2xl font-bold text-aurora-text mb-1">Nuevo Interés</h2>
    <p class="text-aurora-muted text-sm">Registre un nuevo interés para el sistema</p>
</div>

<div class="bg-aurora-card/50 backdrop-blur-md border border-aurora-border p-8 rounded-2xl shadow-lg relative max-w-2xl mx-auto">
    <form action="{{ route('intereses.store') }}" method="POST" class="space-y-6 relative z-10">
        @csrf
        <div>
            <label for="nombre" class="block text-sm font-medium text-aurora-muted mb-1.5">Nombre del Interés</label>
            <input type="text" name="nombre" value="{{ old('nombre') }}" required
                   class="w-full px-4 py-3 bg-aurora-bg/50 border border-aurora-border rounded-xl focus:ring-2 focus:ring-aurora-primary focus:border-aurora-primary outline-none text-aurora-text placeholder-aurora-muted/50 transition-all duration-300">
            @error('nombre') <p class="text-red-400 text-xs mt-1.5 font-medium">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="descripcion" class="block text-sm font-medium text-aurora-muted mb-1.5">Descripción</label>
            <textarea name="descripcion" required rows="4"
                      class="w-full px-4 py-3 bg-aurora-bg/50 border border-aurora-border rounded-xl focus:ring-2 focus:ring-aurora-primary focus:border-aurora-primary outline-none text-aurora-text placeholder-aurora-muted/50 transition-all duration-300 resize-none">{{ old('descripcion') }}</textarea>
            @error('descripcion') <p class="text-red-400 text-xs mt-1.5 font-medium">{{ $message }}</p> @enderror
        </div>

        <button type="submit" 
                class="w-full py-3.5 px-4 bg-gradient-to-r from-aurora-primary to-aurora-secondary hover:opacity-90 text-white font-medium rounded-xl shadow-[0_0_15px_rgba(99,102,241,0.3)] transform hover:-translate-y-0.5 transition-all duration-300 mt-6">
            Guardar Interés
        </button>
    </form>
</div>
@endsection
