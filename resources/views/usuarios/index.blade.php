@extends('layouts.plantilla')
@section('title', 'Gestión de Usuarios')

@section('content')
<div class="mb-8 flex justify-between items-end">
    <div>
        <h2 class="text-2xl font-bold text-aurora-text mb-1">Lista de Usuarios</h2>
        <p class="text-aurora-muted text-sm">Administración de usuarios registrados</p>
    </div>
</div>

<div class="bg-aurora-card/50 backdrop-blur-md border border-aurora-border rounded-2xl shadow-lg overflow-hidden relative">
    <div class="overflow-x-auto relative z-10">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-aurora-bg/80 border-b border-aurora-border">
                    <th class="p-5 text-xs uppercase tracking-wider font-semibold text-aurora-muted">ID</th>
                    <th class="p-5 text-xs uppercase tracking-wider font-semibold text-aurora-muted">Nombre</th>
                    <th class="p-5 text-xs uppercase tracking-wider font-semibold text-aurora-muted">Email</th>
                    <th class="p-5 text-xs uppercase tracking-wider font-semibold text-aurora-muted">Fecha Registro</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-aurora-border/50">
                @foreach($usuarios as $usuario)
                <tr class="hover:bg-aurora-primary/5 transition-colors group">
                    <td class="p-5 text-aurora-muted text-sm font-medium">{{ $usuario->id }}</td>
                    <td class="p-5 text-aurora-text font-medium group-hover:text-aurora-primary transition-colors">{{ $usuario->name }}</td>
                    <td class="p-5 text-aurora-muted text-sm">{{ $usuario->email }}</td>
                    <td class="p-5 text-aurora-muted text-sm">{{ $usuario->created_at->format('d/m/Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
