<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Planilla Técnica: {{ $proyecto->nombre }} — Input List</title>

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Planilla Técnica · {{ $proyecto->nombre }}">
    <meta property="og:title" content="Planilla Técnica y Microfonía: {{ $proyecto->nombre }}">
    <meta property="og:description" content="🎙️ {{ $resumen['total_microfonos'] }} microfoneados · 🔌 {{ $resumen['total_di'] }} DI · 🔊 {{ $resumen['total_retornos'] }} retornos · 📅 {{ $proyecto->fecha_formateada }}{{ $proyecto->hora ? ' ' . $proyecto->hora : '' }}">
    <meta property="og:url" content="{{ url()->current() }}">
    @if($proyecto->flyer_url)
        <meta property="og:image" content="{{ $proyecto->flyer_url }}">
        <meta property="og:image:secure_url" content="{{ $proyecto->flyer_url }}">
        <meta name="twitter:card" content="summary_large_image">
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
            --gold: #e5a93c;
            --gold-light: #f6d28b;
            --green: #4ade80;
            --border: #1e293b;
            --text: #f8fafc;
            --muted: #94a3b8;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            background: radial-gradient(circle at top center, #111b2a 0%, var(--bg-dark) 50%);
            color: var(--text);
            font-family: 'Outfit', -apple-system, BlinkMacSystemFont, sans-serif;
            min-height: 100vh;
            padding-bottom: 3rem;
        }
        .container { max-width: 960px; margin: 0 auto; padding: 1rem; }

        .top-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding-bottom: 0.9rem;
            border-bottom: 1px solid rgba(229, 169, 60, 0.2);
            margin-bottom: 1.15rem;
        }
        .print-btn {
            background: rgba(229, 169, 60, 0.14);
            border: 1px solid rgba(229, 169, 60, 0.45);
            color: var(--gold-light);
            padding: 0.48rem 0.85rem;
            border-radius: 8px;
            font-size: 0.82rem;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
        }

        .hero {
            background: linear-gradient(145deg, rgba(16, 22, 34, 0.96), rgba(10, 14, 22, 0.98));
            border: 1px solid rgba(229, 169, 60, 0.28);
            border-radius: 16px;
            padding: 1.2rem;
            margin-bottom: 1.15rem;
        }
        .hero h1 {
            font-family: 'Cinzel', serif;
            font-size: 1.5rem;
            color: #fff;
            margin-bottom: 0.3rem;
        }
        .meta-row {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem 1.25rem;
            font-size: 0.88rem;
            color: #cbd5e1;
            margin-top: 0.65rem;
        }
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 0.6rem;
            margin-top: 1rem;
        }
        .kpi {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 0.7rem 0.6rem;
            text-align: center;
        }
        .kpi-val { font-size: 1.35rem; font-weight: 800; color: #fff; }
        .kpi-lbl { font-size: 0.68rem; text-transform: uppercase; letter-spacing: 0.06em; color: var(--muted); margin-top: 0.15rem; }

        .card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 1.1rem;
            margin-bottom: 1.1rem;
        }
        .card-title {
            font-family: 'Cinzel', serif;
            font-size: 1.05rem;
            color: var(--gold-light);
            margin-bottom: 0.85rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .chips { display: flex; gap: 0.45rem; flex-wrap: wrap; margin-bottom: 0.9rem; }
        .chip {
            background: rgba(255,255,255,0.04);
            border: 1px solid var(--border);
            color: var(--muted);
            padding: 0.42rem 0.85rem;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
        }
        .chip.active {
            background: rgba(229, 169, 60, 0.16);
            border-color: var(--gold);
            color: var(--gold-light);
        }

        .channel-list { display: flex; flex-direction: column; gap: 0.65rem; }
        .channel-card {
            display: grid;
            grid-template-columns: 54px 1fr auto;
            gap: 0.85rem;
            align-items: center;
            background: rgba(255, 255, 255, 0.025);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 0.85rem;
        }
        .channel-card.mic-yes { border-left: 3px solid var(--green); }
        .channel-card.mic-no { border-left: 3px solid #60a5fa; }
        .ch-num {
            width: 46px;
            height: 46px;
            border-radius: 10px;
            background: rgba(229, 169, 60, 0.12);
            border: 1px solid rgba(229, 169, 60, 0.35);
            color: var(--gold-light);
            font-weight: 800;
            font-size: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .pill {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            padding: 0.22rem 0.6rem;
            border-radius: 999px;
            font-size: 0.72rem;
            font-weight: 700;
        }
        .pill-mic { background: rgba(34, 197, 94, 0.16); color: #4ade80; border: 1px solid rgba(34, 197, 94, 0.4); }
        .pill-di { background: rgba(59, 130, 246, 0.18); color: #93c5fd; border: 1px solid rgba(59, 130, 246, 0.4); }
        .pill-gold { background: rgba(229, 169, 60, 0.14); color: #f6d28b; border: 1px solid rgba(229, 169, 60, 0.35); }
        .pill-muted { background: rgba(148, 163, 184, 0.14); color: #cbd5e1; }

        @media (max-width: 680px) {
            .kpi-grid { grid-template-columns: repeat(3, 1fr); }
            .channel-card {
                grid-template-columns: 44px 1fr;
            }
            .ch-badges {
                grid-column: 1 / -1;
                padding-top: 0.5rem;
                border-top: 1px solid rgba(255,255,255,0.06);
            }
        }

        @media print {
            body { background: #fff; color: #000; padding: 0; }
            .print-btn, .chips { display: none !important; }
            .hero, .card, .channel-card, .kpi { background: #fff; border-color: #cbd5e1; color: #000; box-shadow: none; }
            .hero h1, .card-title, .kpi-val { color: #000 !important; }
            .ch-num { background: #f1f5f9; color: #000; border-color: #94a3b8; }
        }
    </style>
</head>
<body>
<div class="container">
    <header class="top-bar">
        <div style="display:flex; align-items:center; gap:0.6rem;">
            <div style="width:36px; height:36px; border-radius:9px; background:rgba(34,197,94,0.14); border:1px solid rgba(34,197,94,0.4); color:#4ade80; display:flex; align-items:center; justify-content:center;">
                <i class="fa-solid fa-sliders"></i>
            </div>
            <div>
                <div style="font-family:'Cinzel', serif; font-weight:800; font-size:0.9rem;">PLANILLA TÉCNICA · SONIDO</div>
                <div style="font-size:0.7rem; color:var(--gold); text-transform:uppercase; letter-spacing:0.1em;">Input List &amp; Escenario</div>
            </div>
        </div>
        <button type="button" class="print-btn" onclick="window.print()">
            <i class="fa-solid fa-print"></i> Imprimir / PDF
        </button>
    </header>

    <section class="hero">
        <h1>{{ $proyecto->nombre }}</h1>
        @if($proyecto->subtitulo)
            <div style="color: var(--muted); font-size: 0.92rem;">{{ $proyecto->subtitulo }}</div>
        @endif

        <div class="meta-row">
            <span><i class="fa-regular fa-calendar" style="color:var(--gold);"></i> {{ $proyecto->fecha_formateada }} @if($proyecto->hora)· <strong style="color:var(--gold-light);">{{ $proyecto->hora }}</strong>@endif</span>
            @if($proyecto->hora_prueba_sonido)
                <span><i class="fa-solid fa-clock" style="color:#4ade80;"></i> Prueba de sonido: <strong style="color:#4ade80;">{{ $proyecto->hora_prueba_sonido }}</strong></span>
            @endif
            @if($proyecto->lugar)
                <span><i class="fa-solid fa-location-dot" style="color:var(--gold);"></i> {{ $proyecto->lugar }}</span>
            @endif
        </div>

        <div class="kpi-grid">
            <div class="kpi">
                <div class="kpi-val" style="color:#4ade80;">{{ $resumen['total_microfonos'] }}</div>
                <div class="kpi-lbl">🎙️ Micrófonos</div>
            </div>
            <div class="kpi">
                <div class="kpi-val" style="color:#93c5fd;">{{ $resumen['total_di'] }}</div>
                <div class="kpi-lbl">🔌 Cajas DI</div>
            </div>
            <div class="kpi">
                <div class="kpi-val" style="color:var(--gold-light);">{{ $resumen['total_retornos'] }}</div>
                <div class="kpi-lbl">🔊 Retornos</div>
            </div>
            <div class="kpi">
                <div class="kpi-val">{{ $resumen['total_atriles'] }}</div>
                <div class="kpi-lbl">🎼 Atriles</div>
            </div>
            <div class="kpi">
                <div class="kpi-val">{{ $resumen['total_sillas'] }}</div>
                <div class="kpi-lbl">🪑 Sillas</div>
            </div>
        </div>
    </section>

    <section class="card">
        <div class="card-title">
            <span><i class="fa-solid fa-microphone-lines"></i> Input List — Instrumentos y Microfonía</span>
            <span style="font-family:'Outfit', sans-serif; font-size:0.8rem; color:var(--muted);">{{ $items->count() }} canales</span>
        </div>

        <div class="chips">
            <button type="button" class="chip active" onclick="filterCh('all', this)">Todos ({{ $items->count() }})</button>
            <button type="button" class="chip" onclick="filterCh('mic', this)">🎙️ Solo Microfoneados ({{ $items->where('requiere_microfono', true)->count() }})</button>
            <button type="button" class="chip" onclick="filterCh('di', this)">🔌 Con Caja DI ({{ $items->where('requiere_di', true)->count() }})</button>
        </div>

        <div class="channel-list">
            @foreach($items as $t)
                <div class="channel-card {{ $t->requiere_microfono ? 'mic-yes' : 'mic-no' }}" data-mic="{{ $t->requiere_microfono ? '1' : '0' }}" data-di="{{ $t->requiere_di ? '1' : '0' }}">
                    <div class="ch-num">Ch {{ $t->canal }}</div>
                    <div>
                        <div style="font-weight:700; font-size:1rem; color:#fff;">
                            {{ $t->instrumento }}
                            @if($t->cantidad > 1)<span class="pill pill-muted">×{{ $t->cantidad }}</span>@endif
                        </div>
                        @if($t->musico_nombre)
                            <div style="font-size:0.82rem; color:var(--muted);">{{ $t->musico_nombre }}</div>
                        @endif
                        @if($t->tipo_microfono)
                            <div style="font-size:0.84rem; color:#e2e8f0; margin-top:0.25rem;">
                                <i class="fa-solid fa-plug" style="color:var(--gold); font-size:0.75rem;"></i> {{ $t->tipo_microfono }}
                            </div>
                        @endif
                        @if($t->ubicacion_escenario || $t->notas)
                            <div style="font-size:0.78rem; color:var(--muted); margin-top:0.25rem;">
                                @if($t->ubicacion_escenario)<strong style="color:var(--gold-light);">{{ $t->ubicacion_escenario }}</strong>@endif
                                @if($t->ubicacion_escenario && $t->notas) · @endif
                                {{ $t->notas }}
                            </div>
                        @endif
                    </div>
                    <div class="ch-badges" style="display:flex; gap:0.35rem; flex-wrap:wrap; justify-content:flex-end;">
                        @if($t->requiere_microfono)
                            <span class="pill pill-mic"><i class="fa-solid fa-microphone"></i> MICROFONEADO</span>
                        @else
                            <span class="pill pill-muted"><i class="fa-solid fa-microphone-slash"></i> SIN MIC</span>
                        @endif
                        @if($t->requiere_di)<span class="pill pill-di">CAJA DI</span>@endif
                        @if($t->requiere_retorno)<span class="pill pill-gold">Retorno</span>@endif
                        @if($t->requiere_atril)<span class="pill pill-muted">Atril</span>@endif
                        @if($t->requiere_silla)<span class="pill pill-muted">Silla</span>@endif
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    @if($proyecto->rider_tecnico || $proyecto->notas_tecnicas)
        <section class="card">
            <div class="card-title"><span><i class="fa-solid fa-clipboard-list"></i> Rider Técnico y Notas</span></div>
            @if($proyecto->rider_tecnico)
                <div style="font-size:0.88rem; color:#cbd5e1; line-height:1.65; margin-bottom:0.85rem;">{!! nl2br(e($proyecto->rider_tecnico)) !!}</div>
            @endif
            @if($proyecto->notas_tecnicas)
                <div style="font-size:0.86rem; color:var(--muted); border-top:1px solid var(--border); padding-top:0.75rem;">{!! nl2br(e($proyecto->notas_tecnicas)) !!}</div>
            @endif
        </section>
    @endif

    @if($programa->isNotEmpty())
        <section class="card">
            <div class="card-title">
                <span><i class="fa-solid fa-list-ol"></i> Orden del Programa (Referencia de Voz / Instrumental)</span>
                <span style="font-family:'Outfit', sans-serif; font-size:0.78rem; color:var(--muted);">{{ $programa->count() }} temas</span>
            </div>
            <div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap:0.5rem;">
                @foreach($programa as $obra)
                    <div style="background:rgba(255,255,255,0.025); border:1px solid var(--border); border-radius:8px; padding:0.55rem 0.75rem; display:flex; justify-content:space-between; align-items:center; gap:0.5rem; font-size:0.84rem;">
                        <span><strong style="color:var(--gold);">{{ $obra['orden'] }}.</strong> {{ $obra['titulo'] }}</span>
                        <span class="pill {{ $obra['tipo'] === 'instrumental' ? 'pill-di' : 'pill-gold' }}" style="font-size:0.68rem;">{{ $obra['tipo_label'] }}</span>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
</div>

<script>
    function filterCh(mode, btn) {
        document.querySelectorAll('.chip').forEach(c => c.classList.remove('active'));
        if (btn) btn.classList.add('active');
        document.querySelectorAll('.channel-card').forEach(card => {
            if (mode === 'all') card.style.display = '';
            else if (mode === 'mic') card.style.display = card.dataset.mic === '1' ? '' : 'none';
            else if (mode === 'di') card.style.display = card.dataset.di === '1' ? '' : 'none';
        });
    }
</script>
</body>
</html>
