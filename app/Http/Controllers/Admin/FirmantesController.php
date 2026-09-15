<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\ActaFundacionalFirmadaMail;
use App\Models\FirmanteActa;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FirmantesController extends Controller
{
    public function index(Request $request)
    {
        $query = FirmanteActa::query();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function($q) use ($s) {
                $q->where('nombre', 'ilike', "%{$s}%")
                  ->orWhere('apellido', 'ilike', "%{$s}%")
                  ->orWhere('cedula', 'ilike', "%{$s}%")
                  ->orWhere('ciudad', 'ilike', "%{$s}%")
                  ->orWhere('instrumento', 'ilike', "%{$s}%")
                  ->orWhere('codigo_verificacion', 'ilike', "%{$s}%");
            });
        }

        if ($request->filled('instrumento')) {
            $query->where('instrumento', $request->instrumento);
        }

        if ($request->filled('ciudad')) {
            $query->where('ciudad', $request->ciudad);
        }

        $instrumentos = FirmanteActa::distinct()->pluck('instrumento')->filter();
        $ciudades = FirmanteActa::distinct()->pluck('ciudad')->filter();
        $firmantes = $query->latest()->paginate(15)->withQueryString();

        return view('admin.firmantes.index', compact('firmantes', 'instrumentos', 'ciudades'));
    }

    public function show($id)
    {
        $firmante = FirmanteActa::with('user')->findOrFail($id);
        return view('admin.firmantes.show', compact('firmante'));
    }

    public function updateEstado(Request $request, $id)
    {
        $firmante = FirmanteActa::findOrFail($id);
        $validated = $request->validate([
            'estado' => 'required|in:pendiente_asamblea,ratificado,rechazado,pendiente,verificado',
        ]);

        $estado = $validated['estado'];
        if ($estado === 'verificado') $estado = 'ratificado';
        if ($estado === 'pendiente') $estado = 'pendiente_asamblea';

        $firmante->update(['estado' => $estado]);

        return back()->with('success', "Estado del firmante actualizado.");
    }

    public function reenviarCorreo($id)
    {
        $firmante = FirmanteActa::with('user')->findOrFail($id);

        $user = $firmante->user;
        $generatedPassword = 'CPY-' . rand(1000, 9999) . '!' . strtoupper(Str::random(3));

        if (!$user) {
            // Si no tiene usuario asociado previamente, crear la cuenta con su cédula o email
            $email = $firmante->cedula . '@curupayty.org';
            $user = User::firstOrCreate(
                ['email' => $email],
                [
                    'name' => "{$firmante->nombre} {$firmante->apellido}",
                    'password' => Hash::make($generatedPassword),
                ]
            );

            $firmanteRole = Role::where('name', 'firmante')->first();
            if ($firmanteRole && !$user->roles()->where('role_id', $firmanteRole->id)->exists()) {
                $user->roles()->attach($firmanteRole->id);
            }

            $firmante->update(['user_id' => $user->id]);
            $firmante->setRelation('user', $user);
        } else {
            // Actualizar la clave para que la credencial enviada sea 100% funcional
            $user->update([
                'password' => Hash::make($generatedPassword),
            ]);
        }

        try {
            Mail::to($user->email)->send(new ActaFundacionalFirmadaMail($firmante, $generatedPassword));
            return back()->with('success', "¡Correo reenviado exitosamente a {$user->email}! Se generó la clave temporal: {$generatedPassword}");
        } catch (\Exception $e) {
            Log::error("Error al reenviar acta a {$user->email}: " . $e->getMessage());
            return back()->with('error', "No se pudo enviar el correo a {$user->email}. Detalle: " . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $firmante = FirmanteActa::with('user')->findOrFail($id);
        $nombreCompleto = $firmante->nombre_completo;
        $user = $firmante->user;

        // Eliminar imagen del acta si existe en disco
        $certificatePath = storage_path("app/public/actas/acta_firmada_{$firmante->codigo_verificacion}.png");
        if (file_exists($certificatePath)) {
            @unlink($certificatePath);
        }

        // Eliminar el registro del firmante
        $firmante->delete();

        // Si tenía una cuenta de usuario asociada (y no es administrador), eliminarla también del sistema
        if ($user && !$user->roles()->whereIn('name', ['admin', 'superadmin'])->exists()) {
            $user->delete();
        }

        return redirect()->route('admin.firmantes.index')
            ->with('success', "La firma y el registro de {$nombreCompleto} han sido eliminados correctamente del sistema.");
    }

    public function exportarCsv(): StreamedResponse
    {
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="padron_firmantes_curupayty_' . date('Y-m-d') . '.csv"',
        ];

        return response()->stream(function() {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM para abrir correctamente en Excel
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));
            
            fputcsv($handle, [
                'ID',
                'Código Verificación',
                'Nombre',
                'Apellido',
                'Cédula',
                'Teléfono / Celular',
                'Email',
                'Ciudad',
                'Dirección',
                'Instrumento / Rol',
                'Sueño Musical',
                'Estado',
                'Fecha de Firma'
            ]);

            FirmanteActa::with('user')->chunk(100, function($firmantes) use ($handle) {
                foreach ($firmantes as $f) {
                    fputcsv($handle, [
                        $f->id,
                        $f->codigo_verificacion,
                        $f->nombre,
                        $f->apellido,
                        $f->cedula,
                        $f->telefono ?? 'N/A',
                        $f->user ? $f->user->email : 'N/A',
                        $f->ciudad,
                        $f->direccion,
                        $f->instrumento,
                        $f->sueno_musical,
                        $f->estado,
                        $f->created_at->format('d/m/Y H:i:s'),
                    ]);
                }
            });

            fclose($handle);
        }, 200, $headers);
    }

    public function actaOficial()
    {
        $firmantes = FirmanteActa::orderBy('id')->get();
        return view('admin.firmantes.acta_oficial', compact('firmantes'));
    }
}
