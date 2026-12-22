@extends('layouts.admin')

@section('title', $proyecto->nombre . ' — Proyectos Curupayty')
@section('header_title', '🎭 ' . $proyecto->nombre)

@push('styles')
<style>
    .proj-hero {
        display: grid;
        grid-template-columns: 200px 1fr;
        gap: 1.5rem;
        background: linear-gradient(135deg, #10151f 0%, #0b0f17 100%);
        border: 1px solid rgba(229, 169, 60, 0.25);
        border-radius: 14px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        position: relative;
        overflow: hidden;
    }
    .proj-flyer-box {
        width: 200px;
        aspect-ratio: 3 / 4;
        border-radius: 10px;
        overflow: hidden;
        border: 1px solid rgba(229, 169, 60, 0.4);
        background: #07090c;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 10px 30px rgba(0,0,0,0.6);
    }
    .proj-flyer-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .kpi-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(175px, 1fr));
        gap: 0.85rem;
        margin-top: 1.15rem;
    }
    .kpi-card {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid var(--border-color);
        border-radius: 10px;
        padding: 0.85rem 1rem;
    }
    .kpi-card.gold {
        background: rgba(229, 169, 60, 0.07);
        border-color: rgba(229, 169, 60, 0.35);
    }
    .kpi-lbl {
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: var(--text-muted);
        margin-bottom: 0.25rem;
    }
    .kpi-val {
        font-size: 1.25rem;
        font-weight: 700;
        color: #fff;
    }
    .kpi-card.gold .kpi-val {
        color: #f6d28b;
    }

    /* Tabs */
    .tabs-bar {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        border-bottom: 1px solid var(--border-color);
        margin-bottom: 1.5rem;
        padding-bottom: 0.5rem;
    }
    .tab-btn {
        background: transparent;
        border: 1px solid transparent;
        color: var(--text-secondary);
        padding: 0.65rem 1.15rem;
        border-radius: 8px;
        font-size: 0.9rem;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.2s;
    }
    .tab-btn:hover {
        color: #fff;
        background: rgba(255, 255, 255, 0.04);
    }
    .tab-btn.active {
        background: rgba(229, 169, 60, 0.14);
        border-color: rgba(229, 169, 60, 0.45);
        color: #f6d28b;
    }
    .tab-panel { display: none; }
    .tab-panel.active { display: block; }

    /* Pills & Badges */
    .pill {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.22rem 0.65rem;
        border-radius: 999px;
        font-size: 0.74rem;
        font-weight: 700;
        letter-spacing: 0.03em;
    }
    .pill-cantado { background: rgba(168, 85, 247, 0.18); color: #d8b4fe; border: 1px solid rgba(168, 85, 247, 0.35); }
    .pill-instrumental { background: rgba(59, 130, 246, 0.18); color: #93c5fd; border: 1px solid rgba(59, 130, 246, 0.35); }
    .pill-ok { background: rgba(34, 197, 94, 0.15); color: #4ade80; border: 1px solid rgba(34, 197, 94, 0.35); }
    .pill-warn { background: rgba(245, 158, 11, 0.15); color: #fbbf24; border: 1px solid rgba(245, 158, 11, 0.35); }
    .pill-muted { background: rgba(148, 163, 184, 0.15); color: #cbd5e1; border: 1px solid rgba(148, 163, 184, 0.3); }
    .pill-lock { background: rgba(229, 169, 60, 0.14); color: #f6d28b; border: 1px solid rgba(229, 169, 60, 0.4); }

    .btn-wa {
        background: linear-gradient(135deg, #25D366, #128C7E);
        color: #fff !important;
        border: none;
        padding: 0.42rem 0.8rem;
        border-radius: 6px;
        font-size: 0.8rem;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        cursor: pointer;
        transition: all 0.2s;
    }
    .btn-wa:hover {
        filter: brightness(1.08);
        transform: translateY(-1px);
    }
    .btn-icon {
        background: rgba(255,255,255,0.04);
        border: 1px solid var(--border-color);
        color: var(--text-secondary);
        padding: 0.38rem 0.65rem;
        border-radius: 6px;
        font-size: 0.8rem;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        transition: all 0.15s;
    }
    .btn-icon:hover {
        border-color: var(--accent-gold);
        color: var(--accent-gold);
    }
    .btn-icon.danger:hover {
        border-color: #ef4444;
        color: #f87171;
    }

    /* Native Modal */
    .modal-backdrop {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(5, 7, 10, 0.82);
        backdrop-filter: blur(4px);
        z-index: 100;
        align-items: center;
        justify-content: center;
        padding: 1rem;
        overflow-y: auto;
    }
    .modal-backdrop.open { display: flex; }
    .modal-box {
        background: #0f141e;
        border: 1px solid rgba(229, 169, 60, 0.35);
        border-radius: 14px;
        max-width: 640px;
        width: 100%;
        padding: 1.5rem;
        max-height: 90vh;
        overflow-y: auto;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.8);
    }
    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.15rem;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid var(--border-color);
    }

    audio.mini-audio {
        height: 36px;
        width: 230px;
        border-radius: 999px;
        background: #18202e;
        color-scheme: dark;
    }

    @media (max-width: 780px) {
        .proj-hero {
            grid-template-columns: 1fr;
            padding: 1rem;
            gap: 1rem;
        }
        .proj-flyer-box {
            width: 140px;
            margin: 0 auto;
        }
        .kpi-row {
            grid-template-columns: repeat(2, 1fr);
            gap: 0.6rem;
        }
        .kpi-card {
            padding: 0.65rem 0.75rem;
        }
        .kpi-val {
            font-size: 1rem;
        }
        .tabs-bar {
            flex-wrap: nowrap;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
            padding-bottom: 0.6rem;
            gap: 0.4rem;
        }
        .tabs-bar::-webkit-scrollbar { display: none; }
        .tab-btn {
            white-space: nowrap;
            flex-shrink: 0;
            padding: 0.55rem 0.85rem;
            font-size: 0.82rem;
        }
        .modal-box {
            padding: 1.1rem;
            max-height: 92vh;
            border-radius: 12px;
        }
        .modal-box form [style*="grid-template-columns"] {
            grid-template-columns: 1fr !important;
        }
        audio.mini-audio {
            width: 185px;
        }
    }
</style>
@endpush

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem; margin-bottom: 1rem;">
    <a href="{{ route('admin.proyectos.index') }}" class="btn-outline btn-sm">
        <i class="fa-solid fa-arrow-left"></i> Todos los Proyectos
    </a>
    @if($isAdmin)
        <form action="{{ route('admin.proyectos.destroy', $proyecto) }}" method="POST" data-confirm="¿Eliminar el proyecto <strong>{{ $proyecto->nombre }}</strong> junto con sus obras, músicos y costos?" data-danger="true" data-title="¿Eliminar Proyecto?">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-icon danger">
                <i class="fa-solid fa-trash"></i> Eliminar Proyecto
            </button>
        </form>
    @endif
</div>

@if($errors->any())
    <div class="alert-box alert-danger">
        <strong>Revisá los datos ingresados:</strong>
        <ul style="margin-left: 1.2rem; margin-top: 0.35rem;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- HERO DEL PROYECTO --}}
<div class="proj-hero">
    <div class="proj-flyer-box">
        @if($proyecto->flyer_url)
            <a href="{{ $proyecto->flyer_url }}" target="_blank" title="Ver flyer en tamaño completo" style="display:block; width:100%; height:100%;">
                <img src="{{ $proyecto->flyer_url }}" alt="Flyer {{ $proyecto->nombre }}">
            </a>
        @else
            <div style="text-align: center; padding: 1rem; color: var(--text-muted);">
                <i class="fa-regular fa-image" style="font-size: 2rem; color: var(--accent-gold); margin-bottom: 0.5rem;"></i>
                <div style="font-size: 0.78rem;">Sin flyer cargado</div>
                <button type="button" onclick="switchTab('tecnico')" class="btn-outline btn-sm" style="margin-top: 0.6rem;">Subir Flyer</button>
            </div>
        @endif
    </div>

    <div style="display: flex; flex-direction: column; justify-content: space-between;">
        <div>
            <div style="display: flex; align-items: center; flex-wrap: wrap; gap: 0.65rem; margin-bottom: 0.4rem;">
                <h1 style="font-family: 'Cinzel', serif; font-size: 1.75rem; color: #f6d28b; margin: 0;">
                    {{ $proyecto->nombre }}
                </h1>
                <span class="pill pill-ok">{{ strtoupper(str_replace('_', ' ', $proyecto->estado)) }}</span>
            </div>
            @if($proyecto->subtitulo)
                <div style="color: var(--text-secondary); font-size: 0.98rem; margin-bottom: 0.8rem;">{{ $proyecto->subtitulo }}</div>
            @endif

            <div style="display: flex; flex-wrap: wrap; gap: 1.25rem; font-size: 0.9rem; color: #e2e8f0;">
                <span><i class="fa-regular fa-calendar" style="color: var(--accent-gold);"></i> {{ $proyecto->fecha_formateada }}</span>
                @if($proyecto->hora)
                    <span><i class="fa-regular fa-clock" style="color: var(--accent-gold);"></i> {{ $proyecto->hora }}</span>
                @endif
                @if($proyecto->lugar)
                    <span><i class="fa-solid fa-location-dot" style="color: var(--accent-gold);"></i> {{ $proyecto->lugar }}</span>
                @endif
            </div>
        </div>

        <div class="kpi-row">
            <div class="kpi-card">
                <div class="kpi-lbl">Repertorio</div>
                <div class="kpi-val">{{ $proyecto->obras->count() }} <span style="font-size:0.8rem; color:var(--text-secondary); font-weight:400;">obras</span></div>
            </div>
            <div class="kpi-card">
                <div class="kpi-lbl">Músicos Contratados</div>
                <div class="kpi-val">{{ $proyecto->musicos->count() }} <span style="font-size:0.8rem; color:var(--text-secondary); font-weight:400;">integrantes</span></div>
            </div>
            @if($isAdmin && $resumenFinanciero)
                <div class="kpi-card">
                    <div class="kpi-lbl"><i class="fa-solid fa-lock" style="font-size:0.65rem;"></i> Honorarios Músicos</div>
                    <div class="kpi-val" style="font-size: 1.05rem;">{{ \App\Models\Proyecto::formatGs($resumenFinanciero['total_musicos']) }}</div>
                </div>
                <div class="kpi-card">
                    <div class="kpi-lbl"><i class="fa-solid fa-lock" style="font-size:0.65rem;"></i> Otros Costos</div>
                    <div class="kpi-val" style="font-size: 1.05rem;">{{ \App\Models\Proyecto::formatGs($resumenFinanciero['total_costos']) }}</div>
                </div>
                <div class="kpi-card gold">
                    <div class="kpi-lbl"><i class="fa-solid fa-shield-halved" style="font-size:0.65rem;"></i> Presupuesto Total</div>
                    <div class="kpi-val" style="font-size: 1.08rem;">{{ \App\Models\Proyecto::formatGs($resumenFinanciero['gran_total']) }}</div>
                </div>
            @endif
        </div>
    </div>
</div>

{{-- BARRA DE PESTAÑAS --}}
<div class="tabs-bar">
    <button type="button" class="tab-btn {{ $activeTab === 'repertorio' ? 'active' : '' }}" data-tab="repertorio" onclick="switchTab('repertorio')">
        <i class="fa-solid fa-music"></i> Repertorio y Matriz de Partituras
        <span class="badge-count" style="background: rgba(255,255,255,0.12); color: #fff;">{{ $proyecto->obras->count() }}</span>
    </button>
    <button type="button" class="tab-btn {{ $activeTab === 'musicos' ? 'active' : '' }}" data-tab="musicos" onclick="switchTab('musicos')">
        <i class="fa-solid fa-users"></i> Músicos y Enlaces Mágicos
        <span class="badge-count" style="background: rgba(255,255,255,0.12); color: #fff;">{{ $proyecto->musicos->count() }}</span>
    </button>
    <button type="button" class="tab-btn {{ $activeTab === 'escenario' ? 'active' : '' }}" data-tab="escenario" onclick="switchTab('escenario')">
        <i class="fa-solid fa-microphone-lines"></i> Planilla Técnica / Sonido
        <span class="badge-count" style="background: rgba(34,197,94,0.2); color: #4ade80;">{{ $proyecto->tecnicaItems->where('requiere_microfono', true)->sum('cantidad') }} mic</span>
    </button>
    <button type="button" class="tab-btn {{ $activeTab === 'tecnico' ? 'active' : '' }}" data-tab="tecnico" onclick="switchTab('tecnico')">
        <i class="fa-solid fa-sliders"></i> Detalles Técnicos y Flyer
    </button>
    @if($isAdmin)
        <button type="button" class="tab-btn {{ $activeTab === 'costos' ? 'active' : '' }}" data-tab="costos" onclick="switchTab('costos')">
            <i class="fa-solid fa-coins"></i> Otros Costos y Presupuesto
            <span class="badge-count">{{ $proyecto->costos->count() }}</span>
        </button>
    @endif
</div>

{{-- ===================================================================== --}}
{{-- TAB 1: REPERTORIO Y MATRIZ DE PARTITURAS                              --}}
{{-- ===================================================================== --}}
<div id="tab-repertorio" class="tab-panel {{ $activeTab === 'repertorio' ? 'active' : '' }}">
    {{-- Barra de Conducción / Presentadora y Exportación de Guion --}}
    <div class="card" style="background: linear-gradient(135deg, rgba(168,85,247,0.08), rgba(16,21,31,0.96)); border-color: rgba(168,85,247,0.32);">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
            <div>
                <h3 style="font-size: 1.02rem; color: #d8b4fe; margin-bottom: 0.2rem;">
                    <i class="fa-solid fa-microphone"></i> Acceso Presentadora &amp; Guion del Concierto
                </h3>
                <p style="font-size: 0.83rem; color: var(--text-secondary);">
                    Compartí el enlace mágico a la presentadora para ver el orden de los temas activos, elegir la frecuencia de sus intervenciones, redactar su discurso y exportar el guion final.
                </p>
            </div>
            <div style="display: flex; gap: 0.45rem; flex-wrap: wrap;">
                <a href="{{ $proyecto->presentadora_whatsapp_url }}" target="_blank" class="btn-wa" style="padding: 0.5rem 0.9rem; font-size: 0.84rem;">
                    <i class="fa-brands fa-whatsapp"></i> WhatsApp Presentadora
                </a>
                <button type="button" class="btn-icon" onclick="copyMagicLink(@js($proyecto->presentadora_magic_url), 'Presentadora')">
                    <i class="fa-regular fa-copy"></i> Copiar Enlace
                </button>
                <a href="{{ $proyecto->presentadora_magic_url }}" target="_blank" class="btn-icon" title="Abrir portal de la presentadora">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i> Vista Presentadora
                </a>
                <a href="{{ route('admin.proyectos.guion_exportar', $proyecto) }}" target="_blank" class="btn-gold btn-sm">
                    <i class="fa-solid fa-file-export"></i> Exportar Guion en Orden
                </a>
            </div>
        </div>
    </div>

    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; margin-bottom: 1.25rem;">
            <div>
                <h3 style="font-size: 1.1rem; color: #f6d28b; margin-bottom: 0.2rem;">
                    🎼 Repertorio del Proyecto
                </h3>
                <p style="font-size: 0.84rem; color: var(--text-secondary);">
                    Configurá el nombre, modalidad (cantado / instrumental), audio MP3, partes por instrumento y Full Score (exclusivo Director / Admin).
                </p>
            </div>
            <div style="display: flex; gap: 0.5rem; align-items: center; flex-wrap: wrap;">
                <button type="button" class="btn-outline btn-sm filter-obra-btn active" onclick="filterObras('all', this)">Todas</button>
                <button type="button" class="btn-outline btn-sm filter-obra-btn" onclick="filterObras('cantado', this)">Cantadas</button>
                <button type="button" class="btn-outline btn-sm filter-obra-btn" onclick="filterObras('instrumental', this)">Instrumentales</button>
                @if($canAccessFullScore)
                    @php
                        $marcadasCount = $proyecto->obras->where('activa', true)->where('para_imprimir', true)->whereNotNull('full_score_path')->count();
                    @endphp
                    <a href="{{ route('admin.proyectos.imprimir_master', ['proyecto' => $proyecto, 'solo_marcadas' => 1]) }}" class="btn-outline btn-sm" style="border-color: rgba(229,169,60,0.5); color: #f6d28b;" title="Une en un solo PDF todos los Full Scores (Master) marcados para imprimir, en el orden exacto">
                        <i class="fa-solid fa-print"></i> Unir Master Marcadas (<span id="master-marcadas-count">{{ $marcadasCount }}</span>)
                    </a>
                    <button type="button" class="btn-outline btn-sm" style="border-color: rgba(74,222,128,0.45); color: #4ade80;" onclick="openModal('modal-imprimir-partes')" title="Unir en un solo PDF las partes individuales (por instrumento o todas) de las obras marcadas en orden">
                        <i class="fa-solid fa-layer-group"></i> Imprimir Partes Marcadas
                    </button>
                    <a href="{{ route('admin.proyectos.imprimir_master', ['proyecto' => $proyecto, 'solo_marcadas' => 0]) }}" class="btn-outline btn-sm" title="Une en un solo PDF todos los Full Scores activos en orden">
                        <i class="fa-solid fa-book"></i> Unir Todo Master
                    </a>
                @endif
                <button type="button" class="btn-gold btn-sm" onclick="openModal('modal-nueva-obra')">
                    <i class="fa-solid fa-plus"></i> Agregar Obra
                </button>
            </div>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th style="width: 95px;">Orden</th>
                        <th>Obra / Modalidad / Estado</th>
                        <th>Audio MP3</th>
                        <th>Partes (Músicos)</th>
                        @if($canAccessFullScore)
                            <th>Full Score <span style="font-size: 0.68rem; color: var(--accent-gold);">(Director/Admin)</span></th>
                        @endif
                        <th style="text-align: right;">Acciones</th>
                    </tr>
                </thead>
                <tbody id="repertorio-tbody">
                    @forelse($proyecto->obras as $obra)
                        <tr class="obra-row" data-id="{{ $obra->id }}" data-tipo="{{ $obra->tipo }}" style="{{ $obra->activa ? '' : 'opacity: 0.45;' }}">
                            <td style="white-space: nowrap;">
                                <div style="display:flex; align-items:center; gap:0.3rem;">
                                    <span class="obra-orden-num" style="font-weight: 800; color: var(--accent-gold); min-width: 22px;">{{ $obra->orden }}</span>
                                    <button type="button" class="btn-icon" style="padding: 0.2rem 0.4rem; font-size:0.7rem;" onclick="moverObra(this, -1)" title="Subir orden">▲</button>
                                    <button type="button" class="btn-icon" style="padding: 0.2rem 0.4rem; font-size:0.7rem;" onclick="moverObra(this, 1)" title="Bajar orden">▼</button>
                                </div>
                            </td>
                            <td>
                                <div style="display:flex; align-items:center; gap:0.45rem; flex-wrap:wrap;">
                                    <span style="font-weight: 700; color: #fff; font-size: 0.95rem;">{{ $obra->titulo }}</span>
                                    <button type="button" class="pill {{ $obra->activa ? 'pill-ok' : 'pill-muted' }}" style="cursor:pointer; font-size:0.68rem;" onclick="toggleObraActivaAjax({{ $obra->id }}, this)" title="Clic para activar o inactivar esta obra del programa">
                                        {{ $obra->activa ? '● Activa' : '○ Inactiva' }}
                                    </button>
                                    @if($canAccessFullScore)
                                        <button type="button" class="pill {{ $obra->para_imprimir ? 'pill-lock' : 'pill-muted' }}" style="cursor:pointer; font-size:0.68rem;" onclick="toggleObraImprimirAjax({{ $obra->id }}, this)" title="Clic para incluir o excluir esta partitura del PDF de impresión">
                                            {{ $obra->para_imprimir ? '🖨️ Imprimir' : '○ No imprimir' }}
                                        </button>
                                    @endif
                                </div>
                                <div style="display: flex; gap: 0.4rem; flex-wrap: wrap; margin-top: 0.35rem; align-items: center;">
                                    <span class="pill {{ $obra->tipo === 'instrumental' ? 'pill-instrumental' : 'pill-cantado' }}">
                                        <i class="fa-solid {{ $obra->tipo === 'instrumental' ? 'fa-guitar' : 'fa-microphone' }}"></i>
                                        {{ $obra->tipo_label }}
                                    </span>
                                    @if($obra->tonalidad)
                                        <span class="pill pill-muted">Tono: {{ $obra->tonalidad }}</span>
                                    @endif
                                    @if(($obra->frecuencia_discurso && $obra->frecuencia_discurso !== 'sin_discurso') || $obra->discurso_presentadora)
                                        <span class="pill" style="background:rgba(168,85,247,0.16); color:#d8b4fe; border:1px solid rgba(168,85,247,0.35); font-size:0.7rem;">
                                            🎤 {{ $obra->frecuencia_label }}
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                @if($obra->audio_path)
                                    <div style="display: flex; flex-direction: column; gap: 0.3rem;">
                                        <audio controls preload="none" class="mini-audio" src="{{ route('admin.proyectos.obras.archivo', [$proyecto, $obra, 'audio']) }}"></audio>
                                        <a href="{{ route('admin.proyectos.obras.archivo', [$proyecto, $obra, 'audio']) }}" target="_blank" style="font-size: 0.72rem; color: var(--accent-gold); text-decoration: none;">
                                            <i class="fa-solid fa-headphones"></i> {{ basename($obra->audio_path) }}
                                        </a>
                                    </div>
                                @else
                                    <span style="color: var(--text-muted); font-size: 0.8rem;">Sin MP3</span>
                                @endif
                            </td>
                            <td>
                                <div style="display: flex; flex-direction: column; gap: 0.4rem;">
                                    <div style="display: flex; gap: 0.35rem; flex-wrap: wrap; align-items: center;">
                                        @if($obra->partes_general_path)
                                            <a href="{{ route('admin.proyectos.obras.archivo', [$proyecto, $obra, 'partes']) }}" target="_blank" class="btn-icon" title="Ver cuadernillo consolidado (solo Admin)">
                                                <i class="fa-solid fa-file-pdf" style="color: #f87171;"></i> Partes PDF
                                            </a>
                                            <form action="{{ route('admin.proyectos.obras.separar_partes', [$proyecto, $obra]) }}" method="POST" style="display:inline;">
                                                @csrf
                                                <button type="submit" class="btn-icon" style="border-color: rgba(229,169,60,0.45); color: #f6d28b;" title="Extraer automáticamente las partes individuales por instrumento desde este PDF">
                                                    <i class="fa-solid fa-wand-magic-sparkles"></i> Separar
                                                </button>
                                            </form>
                                        @else
                                            <span style="color: var(--text-muted); font-size: 0.78rem;">Sin PDF general</span>
                                        @endif
                                        <button type="button" class="btn-icon" onclick="openParteModal({{ $obra->id }}, @js($obra->titulo))" title="Subir parte individual por instrumento">
                                            <i class="fa-solid fa-plus" style="color: var(--accent-gold);"></i> Parte
                                        </button>
                                    </div>

                                    @if($obra->partes->isNotEmpty())
                                        <div style="display: flex; gap: 0.3rem; flex-wrap: wrap;">
                                            @foreach($obra->partes as $parte)
                                                <span class="pill pill-muted" style="font-size: 0.72rem; padding: 0.18rem 0.5rem;">
                                                    <a href="{{ route('admin.proyectos.partes.archivo', [$proyecto, $parte]) }}" target="_blank" style="color: #e2e8f0; text-decoration: none;">
                                                        <i class="fa-regular fa-file-pdf" style="color: var(--accent-gold);"></i> {{ $parte->instrumento }}
                                                    </a>
                                                    <form action="{{ route('admin.proyectos.obras.partes.destroy', [$proyecto, $parte]) }}" method="POST" style="display:inline;" data-confirm="¿Eliminar la parte <strong>{{ $parte->instrumento }}</strong> de {{ $obra->titulo }}?" data-danger="true">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" style="background:none; border:none; color:#f87171; cursor:pointer; margin-left:4px; font-size:0.7rem;" title="Quitar parte">&times;</button>
                                                    </form>
                                                </span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </td>
                            @if($canAccessFullScore)
                                <td>
                                    @if($obra->full_score_path)
                                        <a href="{{ route('admin.proyectos.obras.archivo', [$proyecto, $obra, 'full_score']) }}" target="_blank" class="pill pill-lock" style="text-decoration: none; padding: 0.35rem 0.7rem;">
                                            <i class="fa-solid fa-lock"></i> Ver Full Score
                                        </a>
                                    @else
                                        <span style="color: var(--text-muted); font-size: 0.8rem;">No cargado</span>
                                    @endif
                                </td>
                            @endif
                            <td style="text-align: right; white-space: nowrap;">
                                <button type="button" class="btn-icon" onclick="openEditObraModal(@js([
                                    'id' => $obra->id,
                                    'orden' => $obra->orden,
                                    'titulo' => $obra->titulo,
                                    'tipo' => $obra->tipo,
                                    'tonalidad' => $obra->tonalidad,
                                    'arreglista' => $obra->arreglista,
                                    'notas' => $obra->notas,
                                    'frecuencia_discurso' => $obra->frecuencia_discurso ?? 'sin_discurso',
                                    'discurso_presentadora' => $obra->discurso_presentadora ?? '',
                                    'audio_name' => $obra->audio_path ? basename($obra->audio_path) : null,
                                    'partes_name' => $obra->partes_general_path ? basename($obra->partes_general_path) : null,
                                    'full_score_name' => $obra->full_score_path ? basename($obra->full_score_path) : null,
                                ]))" title="Editar obra">
                                    <i class="fa-solid fa-pen"></i>
                                </button>
                                <form action="{{ route('admin.proyectos.obras.destroy', [$proyecto, $obra]) }}" method="POST" style="display:inline;" data-confirm="¿Eliminar la obra <strong>{{ $obra->titulo }}</strong> del proyecto?" data-danger="true">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-icon danger" title="Eliminar obra">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $canAccessFullScore ? 6 : 5 }}" style="text-align: center; padding: 2rem; color: var(--text-muted);">
                                Aún no hay obras en el repertorio. Hacé clic en "Agregar Obra" para comenzar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- MATRIZ DE PARTITURAS VISUAL --}}
    @if($proyecto->obras->isNotEmpty() && $instrumentosMatriz->isNotEmpty())
        <div class="card">
            <h3 style="font-size: 1rem; color: #f6d28b; margin-bottom: 0.35rem;">
                <i class="fa-solid fa-table-cells"></i> Matriz de Partituras (Obras × Instrumentos)
            </h3>
            <p style="font-size: 0.82rem; color: var(--text-secondary); margin-bottom: 1rem;">
                <span class="pill pill-ok" style="font-size:0.7rem;">Parte individual</span> PDF específico cargado para ese instrumento ·
                <span class="pill pill-muted" style="font-size:0.7rem;">Cuadernillo</span> Usa el PDF general de Partes ·
                <span style="color: var(--text-muted);">— Sin partitura</span>
            </p>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Obra</th>
                            @foreach($instrumentosMatriz as $inst)
                                <th style="text-align: center;">{{ $inst }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($proyecto->obras as $obra)
                            <tr>
                                <td style="font-weight: 600; font-size: 0.85rem;">{{ $obra->orden }}. {{ $obra->titulo }}</td>
                                @foreach($instrumentosMatriz as $inst)
                                    @php
                                        $parteExacta = $obra->partes->first(fn($p) => mb_strtolower($p->instrumento) === mb_strtolower($inst));
                                    @endphp
                                    <td style="text-align: center;">
                                        @if($parteExacta)
                                            <a href="{{ route('admin.proyectos.partes.archivo', [$proyecto, $parteExacta]) }}" target="_blank" class="pill pill-ok" style="text-decoration:none; font-size:0.7rem;" title="Ver parte individual">
                                                <i class="fa-solid fa-check"></i> PDF
                                            </a>
                                        @elseif($obra->partes_general_path)
                                            <a href="{{ route('admin.proyectos.obras.archivo', [$proyecto, $obra, 'partes']) }}" target="_blank" class="pill pill-muted" style="text-decoration:none; font-size:0.7rem;" title="Usa cuadernillo general de partes">
                                                General
                                            </a>
                                        @else
                                            <span style="color: var(--text-muted);">—</span>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>

{{-- ===================================================================== --}}
{{-- TAB 2: MÚSICOS, PAGOS (SOLO ADMIN) Y ENLACES MÁGICOS WHATSAPP         --}}
{{-- ===================================================================== --}}
<div id="tab-musicos" class="tab-panel {{ $activeTab === 'musicos' ? 'active' : '' }}">
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; margin-bottom: 1.25rem;">
            <div>
                <h3 style="font-size: 1.1rem; color: #f6d28b; margin-bottom: 0.2rem;">
                    🎻 Músicos Contratados y Enlaces Mágicos
                </h3>
                <p style="font-size: 0.84rem; color: var(--text-secondary);">
                    Compartí el enlace mágico por WhatsApp para que cada músico escuche los MP3 y lea su parte.
                    @if($isAdmin)
                        <strong style="color: #f6d28b;">Los honorarios y pagos son visibles únicamente para el Administrador.</strong>
                    @endif
                </p>
            </div>
            <button type="button" class="btn-gold btn-sm" onclick="openModal('modal-nuevo-musico')">
                <i class="fa-solid fa-user-plus"></i> Agregar Músico
            </button>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Músico</th>
                        <th>Instrumento / Parte Matriz</th>
                        <th>Acceso Mágico (WhatsApp)</th>
                        @if($isAdmin)
                            <th>Honorario (Solo Admin)</th>
                            <th>Estado Pago</th>
                        @endif
                        <th style="text-align: right;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($proyecto->musicos as $musico)
                        <tr>
                            <td>
                                <div style="font-weight: 700; color: #fff;">{{ $musico->nombre }}</div>
                                <div style="font-size: 0.78rem; color: var(--text-secondary); margin-top: 0.2rem;">
                                    @if($musico->telefono)
                                        <i class="fa-brands fa-whatsapp" style="color: #4ade80;"></i> {{ $musico->telefono }}
                                    @else
                                        <span style="color: var(--text-muted);">Sin teléfono cargado</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <span class="pill pill-lock">{{ $musico->instrumento }}</span>
                                @if($musico->parte_asignada && $musico->parte_asignada !== $musico->instrumento)
                                    <div style="font-size: 0.75rem; color: var(--text-secondary); margin-top: 0.25rem;">
                                        Parte: {{ $musico->parte_asignada }}
                                    </div>
                                @endif
                                @if($musico->partesAsignadas->isNotEmpty())
                                    <div style="font-size: 0.72rem; color: #4ade80; margin-top: 0.2rem;">
                                        +{{ $musico->partesAsignadas->count() }} parte(s) específica(s)
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div style="display: flex; gap: 0.4rem; flex-wrap: wrap; align-items: center;">
                                    <a href="{{ $musico->whatsapp_url }}" target="_blank" class="btn-wa" title="Enviar enlace mágico por WhatsApp">
                                        <i class="fa-brands fa-whatsapp"></i> WhatsApp
                                    </a>
                                    <button type="button" class="btn-icon" onclick="copyMagicLink(@js($musico->magic_url), @js($musico->nombre))" title="Copiar enlace mágico">
                                        <i class="fa-regular fa-copy"></i> Copiar
                                    </button>
                                    <a href="{{ $musico->magic_url }}" target="_blank" class="btn-icon" title="Abrir vista del músico">
                                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                    </a>
                                </div>
                                <div style="font-size: 0.74rem; color: var(--text-muted); margin-top: 0.35rem;">
                                    @if($musico->accesos_count > 0)
                                        <span style="color: #4ade80;">● {{ $musico->accesos_count }} ingreso(s)</span>
                                        · Último: {{ $musico->ultimo_acceso_at?->diffForHumans() }}
                                    @else
                                        <span>○ Aún no ingresó al enlace</span>
                                    @endif
                                </div>
                            </td>
                            @if($isAdmin)
                                <td style="font-weight: 700; color: #f6d28b; white-space: nowrap;">
                                    {{ \App\Models\Proyecto::formatGs($musico->honorario_gs) }}
                                </td>
                                <td>
                                    <form action="{{ route('admin.proyectos.musicos.toggle_pago', [$proyecto, $musico]) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="pill {{ $musico->estado_pago === 'pagado' ? 'pill-ok' : 'pill-warn' }}" style="cursor:pointer;" title="Clic para alternar Pagado / Pendiente">
                                            <i class="fa-solid {{ $musico->estado_pago === 'pagado' ? 'fa-circle-check' : 'fa-clock' }}"></i>
                                            {{ ucfirst($musico->estado_pago) }}
                                        </button>
                                    </form>
                                </td>
                            @endif
                            <td style="text-align: right; white-space: nowrap;">
                                <button type="button" class="btn-icon" onclick="openEditMusicoModal(@js([
                                    'id' => $musico->id,
                                    'nombre' => $musico->nombre,
                                    'instrumento' => $musico->instrumento,
                                    'parte_asignada' => $musico->parte_asignada,
                                    'telefono' => $musico->telefono,
                                    'email' => $musico->email,
                                    'estado_confirmacion' => $musico->estado_confirmacion,
                                    'honorario_gs' => $isAdmin ? $musico->honorario_gs : 0,
                                    'estado_pago' => $isAdmin ? $musico->estado_pago : 'pendiente',
                                    'notas_pago' => $isAdmin ? $musico->notas_pago : '',
                                    'magic_link_activo' => $musico->magic_link_activo,
                                    'partes_ids' => $musico->partesAsignadas->pluck('id')->all(),
                                ]))" title="Editar músico y asociar partituras">
                                    <i class="fa-solid fa-pen"></i>
                                </button>
                                <form action="{{ route('admin.proyectos.musicos.regenerar_token', [$proyecto, $musico]) }}" method="POST" style="display:inline;" data-confirm="¿Regenerar el enlace mágico de <strong>{{ $musico->nombre }}</strong>? El enlace anterior dejará de funcionar.">
                                    @csrf
                                    <button type="submit" class="btn-icon" title="Regenerar enlace mágico">
                                        <i class="fa-solid fa-rotate"></i>
                                    </button>
                                </form>
                                <form action="{{ route('admin.proyectos.musicos.destroy', [$proyecto, $musico]) }}" method="POST" style="display:inline;" data-confirm="¿Remover a <strong>{{ $musico->nombre }}</strong> de este proyecto?" data-danger="true">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-icon danger" title="Eliminar músico">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $isAdmin ? 6 : 4 }}" style="text-align: center; padding: 2rem; color: var(--text-muted);">
                                No hay músicos cargados aún.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if($isAdmin && $resumenFinanciero && $proyecto->musicos->isNotEmpty())
                    <tfoot>
                        <tr style="background: rgba(229, 169, 60, 0.08);">
                            <td colspan="3" style="font-weight: 700; color: #f6d28b;">
                                TOTAL HONORARIOS MÚSICOS ({{ $proyecto->musicos->count() }} integrantes)
                            </td>
                            <td style="font-weight: 800; color: #f6d28b; font-size: 1rem;">
                                {{ \App\Models\Proyecto::formatGs($resumenFinanciero['total_musicos']) }}
                            </td>
                            <td colspan="2" style="font-size: 0.82rem; color: var(--text-secondary);">
                                Pagado: <strong style="color:#4ade80;">{{ \App\Models\Proyecto::formatGs($resumenFinanciero['pagado_musicos']) }}</strong> ·
                                Pendiente: <strong style="color:#fbbf24;">{{ \App\Models\Proyecto::formatGs($resumenFinanciero['pendiente_musicos']) }}</strong>
                            </td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>
</div>

{{-- ===================================================================== --}}
{{-- TAB 2B: PLANILLA TÉCNICA / ORGANIZADOR DE MICROFONÍA (INPUT LIST)     --}}
{{-- ===================================================================== --}}
<div id="tab-escenario" class="tab-panel {{ $activeTab === 'escenario' ? 'active' : '' }}">
    @php
        $tItems = $proyecto->tecnicaItems;
        $tMics = $tItems->where('requiere_microfono', true)->sum('cantidad');
        $tDis = $tItems->where('requiere_di', true)->sum('cantidad');
        $tRetornos = $tItems->where('requiere_retorno', true)->sum('cantidad');
        $tAtrilesPropios = $tItems->where('lleva_atril_propio', true)->sum('cantidad');
        $tAtrilesFaltan = $tItems->where('lleva_atril_propio', false)->sum('cantidad');
        $tSillas = $tItems->where('requiere_silla', true)->sum('cantidad');
    @endphp

    <div class="card" style="background: linear-gradient(135deg, rgba(34,197,94,0.06), rgba(16,21,31,0.96)); border-color: rgba(34,197,94,0.3);">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
            <div>
                <h3 style="font-size: 1.08rem; color: #4ade80; margin-bottom: 0.25rem;">
                    <i class="fa-solid fa-tower-broadcast"></i> Compartir Planilla con Equipo Técnico
                </h3>
                <p style="font-size: 0.84rem; color: var(--text-secondary);">
                    Enlace mágico exclusivo para <strong>{{ $proyecto->contacto_tecnico ?: 'el equipo de sonido' }}</strong> con la lista de instrumentos, microfonía, cajas DI, retornos y rider (sin precios ni partituras).
                </p>
            </div>
            <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                <a href="{{ $proyecto->tech_whatsapp_url }}" target="_blank" class="btn-wa" style="padding: 0.55rem 1rem; font-size: 0.86rem;">
                    <i class="fa-brands fa-whatsapp"></i> Enviar por WhatsApp al Técnico
                </a>
                <button type="button" class="btn-icon" onclick="copyMagicLink(@js($proyecto->tech_magic_url), 'Planilla Técnica')">
                    <i class="fa-regular fa-copy"></i> Copiar Enlace
                </button>
                <a href="{{ $proyecto->tech_magic_url }}" target="_blank" class="btn-icon" title="Abrir vista del equipo técnico">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i> Ver Vista Técnica
                </a>
            </div>
        </div>

        <div class="kpi-row" style="margin-top: 1rem;">
            <div class="kpi-card">
                <div class="kpi-lbl">🎙️ Microfoneados</div>
                <div class="kpi-val" style="color: #4ade80;">{{ $tMics }}</div>
            </div>
            <div class="kpi-card">
                <div class="kpi-lbl">🔌 Cajas DI</div>
                <div class="kpi-val" style="color: #93c5fd;">{{ $tDis }}</div>
            </div>
            <div class="kpi-card">
                <div class="kpi-lbl">🔊 Retornos</div>
                <div class="kpi-val">{{ $tRetornos }}</div>
            </div>
            <div class="kpi-card">
                <div class="kpi-lbl">🎼 Atriles Propios</div>
                <div class="kpi-val" style="color: #4ade80;">
                    <span id="kpi-atriles-propios">{{ $tAtrilesPropios }}</span>
                    <span style="font-size: 0.76rem; color: #fbbf24; font-weight: 600;">· Faltan <span id="kpi-atriles-faltan">{{ $tAtrilesFaltan }}</span></span>
                </div>
            </div>
            <div class="kpi-card">
                <div class="kpi-lbl">🪑 Sillas</div>
                <div class="kpi-val">{{ $tSillas }}</div>
            </div>
        </div>
    </div>

    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem; margin-bottom: 1.25rem;">
            <div>
                <h3 style="font-size: 1.1rem; color: #f6d28b; margin-bottom: 0.2rem;">
                    🎙️ Organizador de Instrumentos y Microfonía (Input List)
                </h3>
                <p style="font-size: 0.84rem; color: var(--text-secondary);">
                    Indicá qué instrumento va microfoneado, tipo de micrófono, si requiere Caja DI, retorno, atril, silla y su ubicación en el escenario.
                </p>
            </div>
            <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                <form action="{{ route('admin.proyectos.tecnica.importar_musicos', $proyecto) }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn-outline btn-sm" title="Agregar automáticamente músicos que aún no estén en la planilla">
                        <i class="fa-solid fa-arrows-rotate"></i> Sincronizar Músicos
                    </button>
                </form>
                <button type="button" class="btn-gold btn-sm" onclick="openModal('modal-nuevo-tecnica')">
                    <i class="fa-solid fa-plus"></i> Agregar Canal / Instrumento
                </button>
            </div>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th style="width: 55px;">Ch</th>
                        <th>Instrumento / Músico</th>
                        <th>Amplificación</th>
                        <th>Respuesta Técnico</th>
                        <th>Atril</th>
                        <th>Tipo Micrófono / Línea</th>
                        <th>Requerimientos</th>
                        <th>Ubicación / Notas</th>
                        <th style="text-align: right;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tItems as $t)
                        <tr>
                            <td style="font-weight: 800; color: var(--accent-gold);">#{{ $t->canal }}</td>
                            <td>
                                <div style="font-weight: 700; color: #fff;">
                                    {{ $t->instrumento }}
                                    @if($t->cantidad > 1)
                                        <span class="pill pill-muted" style="margin-left:4px;">×{{ $t->cantidad }}</span>
                                    @endif
                                </div>
                                @if($t->musico_nombre)
                                    <div style="font-size: 0.78rem; color: var(--text-secondary);">{{ $t->musico_nombre }}</div>
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('admin.proyectos.tecnica.toggle_microfono', [$proyecto, $t]) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @if($t->requiere_microfono)
                                        <button type="submit" class="pill pill-ok" style="cursor:pointer;" title="Clic para quitar micrófono">
                                            <i class="fa-solid fa-microphone"></i> Microfoneado
                                        </button>
                                    @elseif($t->requiere_plug || $t->requiere_di)
                                        <button type="submit" class="pill pill-cantado" style="cursor:pointer;" title="Amplificado por línea (Plug / DI). Clic para cambiar a Microfoneado">
                                            <i class="fa-solid fa-plug"></i> Por Plug / Línea
                                        </button>
                                    @else
                                        <button type="submit" class="pill pill-muted" style="cursor:pointer;" title="Clic para activar Microfoneado">
                                            <i class="fa-solid fa-volume-xmark"></i> Sin amplificar
                                        </button>
                                    @endif
                                </form>
                            </td>
                            <td>
                                @if($t->tecnico_tiene_microfono === true)
                                    <span class="pill pill-ok"><i class="fa-solid fa-check"></i> Sí tiene</span>
                                @elseif($t->tecnico_tiene_microfono === false)
                                    <span class="pill" style="background:rgba(239,68,68,0.18); color:#f87171; border:1px solid rgba(239,68,68,0.4);"><i class="fa-solid fa-xmark"></i> NO tiene</span>
                                @else
                                    <span class="pill pill-muted">⏳ Sin marcar</span>
                                @endif
                                @if($t->tecnico_nota)
                                    <div style="font-size: 0.75rem; color: #cbd5e1; margin-top: 0.25rem;">“{{ $t->tecnico_nota }}”</div>
                                @endif
                            </td>
                            <td>
                                <button
                                    type="button"
                                    class="pill {{ $t->lleva_atril_propio ? 'pill-ok' : 'pill-warn' }}"
                                    style="cursor:pointer;"
                                    onclick="toggleAtrilAjax({{ $t->id }}, this)"
                                    title="Clic para marcar si el músico lleva su propio atril"
                                >
                                    <i class="fa-solid {{ $t->lleva_atril_propio ? 'fa-square-check' : 'fa-regular fa-square' }}"></i>
                                    <span>{{ $t->lleva_atril_propio ? 'Lleva atril' : 'Falta atril' }}</span>
                                </button>
                            </td>
                            <td style="font-size: 0.85rem; color: #e2e8f0;">
                                {{ $t->tipo_microfono ?: '—' }}
                            </td>
                            <td>
                                <div style="display: flex; gap: 0.3rem; flex-wrap: wrap;">
                                    @if($t->requiere_plug)<span class="pill pill-cantado" style="font-size:0.7rem;">Plug</span>@endif
                                    @if($t->requiere_di)<span class="pill pill-instrumental" style="font-size:0.7rem;">DI</span>@endif
                                    @if($t->requiere_retorno)<span class="pill pill-lock" style="font-size:0.7rem;">Retorno</span>@endif
                                    @if($t->requiere_atril)<span class="pill pill-warn" style="font-size:0.7rem;">Atril</span>@endif
                                    @if($t->requiere_silla)<span class="pill pill-ok" style="font-size:0.7rem;">🪑 Silla</span>@endif
                                </div>
                            </td>
                            <td style="font-size: 0.82rem;">
                                @if($t->ubicacion_escenario)
                                    <div style="color: #f6d28b; font-weight: 600;"><i class="fa-solid fa-location-crosshairs" style="font-size:0.72rem;"></i> {{ $t->ubicacion_escenario }}</div>
                                @endif
                                @if($t->notas)
                                    <div style="color: var(--text-secondary); margin-top: 0.15rem;">{{ $t->notas }}</div>
                                @endif
                            </td>
                            <td style="text-align: right; white-space: nowrap;">
                                <button type="button" class="btn-icon" onclick="openEditTecnicaModal(@js([
                                    'id' => $t->id,
                                    'canal' => $t->canal,
                                    'instrumento' => $t->instrumento,
                                    'musico_nombre' => $t->musico_nombre,
                                    'cantidad' => $t->cantidad,
                                    'requiere_microfono' => $t->requiere_microfono,
                                    'tipo_microfono' => $t->tipo_microfono,
                                    'requiere_di' => $t->requiere_di,
                                    'requiere_plug' => $t->requiere_plug,
                                    'requiere_retorno' => $t->requiere_retorno,
                                    'requiere_atril' => $t->requiere_atril,
                                    'lleva_atril_propio' => $t->lleva_atril_propio,
                                    'requiere_silla' => $t->requiere_silla,
                                    'ubicacion_escenario' => $t->ubicacion_escenario,
                                    'notas' => $t->notas,
                                ]))" title="Editar canal">
                                    <i class="fa-solid fa-pen"></i>
                                </button>
                                <form action="{{ route('admin.proyectos.tecnica.destroy', [$proyecto, $t]) }}" method="POST" style="display:inline;" data-confirm="¿Quitar <strong>{{ $t->instrumento }}</strong> de la planilla técnica?" data-danger="true">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-icon danger" title="Eliminar">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 2rem; color: var(--text-muted);">
                                Aún no hay canales cargados. Hacé clic en <strong>Sincronizar Músicos</strong> o <strong>Agregar Canal</strong>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- ===================================================================== --}}
{{-- TAB 3: DETALLES TÉCNICOS Y FLYER                                      --}}
{{-- ===================================================================== --}}
<div id="tab-tecnico" class="tab-panel {{ $activeTab === 'tecnico' ? 'active' : '' }}">
    <form action="{{ route('admin.proyectos.update', $proyecto) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <input type="hidden" name="_tab" value="tecnico">

        <div class="card">
            <h3 style="color: #f6d28b; margin-bottom: 1.25rem; font-size: 1.05rem;">
                <i class="fa-regular fa-image"></i> Datos del Concierto y Flyer
            </h3>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem;">
                <div class="form-group">
                    <label class="form-label">Nombre del Proyecto *</label>
                    <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $proyecto->nombre) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Subtítulo</label>
                    <input type="text" name="subtitulo" class="form-control" value="{{ old('subtitulo', $proyecto->subtitulo) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Estado</label>
                    <select name="estado" class="form-control">
                        @foreach(['borrador' => 'Borrador', 'en_preparacion' => 'En preparación', 'confirmado' => 'Confirmado', 'finalizado' => 'Finalizado', 'cancelado' => 'Cancelado'] as $val => $lbl)
                            <option value="{{ $val }}" @selected(old('estado', $proyecto->estado) === $val)>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 1rem;">
                <div class="form-group">
                    <label class="form-label">Fecha</label>
                    <input type="date" name="fecha" class="form-control" value="{{ old('fecha', $proyecto->fecha?->format('Y-m-d')) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Hora</label>
                    <input type="text" name="hora" class="form-control" value="{{ old('hora', $proyecto->hora) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Lugar / Sede</label>
                    <input type="text" name="lugar" class="form-control" value="{{ old('lugar', $proyecto->lugar) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Dirección</label>
                    <input type="text" name="direccion" class="form-control" value="{{ old('direccion', $proyecto->direccion) }}">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Reemplazar / Subir Flyer del Concierto (JPG, PNG, WEBP)</label>
                <input type="file" name="flyer" class="form-control" accept="image/*">
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label">Descripción</label>
                <textarea name="descripcion" rows="3" class="form-control">{{ old('descripcion', $proyecto->descripcion) }}</textarea>
            </div>
        </div>

        <div class="card">
            <h3 style="color: #f6d28b; margin-bottom: 1.25rem; font-size: 1.05rem;">
                <i class="fa-solid fa-sliders"></i> Detalles Técnicos, Rider y Logística
            </h3>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem;">
                <div class="form-group">
                    <label class="form-label">Hora de Prueba de Sonido</label>
                    <input type="text" name="hora_prueba_sonido" class="form-control" value="{{ old('hora_prueba_sonido', $proyecto->hora_prueba_sonido) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Vestimenta / Resumen</label>
                    <input type="text" name="vestimenta" class="form-control" value="{{ old('vestimenta', $proyecto->vestimenta) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Contacto Técnico / Productor</label>
                    <input type="text" name="contacto_tecnico" class="form-control" value="{{ old('contacto_tecnico', $proyecto->contacto_tecnico) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Teléfono Técnico</label>
                    <input type="text" name="telefono_tecnico" class="form-control" value="{{ old('telefono_tecnico', $proyecto->telefono_tecnico) }}">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 1rem; background: rgba(229,169,60,0.06); border: 1px solid rgba(229,169,60,0.25); border-radius: 10px; padding: 1rem; margin-bottom: 1.25rem;">
                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label" style="color:#f6d28b;"><i class="fa-solid fa-user-tie"></i> Tenida — Hombres</label>
                    <input type="text" name="tenida_hombres" class="form-control" value="{{ old('tenida_hombres', $proyecto->tenida_hombres) }}" placeholder="Ej: Camisa, pantalón, media y zapatos negros">
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label" style="color:#f6d28b;"><i class="fa-solid fa-person-dress"></i> Tenida — Mujeres</label>
                    <input type="text" name="tenida_mujeres" class="form-control" value="{{ old('tenida_mujeres', $proyecto->tenida_mujeres) }}" placeholder="Ej: Vestidos negros">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" style="color:#f6d28b;"><i class="fa-regular fa-clock"></i> Cronología / Horarios del Día (una línea por horario, formato: <code>17:00 hs | Actividad</code>)</label>
                <textarea name="cronologia" rows="4" class="form-control" placeholder="17:00 hs | Ensayamos en el 8vo piso&#10;18:00 hs | Ensamblamos con el vocalista&#10;19:00 hs | Prueba de sonido&#10;20:00 hs | Concierto">{{ old('cronologia', $proyecto->cronologia) }}</textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Rider Técnico (Sonido, Micrófonos, Sillas, Atriles, Monitoreo, Luces)</label>
                <textarea name="rider_tecnico" rows="5" class="form-control">{{ old('rider_tecnico', $proyecto->rider_tecnico) }}</textarea>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1rem;">
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label">Notas Técnicas</label>
                    <textarea name="notas_tecnicas" rows="3" class="form-control">{{ old('notas_tecnicas', $proyecto->notas_tecnicas) }}</textarea>
                </div>
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label">Indicaciones para Músicos (visible en Enlace Mágico)</label>
                    <textarea name="notas_musicos" rows="3" class="form-control">{{ old('notas_musicos', $proyecto->notas_musicos) }}</textarea>
                </div>
            </div>

            <div style="margin-top: 1.25rem; display: flex; justify-content: flex-end;">
                <button type="submit" class="btn-gold">
                    <i class="fa-solid fa-floppy-disk"></i> Guardar Detalles Técnicos
                </button>
            </div>
        </div>
    </form>
</div>

{{-- ===================================================================== --}}
{{-- TAB 4: OTROS COSTOS Y PRODUCCIÓN (SOLO ADMIN)                         --}}
{{-- ===================================================================== --}}
@if($isAdmin)
<div id="tab-costos" class="tab-panel {{ $activeTab === 'costos' ? 'active' : '' }}">
    @if($resumenFinanciero)
        <div class="card" style="background: linear-gradient(135deg, rgba(229,169,60,0.08), rgba(16,21,31,0.95)); border-color: rgba(229,169,60,0.35);">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
                <div>
                    <div style="font-size: 0.74rem; text-transform: uppercase; letter-spacing: 0.1em; color: var(--accent-gold); font-weight: 700;">
                        <i class="fa-solid fa-shield-halved"></i> Resumen Financiero — Solo Administrador
                    </div>
                    <div style="font-size: 1.65rem; font-weight: 800; color: #fff; margin-top: 0.2rem;">
                        {{ \App\Models\Proyecto::formatGs($resumenFinanciero['gran_total']) }}
                    </div>
                </div>
                <div style="display: flex; gap: 1.5rem; flex-wrap: wrap; font-size: 0.88rem;">
                    <div>
                        <div style="color: var(--text-muted); font-size: 0.75rem;">Músicos ({{ $proyecto->musicos->count() }})</div>
                        <div style="font-weight: 700; color: #fff;">{{ \App\Models\Proyecto::formatGs($resumenFinanciero['total_musicos']) }}</div>
                    </div>
                    <div>
                        <div style="color: var(--text-muted); font-size: 0.75rem;">Producción / Otros Costos</div>
                        <div style="font-weight: 700; color: #fff;">{{ \App\Models\Proyecto::formatGs($resumenFinanciero['total_costos']) }}</div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; margin-bottom: 1.25rem;">
            <div>
                <h3 style="font-size: 1.1rem; color: #f6d28b; margin-bottom: 0.2rem;">
                    🎛️ Otros Costos de Producción (Sonido, Luces, Escenografía, Equipos)
                </h3>
                <p style="font-size: 0.84rem; color: var(--text-secondary);">
                    Registrá proveedores técnicos, alquileres, iluminación, escenografía, transporte y logística.
                </p>
            </div>
            <button type="button" class="btn-gold btn-sm" onclick="openModal('modal-nuevo-costo')">
                <i class="fa-solid fa-plus"></i> Agregar Costo
            </button>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Categoría</th>
                        <th>Concepto</th>
                        <th>Proveedor</th>
                        <th>Monto</th>
                        <th>Estado</th>
                        <th style="text-align: right;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($proyecto->costos as $costo)
                        <tr>
                            <td>
                                <span class="pill pill-muted">
                                    <i class="fa-solid {{ $costo->categoria_icon }}" style="color: var(--accent-gold);"></i>
                                    {{ $costo->categoria_label }}
                                </span>
                            </td>
                            <td>
                                <div style="font-weight: 600; color: #fff;">{{ $costo->concepto }}</div>
                                @if($costo->notas)
                                    <div style="font-size: 0.78rem; color: var(--text-secondary); margin-top: 0.2rem;">{{ $costo->notas }}</div>
                                @endif
                            </td>
                            <td>
                                <div>{{ $costo->proveedor ?: '—' }}</div>
                                @if($costo->contacto_proveedor)
                                    <div style="font-size: 0.76rem; color: var(--text-muted);">{{ $costo->contacto_proveedor }}</div>
                                @endif
                            </td>
                            <td style="font-weight: 700; color: #f6d28b; white-space: nowrap;">
                                {{ \App\Models\Proyecto::formatGs($costo->monto_gs) }}
                            </td>
                            <td>
                                @php
                                    $pillClass = match($costo->estado) {
                                        'cubierto', 'pagado' => 'pill-ok',
                                        'pendiente' => 'pill-warn',
                                        default => 'pill-muted',
                                    };
                                @endphp
                                <span class="pill {{ $pillClass }}">{{ ucfirst($costo->estado) }}</span>
                            </td>
                            <td style="text-align: right; white-space: nowrap;">
                                <button type="button" class="btn-icon" onclick="openEditCostoModal(@js([
                                    'id' => $costo->id,
                                    'categoria' => $costo->categoria,
                                    'concepto' => $costo->concepto,
                                    'proveedor' => $costo->proveedor,
                                    'contacto_proveedor' => $costo->contacto_proveedor,
                                    'monto_gs' => $costo->monto_gs,
                                    'estado' => $costo->estado,
                                    'notas' => $costo->notas,
                                ]))" title="Editar costo">
                                    <i class="fa-solid fa-pen"></i>
                                </button>
                                <form action="{{ route('admin.proyectos.costos.destroy', [$proyecto, $costo]) }}" method="POST" style="display:inline;" data-confirm="¿Eliminar el costo <strong>{{ $costo->concepto }}</strong>?" data-danger="true">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-icon danger" title="Eliminar costo">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 2rem; color: var(--text-muted);">
                                No hay otros costos registrados todavía.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

{{-- ===================================================================== --}}
{{-- MODALES                                                               --}}
{{-- ===================================================================== --}}

{{-- Modal: Imprimir Partes Marcadas por Instrumento --}}
<div id="modal-imprimir-partes" class="modal-backdrop">
    <div class="modal-box">
        <div class="modal-header">
            <h3 style="color: #4ade80; font-size: 1.08rem;"><i class="fa-solid fa-print"></i> Imprimir Partes Marcadas en Orden</h3>
            <button type="button" class="btn-icon" onclick="closeModal('modal-imprimir-partes')">&times;</button>
        </div>
        <p style="font-size: 0.85rem; color: var(--text-secondary); margin-bottom: 1rem;">
            Elegí un instrumento para descargar <strong>1 solo PDF unido</strong> con todas las obras activas marcadas con <strong>🖨️ Imprimir</strong> en el orden exacto del programa:
        </p>

        @php
            $obrasActivasMarcadas = $proyecto->obras
                ->where('activa', true)
                ->where('para_imprimir', true)
                ->values();
            $instrumentosUnicos = $obrasActivasMarcadas
                ->flatMap(fn($o) => $o->partes->pluck('instrumento'))
                ->unique()
                ->sort()
                ->values();
        @endphp

        <div style="background: rgba(74,222,128,0.07); border: 1px solid rgba(74,222,128,0.28); border-radius: 8px; padding: 0.65rem 0.85rem; margin-bottom: 1rem; font-size: 0.8rem; color: #cbd5e1;">
            <strong style="color:#4ade80;">✓ Solo obras activas y marcadas ({{ $obrasActivasMarcadas->count() }}):</strong>
            las obras <em>Inactivas</em> se excluyen automáticamente.
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(175px, 1fr)); gap: 0.6rem; margin-bottom: 1.15rem;">
            @foreach($instrumentosUnicos as $inst)
                @php
                    $cntInst = $obrasActivasMarcadas->filter(fn($o) => $o->partes->contains(fn($p) => \Illuminate\Support\Str::slug($p->instrumento) === \Illuminate\Support\Str::slug($inst)))->count();
                @endphp
                <a href="{{ route('admin.proyectos.imprimir_partes', ['proyecto' => $proyecto, 'instrumento' => $inst, 'solo_marcadas' => 1]) }}" class="btn-outline" style="justify-content: center; border-color: rgba(229,169,60,0.35); color: #f6d28b; padding: 0.65rem 0.8rem;">
                    <i class="fa-solid fa-file-pdf" style="color:#4ade80;"></i> {{ $inst }} <span style="opacity:0.75; font-size:0.75rem;">({{ $cntInst }})</span>
                </a>
            @endforeach
        </div>

        <div style="border-top: 1px solid var(--border-color); padding-top: 1rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.6rem;">
            <a href="{{ route('admin.proyectos.imprimir_partes', ['proyecto' => $proyecto, 'solo_marcadas' => 1]) }}" class="btn-gold btn-sm">
                <i class="fa-solid fa-layer-group"></i> Todas las Partes Marcadas (Consolidado)
            </a>
            <button type="button" class="btn-outline btn-sm" onclick="closeModal('modal-imprimir-partes')">Cerrar</button>
        </div>
    </div>
</div>

{{-- Modal: Nueva Obra --}}
<div id="modal-nueva-obra" class="modal-backdrop">
    <div class="modal-box">
        <div class="modal-header">
            <h3 style="color: #f6d28b; font-size: 1.08rem;"><i class="fa-solid fa-music"></i> Agregar Obra al Repertorio</h3>
            <button type="button" class="btn-icon" onclick="closeModal('modal-nueva-obra')">&times;</button>
        </div>
        <form action="{{ route('admin.proyectos.obras.store', $proyecto) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div style="display: grid; grid-template-columns: 80px 1fr; gap: 0.75rem;">
                <div class="form-group">
                    <label class="form-label">Orden</label>
                    <input type="number" name="orden" class="form-control" value="{{ ($proyecto->obras->max('orden') ?? 0) + 1 }}" min="1">
                </div>
                <div class="form-group">
                    <label class="form-label">Nombre de la Obra *</label>
                    <input type="text" name="titulo" class="form-control" required placeholder="Ej: Noche de Paz">
                </div>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem;">
                <div class="form-group">
                    <label class="form-label">Modalidad *</label>
                    <select name="tipo" class="form-control">
                        <option value="cantado">Cantado</option>
                        <option value="instrumental">Instrumental</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Tonalidad</label>
                    <input type="text" name="tonalidad" class="form-control" placeholder="Ej: G, Gm, F, D">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Audio MP3 de Referencia</label>
                <input type="file" name="audio_file" class="form-control" accept=".mp3,.wav,.m4a,.ogg">
            </div>
            <div class="form-group">
                <label class="form-label">Partes (PDF general para músicos)</label>
                <input type="file" name="partes_general_file" class="form-control" accept=".pdf">
            </div>
            @if($canAccessFullScore)
                <div class="form-group">
                    <label class="form-label"><i class="fa-solid fa-lock" style="color:var(--accent-gold);"></i> Full Score — Partitura Completa (Solo Director/Admin)</label>
                    <input type="file" name="full_score_file" class="form-control" accept=".pdf">
                </div>
            @endif
            <div class="form-group">
                <label class="form-label">Notas / Indicaciones</label>
                <textarea name="notas" rows="2" class="form-control"></textarea>
            </div>
            <div style="display:flex; justify-content:flex-end; gap:0.5rem;">
                <button type="button" class="btn-outline" onclick="closeModal('modal-nueva-obra')">Cancelar</button>
                <button type="submit" class="btn-gold">Guardar Obra</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal: Editar Obra --}}
<div id="modal-editar-obra" class="modal-backdrop">
    <div class="modal-box">
        <div class="modal-header">
            <h3 style="color: #f6d28b; font-size: 1.08rem;"><i class="fa-solid fa-pen"></i> Editar Obra</h3>
            <button type="button" class="btn-icon" onclick="closeModal('modal-editar-obra')">&times;</button>
        </div>
        <form id="form-editar-obra" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div style="display: grid; grid-template-columns: 80px 1fr; gap: 0.75rem;">
                <div class="form-group">
                    <label class="form-label">Orden</label>
                    <input type="number" name="orden" id="edit-obra-orden" class="form-control" min="1">
                </div>
                <div class="form-group">
                    <label class="form-label">Nombre de la Obra *</label>
                    <input type="text" name="titulo" id="edit-obra-titulo" class="form-control" required>
                </div>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem;">
                <div class="form-group">
                    <label class="form-label">Modalidad *</label>
                    <select name="tipo" id="edit-obra-tipo" class="form-control">
                        <option value="cantado">Cantado</option>
                        <option value="instrumental">Instrumental</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Tonalidad</label>
                    <input type="text" name="tonalidad" id="edit-obra-tonalidad" class="form-control">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Reemplazar Audio MP3 (opcional)</label>
                <div id="edit-obra-audio-current" style="font-size: 0.78rem; margin-bottom: 0.35rem;"></div>
                <input type="file" name="audio_file" class="form-control" accept=".mp3,.wav,.m4a,.ogg">
            </div>
            <div class="form-group">
                <label class="form-label">Reemplazar Partes PDF (opcional)</label>
                <div id="edit-obra-partes-current" style="font-size: 0.78rem; margin-bottom: 0.35rem;"></div>
                <input type="file" name="partes_general_file" class="form-control" accept=".pdf">
            </div>
            @if($canAccessFullScore)
                <div class="form-group">
                    <label class="form-label"><i class="fa-solid fa-lock" style="color:var(--accent-gold);"></i> Reemplazar Full Score PDF (Solo Director/Admin)</label>
                    <div id="edit-obra-full-current" style="font-size: 0.78rem; margin-bottom: 0.35rem;"></div>
                    <input type="file" name="full_score_file" class="form-control" accept=".pdf">
                </div>
            @endif
            <div class="form-group">
                <label class="form-label">Notas</label>
                <textarea name="notas" id="edit-obra-notas" rows="2" class="form-control"></textarea>
            </div>
            <div style="background: rgba(168,85,247,0.08); border: 1px solid rgba(168,85,247,0.3); border-radius: 8px; padding: 0.85rem; margin-bottom: 1rem;">
                <div class="form-group" style="margin-bottom: 0.65rem;">
                    <label class="form-label" style="color:#d8b4fe;"><i class="fa-solid fa-microphone"></i> Frecuencia / Momento del Discurso (Presentadora)</label>
                    <select name="frecuencia_discurso" id="edit-obra-frecuencia" class="form-control">
                        @foreach(\App\Models\ProyectoObra::FRECUENCIAS_DISCURSO as $fKey => $fLbl)
                            <option value="{{ $fKey }}">{{ $fLbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label" style="color:#d8b4fe;">Discurso / Guion de la Presentadora</label>
                    <textarea name="discurso_presentadora" id="edit-obra-discurso" rows="3" class="form-control" placeholder="Texto que dirá la presentadora para esta obra..."></textarea>
                </div>
            </div>
            <div style="display:flex; justify-content:flex-end; gap:0.5rem;">
                <button type="button" class="btn-outline" onclick="closeModal('modal-editar-obra')">Cancelar</button>
                <button type="submit" class="btn-gold">Actualizar Obra</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal: Subir Parte por Instrumento --}}
<div id="modal-subir-parte" class="modal-backdrop">
    <div class="modal-box">
        <div class="modal-header">
            <h3 style="color: #f6d28b; font-size: 1.05rem;"><i class="fa-solid fa-file-pdf"></i> Cargar Parte — <span id="parte-obra-titulo"></span></h3>
            <button type="button" class="btn-icon" onclick="closeModal('modal-subir-parte')">&times;</button>
        </div>
        <form id="form-subir-parte" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label class="form-label">Instrumento / Parte *</label>
                <input type="text" name="instrumento" list="instrumentos-sugeridos" class="form-control" required placeholder="Ej: Violín, Violín I, Viola, Cello, Contrabajo, Flauta, Voz">
                <datalist id="instrumentos-sugeridos">
                    <option value="Violín I">
                    <option value="Violín II">
                    <option value="Viola">
                    <option value="Cello">
                    <option value="Contrabajo">
                    <option value="Flauta I">
                    <option value="Flauta II">
                    <option value="Voz">
                    <option value="Piano">
                    <option value="Percusión">
                </datalist>
            </div>
            <div class="form-group">
                <label class="form-label">Archivo PDF de la Parte *</label>
                <input type="file" name="archivo" class="form-control" accept=".pdf" required>
            </div>
            <div class="form-group">
                <label class="form-label">Notas (opcional)</label>
                <input type="text" name="notas" class="form-control" placeholder="Ej: Revisado con arcadas">
            </div>
            <div style="display:flex; justify-content:flex-end; gap:0.5rem;">
                <button type="button" class="btn-outline" onclick="closeModal('modal-subir-parte')">Cancelar</button>
                <button type="submit" class="btn-gold">Subir Parte</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal: Nuevo Músico --}}
<div id="modal-nuevo-musico" class="modal-backdrop">
    <div class="modal-box">
        <div class="modal-header">
            <h3 style="color: #f6d28b; font-size: 1.08rem;"><i class="fa-solid fa-user-plus"></i> Agregar Músico al Proyecto</h3>
            <button type="button" class="btn-icon" onclick="closeModal('modal-nuevo-musico')">&times;</button>
        </div>
        <form action="{{ route('admin.proyectos.musicos.store', $proyecto) }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Nombre Completo *</label>
                <input type="text" name="nombre" class="form-control" required placeholder="Ej: Maura Mármol">
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem;">
                <div class="form-group">
                    <label class="form-label">Instrumento / Rol *</label>
                    <input type="text" name="instrumento" list="instrumentos-sugeridos" class="form-control" required placeholder="Ej: Violín">
                </div>
                <div class="form-group">
                    <label class="form-label">Parte en la Matriz de Partituras</label>
                    <input type="text" name="parte_asignada" list="instrumentos-sugeridos" class="form-control" placeholder="Igual al instrumento si se deja vacío">
                </div>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem;">
                <div class="form-group">
                    <label class="form-label">WhatsApp / Teléfono</label>
                    <input type="text" name="telefono" class="form-control" placeholder="Ej: 0981123456">
                </div>
                <div class="form-group">
                    <label class="form-label">Email (opcional)</label>
                    <input type="email" name="email" class="form-control">
                </div>
            </div>
            @if($isAdmin)
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem; background: rgba(229,169,60,0.06); padding: 0.85rem; border-radius: 8px; border: 1px solid rgba(229,169,60,0.25); margin-bottom: 1rem;">
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label"><i class="fa-solid fa-lock"></i> Honorario (Gs)</label>
                        <input type="text" inputmode="numeric" name="honorario_gs" class="form-control" value="150000" placeholder="Ej: 150000">
                    </div>
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label">Estado de Pago</label>
                        <select name="estado_pago" class="form-control">
                            <option value="pendiente">Pendiente</option>
                            <option value="parcial">Parcial</option>
                            <option value="pagado">Pagado</option>
                        </select>
                    </div>
                </div>
            @endif
            <div style="display:flex; justify-content:flex-end; gap:0.5rem;">
                <button type="button" class="btn-outline" onclick="closeModal('modal-nuevo-musico')">Cancelar</button>
                <button type="submit" class="btn-gold">Guardar y Generar Enlace Mágico</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal: Editar Músico --}}
<div id="modal-editar-musico" class="modal-backdrop">
    <div class="modal-box">
        <div class="modal-header">
            <h3 style="color: #f6d28b; font-size: 1.08rem;"><i class="fa-solid fa-user-pen"></i> Editar Músico y Partituras</h3>
            <button type="button" class="btn-icon" onclick="closeModal('modal-editar-musico')">&times;</button>
        </div>
        <form id="form-editar-musico" method="POST">
            @csrf
            @method('PUT')
            <input type="hidden" name="sync_partes" value="1">
            <div class="form-group">
                <label class="form-label">Nombre Completo *</label>
                <input type="text" name="nombre" id="edit-mus-nombre" class="form-control" required>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem;">
                <div class="form-group">
                    <label class="form-label">Instrumento *</label>
                    <input type="text" name="instrumento" id="edit-mus-instrumento" list="instrumentos-sugeridos" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Parte en la Matriz</label>
                    <input type="text" name="parte_asignada" id="edit-mus-parte" list="instrumentos-sugeridos" class="form-control">
                </div>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 0.75rem;">
                <div class="form-group">
                    <label class="form-label">WhatsApp / Teléfono</label>
                    <input type="text" name="telefono" id="edit-mus-telefono" class="form-control" placeholder="0981...">
                </div>
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" id="edit-mus-email" class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label">Confirmación</label>
                    <select name="estado_confirmacion" id="edit-mus-confirmacion" class="form-control">
                        <option value="confirmado">Confirmado</option>
                        <option value="pendiente">Pendiente</option>
                        <option value="cancelado">Cancelado</option>
                    </select>
                </div>
            </div>
            @if($isAdmin)
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem; background: rgba(229,169,60,0.06); padding: 0.85rem; border-radius: 8px; border: 1px solid rgba(229,169,60,0.25); margin-bottom: 1rem;">
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label"><i class="fa-solid fa-lock"></i> Honorario (Gs)</label>
                        <input type="text" inputmode="numeric" name="honorario_gs" id="edit-mus-honorario" class="form-control" placeholder="Ej: 150000">
                    </div>
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label">Estado de Pago</label>
                        <select name="estado_pago" id="edit-mus-pago" class="form-control">
                            <option value="pendiente">Pendiente</option>
                            <option value="parcial">Parcial</option>
                            <option value="pagado">Pagado</option>
                        </select>
                    </div>
                </div>
            @endif

            @php
                $todasLasPartes = $proyecto->obras->flatMap(fn($o) => $o->partes->map(fn($p) => ['obra' => $o->titulo, 'parte' => $p]));
            @endphp
            @if($todasLasPartes->isNotEmpty())
                <div class="form-group">
                    <label class="form-label">Asociación específica de Partes de la Matriz (opcional)</label>
                    <div style="max-height: 150px; overflow-y: auto; background: #090c12; border: 1px solid var(--border-color); border-radius: 6px; padding: 0.65rem; display: flex; flex-direction: column; gap: 0.4rem;">
                        @foreach($todasLasPartes as $item)
                            <label style="display:flex; align-items:center; gap:0.5rem; font-size:0.84rem; color:#cbd5e1; cursor:pointer;">
                                <input type="checkbox" name="partes_ids[]" value="{{ $item['parte']->id }}" class="edit-mus-parte-cb">
                                <span><strong>{{ $item['obra'] }}</strong> — {{ $item['parte']->instrumento }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            @endif

            <div style="display:flex; justify-content:flex-end; gap:0.5rem;">
                <button type="button" class="btn-outline" onclick="closeModal('modal-editar-musico')">Cancelar</button>
                <button type="submit" class="btn-gold">Guardar Cambios</button>
            </div>
        </form>
    </div>
</div>

{{-- Modales de Planilla Técnica / Microfonía --}}
<div id="modal-nuevo-tecnica" class="modal-backdrop">
    <div class="modal-box">
        <div class="modal-header">
            <h3 style="color: #f6d28b; font-size: 1.08rem;"><i class="fa-solid fa-microphone-lines"></i> Agregar Canal / Instrumento</h3>
            <button type="button" class="btn-icon" onclick="closeModal('modal-nuevo-tecnica')">&times;</button>
        </div>
        <form action="{{ route('admin.proyectos.tecnica.store', $proyecto) }}" method="POST">
            @csrf
            <div style="display: grid; grid-template-columns: 80px 1fr 90px; gap: 0.75rem;">
                <div class="form-group">
                    <label class="form-label">Canal #</label>
                    <input type="number" name="canal" class="form-control" value="{{ ($proyecto->tecnicaItems->max('canal') ?? 0) + 1 }}" min="1">
                </div>
                <div class="form-group">
                    <label class="form-label">Instrumento *</label>
                    <input type="text" name="instrumento" list="instrumentos-sugeridos" class="form-control" required placeholder="Ej: Violín I, Piano, Voz">
                </div>
                <div class="form-group">
                    <label class="form-label">Cant.</label>
                    <input type="number" name="cantidad" class="form-control" value="1" min="1">
                </div>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem;">
                <div class="form-group">
                    <label class="form-label">Músico (opcional)</label>
                    <input type="text" name="musico_nombre" class="form-control" placeholder="Ej: Maura Mármol">
                </div>
                <div class="form-group">
                    <label class="form-label">Ubicación en Escenario</label>
                    <input type="text" name="ubicacion_escenario" class="form-control" placeholder="Ej: Izquierda frente, Centro">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Tipo de Micrófono / Conexión</label>
                <input type="text" name="tipo_microfono" class="form-control" placeholder="Ej: Condensador lápiz Samson, Dinámico Shure, Caja DI Estéreo">
            </div>
            <div style="display: flex; gap: 1rem; flex-wrap: wrap; background: rgba(255,255,255,0.03); padding: 0.8rem; border-radius: 8px; border: 1px solid var(--border-color); margin-bottom: 1rem;">
                <label style="display:flex; align-items:center; gap:0.4rem; font-size:0.86rem; cursor:pointer;">
                    <input type="checkbox" name="requiere_microfono" value="1" checked> 🎙️ Microfoneado
                </label>
                <label style="display:flex; align-items:center; gap:0.4rem; font-size:0.86rem; cursor:pointer;">
                    <input type="checkbox" name="requiere_di" value="1"> 🔌 Caja DI
                </label>
                <label style="display:flex; align-items:center; gap:0.4rem; font-size:0.86rem; cursor:pointer;">
                    <input type="checkbox" name="requiere_plug" value="1"> 🔗 Plug / Línea
                </label>
                <label style="display:flex; align-items:center; gap:0.4rem; font-size:0.86rem; cursor:pointer;">
                    <input type="checkbox" name="requiere_retorno" value="1" checked> 🔊 Retorno
                </label>
                <label style="display:flex; align-items:center; gap:0.4rem; font-size:0.86rem; cursor:pointer;">
                    <input type="checkbox" name="requiere_atril" value="1" checked> 🎼 Atril
                </label>
                <label style="display:flex; align-items:center; gap:0.4rem; font-size:0.86rem; cursor:pointer;">
                    <input type="checkbox" name="requiere_silla" value="1" checked> 🪑 Silla
                </label>
            </div>
            <div class="form-group">
                <label class="form-label">Notas Técnicas</label>
                <input type="text" name="notas" class="form-control" placeholder="Ej: Phantom 48V, pedestal bajo, toma corriente">
            </div>
            <div style="display:flex; justify-content:flex-end; gap:0.5rem;">
                <button type="button" class="btn-outline" onclick="closeModal('modal-nuevo-tecnica')">Cancelar</button>
                <button type="submit" class="btn-gold">Guardar Canal</button>
            </div>
        </form>
    </div>
</div>

<div id="modal-editar-tecnica" class="modal-backdrop">
    <div class="modal-box">
        <div class="modal-header">
            <h3 style="color: #f6d28b; font-size: 1.08rem;"><i class="fa-solid fa-pen"></i> Editar Canal Técnico</h3>
            <button type="button" class="btn-icon" onclick="closeModal('modal-editar-tecnica')">&times;</button>
        </div>
        <form id="form-editar-tecnica" method="POST">
            @csrf
            @method('PUT')
            <input type="hidden" name="has_atril_propio_field" value="1">
            <div style="display: grid; grid-template-columns: 80px 1fr 90px; gap: 0.75rem;">
                <div class="form-group">
                    <label class="form-label">Canal #</label>
                    <input type="number" name="canal" id="edit-tec-canal" class="form-control" min="1">
                </div>
                <div class="form-group">
                    <label class="form-label">Instrumento *</label>
                    <input type="text" name="instrumento" id="edit-tec-instrumento" list="instrumentos-sugeridos" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Cant.</label>
                    <input type="number" name="cantidad" id="edit-tec-cantidad" class="form-control" min="1">
                </div>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem;">
                <div class="form-group">
                    <label class="form-label">Músico</label>
                    <input type="text" name="musico_nombre" id="edit-tec-musico" class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label">Ubicación en Escenario</label>
                    <input type="text" name="ubicacion_escenario" id="edit-tec-ubicacion" class="form-control">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Tipo de Micrófono / Conexión</label>
                <input type="text" name="tipo_microfono" id="edit-tec-mic-tipo" class="form-control">
            </div>
            <div style="display: flex; gap: 1rem; flex-wrap: wrap; background: rgba(255,255,255,0.03); padding: 0.8rem; border-radius: 8px; border: 1px solid var(--border-color); margin-bottom: 1rem;">
                <label style="display:flex; align-items:center; gap:0.4rem; font-size:0.86rem; cursor:pointer;">
                    <input type="checkbox" name="requiere_microfono" id="edit-tec-mic" value="1"> 🎙️ Microfoneado
                </label>
                <label style="display:flex; align-items:center; gap:0.4rem; font-size:0.86rem; cursor:pointer;">
                    <input type="checkbox" name="requiere_di" id="edit-tec-di" value="1"> 🔌 Caja DI
                </label>
                <label style="display:flex; align-items:center; gap:0.4rem; font-size:0.86rem; cursor:pointer;">
                    <input type="checkbox" name="requiere_plug" id="edit-tec-plug" value="1"> 🔗 Plug / Línea
                </label>
                <label style="display:flex; align-items:center; gap:0.4rem; font-size:0.86rem; cursor:pointer;">
                    <input type="checkbox" name="requiere_retorno" id="edit-tec-retorno" value="1"> 🔊 Retorno
                </label>
                <label style="display:flex; align-items:center; gap:0.4rem; font-size:0.86rem; cursor:pointer;">
                    <input type="checkbox" name="requiere_atril" id="edit-tec-atril" value="1"> 🎼 Requiere Atril
                </label>
                <label style="display:flex; align-items:center; gap:0.4rem; font-size:0.86rem; cursor:pointer;">
                    <input type="checkbox" name="lleva_atril_propio" id="edit-tec-atril-propio" value="1"> ☑ Lleva Atril Propio
                </label>
                <label style="display:flex; align-items:center; gap:0.4rem; font-size:0.86rem; cursor:pointer;">
                    <input type="checkbox" name="requiere_silla" id="edit-tec-silla" value="1"> 🪑 Silla
                </label>
            </div>
            <div class="form-group">
                <label class="form-label">Notas Técnicas</label>
                <input type="text" name="notas" id="edit-tec-notas" class="form-control">
            </div>
            <div style="display:flex; justify-content:flex-end; gap:0.5rem;">
                <button type="button" class="btn-outline" onclick="closeModal('modal-editar-tecnica')">Cancelar</button>
                <button type="submit" class="btn-gold">Actualizar Canal</button>
            </div>
        </form>
    </div>
</div>

{{-- Modales de Costos (Solo Admin) --}}
@if($isAdmin)
<div id="modal-nuevo-costo" class="modal-backdrop">
    <div class="modal-box">
        <div class="modal-header">
            <h3 style="color: #f6d28b; font-size: 1.08rem;"><i class="fa-solid fa-coins"></i> Agregar Costo de Producción</h3>
            <button type="button" class="btn-icon" onclick="closeModal('modal-nuevo-costo')">&times;</button>
        </div>
        <form action="{{ route('admin.proyectos.costos.store', $proyecto) }}" method="POST">
            @csrf
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem;">
                <div class="form-group">
                    <label class="form-label">Categoría *</label>
                    <select name="categoria" class="form-control">
                        @foreach($categoriasCostos as $key => $cat)
                            <option value="{{ $key }}">{{ $cat['label'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Estado *</label>
                    <select name="estado" class="form-control">
                        <option value="presupuestado">Presupuestado</option>
                        <option value="cubierto">Cubierto</option>
                        <option value="pendiente">Pendiente</option>
                        <option value="pagado">Pagado</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Concepto *</label>
                <input type="text" name="concepto" class="form-control" required placeholder="Ej: Iluminación escénica y luces cálidas">
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem;">
                <div class="form-group">
                    <label class="form-label">Proveedor</label>
                    <input type="text" name="proveedor" class="form-control" placeholder="Ej: Paul de Music Hall">
                </div>
                <div class="form-group">
                    <label class="form-label">Monto (Gs) *</label>
                    <input type="number" name="monto_gs" class="form-control" required min="0" step="1000" placeholder="2000000">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Contacto Proveedor</label>
                <input type="text" name="contacto_proveedor" class="form-control" placeholder="Teléfono o email">
            </div>
            <div class="form-group">
                <label class="form-label">Notas</label>
                <textarea name="notas" rows="2" class="form-control"></textarea>
            </div>
            <div style="display:flex; justify-content:flex-end; gap:0.5rem;">
                <button type="button" class="btn-outline" onclick="closeModal('modal-nuevo-costo')">Cancelar</button>
                <button type="submit" class="btn-gold">Guardar Costo</button>
            </div>
        </form>
    </div>
</div>

<div id="modal-editar-costo" class="modal-backdrop">
    <div class="modal-box">
        <div class="modal-header">
            <h3 style="color: #f6d28b; font-size: 1.08rem;"><i class="fa-solid fa-pen"></i> Editar Costo de Producción</h3>
            <button type="button" class="btn-icon" onclick="closeModal('modal-editar-costo')">&times;</button>
        </div>
        <form id="form-editar-costo" method="POST">
            @csrf
            @method('PUT')
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem;">
                <div class="form-group">
                    <label class="form-label">Categoría *</label>
                    <select name="categoria" id="edit-costo-categoria" class="form-control">
                        @foreach($categoriasCostos as $key => $cat)
                            <option value="{{ $key }}">{{ $cat['label'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Estado *</label>
                    <select name="estado" id="edit-costo-estado" class="form-control">
                        <option value="presupuestado">Presupuestado</option>
                        <option value="cubierto">Cubierto</option>
                        <option value="pendiente">Pendiente</option>
                        <option value="pagado">Pagado</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Concepto *</label>
                <input type="text" name="concepto" id="edit-costo-concepto" class="form-control" required>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem;">
                <div class="form-group">
                    <label class="form-label">Proveedor</label>
                    <input type="text" name="proveedor" id="edit-costo-proveedor" class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label">Monto (Gs) *</label>
                    <input type="number" name="monto_gs" id="edit-costo-monto" class="form-control" required min="0" step="1000">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Contacto Proveedor</label>
                <input type="text" name="contacto_proveedor" id="edit-costo-contacto" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label">Notas</label>
                <textarea name="notas" id="edit-costo-notas" rows="2" class="form-control"></textarea>
            </div>
            <div style="display:flex; justify-content:flex-end; gap:0.5rem;">
                <button type="button" class="btn-outline" onclick="closeModal('modal-editar-costo')">Cancelar</button>
                <button type="submit" class="btn-gold">Actualizar Costo</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
    const proyectoId = {{ $proyecto->id }};

    function switchTab(tab) {
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.toggle('active', b.dataset.tab === tab));
        document.querySelectorAll('.tab-panel').forEach(p => p.classList.toggle('active', p.id === 'tab-' + tab));
        const url = new URL(window.location);
        url.searchParams.set('tab', tab);
        window.history.replaceState({}, '', url);
    }

    function openModal(id) {
        const el = document.getElementById(id);
        if (el) el.classList.add('open');
    }

    function closeModal(id) {
        const el = document.getElementById(id);
        if (el) el.classList.remove('open');
    }

    // Close modal on backdrop click
    document.querySelectorAll('.modal-backdrop').forEach(bg => {
        bg.addEventListener('click', (e) => {
            if (e.target === bg) bg.classList.remove('open');
        });
    });

    function filterObras(tipo, btn) {
        document.querySelectorAll('.filter-obra-btn').forEach(b => b.classList.remove('active'));
        if (btn) btn.classList.add('active');
        document.querySelectorAll('.obra-row').forEach(row => {
            row.style.display = (tipo === 'all' || row.dataset.tipo === tipo) ? '' : 'none';
        });
    }

    function openParteModal(obraId, titulo) {
        document.getElementById('parte-obra-titulo').textContent = titulo;
        document.getElementById('form-subir-parte').action = `/admin/proyectos/${proyectoId}/obras/${obraId}/partes`;
        openModal('modal-subir-parte');
    }

    function openEditObraModal(obra) {
        document.getElementById('form-editar-obra').action = `/admin/proyectos/${proyectoId}/obras/${obra.id}`;
        document.getElementById('edit-obra-orden').value = obra.orden || 1;
        document.getElementById('edit-obra-titulo').value = obra.titulo || '';
        document.getElementById('edit-obra-tipo').value = obra.tipo || 'cantado';
        document.getElementById('edit-obra-tonalidad').value = obra.tonalidad || '';
        document.getElementById('edit-obra-notas').value = obra.notas || '';
        const fEl = document.getElementById('edit-obra-frecuencia');
        if (fEl) fEl.value = obra.frecuencia_discurso || 'sin_discurso';
        const dEl = document.getElementById('edit-obra-discurso');
        if (dEl) dEl.value = obra.discurso_presentadora || '';

        const setFileBadge = (elId, filename) => {
            const el = document.getElementById(elId);
            if (!el) return;
            el.innerHTML = filename
                ? `<span style="color:#4ade80;">✓ Archivo cargado: <strong>${filename}</strong></span>`
                : `<span style="color:#94a3b8;">○ Sin archivo cargado aún</span>`;
        };
        setFileBadge('edit-obra-audio-current', obra.audio_name);
        setFileBadge('edit-obra-partes-current', obra.partes_name);
        setFileBadge('edit-obra-full-current', obra.full_score_name);

        openModal('modal-editar-obra');
    }

    function openEditMusicoModal(m) {
        document.getElementById('form-editar-musico').action = `/admin/proyectos/${proyectoId}/musicos/${m.id}`;
        document.getElementById('edit-mus-nombre').value = m.nombre || '';
        document.getElementById('edit-mus-instrumento').value = m.instrumento || '';
        document.getElementById('edit-mus-parte').value = m.parte_asignada || '';
        document.getElementById('edit-mus-telefono').value = m.telefono || '';
        document.getElementById('edit-mus-email').value = m.email || '';
        document.getElementById('edit-mus-confirmacion').value = m.estado_confirmacion || 'confirmado';

        const hon = document.getElementById('edit-mus-honorario');
        if (hon) hon.value = m.honorario_gs || 0;
        const pago = document.getElementById('edit-mus-pago');
        if (pago) pago.value = m.estado_pago || 'pendiente';

        const selected = new Set((m.partes_ids || []).map(Number));
        document.querySelectorAll('.edit-mus-parte-cb').forEach(cb => {
            cb.checked = selected.has(Number(cb.value));
        });

        openModal('modal-editar-musico');
    }

    function openEditTecnicaModal(t) {
        document.getElementById('form-editar-tecnica').action = `/admin/proyectos/${proyectoId}/tecnica/${t.id}`;
        document.getElementById('edit-tec-canal').value = t.canal || 1;
        document.getElementById('edit-tec-instrumento').value = t.instrumento || '';
        document.getElementById('edit-tec-cantidad').value = t.cantidad || 1;
        document.getElementById('edit-tec-musico').value = t.musico_nombre || '';
        document.getElementById('edit-tec-ubicacion').value = t.ubicacion_escenario || '';
        document.getElementById('edit-tec-mic-tipo').value = t.tipo_microfono || '';
        document.getElementById('edit-tec-mic').checked = !!t.requiere_microfono;
        document.getElementById('edit-tec-di').checked = !!t.requiere_di;
        document.getElementById('edit-tec-plug').checked = !!t.requiere_plug;
        document.getElementById('edit-tec-retorno').checked = !!t.requiere_retorno;
        document.getElementById('edit-tec-atril').checked = !!t.requiere_atril;
        const atrilPropio = document.getElementById('edit-tec-atril-propio');
        if (atrilPropio) atrilPropio.checked = !!t.lleva_atril_propio;
        document.getElementById('edit-tec-silla').checked = !!t.requiere_silla;
        document.getElementById('edit-tec-notas').value = t.notas || '';
        openModal('modal-editar-tecnica');
    }

    async function toggleObraImprimirAjax(obraId, btn) {
        btn.disabled = true;
        try {
            const res = await fetch(`/admin/proyectos/${proyectoId}/obras/${obraId}/toggle-imprimir`, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': @json(csrf_token()),
                },
            });
            if (!res.ok) throw new Error('HTTP ' + res.status);
            const data = await res.json();
            btn.className = 'pill ' + (data.para_imprimir ? 'pill-lock' : 'pill-muted');
            btn.textContent = data.para_imprimir ? '🖨️ Imprimir' : '○ No imprimir';
            const cnt = document.getElementById('master-marcadas-count');
            if (cnt && typeof data.marcadas_count !== 'undefined') {
                cnt.textContent = data.marcadas_count;
            }
        } catch (err) {
            alert('Error al actualizar selección de impresión.');
        } finally {
            btn.disabled = false;
        }
    }

    async function toggleObraActivaAjax(obraId, btn) {
        btn.disabled = true;
        try {
            const res = await fetch(`/admin/proyectos/${proyectoId}/obras/${obraId}/toggle-activa`, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': @json(csrf_token()),
                },
            });
            if (!res.ok) throw new Error('HTTP ' + res.status);
            const data = await res.json();
            const row = btn.closest('tr');
            if (row) row.style.opacity = data.activa ? '1' : '0.45';
            btn.className = 'pill ' + (data.activa ? 'pill-ok' : 'pill-muted');
            btn.textContent = data.activa ? '● Activa' : '○ Inactiva';
            const cnt = document.getElementById('master-marcadas-count');
            if (cnt && typeof data.marcadas_count !== 'undefined') {
                cnt.textContent = data.marcadas_count;
            }
        } catch (err) {
            alert('Error al cambiar estado de la obra.');
        } finally {
            btn.disabled = false;
        }
    }

    async function moverObra(btn, delta) {
        const tbody = document.getElementById('repertorio-tbody');
        const row = btn.closest('tr');
        if (!tbody || !row) return;

        if (delta < 0 && row.previousElementSibling) {
            tbody.insertBefore(row, row.previousElementSibling);
        } else if (delta > 0 && row.nextElementSibling) {
            tbody.insertBefore(row.nextElementSibling, row);
        } else {
            return;
        }

        const rows = Array.from(tbody.querySelectorAll('tr.obra-row'));
        const orderedIds = rows.map((r, idx) => {
            const numEl = r.querySelector('.obra-orden-num');
            if (numEl) numEl.textContent = idx + 1;
            return Number(r.dataset.id);
        });

        try {
            await fetch(`/admin/proyectos/${proyectoId}/obras/reordenar`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': @json(csrf_token()),
                },
                body: JSON.stringify({ ordered_ids: orderedIds }),
            });
        } catch (err) {
            alert('No se pudo guardar el nuevo orden.');
        }
    }

    async function toggleAtrilAjax(itemId, btn) {
        btn.disabled = true;
        btn.style.opacity = '0.6';
        try {
            const res = await fetch(`/admin/proyectos/${proyectoId}/tecnica/${itemId}/toggle-atril`, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': @json(csrf_token()),
                },
            });
            if (!res.ok) throw new Error('HTTP ' + res.status);
            const data = await res.json();

            btn.className = 'pill ' + (data.lleva_atril_propio ? 'pill-ok' : 'pill-warn');
            btn.innerHTML = data.lleva_atril_propio
                ? '<i class="fa-solid fa-square-check"></i> <span>Lleva atril</span>'
                : '<i class="fa-regular fa-square"></i> <span>Falta atril</span>';

            const elPropios = document.getElementById('kpi-atriles-propios');
            const elFaltan = document.getElementById('kpi-atriles-faltan');
            if (elPropios) elPropios.textContent = data.propios;
            if (elFaltan) elFaltan.textContent = data.faltan;
        } catch (err) {
            alert('Error al guardar el estado del atril. Recargá la página e intentá de nuevo.');
        } finally {
            btn.disabled = false;
            btn.style.opacity = '1';
        }
    }

    function openEditCostoModal(c) {
        document.getElementById('form-editar-costo').action = `/admin/proyectos/${proyectoId}/costos/${c.id}`;
        document.getElementById('edit-costo-categoria').value = c.categoria || 'sonido';
        document.getElementById('edit-costo-estado').value = c.estado || 'presupuestado';
        document.getElementById('edit-costo-concepto').value = c.concepto || '';
        document.getElementById('edit-costo-proveedor').value = c.proveedor || '';
        document.getElementById('edit-costo-monto').value = c.monto_gs || 0;
        document.getElementById('edit-costo-contacto').value = c.contacto_proveedor || '';
        document.getElementById('edit-costo-notas').value = c.notas || '';
        openModal('modal-editar-costo');
    }

    function copyMagicLink(url, nombre) {
        navigator.clipboard.writeText(url).then(() => {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: `Enlace mágico de ${nombre} copiado`,
                showConfirmButton: false,
                timer: 3000,
                background: '#0d1118',
                color: '#f8fafc',
                iconColor: '#34d399',
                customClass: { popup: 'curupayty-swal-popup' }
            });
        });
    }
</script>
@endpush
