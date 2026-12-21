<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guion Oficial — {{ $proyecto->nombre }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Outfit', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #f1f5f9;
            color: #0f172a;
            line-height: 1.6;
            padding: 1.5rem 1rem;
        }
        .sheet {
            max-width: 820px;
            margin: 0 auto;
            background: #fff;
            border-radius: 12px;
            padding: 2.25rem;
            box-shadow: 0 10px 35px rgba(15, 23, 42, 0.1);
        }
        .toolbar {
            max-width: 820px;
            margin: 0 auto 1rem;
            display: flex;
            justify-content: flex-end;
            gap: 0.6rem;
            flex-wrap: wrap;
        }
        .btn {
            background: #0f172a;
            color: #fff;
            border: none;
            padding: 0.6rem 1.1rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.88rem;
            cursor: pointer;
            text-decoration: none;
        }
        .btn-gold {
            background: #d97706;
            color: #fff;
        }
        .header {
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 1.15rem;
            margin-bottom: 1.5rem;
            text-align: center;
        }
        .header h1 {
            font-family: 'Cinzel', serif;
            font-size: 1.8rem;
            color: #0f172a;
            margin-bottom: 0.25rem;
        }
        .header .meta {
            color: #475569;
            font-size: 0.95rem;
        }
        .item {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 1rem 1.15rem;
            margin-bottom: 0.9rem;
            page-break-inside: avoid;
        }
        .item-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 0.75rem;
            flex-wrap: wrap;
        }
        .num {
            display: inline-block;
            background: #0f172a;
            color: #fbbf24;
            font-weight: 800;
            padding: 0.15rem 0.55rem;
            border-radius: 6px;
            margin-right: 0.45rem;
            font-size: 0.88rem;
        }
        .title { font-weight: 700; font-size: 1.1rem; }
        .badge {
            font-size: 0.75rem;
            font-weight: 700;
            padding: 0.2rem 0.6rem;
            border-radius: 999px;
            background: #f1f5f9;
            color: #334155;
            border: 1px solid #cbd5e1;
        }
        .speech-box {
            margin-top: 0.75rem;
            background: #faf5ff;
            border-left: 4px solid #9333ea;
            padding: 0.75rem 1rem;
            border-radius: 6px;
        }
        .speech-freq {
            font-size: 0.74rem;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            color: #7e22ce;
            font-weight: 800;
            margin-bottom: 0.3rem;
        }
        .speech-text {
            font-size: 1rem;
            color: #1e293b;
            white-space: pre-line;
        }

        @media print {
            body { background: #fff; padding: 0; }
            .toolbar { display: none !important; }
            .sheet { box-shadow: none; padding: 0.5rem; max-width: 100%; }
        }
    </style>
</head>
<body>
<div class="toolbar">
    <button type="button" class="btn" onclick="downloadTxt()">⬇ Descargar .TXT</button>
    <button type="button" class="btn btn-gold" onclick="window.print()">🖨️ Imprimir / Guardar PDF</button>
</div>

<div class="sheet">
    <div class="header">
        <div style="font-size:0.75rem; letter-spacing:0.12em; text-transform:uppercase; color:#b45309; font-weight:700; margin-bottom:0.25rem;">
            GUION OFICIAL DE CONDUCCIÓN Y PROGRAMA
        </div>
        <h1>{{ $proyecto->nombre }}</h1>
        <div class="meta">
            {{ $proyecto->fecha_formateada }}
            @if($proyecto->hora)· {{ $proyecto->hora }}@endif
            @if($proyecto->lugar)· {{ $proyecto->lugar }}@endif
        </div>
    </div>

    @foreach($obras as $obra)
        <div class="item">
            <div class="item-head">
                <div>
                    <span class="num">{{ $obra->orden }}</span>
                    <span class="title">{{ $obra->titulo }}</span>
                </div>
                <span class="badge">{{ $obra->tipo_label }}@if($obra->tonalidad) · {{ $obra->tonalidad }}@endif</span>
            </div>

            @if(($obra->frecuencia_discurso && $obra->frecuencia_discurso !== 'sin_discurso') || $obra->discurso_presentadora)
                <div class="speech-box">
                    <div class="speech-freq">🎤 {{ $obra->frecuencia_label }}</div>
                    @if($obra->discurso_presentadora)
                        <div class="speech-text">{{ $obra->discurso_presentadora }}</div>
                    @else
                        <div style="font-size:0.88rem; color:#64748b; font-style:italic;">(Intervención marcada sin texto redactado)</div>
                    @endif
                </div>
            @endif
        </div>
    @endforeach
</div>

@php
    $guionData = [
        'proyecto' => $proyecto->nombre,
        'fecha' => $proyecto->fecha_formateada . ($proyecto->hora ? ' · ' . $proyecto->hora : ''),
        'obras' => $obras->map(function ($o) {
            return [
                'orden' => $o->orden,
                'titulo' => $o->titulo,
                'tipo' => $o->tipo_label,
                'frecuencia' => $o->frecuencia_discurso !== 'sin_discurso' ? $o->frecuencia_label : null,
                'discurso' => $o->discurso_presentadora,
            ];
        })->values(),
    ];
@endphp
<script>
    const guionData = @json($guionData);

    function downloadTxt() {
        let lines = [
            `GUION OFICIAL DE CONDUCCIÓN — ${guionData.proyecto.toUpperCase()}`,
            guionData.fecha,
            '============================================================',
            '',
        ];
        guionData.obras.forEach(o => {
            lines.push(`${o.orden}. ${o.titulo} [${o.tipo}]`);
            if (o.frecuencia) lines.push(`   🎤 Momento: ${o.frecuencia}`);
            if (o.discurso) lines.push(`   "${o.discurso}"`);
            lines.push('');
        });
        const blob = new Blob([lines.join('\n')], { type: 'text/plain;charset=utf-8' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = `guion-${guionData.proyecto.toLowerCase().replace(/[^a-z0-9]+/g, '-')}.txt`;
        a.click();
        URL.revokeObjectURL(url);
    }
</script>
</body>
</html>
