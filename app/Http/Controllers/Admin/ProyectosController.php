<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Proyecto;
use App\Models\ProyectoCosto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProyectosController extends Controller
{
    public function index()
    {
        $proyectos = Proyecto::withCount(['obras', 'musicos', 'costos'])
            ->latest('fecha')
            ->latest('id')
            ->get();

        $isAdmin = auth()->user()->isAdmin();

        return view('admin.proyectos.index', compact('proyectos', 'isAdmin'));
    }

    public function create()
    {
        return view('admin.proyectos.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:160',
            'subtitulo' => 'nullable|string|max:200',
            'fecha' => 'nullable|date',
            'hora' => 'nullable|string|max:20',
            'lugar' => 'nullable|string|max:160',
            'direccion' => 'nullable|string|max:200',
            'estado' => 'required|in:borrador,en_preparacion,confirmado,finalizado,cancelado',
            'descripcion' => 'nullable|string|max:3000',
            'hora_prueba_sonido' => 'nullable|string|max:60',
            'vestimenta' => 'nullable|string|max:180',
            'tenida_hombres' => 'nullable|string|max:255',
            'tenida_mujeres' => 'nullable|string|max:255',
            'cronologia' => 'nullable|string|max:3000',
            'contacto_tecnico' => 'nullable|string|max:140',
            'telefono_tecnico' => 'nullable|string|max:40',
            'rider_tecnico' => 'nullable|string|max:4000',
            'notas_tecnicas' => 'nullable|string|max:3000',
            'notas_musicos' => 'nullable|string|max:3000',
            'flyer' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:8192',
        ]);

        if ($request->hasFile('flyer')) {
            $validated['flyer_path'] = $request->file('flyer')->store('proyectos/flyers', 'public');
        }

        $validated['created_by'] = $request->user()->id;

        $proyecto = Proyecto::create($validated);

        return redirect()
            ->route('admin.proyectos.show', $proyecto)
            ->with('success', "Proyecto '{$proyecto->nombre}' creado exitosamente.");
    }

    public function show(Request $request, Proyecto $proyecto)
    {
        $proyecto->load([
            'obras.partes',
            'musicos.partesAsignadas',
            'costos',
            'tecnicaItems',
        ]);

        $user = $request->user();
        $isAdmin = $user->isAdmin();
        $canAccessFullScore = $user->canAccessFullScore();

        // Collect all unique instruments across musicians and obra parts for the matrix view
        $instrumentosMatriz = collect()
            ->merge($proyecto->musicos->pluck('parte_asignada'))
            ->merge($proyecto->musicos->pluck('instrumento'))
            ->merge($proyecto->obras->flatMap(fn ($o) => $o->partes->pluck('instrumento')))
            ->filter()
            ->map(fn ($v) => trim($v))
            ->unique()
            ->values();

        $categoriasCostos = ProyectoCosto::CATEGORIAS;
        $activeTab = $request->query('tab', 'repertorio');

        // Financial summary (computed only for admin)
        $resumenFinanciero = null;
        if ($isAdmin) {
            $totalMusicos = (int) $proyecto->musicos->sum('honorario_gs');
            $pagadoMusicos = (int) $proyecto->musicos->where('estado_pago', 'pagado')->sum('honorario_gs');
            $totalCostos = (int) $proyecto->costos->sum('monto_gs');
            $pagadoCostos = (int) $proyecto->costos->whereIn('estado', ['pagado', 'cubierto'])->sum('monto_gs');

            $resumenFinanciero = [
                'total_musicos' => $totalMusicos,
                'pagado_musicos' => $pagadoMusicos,
                'pendiente_musicos' => max(0, $totalMusicos - $pagadoMusicos),
                'total_costos' => $totalCostos,
                'pagado_costos' => $pagadoCostos,
                'pendiente_costos' => max(0, $totalCostos - $pagadoCostos),
                'gran_total' => $totalMusicos + $totalCostos,
            ];
        }

        return view('admin.proyectos.show', compact(
            'proyecto',
            'isAdmin',
            'canAccessFullScore',
            'instrumentosMatriz',
            'categoriasCostos',
            'activeTab',
            'resumenFinanciero'
        ));
    }

    public function update(Request $request, Proyecto $proyecto)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:160',
            'subtitulo' => 'nullable|string|max:200',
            'fecha' => 'nullable|date',
            'hora' => 'nullable|string|max:20',
            'lugar' => 'nullable|string|max:160',
            'direccion' => 'nullable|string|max:200',
            'estado' => 'required|in:borrador,en_preparacion,confirmado,finalizado,cancelado',
            'descripcion' => 'nullable|string|max:3000',
            'hora_prueba_sonido' => 'nullable|string|max:60',
            'vestimenta' => 'nullable|string|max:180',
            'tenida_hombres' => 'nullable|string|max:255',
            'tenida_mujeres' => 'nullable|string|max:255',
            'cronologia' => 'nullable|string|max:3000',
            'contacto_tecnico' => 'nullable|string|max:140',
            'telefono_tecnico' => 'nullable|string|max:40',
            'rider_tecnico' => 'nullable|string|max:4000',
            'notas_tecnicas' => 'nullable|string|max:3000',
            'notas_musicos' => 'nullable|string|max:3000',
            'flyer' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:8192',
        ]);

        if ($request->hasFile('flyer')) {
            if ($proyecto->flyer_path && Storage::disk('public')->exists($proyecto->flyer_path)) {
                Storage::disk('public')->delete($proyecto->flyer_path);
            }
            $validated['flyer_path'] = $request->file('flyer')->store('proyectos/flyers', 'public');
        }

        $proyecto->update($validated);

        $tab = $request->input('_tab', 'tecnico');

        return redirect()
            ->route('admin.proyectos.show', ['proyecto' => $proyecto, 'tab' => $tab])
            ->with('success', 'Detalles del proyecto actualizados.');
    }

    public function destroy(Proyecto $proyecto)
    {
        abort_unless(auth()->user()->isAdmin(), 403, 'Solo el administrador puede eliminar proyectos.');

        $nombre = $proyecto->nombre;
        $proyecto->delete();

        return redirect()
            ->route('admin.proyectos.index')
            ->with('success', "Proyecto '{$nombre}' eliminado.");
    }
}
