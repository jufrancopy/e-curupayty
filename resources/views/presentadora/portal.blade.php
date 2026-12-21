<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Guion de Conducción: {{ $proyecto->nombre }}</title>

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Guion · {{ $proyecto->nombre }}">
    <meta property="og:title" content="Guion de Conducción: {{ $proyecto->nombre }}">
    <meta property="og:description" content="🎤 Programa ordenado ({{ $obras->count() }} temas), frecuencia de intervenciones y redacción de discurso · {{ $proyecto->fecha_formateada }}">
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
            --purple: #d8b4fe;
            --border: #1e293b;
            --text: #f8fafc;
            --muted: #94a3b8;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            background: radial-gradient(circle at top center, #181326 0%, var(--bg-dark) 50%);
            color: var(--text);
            font-family: 'Outfit', -apple-system, BlinkMacSystemFont, sans-serif;
            min-height: 100vh;
            padding-bottom: 4rem;
        }
        .container { max-width: 900px; margin: 0 auto; padding: 1rem; }

        .top-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 0.75rem;
            padding-bottom: 0.9rem;
            border-bottom: 1px solid rgba(168, 85, 247, 0.25);
            margin-bottom: 1.15rem;
        }
        .btn-export {
            background: linear-gradient(135deg, #e5a93c, #cf9128);
            color: #07090c;
            font-weight: 700;
            font-size: 0.85rem;
            padding: 0.55rem 1rem;
            border-radius: 9px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            border: none;
            cursor: pointer;
        }
        .hero {
            background: linear-gradient(145deg, rgba(20, 18, 34, 0.96), rgba(10, 14, 22, 0.98));
            border: 1px solid rgba(168, 85, 247, 0.35);
            border-radius: 16px;
            padding: 1.2rem;
            margin-bottom: 1.15rem;
            display: flex;
            gap: 1.15rem;
            align-items: center;
        }
        .hero-flyer {
            width: 105px;
            aspect-ratio: 3/4;
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid rgba(229,169,60,0.4);
            flex-shrink: 0;
        }
        .hero-flyer img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .hero h1 { font-family: 'Cinzel', serif; font-size: 1.45rem; color: #fff; margin-bottom: 0.25rem; }

        .obra-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 1.05rem;
            margin-bottom: 0.9rem;
            transition: border-color 0.2s;
        }
        .obra-card.has-speech {
            border-color: rgba(168, 85, 247, 0.5);
            background: linear-gradient(145deg, rgba(168, 85, 247, 0.06), rgba(14, 19, 29, 0.98));
        }
        .obra-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            margin-bottom: 0.8rem;
            flex-wrap: wrap;
        }
        .orden-badge {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            background: rgba(229, 169, 60, 0.14);
            border: 1px solid rgba(229, 169, 60, 0.4);
            color: var(--gold-light);
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .pill {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            padding: 0.2rem 0.6rem;
            border-radius: 999px;
            font-size: 0.72rem;
            font-weight: 700;
        }
        .pill-cantado { background: rgba(168, 85, 247, 0.18); color: #d8b4fe; }
        .pill-instrumental { background: rgba(59, 130, 246, 0.18); color: #93c5fd; }
        .pill-tono { background: rgba(148, 163, 184, 0.14); color: #cbd5e1; }

        .form-label {
            display: block;
            font-size: 0.76rem;
            font-weight: 600;
            color: var(--muted);
            margin-bottom: 0.3rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .form-control {
            width: 100%;
            background: #080b10;
            border: 1px solid var(--border);
            color: #fff;
            padding: 0.6rem 0.85rem;
            border-radius: 9px;
            font-family: inherit;
            font-size: 0.9rem;
            outline: none;
        }
        .form-control:focus { border-color: var(--purple); }
        textarea.form-control { min-height: 84px; resize: vertical; line-height: 1.5; }

        .card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 0.65rem;
            gap: 0.5rem;
        }
        .btn-save {
            background: rgba(168, 85, 247, 0.2);
            border: 1px solid rgba(168, 85, 247, 0.5);
            color: #e9d5ff;
            padding: 0.45rem 0.9rem;
            border-radius: 8px;
            font-size: 0.82rem;
            font-weight: 700;
            cursor: pointer;
        }
        .btn-save:hover { background: rgba(168, 85, 247, 0.35); }
        .status-txt { font-size: 0.76rem; color: var(--muted); }

        .save-toast {
            position: fixed;
            bottom: 18px;
            right: 18px;
            background: #0f172a;
            border: 1px solid rgba(74, 222, 128, 0.55);
            color: #4ade80;
            padding: 0.6rem 1rem;
            border-radius: 10px;
            font-size: 0.84rem;
            font-weight: 600;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.65);
            opacity: 0;
            pointer-events: none;
            transform: translateY(10px);
            transition: all 0.2s;
            z-index: 90;
        }
        .save-toast.show { opacity: 1; transform: translateY(0); }

        @media (max-width: 600px) {
            .hero { align-items: flex-start; }
            .hero-flyer { width: 78px; }
            .hero h1 { font-size: 1.2rem; }
        }
    </style>
</head>
<body>
<div class="container">
    <header class="top-bar">
        <div style="display:flex; align-items:center; gap:0.65rem;">
            <div style="width:38px; height:38px; border-radius:10px; background:rgba(168,85,247,0.16); border:1px solid rgba(168,85,247,0.45); color:#d8b4fe; display:flex; align-items:center; justify-content:center;">
                <i class="fa-solid fa-microphone"></i>
            </div>
            <div>
                <div style="font-family:'Cinzel', serif; font-weight:800; font-size:0.92rem;">GUION DE CONDUCCIÓN</div>
                <div style="font-size:0.7rem; color:var(--purple); text-transform:uppercase; letter-spacing:0.1em;">Portal Presentadora · {{ $obras->count() }} temas activos</div>
            </div>
        </div>
        <a href="{{ route('presentadora.exportar', ['token' => $token]) }}" target="_blank" class="btn-export">
            <i class="fa-solid fa-file-export"></i> Exportar / Imprimir Guion
        </a>
    </header>

    <section class="hero">
        @if($proyecto->flyer_url)
            <div class="hero-flyer">
                <img src="{{ $proyecto->flyer_url }}" alt="Flyer {{ $proyecto->nombre }}">
            </div>
        @endif
        <div>
            <h1>{{ $proyecto->nombre }}</h1>
            <div style="font-size:0.88rem; color:#cbd5e1; margin-bottom:0.35rem;">
                <i class="fa-regular fa-calendar" style="color:var(--gold);"></i> {{ $proyecto->fecha_formateada }}
                @if($proyecto->hora)· <strong style="color:var(--gold-light);">{{ $proyecto->hora }}</strong>@endif
            </div>
            @if($proyecto->lugar)
                <div style="font-size:0.82rem; color:var(--muted);">
                    <i class="fa-solid fa-location-dot" style="color:var(--gold);"></i> {{ $proyecto->lugar }}
                </div>
            @endif
            <p style="font-size:0.82rem; color:var(--muted); margin-top:0.5rem;">
                Elegí en qué temas hacés intervención (frecuencia) y redactá tu discurso. Todo se guarda automáticamente y luego podés exportar el guion completo en orden.
            </p>
        </div>
    </section>

    @foreach($obras as $obra)
        @php
            $tieneDiscurso = ($obra->frecuencia_discurso && $obra->frecuencia_discurso !== 'sin_discurso') || !empty($obra->discurso_presentadora);
        @endphp
        <div class="obra-card {{ $tieneDiscurso ? 'has-speech' : '' }}" id="obra-card-{{ $obra->id }}">
            <div class="obra-head">
                <div style="display:flex; align-items:center; gap:0.7rem;">
                    <span class="orden-badge">{{ $obra->orden }}</span>
                    <div>
                        <div style="font-weight:700; font-size:1.05rem; color:#fff;">{{ $obra->titulo }}</div>
                        <div style="display:flex; gap:0.35rem; margin-top:0.2rem; flex-wrap:wrap;">
                            <span class="pill {{ $obra->tipo === 'instrumental' ? 'pill-instrumental' : 'pill-cantado' }}">{{ $obra->tipo_label }}</span>
                            @if($obra->tonalidad)<span class="pill pill-tono">Tono: {{ $obra->tonalidad }}</span>@endif
                        </div>
                    </div>
                </div>
            </div>

            <div style="margin-bottom:0.7rem;">
                <label class="form-label">Frecuencia / Momento de Intervención</label>
                <select class="form-control" id="freq-{{ $obra->id }}" onchange="guardarDiscurso({{ $obra->id }})">
                    @foreach($frecuencias as $key => $label)
                        <option value="{{ $key }}" @selected(($obra->frecuencia_discurso ?? 'sin_discurso') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="form-label">Tu Discurso / Guion para este tema</label>
                <textarea
                    class="form-control"
                    id="disc-{{ $obra->id }}"
                    placeholder="Escribí aquí tu presentación, reseña del villancico o palabras para el público..."
                    onchange="guardarDiscurso({{ $obra->id }})"
                >{{ $obra->discurso_presentadora }}</textarea>
            </div>

            <div class="card-footer">
                <span class="status-txt" id="status-{{ $obra->id }}">
                    {{ $tieneDiscurso ? '✓ Guardado en el guion' : 'Sin intervención cargada' }}
                </span>
                <button type="button" class="btn-save" onclick="guardarDiscurso({{ $obra->id }})">
                    <i class="fa-solid fa-floppy-disk"></i> Guardar
                </button>
            </div>
        </div>
    @endforeach
</div>

<div class="save-toast" id="save-toast">✓ Discurso guardado</div>

<script>
    const presToken = @json($token);
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    let toastTimer = null;

    function showToast(msg) {
        const el = document.getElementById('save-toast');
        el.textContent = msg;
        el.classList.add('show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => el.classList.remove('show'), 2200);
    }

    async function guardarDiscurso(obraId) {
        const freq = document.getElementById('freq-' + obraId).value;
        const disc = document.getElementById('disc-' + obraId).value;
        const statusEl = document.getElementById('status-' + obraId);
        statusEl.textContent = 'Guardando...';

        try {
            const res = await fetch(`/acceso-presentadora/${presToken}/obra/${obraId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    frecuencia_discurso: freq,
                    discurso_presentadora: disc,
                }),
            });
            if (!res.ok) throw new Error('HTTP ' + res.status);
            const data = await res.json();

            const card = document.getElementById('obra-card-' + obraId);
            const hasSpeech = (data.frecuencia_discurso && data.frecuencia_discurso !== 'sin_discurso') || !!data.discurso_presentadora;
            card.classList.toggle('has-speech', hasSpeech);
            statusEl.textContent = hasSpeech ? `✓ Guardado (${data.frecuencia_label})` : 'Sin intervención';
            showToast('✓ Guion actualizado');
        } catch (err) {
            statusEl.textContent = '⚠ Error al guardar';
            showToast('⚠ No se pudo guardar, reintentá');
        }
    }
</script>
</body>
</html>
