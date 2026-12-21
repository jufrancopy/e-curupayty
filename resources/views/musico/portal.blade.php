<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proyecto: {{ $proyecto->nombre }} — Acceso Músico</title>

    {{-- Open Graph / WhatsApp Preview con el Flyer del Proyecto --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Proyecto {{ $proyecto->nombre }}">
    <meta property="og:title" content="Proyecto: {{ $proyecto->nombre }}">
    <meta property="og:description" content="📅 {{ $proyecto->fecha_formateada }}{{ $proyecto->hora ? ' · ' . $proyecto->hora : '' }} — Audios MP3, partituras ({{ $musicoSeguro['parte_asignada'] }}) y detalles técnicos.">
    <meta property="og:url" content="{{ url()->current() }}">
    @if($proyecto->flyer_url)
        <meta property="og:image" content="{{ $proyecto->flyer_url }}">
        <meta property="og:image:secure_url" content="{{ $proyecto->flyer_url }}">
        <meta property="og:image:alt" content="Flyer {{ $proyecto->nombre }}">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="Proyecto: {{ $proyecto->nombre }}">
        <meta name="twitter:description" content="📅 {{ $proyecto->fecha_formateada }}{{ $proyecto->hora ? ' · ' . $proyecto->hora : '' }} — Acceso personal de partituras y audios MP3.">
        <meta name="twitter:image" content="{{ $proyecto->flyer_url }}">
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        :root {
            --bg-dark: #06080c;
            --bg-card: #0e131d;
            --bg-elevated: #151d2b;
            --gold: #e5a93c;
            --gold-light: #f6d28b;
            --border: #1e293b;
            --text: #f8fafc;
            --muted: #94a3b8;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            background: radial-gradient(circle at top center, #131b2b 0%, var(--bg-dark) 55%);
            color: var(--text);
            font-family: 'Outfit', -apple-system, BlinkMacSystemFont, sans-serif;
            min-height: 100vh;
            padding-bottom: 120px;
        }

        .container {
            max-width: 960px;
            margin: 0 auto;
            padding: 1.25rem 1rem;
        }

        /* Top brand bar */
        .top-brand {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.75rem 0 1.25rem;
            border-bottom: 1px solid rgba(229, 169, 60, 0.18);
            margin-bottom: 1.5rem;
        }
        .brand-left {
            display: flex;
            align-items: center;
            gap: 0.7rem;
        }
        .brand-left img {
            width: 40px;
            height: 40px;
            object-fit: contain;
            filter: drop-shadow(0 0 8px rgba(229, 169, 60, 0.45));
        }

        /* Hero */
        .hero {
            display: grid;
            grid-template-columns: 210px 1fr;
            gap: 1.5rem;
            background: linear-gradient(145deg, rgba(16, 22, 34, 0.96), rgba(10, 14, 22, 0.98));
            border: 1px solid rgba(229, 169, 60, 0.3);
            border-radius: 16px;
            padding: 1.35rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.55);
        }
        .hero-flyer {
            width: 210px;
            aspect-ratio: 3 / 4;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid rgba(229, 169, 60, 0.45);
            background: #07090c;
            box-shadow: 0 10px 28px rgba(0, 0, 0, 0.6);
        }
        .hero-flyer img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .musician-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(229, 169, 60, 0.14);
            border: 1px solid rgba(229, 169, 60, 0.45);
            color: var(--gold-light);
            padding: 0.45rem 0.95rem;
            border-radius: 999px;
            font-size: 0.88rem;
            font-weight: 600;
            margin-bottom: 0.85rem;
        }
        .hero h1 {
            font-family: 'Cinzel', serif;
            font-size: 1.85rem;
            color: #fff;
            line-height: 1.2;
            margin-bottom: 0.35rem;
        }
        .meta-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 0.65rem;
            margin-top: 1rem;
        }
        .meta-item {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 0.65rem 0.85rem;
            font-size: 0.86rem;
        }
        .meta-item small {
            display: block;
            font-size: 0.68rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--muted);
            margin-bottom: 0.15rem;
        }

        /* Section cards */
        .section-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 1.25rem;
            margin-bottom: 1.25rem;
        }
        .section-title {
            font-family: 'Cinzel', serif;
            font-size: 1.12rem;
            color: var(--gold-light);
            margin-bottom: 0.85rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
        }

        /* Filters */
        .filter-bar {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
            align-items: center;
            margin-bottom: 1rem;
        }
        .filter-chip {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid var(--border);
            color: var(--muted);
            padding: 0.42rem 0.85rem;
            border-radius: 999px;
            font-size: 0.82rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }
        .filter-chip.active, .filter-chip:hover {
            background: rgba(229, 169, 60, 0.16);
            border-color: var(--gold);
            color: var(--gold-light);
        }
        .search-input {
            margin-left: auto;
            background: #080b10;
            border: 1px solid var(--border);
            color: #fff;
            padding: 0.45rem 0.85rem;
            border-radius: 999px;
            font-size: 0.85rem;
            outline: none;
            min-width: 190px;
        }
        .search-input:focus { border-color: var(--gold); }

        /* Track list */
        .track-list {
            display: flex;
            flex-direction: column;
            gap: 0.7rem;
        }
        .track-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.85rem;
            background: rgba(255, 255, 255, 0.025);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 0.85rem 1rem;
            transition: all 0.2s;
        }
        .track-card:hover {
            border-color: rgba(229, 169, 60, 0.4);
            background: rgba(229, 169, 60, 0.04);
        }
        .track-card.playing {
            border-color: var(--gold);
            background: rgba(229, 169, 60, 0.1);
            box-shadow: 0 0 22px rgba(229, 169, 60, 0.15);
        }
        .track-left {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            min-width: 0;
            flex: 1;
        }
        .play-btn {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            border: 1px solid rgba(229, 169, 60, 0.55);
            background: linear-gradient(135deg, rgba(229, 169, 60, 0.2), rgba(229, 169, 60, 0.08));
            color: var(--gold-light);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            flex-shrink: 0;
            font-size: 0.95rem;
            transition: all 0.2s;
        }
        .play-btn:hover, .track-card.playing .play-btn {
            background: linear-gradient(135deg, #e5a93c, #cf9128);
            color: #07090c;
            transform: scale(1.05);
        }
        .play-btn:disabled {
            opacity: 0.3;
            cursor: not-allowed;
        }
        .track-title {
            font-weight: 700;
            font-size: 0.98rem;
            color: #fff;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .track-tags {
            display: flex;
            gap: 0.4rem;
            flex-wrap: wrap;
            margin-top: 0.25rem;
            align-items: center;
        }
        .badge {
            font-size: 0.7rem;
            font-weight: 700;
            padding: 0.16rem 0.55rem;
            border-radius: 999px;
        }
        .badge-cantado { background: rgba(168, 85, 247, 0.18); color: #d8b4fe; }
        .badge-instrumental { background: rgba(59, 130, 246, 0.18); color: #93c5fd; }
        .badge-tono { background: rgba(148, 163, 184, 0.15); color: #cbd5e1; }

        .track-actions {
            display: flex;
            gap: 0.45rem;
            flex-shrink: 0;
        }
        .btn-pdf {
            background: rgba(229, 169, 60, 0.14);
            border: 1px solid rgba(229, 169, 60, 0.45);
            color: var(--gold-light);
            padding: 0.48rem 0.85rem;
            border-radius: 8px;
            font-size: 0.82rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn-pdf:hover {
            background: var(--gold);
            color: #07090c;
        }
        .btn-dl {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid var(--border);
            color: #cbd5e1;
            padding: 0.48rem 0.7rem;
            border-radius: 8px;
            font-size: 0.82rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }
        .btn-dl:hover {
            border-color: var(--gold);
            color: var(--gold-light);
        }

        /* Sticky Bottom Audio Practice Player */
        .sticky-player {
            position: fixed;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(11, 15, 23, 0.96);
            backdrop-filter: blur(14px);
            border-top: 1px solid rgba(229, 169, 60, 0.35);
            padding: 0.75rem 1rem;
            z-index: 60;
            display: none;
            box-shadow: 0 -10px 35px rgba(0, 0, 0, 0.7);
        }
        .sticky-player.visible { display: block; }
        .player-inner {
            max-width: 960px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }
        .player-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }
        .player-controls {
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }
        .ctrl-btn {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid var(--border);
            color: #fff;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }
        .ctrl-btn.primary {
            background: var(--gold);
            color: #07090c;
            border-color: var(--gold);
            width: 42px;
            height: 42px;
        }
        .speed-btn {
            background: rgba(229, 169, 60, 0.14);
            border: 1px solid rgba(229, 169, 60, 0.4);
            color: var(--gold-light);
            padding: 0.28rem 0.6rem;
            border-radius: 6px;
            font-size: 0.76rem;
            font-weight: 700;
            cursor: pointer;
        }
        .progress-row {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            font-size: 0.75rem;
            color: var(--muted);
        }
        .progress-bar {
            flex: 1;
            accent-color: var(--gold);
            cursor: pointer;
        }

        /* PDF Viewer Modal */
        .pdf-modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(5, 7, 10, 0.92);
            z-index: 100;
            flex-direction: column;
        }
        .pdf-modal.open { display: flex; }
        .pdf-modal-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.85rem 1.25rem;
            background: #0d121c;
            border-bottom: 1px solid rgba(229, 169, 60, 0.3);
            gap: 0.75rem;
        }
        .pdf-modal iframe {
            flex: 1;
            width: 100%;
            border: none;
            background: #1a1f2b;
        }

        @media (max-width: 700px) {
            .hero { grid-template-columns: 1fr; text-align: center; }
            .hero-flyer { width: 190px; margin: 0 auto; }
            .track-card { flex-direction: column; align-items: stretch; }
            .track-actions { justify-content: flex-end; }
            .search-input { margin-left: 0; width: 100%; }
        }
    </style>
</head>
<body>

<div class="container">
    <header class="top-brand">
        <div class="brand-left">
            <div style="width: 40px; height: 40px; border-radius: 10px; background: rgba(229, 169, 60, 0.14); border: 1px solid rgba(229, 169, 60, 0.45); display: flex; align-items: center; justify-content: center; color: var(--gold-light); font-size: 1.1rem;">
                <i class="fa-solid fa-music"></i>
            </div>
            <div>
                <div style="font-family: 'Cinzel', serif; font-weight: 800; font-size: 0.95rem; letter-spacing: 0.08em;">PROYECTO · {{ mb_strtoupper($proyecto->nombre) }}</div>
                <div style="font-size: 0.7rem; color: var(--gold); text-transform: uppercase; letter-spacing: 0.12em;">Portal de Atril · Acceso Mágico</div>
            </div>
        </div>
        <span style="font-size: 0.78rem; color: var(--muted);">
            <i class="fa-solid fa-shield-halved" style="color: var(--gold);"></i> Acceso Personal
        </span>
    </header>

    {{-- HERO --}}
    <section class="hero">
        @if($proyecto->flyer_url)
            <div class="hero-flyer">
                <a href="{{ $proyecto->flyer_url }}" target="_blank" title="Ver flyer completo">
                    <img src="{{ $proyecto->flyer_url }}" alt="Flyer {{ $proyecto->nombre }}">
                </a>
            </div>
        @endif

        <div>
            <div class="musician-pill">
                <i class="fa-solid fa-music"></i>
                Hola, {{ $musicoSeguro['nombre'] }} · Parte: <strong>{{ $musicoSeguro['parte_asignada'] }}</strong>
            </div>

            <h1>{{ $proyecto->nombre }}</h1>
            @if($proyecto->subtitulo)
                <p style="color: var(--muted); font-size: 0.96rem; margin-bottom: 0.4rem;">{{ $proyecto->subtitulo }}</p>
            @endif

            <div class="meta-grid">
                <div class="meta-item">
                    <small><i class="fa-regular fa-calendar" style="color: var(--gold);"></i> Fecha y Hora</small>
                    <strong>{{ $proyecto->fecha_formateada }}</strong>
                    @if($proyecto->hora)
                        · <span style="color: var(--gold-light);">{{ $proyecto->hora }}</span>
                    @endif
                </div>
                @if($proyecto->lugar)
                    <div class="meta-item">
                        <small><i class="fa-solid fa-location-dot" style="color: var(--gold);"></i> Sede</small>
                        <strong>{{ $proyecto->lugar }}</strong>
                        @if($proyecto->direccion)
                            <div style="font-size: 0.78rem; color: var(--muted);">{{ $proyecto->direccion }}</div>
                        @endif
                    </div>
                @endif
                @if($proyecto->hora_prueba_sonido)
                    <div class="meta-item">
                        <small><i class="fa-solid fa-sliders" style="color: var(--gold);"></i> Prueba de Sonido</small>
                        <strong style="color: var(--gold-light);">{{ $proyecto->hora_prueba_sonido }}</strong>
                    </div>
                @endif
                @if($proyecto->vestimenta)
                    <div class="meta-item">
                        <small><i class="fa-solid fa-shirt" style="color: var(--gold);"></i> Vestimenta</small>
                        <span>{{ $proyecto->vestimenta }}</span>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- REPERTORIO Y PARTITURAS --}}
    <section class="section-card">
        <div class="section-title">
            <span><i class="fa-solid fa-compact-disc"></i> Repertorio, Audios MP3 y Tus Partituras</span>
            <span style="font-family: 'Outfit', sans-serif; font-size: 0.8rem; color: var(--muted); font-weight: 500;">
                {{ $repertorio->count() }} obras
            </span>
        </div>

        <div class="filter-bar">
            <button type="button" class="filter-chip active" onclick="filterTracks('all', this)">Todas ({{ $repertorio->count() }})</button>
            <button type="button" class="filter-chip" onclick="filterTracks('cantado', this)">Cantadas ({{ $repertorio->where('tipo', 'cantado')->count() }})</button>
            <button type="button" class="filter-chip" onclick="filterTracks('instrumental', this)">Instrumentales ({{ $repertorio->where('tipo', 'instrumental')->count() }})</button>
            <input type="search" id="track-search" class="search-input" placeholder="Buscar obra..." oninput="applyFilters()">
        </div>

        <div class="track-list" id="track-list">
            @foreach($repertorio as $idx => $obra)
                <div class="track-card" data-tipo="{{ $obra['tipo'] }}" data-titulo="{{ mb_strtolower($obra['titulo']) }}" data-index="{{ $idx }}">
                    <div class="track-left">
                        <button
                            type="button"
                            class="play-btn"
                            @disabled(!$obra['tiene_audio'])
                            onclick="playTrack({{ $idx }})"
                            title="{{ $obra['tiene_audio'] ? 'Escuchar audio MP3' : 'Audio no disponible' }}"
                        >
                            <i class="fa-solid fa-play" id="play-icon-{{ $idx }}"></i>
                        </button>
                        <div style="min-width: 0;">
                            <div class="track-title">{{ $obra['orden'] }}. {{ $obra['titulo'] }}</div>
                            <div class="track-tags">
                                <span class="badge {{ $obra['tipo'] === 'instrumental' ? 'badge-instrumental' : 'badge-cantado' }}">
                                    {{ $obra['tipo_label'] }}
                                </span>
                                @if($obra['tonalidad'])
                                    <span class="badge badge-tono">Tono: {{ $obra['tonalidad'] }}</span>
                                @endif
                                @if($obra['tiene_parte'])
                                    <span style="font-size: 0.74rem; color: var(--muted);">
                                        <i class="fa-regular fa-file-pdf" style="color: var(--gold);"></i> {{ $obra['parte_label'] }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="track-actions">
                        @if($obra['tiene_parte'])
                            <button type="button" class="btn-pdf" onclick="openPdfViewer(@js($obra['parte_ver_url']), @js($obra['titulo'] . ' — ' . $obra['parte_label']), @js($obra['parte_descargar_url']))">
                                <i class="fa-solid fa-book-open"></i> Leer Parte
                            </button>
                            <a href="{{ $obra['parte_descargar_url'] }}" class="btn-dl" title="Descargar PDF">
                                <i class="fa-solid fa-download"></i>
                            </a>
                        @else
                            <span style="font-size: 0.78rem; color: var(--muted); padding: 0.4rem 0.6rem;">Partitura pendiente</span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- DETALLES TÉCNICOS E INDICACIONES --}}
    @if($proyecto->rider_tecnico || $proyecto->notas_tecnicas || $proyecto->notas_musicos || $proyecto->contacto_tecnico)
        <section class="section-card">
            <div class="section-title">
                <span><i class="fa-solid fa-sliders"></i> Detalles Técnicos e Indicaciones</span>
            </div>

            @if($proyecto->notas_musicos)
                <div style="background: rgba(229, 169, 60, 0.08); border-left: 3px solid var(--gold); padding: 0.85rem 1rem; border-radius: 6px; margin-bottom: 1rem; font-size: 0.9rem; line-height: 1.55;">
                    <strong style="color: var(--gold-light); display: block; margin-bottom: 0.25rem;">Indicaciones para los Músicos:</strong>
                    {!! nl2br(e($proyecto->notas_musicos)) !!}
                </div>
            @endif

            @if($proyecto->rider_tecnico)
                <div style="margin-bottom: 1rem;">
                    <div style="font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.08em; color: var(--muted); margin-bottom: 0.35rem;">Rider Técnico y Escenario</div>
                    <div style="font-size: 0.88rem; color: #cbd5e1; line-height: 1.65;">{!! nl2br(e($proyecto->rider_tecnico)) !!}</div>
                </div>
            @endif

            @if($proyecto->notas_tecnicas)
                <div style="margin-bottom: 1rem;">
                    <div style="font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.08em; color: var(--muted); margin-bottom: 0.35rem;">Notas Técnicas</div>
                    <div style="font-size: 0.88rem; color: #cbd5e1; line-height: 1.6;">{!! nl2br(e($proyecto->notas_tecnicas)) !!}</div>
                </div>
            @endif

            @if($proyecto->contacto_tecnico)
                <div style="font-size: 0.86rem; color: var(--muted); border-top: 1px solid var(--border); padding-top: 0.75rem;">
                    <i class="fa-solid fa-headset" style="color: var(--gold);"></i>
                    Contacto Técnico: <strong style="color: #fff;">{{ $proyecto->contacto_tecnico }}</strong>
                    @if($proyecto->telefono_tecnico)
                        · {{ $proyecto->telefono_tecnico }}
                    @endif
                </div>
            @endif
        </section>
    @endif
</div>

{{-- STICKY PRACTICE AUDIO PLAYER --}}
<div class="sticky-player" id="sticky-player">
    <div class="player-inner">
        <div class="player-top">
            <div style="min-width: 0; flex: 1;">
                <div id="player-title" style="font-weight: 700; font-size: 0.92rem; color: var(--gold-light); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">—</div>
                <div id="player-sub" style="font-size: 0.74rem; color: var(--muted);">Audio de referencia</div>
            </div>
            <div class="player-controls">
                <button type="button" class="ctrl-btn" onclick="prevTrack()" title="Anterior"><i class="fa-solid fa-backward-step"></i></button>
                <button type="button" class="ctrl-btn primary" onclick="togglePlay()" id="master-play-btn" title="Reproducir / Pausar"><i class="fa-solid fa-play"></i></button>
                <button type="button" class="ctrl-btn" onclick="nextTrack()" title="Siguiente"><i class="fa-solid fa-forward-step"></i></button>
                <button type="button" class="speed-btn" id="speed-btn" onclick="cycleSpeed()" title="Velocidad de práctica">1.0×</button>
            </div>
        </div>
        <div class="progress-row">
            <span id="time-cur">0:00</span>
            <input type="range" id="progress-bar" class="progress-bar" min="0" max="100" value="0" step="0.1" oninput="seekAudio(this.value)">
            <span id="time-dur">0:00</span>
        </div>
    </div>
    <audio id="audio-el" preload="metadata"></audio>
</div>

{{-- FULLSCREEN PDF VIEWER MODAL --}}
<div class="pdf-modal" id="pdf-modal">
    <div class="pdf-modal-bar">
        <div id="pdf-modal-title" style="font-weight: 700; color: var(--gold-light); font-size: 0.95rem; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">Partitura</div>
        <div style="display: flex; gap: 0.5rem; align-items: center;">
            <a id="pdf-modal-newtab" href="#" target="_blank" class="btn-dl" title="Abrir en nueva pestaña">
                <i class="fa-solid fa-up-right-from-square"></i>
            </a>
            <a id="pdf-modal-dl" href="#" class="btn-pdf">
                <i class="fa-solid fa-download"></i> Descargar
            </a>
            <button type="button" class="btn-dl" onclick="closePdfViewer()" style="color:#f87171;">
                <i class="fa-solid fa-xmark"></i> Cerrar
            </button>
        </div>
    </div>
    <iframe id="pdf-iframe" src="about:blank"></iframe>
</div>

<script>
    const tracks = @json($repertorio->values());
    const audioEl = document.getElementById('audio-el');
    const stickyPlayer = document.getElementById('sticky-player');
    const masterPlayBtn = document.getElementById('master-play-btn');
    const progressBar = document.getElementById('progress-bar');
    const timeCur = document.getElementById('time-cur');
    const timeDur = document.getElementById('time-dur');
    const speeds = [0.75, 0.9, 1.0, 1.15];
    let speedIdx = 2;
    let currentIdx = -1;
    let currentFilter = 'all';

    function formatTime(sec) {
        if (!isFinite(sec) || sec < 0) return '0:00';
        const m = Math.floor(sec / 60);
        const s = Math.floor(sec % 60).toString().padStart(2, '0');
        return `${m}:${s}`;
    }

    function updateIcons() {
        document.querySelectorAll('.track-card').forEach(c => c.classList.remove('playing'));
        tracks.forEach((_, i) => {
            const ic = document.getElementById('play-icon-' + i);
            if (ic) ic.className = 'fa-solid fa-play';
        });
        if (currentIdx >= 0) {
            const card = document.querySelector(`.track-card[data-index="${currentIdx}"]`);
            if (card) card.classList.add('playing');
            const ic = document.getElementById('play-icon-' + currentIdx);
            if (ic) ic.className = audioEl.paused ? 'fa-solid fa-play' : 'fa-solid fa-pause';
        }
        masterPlayBtn.innerHTML = audioEl.paused ? '<i class="fa-solid fa-play"></i>' : '<i class="fa-solid fa-pause"></i>';
    }

    function playTrack(idx) {
        const track = tracks[idx];
        if (!track || !track.tiene_audio) return;

        if (currentIdx === idx) {
            togglePlay();
            return;
        }

        currentIdx = idx;
        audioEl.src = track.audio_url;
        audioEl.playbackRate = speeds[speedIdx];
        audioEl.play();
        document.getElementById('player-title').textContent = `${track.orden}. ${track.titulo}`;
        document.getElementById('player-sub').textContent = `${track.tipo_label}${track.tonalidad ? ' · Tono ' + track.tonalidad : ''}`;
        stickyPlayer.classList.add('visible');
        updateIcons();
    }

    function togglePlay() {
        if (currentIdx < 0) return;
        if (audioEl.paused) audioEl.play();
        else audioEl.pause();
        updateIcons();
    }

    function nextTrack() {
        for (let i = currentIdx + 1; i < tracks.length; i++) {
            if (tracks[i].tiene_audio) { playTrack(i); return; }
        }
    }

    function prevTrack() {
        for (let i = currentIdx - 1; i >= 0; i--) {
            if (tracks[i].tiene_audio) { playTrack(i); return; }
        }
    }

    function cycleSpeed() {
        speedIdx = (speedIdx + 1) % speeds.length;
        const rate = speeds[speedIdx];
        audioEl.playbackRate = rate;
        document.getElementById('speed-btn').textContent = rate.toFixed(rate === 1 ? 1 : 2).replace(/0$/, '') + '×';
    }

    function seekAudio(val) {
        if (isFinite(audioEl.duration)) {
            audioEl.currentTime = (val / 100) * audioEl.duration;
        }
    }

    audioEl.addEventListener('timeupdate', () => {
        if (isFinite(audioEl.duration) && audioEl.duration > 0) {
            progressBar.value = (audioEl.currentTime / audioEl.duration) * 100;
            timeCur.textContent = formatTime(audioEl.currentTime);
            timeDur.textContent = formatTime(audioEl.duration);
        }
    });
    audioEl.addEventListener('play', updateIcons);
    audioEl.addEventListener('pause', updateIcons);
    audioEl.addEventListener('ended', nextTrack);

    function filterTracks(tipo, btn) {
        currentFilter = tipo;
        document.querySelectorAll('.filter-chip').forEach(b => b.classList.remove('active'));
        if (btn) btn.classList.add('active');
        applyFilters();
    }

    function applyFilters() {
        const q = (document.getElementById('track-search').value || '').toLowerCase().trim();
        document.querySelectorAll('.track-card').forEach(card => {
            const matchTipo = currentFilter === 'all' || card.dataset.tipo === currentFilter;
            const matchText = q === '' || card.dataset.titulo.includes(q);
            card.style.display = (matchTipo && matchText) ? '' : 'none';
        });
    }

    function openPdfViewer(viewUrl, title, downloadUrl) {
        document.getElementById('pdf-modal-title').textContent = title;
        document.getElementById('pdf-iframe').src = viewUrl;
        document.getElementById('pdf-modal-newtab').href = viewUrl;
        document.getElementById('pdf-modal-dl').href = downloadUrl;
        document.getElementById('pdf-modal').classList.add('open');
    }

    function closePdfViewer() {
        document.getElementById('pdf-modal').classList.remove('open');
        document.getElementById('pdf-iframe').src = 'about:blank';
    }
</script>
</body>
</html>
