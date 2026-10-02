@extends('layouts.plantilla')
@section('title', 'Dashboard')

@section('content')
<div class="mb-10">
    <h2 class="text-3xl font-bold text-aurora-text mb-1">Panel Principal</h2>
    <p class="text-aurora-muted text-sm">Resumen general de su cuenta, {{ Auth::user()->name }}</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="bg-aurora-card/50 backdrop-blur-md border border-aurora-border p-6 rounded-2xl shadow-lg relative group hover:border-aurora-primary/50 transition-all duration-300">
        <div class="absolute inset-0 bg-gradient-to-br from-aurora-primary/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 rounded-2xl"></div>
        <div class="relative z-10">
            <h3 class="text-aurora-muted text-sm font-semibold uppercase tracking-wider mb-2">Total Personas</h3>
            <p class="text-4xl font-bold text-white group-hover:text-aurora-primary transition-colors duration-300">{{ $totalPersonas }}</p>
        </div>
    </div>

    <div class="bg-aurora-card/50 backdrop-blur-md border border-aurora-border p-6 rounded-2xl shadow-lg relative group hover:border-aurora-secondary/50 transition-all duration-300">
        <div class="absolute inset-0 bg-gradient-to-br from-aurora-secondary/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 rounded-2xl"></div>
        <div class="relative z-10">
            <h3 class="text-aurora-muted text-sm font-semibold uppercase tracking-wider mb-2">Total Intereses</h3>
            <p class="text-4xl font-bold text-white group-hover:text-aurora-secondary transition-colors duration-300">{{ $totalIntereses }}</p>
        </div>
    </div>

    <div class="bg-aurora-card/50 backdrop-blur-md border border-aurora-border p-6 rounded-2xl shadow-lg relative group hover:border-emerald-500/50 transition-all duration-300">
        <div class="absolute inset-0 bg-gradient-to-br from-emerald-500/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 rounded-2xl"></div>
        <div class="relative z-10">
            <h3 class="text-aurora-muted text-sm font-semibold uppercase tracking-wider mb-2">Total Usuarios</h3>
            <p class="text-4xl font-bold text-white group-hover:text-emerald-400 transition-colors duration-300">{{ $totalUsuarios }}</p>
        </div>
    </div>
</div>
@endsection
