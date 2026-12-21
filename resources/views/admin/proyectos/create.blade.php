@extends('layouts.admin')

@section('title', 'Nuevo Proyecto — Ensamble Curupayty')
@section('header_title', '🎭 Crear Nuevo Proyecto')

@section('content')
<div style="margin-bottom: 1.25rem;">
    <a href="{{ route('admin.proyectos.index') }}" class="btn-outline btn-sm">
        <i class="fa-solid fa-arrow-left"></i> Volver a Proyectos
    </a>
</div>

@if($errors->any())
    <div class="alert-box alert-danger">
        <ul style="margin-left: 1.2rem;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('admin.proyectos.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="card">
        <h3 style="color: var(--accent-gold); margin-bottom: 1.25rem; font-size: 1.05rem;">
            <i class="fa-solid fa-star"></i> Datos Principales y Flyer del Concierto
        </h3>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1rem;">
            <div class="form-group">
                <label class="form-label">Nombre del Proyecto *</label>
                <input type="text" name="nombre" class="form-control" value="{{ old('nombre') }}" placeholder="Ej: Navidad IPS (2026)" required>
            </div>
            <div class="form-group">
                <label class="form-label">Subtítulo</label>
                <input type="text" name="subtitulo" class="form-control" value="{{ old('subtitulo') }}" placeholder="Ej: Concierto de Villancicos">
            </div>
            <div class="form-group">
                <label class="form-label">Estado</label>
                <select name="estado" class="form-control">
                    <option value="en_preparacion" @selected(old('estado') === 'en_preparacion')>En preparación</option>
                    <option value="confirmado" @selected(old('estado', 'confirmado') === 'confirmado')>Confirmado</option>
                    <option value="borrador" @selected(old('estado') === 'borrador')>Borrador</option>
                    <option value="finalizado" @selected(old('estado') === 'finalizado')>Finalizado</option>
                    <option value="cancelado" @selected(old('estado') === 'cancelado')>Cancelado</option>
                </select>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
            <div class="form-group">
                <label class="form-label">Fecha</label>
                <input type="date" name="fecha" class="form-control" value="{{ old('fecha') }}">
            </div>
            <div class="form-group">
                <label class="form-label">Hora</label>
                <input type="text" name="hora" class="form-control" value="{{ old('hora') }}" placeholder="Ej: 20:00 hs">
            </div>
            <div class="form-group">
                <label class="form-label">Lugar / Sede</label>
                <input type="text" name="lugar" class="form-control" value="{{ old('lugar') }}" placeholder="Ej: Auditorio IPS Central">
            </div>
            <div class="form-group">
                <label class="form-label">Dirección</label>
                <input type="text" name="direccion" class="form-control" value="{{ old('direccion') }}" placeholder="Ej: Asunción, Paraguay">
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Flyer del Concierto (JPG, PNG, WEBP — máx. 8MB)</label>
            <input type="file" name="flyer" class="form-control" accept="image/*">
        </div>

        <div class="form-group" style="margin-bottom: 0;">
            <label class="form-label">Descripción del Proyecto</label>
            <textarea name="descripcion" rows="3" class="form-control" placeholder="Resumen del concierto o producción...">{{ old('descripcion') }}</textarea>
        </div>
    </div>

    <div class="card">
        <h3 style="color: var(--accent-gold); margin-bottom: 1.25rem; font-size: 1.05rem;">
            <i class="fa-solid fa-sliders"></i> Detalles Técnicos y Logística
        </h3>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem;">
            <div class="form-group">
                <label class="form-label">Hora de Prueba de Sonido</label>
                <input type="text" name="hora_prueba_sonido" class="form-control" value="{{ old('hora_prueba_sonido') }}" placeholder="Ej: 18:00 hs">
            </div>
            <div class="form-group">
                <label class="form-label">Vestimenta / Dress Code</label>
                <input type="text" name="vestimenta" class="form-control" value="{{ old('vestimenta') }}" placeholder="Ej: Gala negra formal">
            </div>
            <div class="form-group">
                <label class="form-label">Contacto Técnico / Productor</label>
                <input type="text" name="contacto_tecnico" class="form-control" value="{{ old('contacto_tecnico') }}" placeholder="Ej: Paul (Music Hall)">
            </div>
            <div class="form-group">
                <label class="form-label">Teléfono Técnico</label>
                <input type="text" name="telefono_tecnico" class="form-control" value="{{ old('telefono_tecnico') }}" placeholder="Ej: 0981...">
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Rider Técnico (Sonido, Micrófonos, Atriles, Sillas, Iluminación)</label>
            <textarea name="rider_tecnico" rows="4" class="form-control" placeholder="Detalle técnico del escenario...">{{ old('rider_tecnico') }}</textarea>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1rem;">
            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label">Notas Técnicas</label>
                <textarea name="notas_tecnicas" rows="3" class="form-control">{{ old('notas_tecnicas') }}</textarea>
            </div>
            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label">Indicaciones para los Músicos (visible en su Enlace Mágico)</label>
                <textarea name="notas_musicos" rows="3" class="form-control">{{ old('notas_musicos') }}</textarea>
            </div>
        </div>
    </div>

    <div style="display: flex; justify-content: flex-end; gap: 0.75rem;">
        <a href="{{ route('admin.proyectos.index') }}" class="btn-outline">Cancelar</a>
        <button type="submit" class="btn-gold">
            <i class="fa-solid fa-check"></i> Crear Proyecto y Configurar Repertorio
        </button>
    </div>
</form>
@endsection
