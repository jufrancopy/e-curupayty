<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FirmantesController;
use App\Http\Controllers\Admin\ObrasController;
use App\Http\Controllers\Admin\PaginasController;
use App\Http\Controllers\Admin\ProyectoCostosController;
use App\Http\Controllers\Admin\ProyectoMusicosController;
use App\Http\Controllers\Admin\ProyectoObrasController;
use App\Http\Controllers\Admin\ProyectosController;
use App\Http\Controllers\Admin\ProyectoTecnicaController;
use App\Http\Controllers\Admin\RolesController;
use App\Http\Controllers\CatalogoPublicoController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\MusicoPortalController;
use App\Http\Controllers\PresentadoraPortalController;
use App\Http\Controllers\TecnicoPortalController;
use Illuminate\Support\Facades\Route;

// 1. Rutas Públicas (Landing, Video, Firma Táctil)
Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::post('/firma-acta', [LandingController::class, 'storeFirma'])->name('acta.firmar');
Route::post('/acta/firmar', [LandingController::class, 'storeFirma'])->name('firma.store');
Route::get('/firma-confirmacion/{codigo}', [LandingController::class, 'confirmacion'])->name('acta.confirmacion');
Route::get('/acta/confirmacion/{codigo}', [LandingController::class, 'confirmacion'])->name('firma.confirmacion');
Route::get('/acta/{codigo}/imagen', [LandingController::class, 'descargarImagen'])->name('acta.descargar_imagen');
Route::post('/acta/{codigo}/reenviar-correo', [LandingController::class, 'reenviarCorreo'])->name('acta.reenviar_correo');

// Documentos Institucionales CMS (Manifiesto, Estatuto, Asamblea)
Route::get('/documento/{slug}', [LandingController::class, 'pagina'])->name('pagina.show');
Route::get('/pagina/{slug}', [LandingController::class, 'pagina']);

// 2. Catálogo Público de Obras y Partituras Reproducibles
Route::get('/catalogo', [CatalogoPublicoController::class, 'index'])->name('catalogo.index');
Route::get('/catalogo/{obra}', [CatalogoPublicoController::class, 'show'])->name('catalogo.show');

// 3. Autenticación Administrativa
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

// 4. Panel de Administración (Protegido por Autenticación)
Route::prefix('admin')->middleware('auth')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Firmantes del Acta Fundacional
    Route::get('/firmantes', [FirmantesController::class, 'index'])->name('firmantes.index');
    Route::get('/firmantes/exportar/csv', [FirmantesController::class, 'exportarCsv'])->name('firmantes.export');
    Route::get('/firmantes/exportar-csv', [FirmantesController::class, 'exportarCsv'])->name('firmantes.exportar_csv');
    Route::get('/firmantes/acta-oficial', [FirmantesController::class, 'actaOficial'])->name('firmantes.acta_oficial');
    Route::get('/firmantes/{id}', [FirmantesController::class, 'show'])->name('firmantes.show');
    Route::post('/firmantes/{id}/estado', [FirmantesController::class, 'updateEstado'])->name('firmantes.update_status');
    Route::post('/firmantes/{id}/update-estado', [FirmantesController::class, 'updateEstado'])->name('firmantes.update_estado');
    Route::post('/firmantes/{id}/reenviar-correo', [FirmantesController::class, 'reenviarCorreo'])->name('firmantes.reenviar_correo');
    Route::post('/firmantes/{id}/reenviar-email', [FirmantesController::class, 'reenviarCorreo'])->name('firmantes.reenviar-correo');
    Route::delete('/firmantes/{id}', [FirmantesController::class, 'destroy'])->name('firmantes.destroy');

    // Roles y Permisos
    Route::get('/roles', [RolesController::class, 'index'])->name('roles.index');
    Route::post('/roles', [RolesController::class, 'store'])->name('roles.store');
    Route::put('/roles/{id}', [RolesController::class, 'update'])->name('roles.update');
    Route::post('/roles/{id}/permisos', [RolesController::class, 'update'])->name('roles.sync_permissions');
    Route::post('/roles/assign', [RolesController::class, 'assignUserRole'])->name('roles.assign');
    Route::post('/roles/create-user', [RolesController::class, 'createUser'])->name('roles.create_user');

    // Obras y Catálogo (CRUD)
    Route::resource('obras', ObrasController::class);

    // Proyectos Musicales (Conciertos, Repertorio, Músicos, Enlaces Mágicos, Costos)
    Route::get('/proyectos', [ProyectosController::class, 'index'])->name('proyectos.index');
    Route::get('/proyectos/create', [ProyectosController::class, 'create'])->name('proyectos.create');
    Route::post('/proyectos', [ProyectosController::class, 'store'])->name('proyectos.store');
    Route::get('/proyectos/{proyecto}', [ProyectosController::class, 'show'])->name('proyectos.show');
    Route::put('/proyectos/{proyecto}', [ProyectosController::class, 'update'])->name('proyectos.update');
    Route::delete('/proyectos/{proyecto}', [ProyectosController::class, 'destroy'])->name('proyectos.destroy');

    // Obras / Matriz de Partituras del Proyecto
    Route::post('/proyectos/{proyecto}/obras', [ProyectoObrasController::class, 'store'])->name('proyectos.obras.store');
    Route::post('/proyectos/{proyecto}/obras/reordenar', [ProyectoObrasController::class, 'reordenar'])->name('proyectos.obras.reordenar');
    Route::put('/proyectos/{proyecto}/obras/{obra}', [ProyectoObrasController::class, 'update'])->name('proyectos.obras.update');
    Route::post('/proyectos/{proyecto}/obras/{obra}/toggle-activa', [ProyectoObrasController::class, 'toggleActiva'])->name('proyectos.obras.toggle_activa');
    Route::post('/proyectos/{proyecto}/obras/{obra}/toggle-imprimir', [ProyectoObrasController::class, 'toggleImprimir'])->name('proyectos.obras.toggle_imprimir');
    Route::get('/proyectos/{proyecto}/imprimir-master', [ProyectoObrasController::class, 'imprimirMaster'])->name('proyectos.imprimir_master');
    Route::get('/proyectos/{proyecto}/imprimir-partes', [ProyectoObrasController::class, 'imprimirPartes'])->name('proyectos.imprimir_partes');
    Route::delete('/proyectos/{proyecto}/obras/{obra}', [ProyectoObrasController::class, 'destroy'])->name('proyectos.obras.destroy');
    Route::get('/proyectos/{proyecto}/guion-presentadora', [PresentadoraPortalController::class, 'exportarAdmin'])->name('proyectos.guion_exportar');
    Route::post('/proyectos/{proyecto}/obras/{obra}/partes', [ProyectoObrasController::class, 'storeParte'])->name('proyectos.obras.partes.store');
    Route::post('/proyectos/{proyecto}/obras/{obra}/separar-partes', [ProyectoObrasController::class, 'separarPartes'])->name('proyectos.obras.separar_partes');
    Route::delete('/proyectos/{proyecto}/partes/{parte}', [ProyectoObrasController::class, 'destroyParte'])->name('proyectos.obras.partes.destroy');
    Route::get('/proyectos/{proyecto}/obras/{obra}/archivo/{tipo}', [ProyectoObrasController::class, 'servirArchivo'])->name('proyectos.obras.archivo');
    Route::get('/proyectos/{proyecto}/partes/{parte}/archivo', [ProyectoObrasController::class, 'servirParte'])->name('proyectos.partes.archivo');

    // Músicos del Proyecto y Enlaces Mágicos
    Route::post('/proyectos/{proyecto}/musicos', [ProyectoMusicosController::class, 'store'])->name('proyectos.musicos.store');
    Route::put('/proyectos/{proyecto}/musicos/{musico}', [ProyectoMusicosController::class, 'update'])->name('proyectos.musicos.update');
    Route::post('/proyectos/{proyecto}/musicos/{musico}/regenerar-token', [ProyectoMusicosController::class, 'regenerarToken'])->name('proyectos.musicos.regenerar_token');
    Route::post('/proyectos/{proyecto}/musicos/{musico}/toggle-pago', [ProyectoMusicosController::class, 'togglePago'])->name('proyectos.musicos.toggle_pago');
    Route::delete('/proyectos/{proyecto}/musicos/{musico}', [ProyectoMusicosController::class, 'destroy'])->name('proyectos.musicos.destroy');

    // Planilla Técnica / Organizador de Microfonía (Input List)
    Route::post('/proyectos/{proyecto}/tecnica', [ProyectoTecnicaController::class, 'store'])->name('proyectos.tecnica.store');
    Route::put('/proyectos/{proyecto}/tecnica/{item}', [ProyectoTecnicaController::class, 'update'])->name('proyectos.tecnica.update');
    Route::post('/proyectos/{proyecto}/tecnica/{item}/toggle-microfono', [ProyectoTecnicaController::class, 'toggleMicrofono'])->name('proyectos.tecnica.toggle_microfono');
    Route::post('/proyectos/{proyecto}/tecnica/{item}/toggle-atril', [ProyectoTecnicaController::class, 'toggleAtril'])->name('proyectos.tecnica.toggle_atril');
    Route::post('/proyectos/{proyecto}/tecnica/importar-musicos', [ProyectoTecnicaController::class, 'importarDesdeMusicos'])->name('proyectos.tecnica.importar_musicos');
    Route::post('/proyectos/{proyecto}/tecnica/regenerar-token', [ProyectoTecnicaController::class, 'regenerarToken'])->name('proyectos.tecnica.regenerar_token');
    Route::delete('/proyectos/{proyecto}/tecnica/{item}', [ProyectoTecnicaController::class, 'destroy'])->name('proyectos.tecnica.destroy');

    // Otros Costos de Producción (Solo Admin)
    Route::post('/proyectos/{proyecto}/costos', [ProyectoCostosController::class, 'store'])->name('proyectos.costos.store');
    Route::put('/proyectos/{proyecto}/costos/{costo}', [ProyectoCostosController::class, 'update'])->name('proyectos.costos.update');
    Route::delete('/proyectos/{proyecto}/costos/{costo}', [ProyectoCostosController::class, 'destroy'])->name('proyectos.costos.destroy');

    // CMS Páginas Institucionales
    Route::resource('paginas', PaginasController::class)->only(['index', 'edit', 'update']);
});

// 5. Portal Mágico para Músicos (Acceso directo vía WhatsApp, sin login, sin Full Score ni pagos)
Route::get('/acceso-musico/{token}', [MusicoPortalController::class, 'show'])->name('musico.portal');
Route::get('/acceso-musico/{token}/obra/{obra}/audio', [MusicoPortalController::class, 'audio'])->name('musico.audio');
Route::get('/acceso-musico/{token}/obra/{obra}/parte', [MusicoPortalController::class, 'parte'])->name('musico.parte');

// 6. Portal Mágico para Equipo Técnico / Sonido (Input List y Stage Plot vía WhatsApp, sin pagos ni partituras)
Route::get('/acceso-tecnico/{token}', [TecnicoPortalController::class, 'show'])->name('tecnico.portal');
Route::post('/acceso-tecnico/{token}/item/{item}', [TecnicoPortalController::class, 'actualizarItem'])->name('tecnico.item.actualizar');

// 7. Portal Mágico para Presentadora / Conducción (Lista ordenada de temas, frecuencia y discurso + Exportar Guion)
Route::get('/acceso-presentadora/{token}', [PresentadoraPortalController::class, 'show'])->name('presentadora.portal');
Route::post('/acceso-presentadora/{token}/obra/{obra}', [PresentadoraPortalController::class, 'actualizarDiscurso'])->name('presentadora.obra.actualizar');
Route::get('/acceso-presentadora/{token}/exportar', [PresentadoraPortalController::class, 'exportar'])->name('presentadora.exportar');
