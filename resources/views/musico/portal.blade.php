<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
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
        * { box-sizing: border-box; margin: 0; padding: 0; -webkit-tap-highlight-color: transparent; }
        html, body {
            max-width: 100%;
            overflow-x: hidden;
        }
        body {
            background: radial-gradient(circle at top center, #131b2b 0%, var(--bg-dark) 50%);
            color: var(--text);
            font-family: 'Outfit', -apple-system, BlinkMacSystemFont, sans-serif;
            min-height: 100vh;
            padding-bottom: calc(135px + env(safe-area-inset-bottom));
        }

        .container {
            max-width: 920px;
            margin: 0 auto;
            padding: 1rem 1rem 1.5rem;
        }

        /* Top bar */
        .top-brand {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0.5rem 0 1rem;
            border-bottom: 1px solid rgba(229, 169, 60, 0.18);
            margin-bottom: 1.15rem;
        }
        .brand-left {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            min-width: 0;
        }
        .brand-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: rgba(229, 169, 60, 0.14);
            border: 1px solid rgba(229, 169, 60, 0.45);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gold-light);
            font-size: 1rem;
            flex-shrink: 0;
        }
        .brand-title {
            font-family: 'Cinzel', serif;
            font-weight: 800;
            font-size: 0.9rem;
            letter-spacing: 0.06em;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Hero */
        .hero {
            background: linear-gradient(145deg, rgba(16, 22, 34, 0.96), rgba(10, 14, 22, 0.98));
            border: 1px solid rgba(229, 169, 60, 0.28);
            border-radius: 16px;
            padding: 1.25rem;
            margin-bottom: 1.15rem;
            box-shadow: 0 14px 40px rgba(0, 0, 0, 0.5);
        }
        .hero-top {
            display: flex;
            gap: 1.2rem;
            align-items: flex-start;
        }
        .hero-flyer {
            width: 145px;
            aspect-ratio: 3 / 4;
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid rgba(229, 169, 60, 0.45);
            background: #07090c;
            flex-shrink: 0;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.55);
        }
        .hero-flyer img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .hero-info {
            flex: 1;
            min-width: 0;
        }
        .musician-pill {
            display: inline-flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.35rem;
            background: rgba(229, 169, 60, 0.14);
            border: 1px solid rgba(229, 169, 60, 0.45);
            color: var(--gold-light);
            padding: 0.35rem 0.8rem;
            border-radius: 999px;
            font-size: 0.82rem;
            font-weight: 600;
            margin-bottom: 0.6rem;
        }
        .hero h1 {
            font-family: 'Cinzel', serif;
            font-size: 1.55rem;
            color: #fff;
            line-height: 1.2;
            margin-bottom: 0.25rem;
        }
        .meta-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 0.55rem;
            margin-top: 1rem;
        }
        .meta-item {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 0.6rem 0.75rem;
            font-size: 0.82rem;
            line-height: 1.35;
        }
        .meta-item small {
            display: block;
            font-size: 0.66rem;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            color: var(--muted);
            margin-bottom: 0.15rem;
        }

        /* Section cards */
        .section-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 1.1rem;
            margin-bottom: 1.1rem;
        }
        .section-title {
            font-family: 'Cinzel', serif;
            font-size: 1.05rem;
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
            flex-direction: column;
            gap: 0.6rem;
            margin-bottom: 1rem;
        }
        .filter-chips {
            display: flex;
            gap: 0.45rem;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
            padding-bottom: 2px;
        }
        .filter-chips::-webkit-scrollbar { display: none; }
        .filter-chip {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid var(--border);
            color: var(--muted);
            padding: 0.48rem 0.9rem;
            border-radius: 999px;
            font-size: 0.82rem;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
            flex-shrink: 0;
            transition: all 0.2s;
        }
        .filter-chip.active, .filter-chip:hover {
            background: rgba(229, 169, 60, 0.16);
            border-color: var(--gold);
            color: var(--gold-light);
        }
        .search-input {
            width: 100%;
            background: #080b10;
            border: 1px solid var(--border);
            color: #fff;
            padding: 0.6rem 0.95rem;
            border-radius: 10px;
            font-size: 0.9rem;
            outline: none;
        }
        .search-input:focus { border-color: var(--gold); }

        /* Track cards */
        .track-list {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }
        .track-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.85rem;
            background: rgba(255, 255, 255, 0.025);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 0.85rem;
            transition: all 0.2s;
        }
        .track-card.playing {
            border-color: var(--gold);
            background: rgba(229, 169, 60, 0.1);
            box-shadow: 0 0 20px rgba(229, 169, 60, 0.14);
        }
        .track-left {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            min-width: 0;
            flex: 1;
        }
        .play-btn {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            border: 1px solid rgba(229, 169, 60, 0.55);
            background: linear-gradient(135deg, rgba(229, 169, 60, 0.22), rgba(229, 169, 60, 0.08));
            color: var(--gold-light);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            flex-shrink: 0;
            font-size: 1rem;
            transition: all 0.18s;
        }
        .play-btn:active { transform: scale(0.94); }
        .track-card.playing .play-btn {
            background: linear-gradient(135deg, #e5a93c, #cf9128);
            color: #07090c;
        }
        .play-btn:disabled {
            opacity: 0.28;
            cursor: not-allowed;
        }
        .track-title {
            font-weight: 700;
            font-size: 0.98rem;
            color: #fff;
            line-height: 1.3;
        }
        .track-tags {
            display: flex;
            gap: 0.35rem;
            flex-wrap: wrap;
            margin-top: 0.3rem;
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
            background: rgba(229, 169, 60, 0.15);
            border: 1px solid rgba(229, 169, 60, 0.48);
            color: var(--gold-light);
            padding: 0.58rem 0.9rem;
            border-radius: 9px;
            font-size: 0.84rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            cursor: pointer;
            min-height: 42px;
            transition: all 0.2s;
        }
        .btn-pdf:hover {
            background: var(--gold);
            color: #07090c;
        }
        .btn-dl {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--border);
            color: #cbd5e1;
            padding: 0.55rem 0.78rem;
            border-radius: 9px;
            font-size: 0.85rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            min-width: 42px;
            cursor: pointer;
        }
        .btn-dl:hover {
            border-color: var(--gold);
            color: var(--gold-light);
        }

        /* Tenida y Cronología del Día */
        .day-info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1rem;
            margin-bottom: 1.1rem;
        }
        .tenida-row {
            display: flex;
            align-items: flex-start;
            gap: 0.7rem;
            padding: 0.65rem 0.75rem;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--border);
            margin-bottom: 0.55rem;
            font-size: 0.88rem;
            line-height: 1.45;
        }
        .tenida-row:last-child { margin-bottom: 0; }
        .tenida-ico {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            background: rgba(229, 169, 60, 0.14);
            border: 1px solid rgba(229, 169, 60, 0.35);
            color: var(--gold-light);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 0.9rem;
        }
        .timeline {
            position: relative;
            padding-left: 1.35rem;
            display: flex;
            flex-direction: column;
            gap: 0.7rem;
        }
        .timeline::before {
            content: '';
            position: absolute;
            left: 5px;
            top: 8px;
            bottom: 8px;
            width: 2px;
            background: linear-gradient(180deg, rgba(229, 169, 60, 0.6), rgba(229, 169, 60, 0.15));
        }
        .timeline-item {
            position: relative;
            display: flex;
            align-items: baseline;
            gap: 0.65rem;
            font-size: 0.88rem;
            line-height: 1.4;
        }
        .timeline-dot {
            position: absolute;
            left: -1.35rem;
            top: 5px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #0e131d;
            border: 2px solid var(--gold);
        }
        .timeline-item.highlight .timeline-dot {
            background: var(--gold);
            box-shadow: 0 0 10px rgba(229, 169, 60, 0.8);
        }
        .timeline-hora {
            font-weight: 800;
            color: var(--gold-light);
            white-space: nowrap;
            min-width: 72px;
        }

        /* Collapsible Tech Details */
        details.tech-accordion summary {
            list-style: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-family: 'Cinzel', serif;
            font-size: 1.02rem;
            color: var(--gold-light);
            font-weight: 700;
            padding: 0.15rem 0;
        }
        details.tech-accordion summary::-webkit-details-marker { display: none; }
        details.tech-accordion[open] summary .chev { transform: rotate(180deg); }
        .chev { transition: transform 0.2s; color: var(--muted); font-size: 0.85rem; }

        /* Sticky Bottom Audio Practice Player (siempre accesible, incluso sobre el visor de partituras) */
        .sticky-player {
            position: fixed;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(10, 14, 22, 0.97);
            backdrop-filter: blur(16px);
            border-top: 1px solid rgba(229, 169, 60, 0.45);
            padding: 0.7rem 0.9rem calc(0.75rem + env(safe-area-inset-bottom));
            z-index: 120;
            display: none;
            box-shadow: 0 -12px 35px rgba(0, 0, 0, 0.75);
        }
        .sticky-player.visible { display: block; }
        .player-inner {
            max-width: 920px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 0.45rem;
        }
        .player-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.65rem;
        }
        .player-controls {
            display: flex;
            align-items: center;
            gap: 0.45rem;
            flex-shrink: 0;
        }
        .ctrl-btn {
            background: rgba(255, 255, 255, 0.07);
            border: 1px solid var(--border);
            color: #fff;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 0.85rem;
        }
        .ctrl-btn.primary {
            background: var(--gold);
            color: #07090c;
            border-color: var(--gold);
            width: 42px;
            height: 42px;
            font-size: 0.95rem;
        }
        .speed-btn {
            background: rgba(229, 169, 60, 0.16);
            border: 1px solid rgba(229, 169, 60, 0.45);
            color: var(--gold-light);
            padding: 0.3rem 0.55rem;
            border-radius: 7px;
            font-size: 0.75rem;
            font-weight: 700;
            cursor: pointer;
            min-height: 34px;
        }
        .progress-row {
            display: flex;
            align-items: center;
            gap: 0.55rem;
            font-size: 0.74rem;
            color: var(--muted);
        }
        .progress-bar {
            flex: 1;
            accent-color: var(--gold);
            height: 6px;
            cursor: pointer;
        }

        /* Mobile-Friendly PDF.js Sheet Music Viewer Modal */
        .pdf-modal {
            display: none;
            position: fixed;
            inset: 0;
            background: #090c12;
            z-index: 100;
            flex-direction: column;
        }
        .pdf-modal.open { display: flex; }
        .pdf-modal-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: calc(0.65rem + env(safe-area-inset-top)) 0.85rem 0.65rem;
            background: #0d121c;
            border-bottom: 1px solid rgba(229, 169, 60, 0.35);
            gap: 0.5rem;
            flex-shrink: 0;
        }
        .pdf-toolbar {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.45rem 0.75rem;
            background: #101624;
            border-bottom: 1px solid var(--border);
            font-size: 0.8rem;
            color: var(--muted);
            flex-shrink: 0;
        }
        .pdf-pages-container {
            flex: 1;
            overflow: auto;
            -webkit-overflow-scrolling: touch;
            padding: 0.75rem 0.75rem calc(130px + env(safe-area-inset-bottom));
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.85rem;
            background: #141923;
        }
        .pdf-pages-container canvas {
            max-width: 100%;
            height: auto !important;
            background: #fff;
            border-radius: 6px;
            box-shadow: 0 6px 24px rgba(0, 0, 0, 0.55);
        }

        @media (min-width: 641px) {
            .filter-bar {
                flex-direction: row;
                align-items: center;
                justify-content: space-between;
            }
            .search-input {
                width: 230px;
            }
            .meta-grid {
                grid-template-columns: repeat(4, 1fr);
            }
        }

        @media (max-width: 640px) {
            .container { padding: 0.75rem 0.75rem 1.25rem; }
            .hero { padding: 1rem; }
            .hero-top { gap: 0.9rem; }
            .hero-flyer { width: 92px; border-radius: 8px; }
            .hero h1 { font-size: 1.25rem; }
            .musician-pill { font-size: 0.76rem; padding: 0.28rem 0.65rem; }
            .track-card {
                flex-direction: column;
                align-items: stretch;
                gap: 0.75rem;
                padding: 0.85rem;
            }
            .track-actions {
                width: 100%;
                padding-top: 0.55rem;
                border-top: 1px solid rgba(255, 255, 255, 0.06);
            }
            .track-actions .btn-pdf { flex: 1; }
        }
    </style>
</head>
<body>

<div class="container">
    <header class="top-brand">
        <div class="brand-left">
            <div class="brand-icon">
                <i class="fa-solid fa-music"></i>
            </div>
            <div style="min-width: 0;">
                <div class="brand-title">PROYECTO · {{ mb_strtoupper($proyecto->nombre) }}</div>
                <div style="font-size: 0.68rem; color: var(--gold); text-transform: uppercase; letter-spacing: 0.1em;">Portal de Atril · Acceso Mágico</div>
            </div>
        </div>
        <span style="font-size: 0.74rem; color: var(--muted); white-space: nowrap; flex-shrink: 0;">
            <i class="fa-solid fa-shield-halved" style="color: var(--gold);"></i> Personal
        </span>
    </header>

    {{-- HERO COMPACTO MOBILE-FIRST --}}
    <section class="hero">
        <div class="hero-top">
            @if($proyecto->flyer_url)
                <div class="hero-flyer">
                    <a href="{{ $proyecto->flyer_url }}" target="_blank" title="Ver flyer completo">
                        <img src="{{ $proyecto->flyer_url }}" alt="Flyer {{ $proyecto->nombre }}">
                    </a>
                </div>
            @endif

            <div class="hero-info">
                <div class="musician-pill">
                    <i class="fa-solid fa-music"></i>
                    <span>{{ $musicoSeguro['nombre'] }}</span>
                    <span>·</span>
                    <strong>{{ $musicoSeguro['parte_asignada'] }}</strong>
                </div>

                <h1>{{ $proyecto->nombre }}</h1>
                @if($proyecto->subtitulo)
                    <p style="color: var(--muted); font-size: 0.88rem;">{{ $proyecto->subtitulo }}</p>
                @endif
            </div>
        </div>

        <div class="meta-grid">
            <div class="meta-item">
                <small><i class="fa-regular fa-calendar" style="color: var(--gold);"></i> Fecha y Hora</small>
                <strong>{{ $proyecto->fecha_formateada }}</strong>
                @if($proyecto->hora)
                    <div style="color: var(--gold-light); font-weight: 600;">{{ $proyecto->hora }}</div>
                @endif
            </div>
            @if($proyecto->hora_prueba_sonido)
                <div class="meta-item">
                    <small><i class="fa-solid fa-sliders" style="color: var(--gold);"></i> Prueba de Sonido</small>
                    <strong style="color: var(--gold-light);">{{ $proyecto->hora_prueba_sonido }}</strong>
                </div>
            @endif
            @if($proyecto->lugar)
                <div class="meta-item">
                    <small><i class="fa-solid fa-location-dot" style="color: var(--gold);"></i> Sede</small>
                    <strong>{{ $proyecto->lugar }}</strong>
                </div>
            @endif
            @if($proyecto->vestimenta)
                <div class="meta-item">
                    <small><i class="fa-solid fa-shirt" style="color: var(--gold);"></i> Vestimenta</small>
                    <span>{{ $proyecto->vestimenta }}</span>
                </div>
            @endif
        </div>
    </section>

    {{-- TENIDA Y CRONOLOGÍA DEL DÍA --}}
    @if($proyecto->tenida_hombres || $proyecto->tenida_mujeres || !empty($proyecto->cronologia_items))
        <div class="day-info-grid">
            @if($proyecto->tenida_hombres || $proyecto->tenida_mujeres)
                <section class="section-card" style="margin-bottom: 0; border-color: rgba(229, 169, 60, 0.3);">
                    <div class="section-title" style="margin-bottom: 0.75rem;">
                        <span><i class="fa-solid fa-shirt"></i> Tenida Oficial</span>
                    </div>
                    @if($proyecto->tenida_hombres)
                        <div class="tenida-row">
                            <div class="tenida-ico"><i class="fa-solid fa-user-tie"></i></div>
                            <div>
                                <div style="font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.08em; color: var(--gold-light); font-weight: 700;">Hombres</div>
                                <div style="color: #f1f5f9;">{{ $proyecto->tenida_hombres }}</div>
                            </div>
                        </div>
                    @endif
                    @if($proyecto->tenida_mujeres)
                        <div class="tenida-row">
                            <div class="tenida-ico"><i class="fa-solid fa-person-dress"></i></div>
                            <div>
                                <div style="font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.08em; color: var(--gold-light); font-weight: 700;">Mujeres</div>
                                <div style="color: #f1f5f9;">{{ $proyecto->tenida_mujeres }}</div>
                            </div>
                        </div>
                    @endif
                </section>
            @endif

            @if(!empty($proyecto->cronologia_items))
                <section class="section-card" style="margin-bottom: 0; border-color: rgba(229, 169, 60, 0.3);">
                    <div class="section-title" style="margin-bottom: 0.75rem;">
                        <span><i class="fa-regular fa-clock"></i> Cronología del Día</span>
                    </div>
                    <div class="timeline">
                        @foreach($proyecto->cronologia_items as $ci)
                            @php
                                $esConcierto = str_contains(mb_strtolower($ci['actividad']), 'concierto');
                            @endphp
                            <div class="timeline-item {{ $esConcierto ? 'highlight' : '' }}">
                                <span class="timeline-dot"></span>
                                @if($ci['hora'])
                                    <span class="timeline-hora">{{ $ci['hora'] }}</span>
                                @endif
                                <span style="{{ $esConcierto ? 'color:#f6d28b; font-weight:700;' : 'color:#e2e8f0;' }}">
                                    {{ $ci['actividad'] }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    @endif

    {{-- REPERTORIO Y PARTITURAS --}}
    <section class="section-card">
        <div class="section-title">
            <span><i class="fa-solid fa-compact-disc"></i> Audios y Tus Partituras</span>
            <span style="font-family: 'Outfit', sans-serif; font-size: 0.78rem; color: var(--muted); font-weight: 500;">
                {{ $repertorio->count() }} obras
            </span>
        </div>

        <div class="filter-bar">
            <div class="filter-chips">
                <button type="button" class="filter-chip active" onclick="filterTracks('all', this)">Todas ({{ $repertorio->count() }})</button>
                <button type="button" class="filter-chip" onclick="filterTracks('cantado', this)">Cantadas ({{ $repertorio->where('tipo', 'cantado')->count() }})</button>
                <button type="button" class="filter-chip" onclick="filterTracks('instrumental', this)">Instrumentales ({{ $repertorio->where('tipo', 'instrumental')->count() }})</button>
            </div>
            <input type="search" id="track-search" class="search-input" placeholder="🔍 Buscar obra..." oninput="applyFilters()">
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
                        <div style="min-width: 0; flex: 1;">
                            <div class="track-title">{{ $obra['orden'] }}. {{ $obra['titulo'] }}</div>
                            <div class="track-tags">
                                <span class="badge {{ $obra['tipo'] === 'instrumental' ? 'badge-instrumental' : 'badge-cantado' }}">
                                    {{ $obra['tipo_label'] }}
                                </span>
                                @if($obra['tonalidad'])
                                    <span class="badge badge-tono">Tono: {{ $obra['tonalidad'] }}</span>
                                @endif
                                @if($obra['tiene_parte'])
                                    <span style="font-size: 0.74rem; color: var(--gold-light);">
                                        <i class="fa-regular fa-file-pdf"></i> {{ $obra['parte_label'] }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="track-actions">
                        @if($obra['tiene_parte'])
                            <button type="button" class="btn-pdf" onclick="openPdfViewer({{ $idx }})">
                                <i class="fa-solid fa-book-open"></i> Leer Parte
                            </button>
                            <a href="{{ $obra['parte_descargar_url'] }}" class="btn-dl" title="Descargar PDF">
                                <i class="fa-solid fa-download"></i>
                            </a>
                        @else
                            <span style="font-size: 0.78rem; color: var(--muted); padding: 0.35rem 0;">Solo audio de referencia</span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- DETALLES TÉCNICOS (ACORDEÓN COMPACTO) --}}
    @if($proyecto->rider_tecnico || $proyecto->notas_tecnicas || $proyecto->notas_musicos || $proyecto->contacto_tecnico)
        <section class="section-card">
            <details class="tech-accordion" open>
                <summary>
                    <span><i class="fa-solid fa-sliders"></i> Detalles Técnicos e Indicaciones</span>
                    <i class="fa-solid fa-chevron-down chev"></i>
                </summary>

                <div style="margin-top: 0.9rem;">
                    @if($proyecto->notas_musicos)
                        <div style="background: rgba(229, 169, 60, 0.08); border-left: 3px solid var(--gold); padding: 0.8rem 0.9rem; border-radius: 6px; margin-bottom: 0.9rem; font-size: 0.86rem; line-height: 1.55;">
                            <strong style="color: var(--gold-light); display: block; margin-bottom: 0.2rem;">Indicaciones para los Músicos:</strong>
                            {!! nl2br(e($proyecto->notas_musicos)) !!}
                        </div>
                    @endif

                    @if($proyecto->rider_tecnico)
                        <div style="margin-bottom: 0.9rem;">
                            <div style="font-size: 0.74rem; text-transform: uppercase; letter-spacing: 0.08em; color: var(--muted); margin-bottom: 0.3rem;">Rider Técnico y Sonido</div>
                            <div style="font-size: 0.85rem; color: #cbd5e1; line-height: 1.6;">{!! nl2br(e($proyecto->rider_tecnico)) !!}</div>
                        </div>
                    @endif

                    @if($proyecto->notas_tecnicas)
                        <div style="margin-bottom: 0.9rem;">
                            <div style="font-size: 0.74rem; text-transform: uppercase; letter-spacing: 0.08em; color: var(--muted); margin-bottom: 0.3rem;">Notas Técnicas</div>
                            <div style="font-size: 0.85rem; color: #cbd5e1; line-height: 1.55;">{!! nl2br(e($proyecto->notas_tecnicas)) !!}</div>
                        </div>
                    @endif

                    @if($proyecto->contacto_tecnico)
                        <div style="font-size: 0.84rem; color: var(--muted); border-top: 1px solid var(--border); padding-top: 0.7rem;">
                            <i class="fa-solid fa-headset" style="color: var(--gold);"></i>
                            Contacto Técnico: <strong style="color: #fff;">{{ $proyecto->contacto_tecnico }}</strong>
                            @if($proyecto->telefono_tecnico)
                                · <a href="tel:{{ preg_replace('/\s+/', '', $proyecto->telefono_tecnico) }}" style="color: var(--gold-light); text-decoration: none;">{{ $proyecto->telefono_tecnico }}</a>
                            @endif
                        </div>
                    @endif
                </div>
            </details>
        </section>
    @endif
</div>

{{-- STICKY PRACTICE AUDIO PLAYER --}}
<div class="sticky-player" id="sticky-player">
    <div class="player-inner">
        <div class="player-top">
            <div style="min-width: 0; flex: 1;">
                <div id="player-title" style="font-weight: 700; font-size: 0.88rem; color: var(--gold-light); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">—</div>
                <div id="player-sub" style="font-size: 0.72rem; color: var(--muted);">Audio de referencia</div>
            </div>
            <div class="player-controls">
                <button type="button" class="ctrl-btn" onclick="skipSeconds(-5)" title="Retroceder 5 segundos" style="font-size:0.72rem; font-weight:700;">−5s</button>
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

{{-- FULLSCREEN MOBILE-OPTIMIZED PDF.JS VIEWER --}}
<div class="pdf-modal" id="pdf-modal">
    <div class="pdf-modal-bar">
        <div id="pdf-modal-title" style="font-weight: 700; color: var(--gold-light); font-size: 0.88rem; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; flex: 1;">Partitura</div>
        <div style="display: flex; gap: 0.4rem; align-items: center; flex-shrink: 0;">
            <a id="pdf-modal-dl" href="#" class="btn-dl" title="Descargar PDF" style="min-height: 36px; min-width: 36px; padding: 0.4rem 0.65rem;">
                <i class="fa-solid fa-download"></i>
            </a>
            <button type="button" class="btn-dl" onclick="closePdfViewer()" style="color:#f87171; min-height: 36px; min-width: 36px; padding: 0.4rem 0.7rem;">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    </div>
    <div class="pdf-toolbar">
        <button type="button" class="btn-dl" style="min-height: 30px; min-width: 34px; padding: 0.2rem 0.5rem;" onclick="changePdfZoom(-0.2)">−</button>
        <span id="pdf-status">Cargando partitura...</span>
        <button type="button" class="btn-dl" style="min-height: 30px; min-width: 34px; padding: 0.2rem 0.5rem;" onclick="changePdfZoom(0.2)">+</button>
        <a id="pdf-modal-newtab" href="#" target="_blank" style="margin-left: auto; color: var(--gold-light); text-decoration: none; font-size: 0.76rem;">
            <i class="fa-solid fa-up-right-from-square"></i> Abrir nativo
        </a>
    </div>
    <div class="pdf-pages-container" id="pdf-pages-container"></div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
    if (window.pdfjsLib) {
        pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
    }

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

    function skipSeconds(delta) {
        if (isFinite(audioEl.duration)) {
            audioEl.currentTime = Math.max(0, Math.min(audioEl.duration, audioEl.currentTime + delta));
        }
    }

    function loadTrackPaused(idx) {
        const track = tracks[idx];
        if (!track || !track.tiene_audio) return;
        if (currentIdx === idx) {
            stickyPlayer.classList.add('visible');
            return;
        }
        currentIdx = idx;
        audioEl.src = track.audio_url;
        audioEl.playbackRate = speeds[speedIdx];
        document.getElementById('player-title').textContent = `${track.orden}. ${track.titulo}`;
        document.getElementById('player-sub').textContent = `${track.tipo_label}${track.tonalidad ? ' · Tono ' + track.tonalidad : ''}`;
        progressBar.value = 0;
        timeCur.textContent = '0:00';
        timeDur.textContent = '0:00';
        stickyPlayer.classList.add('visible');
        updateIcons();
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

    // PDF.js crisp multi-page mobile sheet music viewer
    let currentPdfDoc = null;
    let currentPdfScale = 1.4;

    async function renderPdfPages() {
        if (!currentPdfDoc) return;
        const container = document.getElementById('pdf-pages-container');
        container.innerHTML = '';
        const dpr = Math.min(window.devicePixelRatio || 1, 2);
        const containerWidth = Math.max(container.clientWidth - 20, 300);

        for (let pageNum = 1; pageNum <= currentPdfDoc.numPages; pageNum++) {
            const page = await currentPdfDoc.getPage(pageNum);
            const baseViewport = page.getViewport({ scale: 1 });
            const fitScale = (containerWidth / baseViewport.width) * (currentPdfScale / 1.4);
            const viewport = page.getViewport({ scale: fitScale * dpr });

            const canvas = document.createElement('canvas');
            canvas.width = Math.floor(viewport.width);
            canvas.height = Math.floor(viewport.height);
            canvas.style.width = Math.floor(viewport.width / dpr) + 'px';

            container.appendChild(canvas);
            await page.render({ canvasContext: canvas.getContext('2d'), viewport }).promise;
        }
        document.getElementById('pdf-status').textContent = `${currentPdfDoc.numPages} pág. · ${Math.round((currentPdfScale / 1.4) * 100)}%`;
    }

    async function openPdfViewer(idx) {
        const track = tracks[idx];
        if (!track || !track.tiene_parte) return;

        const viewUrl = track.parte_ver_url;
        const title = `${track.orden}. ${track.titulo} — ${track.parte_label}`;
        const downloadUrl = track.parte_descargar_url;

        // Mostrar los controles de audio flotando sobre la partitura (listo para reproducir esta obra)
        if (track.tiene_audio) {
            if (currentIdx !== idx) {
                loadTrackPaused(idx);
            } else {
                stickyPlayer.classList.add('visible');
            }
        }

        document.getElementById('pdf-modal-title').textContent = title;
        document.getElementById('pdf-modal-newtab').href = viewUrl;
        document.getElementById('pdf-modal-dl').href = downloadUrl;
        document.getElementById('pdf-status').textContent = 'Cargando partitura...';
        document.getElementById('pdf-pages-container').innerHTML = '<div style="color:#94a3b8; padding:2rem;">Cargando partitura...</div>';
        document.getElementById('pdf-modal').classList.add('open');
        document.body.style.overflow = 'hidden';

        if (!window.pdfjsLib) {
            window.open(viewUrl, '_blank');
            closePdfViewer();
            return;
        }

        try {
            currentPdfScale = 1.4;
            currentPdfDoc = await pdfjsLib.getDocument(viewUrl).promise;
            await renderPdfPages();
        } catch (err) {
            document.getElementById('pdf-pages-container').innerHTML =
                `<div style="color:#f87171; padding:1.5rem; text-align:center;">No se pudo previsualizar aquí.<br><br><a href="${viewUrl}" target="_blank" class="btn-pdf">Abrir PDF directamente</a></div>`;
        }
    }

    function changePdfZoom(delta) {
        if (!currentPdfDoc) return;
        currentPdfScale = Math.min(2.8, Math.max(0.8, currentPdfScale + delta));
        renderPdfPages();
    }

    function closePdfViewer() {
        document.getElementById('pdf-modal').classList.remove('open');
        document.getElementById('pdf-pages-container').innerHTML = '';
        document.body.style.overflow = '';
        currentPdfDoc = null;
    }
</script>
</body>
</html>
