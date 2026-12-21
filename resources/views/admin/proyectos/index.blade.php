@extends('layouts.admin')

@section('title', 'Proyectos Musicales — Ensamble Curupayty')
@section('header_title', '🎭 Proyectos y Conciertos')

@push('styles')
<style>
    .projects-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(min(100%, 320px), 1fr));
        gap: 1.25rem;
    }
    .project-card {
        background: var(--bg-surface);
        border: 1px solid var(--border-color);
        border-radius: 14px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        transition: all 0.25s ease;
    }
    .project-card:hover {
        border-color: rgba(229, 169, 60, 0.55);
        transform: translateY(-3px);
        box-shadow: 0 12px 32px rgba(0, 0, 0, 0.45);
    }
    .project-flyer-wrap {
        position: relative;
        height: 220px;
        background: radial-gradient(circle at center, #1b2436, #07090c);
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .project-flyer-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
    }
    .project-status-badge {
        position: absolute;
        top: 12px;
        right: 12px;
        padding: 0.3rem 0.7rem;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        backdrop-filter: blur(8px);
    }
    .status-confirmado { background: rgba(34, 197, 94, 0.2); color: #4ade80; border: 1px solid rgba(34, 197, 94, 0.4); }
    .status-en_preparacion { background: rgba(229, 169, 60, 0.2); color: #f6d28b; border: 1px solid rgba(229, 169, 60, 0.45); }
    .status-borrador { background: rgba(148, 163, 184, 0.2); color: #cbd5e1; border: 1px solid rgba(148, 163, 184, 0.4); }
    .status-finalizado { background: rgba(59, 130, 246, 0.2); color: #93c5fd; border: 1px solid rgba(59, 130, 246, 0.4); }
    .status-cancelado { background: rgba(239, 68, 68, 0.2); color: #fca5a5; border: 1px solid rgba(239, 68, 68, 0.4); }
    .project-body {
        padding: 1.25rem;
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 0.85rem;
    }
    .project-stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 0.5rem;
        padding-top: 0.75rem;
        border-top: 1px solid var(--border-color);
    }
    .project-stat {
        background: rgba(255, 255, 255, 0.025);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 8px;
        padding: 0.5rem;
        text-align: center;
    }
    .project-stat-val {
        font-size: 1.05rem;
        font-weight: 700;
        color: #fff;
    }
    .project-stat-lbl {
        font-size: 0.7rem;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
</style>
@endpush

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; margin-bottom: 1.75rem;">
    <div>
        <h2 style="font-family: 'Cinzel', serif; font-size: 1.6rem; color: #f6d28b; margin-bottom: 0.25rem;">
            Bloque de Proyectos Musicales
        </h2>
        <p style="color: var(--text-secondary); font-size: 0.92rem;">
            Gestioná conciertos, repertorio con matriz de partituras, músicos con enlaces mágicos por WhatsApp, detalles técnicos y presupuestos.
        </p>
    </div>
    <a href="{{ route('admin.proyectos.create') }}" class="btn-gold">
        <i class="fa-solid fa-plus"></i> Nuevo Proyecto
    </a>
</div>

@if($proyectos->isEmpty())
    <div class="card" style="text-align: center; padding: 3.5rem 1.5rem;">
        <div style="font-size: 2.5rem; margin-bottom: 0.75rem;">🎭</div>
        <h3 style="margin-bottom: 0.5rem;">Todavía no hay proyectos creados</h3>
        <p style="color: var(--text-secondary); margin-bottom: 1.5rem;">Creá el primer proyecto para gestionar su repertorio, músicos y producción.</p>
        <a href="{{ route('admin.proyectos.create') }}" class="btn-gold">
            <i class="fa-solid fa-plus"></i> Crear Primer Proyecto
        </a>
    </div>
@else
    <div class="projects-grid">
        @foreach($proyectos as $proyecto)
            <div class="project-card">
                <a href="{{ route('admin.proyectos.show', $proyecto) }}" class="project-flyer-wrap" style="text-decoration: none;">
                    @if($proyecto->flyer_url)
                        <img src="{{ $proyecto->flyer_url }}" alt="Flyer {{ $proyecto->nombre }}">
                    @else
                        <div style="text-align: center; color: var(--accent-gold); opacity: 0.8;">
                            <i class="fa-solid fa-music" style="font-size: 2.5rem; margin-bottom: 0.5rem;"></i>
                            <div style="font-family: 'Cinzel', serif; font-size: 0.9rem;">{{ $proyecto->nombre }}</div>
                        </div>
                    @endif
                    <span class="project-status-badge status-{{ $proyecto->estado }}">
                        {{ str_replace('_', ' ', $proyecto->estado) }}
                    </span>
                </a>

                <div class="project-body">
                    <div>
                        <h3 style="font-family: 'Cinzel', serif; font-size: 1.2rem; color: #fff; margin-bottom: 0.25rem;">
                            {{ $proyecto->nombre }}
                        </h3>
                        @if($proyecto->subtitulo)
                            <div style="font-size: 0.85rem; color: var(--text-secondary);">{{ $proyecto->subtitulo }}</div>
                        @endif
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 0.35rem; font-size: 0.86rem; color: #cbd5e1;">
                        <div>
                            <i class="fa-regular fa-calendar" style="color: var(--accent-gold); width: 18px;"></i>
                            {{ $proyecto->fecha_formateada }}
                            @if($proyecto->hora)
                                · <strong style="color: #f6d28b;">{{ $proyecto->hora }}</strong>
                            @endif
                        </div>
                        @if($proyecto->lugar)
                            <div>
                                <i class="fa-solid fa-location-dot" style="color: var(--accent-gold); width: 18px;"></i>
                                {{ $proyecto->lugar }}
                            </div>
                        @endif
                    </div>

                    <div class="project-stats">
                        <div class="project-stat">
                            <div class="project-stat-val">{{ $proyecto->obras_count }}</div>
                            <div class="project-stat-lbl">Obras</div>
                        </div>
                        <div class="project-stat">
                            <div class="project-stat-val">{{ $proyecto->musicos_count }}</div>
                            <div class="project-stat-lbl">Músicos</div>
                        </div>
                        @if($isAdmin)
                            <div class="project-stat">
                                <div class="project-stat-val" style="color: var(--accent-gold); font-size: 0.88rem;">
                                    {{ \App\Models\Proyecto::formatGs($proyecto->total_presupuesto_gs) }}
                                </div>
                                <div class="project-stat-lbl">Total</div>
                            </div>
                        @else
                            <div class="project-stat">
                                <div class="project-stat-val">{{ $proyecto->costos_count }}</div>
                                <div class="project-stat-lbl">Ítems Téc.</div>
                            </div>
                        @endif
                    </div>

                    <div style="display: flex; gap: 0.5rem; margin-top: auto; padding-top: 0.5rem;">
                        <a href="{{ route('admin.proyectos.show', $proyecto) }}" class="btn-gold" style="flex: 1; justify-content: center;">
                            <i class="fa-solid fa-sliders"></i> Gestionar Proyecto
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
