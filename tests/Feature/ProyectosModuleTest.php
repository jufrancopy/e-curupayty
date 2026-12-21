<?php

namespace Tests\Feature;

use App\Models\Proyecto;
use App\Models\ProyectoCosto;
use App\Models\ProyectoMusico;
use App\Models\ProyectoObra;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProyectosModuleTest extends TestCase
{
    use RefreshDatabase;

    private function createUserWithRole(string $roleName): User
    {
        $role = Role::firstOrCreate(
            ['name' => $roleName],
            ['display_name' => ucfirst($roleName)]
        );

        $user = User::factory()->create();
        $user->roles()->attach($role->id);

        return $user;
    }

    private function createSampleProject(): array
    {
        Storage::disk('local')->put('proyectos/test-navidad/audio/noche-de-paz.mp3', 'fake-mp3-data');
        Storage::disk('local')->put('proyectos/test-navidad/partes/noche-de-paz-partes.pdf', '%PDF-1.4 consolidated all instruments');
        Storage::disk('local')->put('proyectos/test-navidad/partes-instrumento/noche-de-paz-violin-i.pdf', '%PDF-1.4 ONLY VIOLIN I');
        Storage::disk('local')->put('proyectos/test-navidad/partes-instrumento/noche-de-paz-violin-ii.pdf', '%PDF-1.4 ONLY VIOLIN II');
        Storage::disk('local')->put('proyectos/test-navidad/full-score/noche-de-paz-full.pdf', '%PDF-1.4 fake full score');

        $proyecto = Proyecto::create([
            'nombre' => 'Navidad IPS (2026)',
            'slug' => 'navidad-ips-test',
            'fecha' => '2026-12-22',
            'hora' => '20:00 hs',
            'estado' => 'confirmado',
            'rider_tecnico' => 'Sonido integral y 9 atriles',
        ]);

        $obra = ProyectoObra::create([
            'proyecto_id' => $proyecto->id,
            'orden' => 1,
            'titulo' => 'Noche de Paz',
            'tipo' => 'cantado',
            'tonalidad' => 'G',
            'audio_path' => 'proyectos/test-navidad/audio/noche-de-paz.mp3',
            'partes_general_path' => 'proyectos/test-navidad/partes/noche-de-paz-partes.pdf',
            'full_score_path' => 'proyectos/test-navidad/full-score/noche-de-paz-full.pdf',
        ]);

        $obra->partes()->create([
            'instrumento' => 'Violín I',
            'archivo_path' => 'proyectos/test-navidad/partes-instrumento/noche-de-paz-violin-i.pdf',
        ]);
        $obra->partes()->create([
            'instrumento' => 'Violín II',
            'archivo_path' => 'proyectos/test-navidad/partes-instrumento/noche-de-paz-violin-ii.pdf',
        ]);

        $musico = ProyectoMusico::create([
            'proyecto_id' => $proyecto->id,
            'nombre' => 'Maura Mármol',
            'instrumento' => 'Violín',
            'parte_asignada' => 'Violín I',
            'honorario_gs' => 150000,
            'estado_pago' => 'pendiente',
        ]);

        $costo = ProyectoCosto::create([
            'proyecto_id' => $proyecto->id,
            'categoria' => 'sonido',
            'concepto' => 'Servicio de Sonido',
            'proveedor' => 'Paul de Music Hall',
            'monto_gs' => 2000000,
            'estado' => 'cubierto',
        ]);

        return [$proyecto, $obra, $musico, $costo];
    }

    public function test_admin_sees_payments_costs_and_full_score(): void
    {
        $admin = $this->createUserWithRole('admin');
        [$proyecto, $obra] = $this->createSampleProject();

        $this->actingAs($admin)
            ->get(route('admin.proyectos.show', $proyecto))
            ->assertOk()
            ->assertSee('Navidad IPS (2026)')
            ->assertSee('150.000 Gs')
            ->assertSee('2.000.000 Gs')
            ->assertSee('2.150.000 Gs')
            ->assertSee('Ver Full Score');

        $this->actingAs($admin)
            ->get(route('admin.proyectos.obras.archivo', [$proyecto, $obra, 'full_score']))
            ->assertOk();
    }

    public function test_director_can_access_full_score_but_cannot_see_or_manage_payments(): void
    {
        $director = $this->createUserWithRole('director');
        [$proyecto, $obra, $musico] = $this->createSampleProject();

        $this->actingAs($director)
            ->get(route('admin.proyectos.show', $proyecto))
            ->assertOk()
            ->assertSee('Ver Full Score')
            ->assertDontSee('150.000 Gs')
            ->assertDontSee('2.000.000 Gs')
            ->assertDontSee('Otros Costos y Presupuesto');

        // Director CAN download/view Full Score
        $this->actingAs($director)
            ->get(route('admin.proyectos.obras.archivo', [$proyecto, $obra, 'full_score']))
            ->assertOk();

        // Director CANNOT add costs or toggle musician payments
        $this->actingAs($director)
            ->post(route('admin.proyectos.costos.store', $proyecto), [
                'categoria' => 'luces',
                'concepto' => 'Luces LED',
                'monto_gs' => 500000,
                'estado' => 'presupuestado',
            ])
            ->assertForbidden();

        $this->actingAs($director)
            ->post(route('admin.proyectos.musicos.toggle_pago', [$proyecto, $musico]))
            ->assertForbidden();
    }

    public function test_regular_user_cannot_access_full_score(): void
    {
        $creador = $this->createUserWithRole('creador');
        [$proyecto, $obra] = $this->createSampleProject();

        $this->actingAs($creador)
            ->get(route('admin.proyectos.obras.archivo', [$proyecto, $obra, 'full_score']))
            ->assertForbidden();
    }

    public function test_musician_magic_link_shows_audio_and_parts_without_payments_or_full_score(): void
    {
        [$proyecto, $obra, $musico] = $this->createSampleProject();

        $this->get(route('musico.portal', ['token' => $musico->magic_token]))
            ->assertOk()
            ->assertSee('Proyecto: Navidad IPS (2026)')
            ->assertSee('Maura Mármol')
            ->assertSee('Noche de Paz')
            ->assertSee('Leer Parte')
            ->assertDontSee('Ensamble Curupayty')
            ->assertDontSee('150.000')
            ->assertDontSee('2.000.000')
            ->assertDontSee('Paul de Music Hall')
            ->assertDontSee('Full Score');

        $musico->refresh();
        $this->assertEquals(1, $musico->accesos_count);
        $this->assertNotNull($musico->ultimo_acceso_at);

        // Audio and ONLY their individual Parte PDF stream cleanly (never consolidated PDF)
        $this->get(route('musico.audio', ['token' => $musico->magic_token, 'obra' => $obra->id]))
            ->assertOk();

        $parteResp = $this->get(route('musico.parte', ['token' => $musico->magic_token, 'obra' => $obra->id]))
            ->assertOk();
        $this->assertStringContainsString('ONLY VIOLIN I', file_get_contents($parteResp->getFile()->getPathname()));

        // A musician whose instrument has no individual part NEVER gets the consolidated PDF
        $vozMusico = ProyectoMusico::create([
            'proyecto_id' => $proyecto->id,
            'nombre' => 'José Belotto',
            'instrumento' => 'Voz',
            'parte_asignada' => 'Voz',
            'honorario_gs' => 200000,
        ]);
        $this->get(route('musico.parte', ['token' => $vozMusico->magic_token, 'obra' => $obra->id]))
            ->assertNotFound();

        // Deactivated magic link is rejected
        $musico->update(['magic_link_activo' => false]);
        $this->get(route('musico.portal', ['token' => $musico->magic_token]))
            ->assertForbidden();
    }

    public function test_admin_can_update_honorario_with_dots_and_share_technical_planilla(): void
    {
        $admin = $this->createUserWithRole('admin');
        [$proyecto, , $musico] = $this->createSampleProject();

        // Update honorario with formatted dots (e.g. "250.000")
        $this->actingAs($admin)
            ->put(route('admin.proyectos.musicos.update', [$proyecto, $musico]), [
                'nombre' => $musico->nombre,
                'instrumento' => $musico->instrumento,
                'parte_asignada' => $musico->parte_asignada,
                'estado_confirmacion' => 'confirmado',
                'honorario_gs' => '250.000',
                'estado_pago' => 'pagado',
            ])
            ->assertRedirect();

        $musico->refresh();
        $this->assertEquals(250000, $musico->honorario_gs);
        $this->assertEquals('pagado', $musico->estado_pago);

        // Add technical channel and toggle microphone
        $this->actingAs($admin)
            ->post(route('admin.proyectos.tecnica.store', $proyecto), [
                'canal' => 1,
                'instrumento' => 'Violín I',
                'musico_nombre' => 'Maura Mármol',
                'cantidad' => 1,
                'requiere_microfono' => 1,
                'tipo_microfono' => 'Condensador lápiz Samson',
                'requiere_retorno' => 1,
                'requiere_atril' => 1,
                'requiere_silla' => 1,
            ])
            ->assertRedirect();

        $proyecto->refresh();
        $this->assertCount(1, $proyecto->tecnicaItems);

        // Public Technical Portal renders Input List without payments or Full Score
        $this->get(route('tecnico.portal', ['token' => $proyecto->tech_token]))
            ->assertOk()
            ->assertSee('Planilla Técnica')
            ->assertSee('Violín I')
            ->assertSee('Condensador lápiz Samson')
            ->assertSee('MICROFONEADO')
            ->assertSee('Sí tengo')
            ->assertDontSee('250.000')
            ->assertDontSee('2.000.000')
            ->assertDontSee('Full Score');

        // Technician marks whether they have the microphone + optional note
        $item = $proyecto->tecnicaItems->first();
        $this->postJson(route('tecnico.item.actualizar', ['token' => $proyecto->tech_token, 'item' => $item->id]), [
            'estado' => 'no',
            'tecnico_nota' => 'Necesito un Samson adicional',
        ])
            ->assertOk()
            ->assertJson([
                'ok' => true,
                'estado' => 'no',
                'tecnico_nota' => 'Necesito un Samson adicional',
            ]);

        $item->refresh();
        $this->assertFalse($item->tecnico_tiene_microfono);
        $this->assertEquals('Necesito un Samson adicional', $item->tecnico_nota);

        // Toggle atril via AJAX on 2 independent channels and verify both stay checked
        $item2 = $proyecto->tecnicaItems()->create([
            'canal' => 2,
            'instrumento' => 'Viola',
            'musico_nombre' => 'Francisco Núñez',
            'cantidad' => 1,
            'lleva_atril_propio' => false,
        ]);

        $this->actingAs($admin)
            ->postJson(route('admin.proyectos.tecnica.toggle_atril', [$proyecto, $item]))
            ->assertOk()
            ->assertJson(['ok' => true, 'lleva_atril_propio' => true, 'propios' => 1, 'faltan' => 1]);

        $this->actingAs($admin)
            ->postJson(route('admin.proyectos.tecnica.toggle_atril', [$proyecto, $item2]))
            ->assertOk()
            ->assertJson(['ok' => true, 'lleva_atril_propio' => true, 'propios' => 2, 'faltan' => 0]);

        $this->assertTrue($item->fresh()->lleva_atril_propio);
        $this->assertTrue($item2->fresh()->lleva_atril_propio);
    }

    public function test_repertorio_reorder_inactivate_and_presentadora_portal_export(): void
    {
        $admin = $this->createUserWithRole('admin');
        [$proyecto, $obra1] = $this->createSampleProject();

        $obra2 = ProyectoObra::create([
            'proyecto_id' => $proyecto->id,
            'orden' => 2,
            'activa' => true,
            'titulo' => 'Campanas de Belén',
            'tipo' => 'cantado',
            'tonalidad' => 'F',
        ]);

        // 1. Reorder: put obra2 first, obra1 second
        $this->actingAs($admin)
            ->postJson(route('admin.proyectos.obras.reordenar', $proyecto), [
                'ordered_ids' => [$obra2->id, $obra1->id],
            ])
            ->assertOk();

        $this->assertEquals(1, $obra2->fresh()->orden);
        $this->assertEquals(2, $obra1->fresh()->orden);

        // 2. Presenter writes her speech and selects frequency for obra2
        $this->postJson(route('presentadora.obra.actualizar', ['token' => $proyecto->presentadora_token, 'obra' => $obra2->id]), [
            'frecuencia_discurso' => 'apertura',
            'discurso_presentadora' => '¡Muy buenas noches a todos en el IPS!',
        ])
            ->assertOk()
            ->assertJson(['ok' => true, 'frecuencia_discurso' => 'apertura']);

        // 3. Inactivate obra1 -> hidden from presenter portal and export
        $this->actingAs($admin)
            ->postJson(route('admin.proyectos.obras.toggle_activa', [$proyecto, $obra1]))
            ->assertOk()
            ->assertJson(['ok' => true, 'activa' => false]);

        $this->get(route('presentadora.portal', ['token' => $proyecto->presentadora_token]))
            ->assertOk()
            ->assertSee('Campanas de Belén')
            ->assertSee('¡Muy buenas noches a todos en el IPS!')
            ->assertDontSee('Noche de Paz')
            ->assertDontSee('150.000')
            ->assertDontSee('Full Score');

        $this->get(route('presentadora.exportar', ['token' => $proyecto->presentadora_token]))
            ->assertOk()
            ->assertSee('GUION OFICIAL DE CONDUCCIÓN')
            ->assertSee('Campanas de Belén')
            ->assertSee('¡Muy buenas noches a todos en el IPS!')
            ->assertDontSee('Noche de Paz');

        // 4. Toggle para_imprimir and verify regular user cannot download merged Master PDF
        $this->actingAs($admin)
            ->postJson(route('admin.proyectos.obras.toggle_imprimir', [$proyecto, $obra2]))
            ->assertOk()
            ->assertJson(['ok' => true, 'para_imprimir' => false]);

        $creador = $this->createUserWithRole('creador');
        $this->actingAs($creador)
            ->get(route('admin.proyectos.imprimir_master', $proyecto))
            ->assertForbidden();
    }
}
