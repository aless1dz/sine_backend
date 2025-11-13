<?php

use App\Http\Controllers\AlumnosController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CalificacionesController;
use App\Http\Controllers\MateriaController;
use App\Http\Controllers\PlaneacionController;
use App\Http\Controllers\PlanificacionController;
use App\Http\Controllers\SubtemaController;
use App\Http\Controllers\UnidadController;
use App\Models\Materia;
use App\Models\Planeacion;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PagoController;
use App\Http\Controllers\BecaController;
use App\Http\Controllers\CobroController;
use App\Http\Controllers\PerfilCobroController;
use App\Http\Controllers\FinanzasController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\DescuentoController;
use App\Http\Controllers\OtroCobroController;
use App\Http\Controllers\MotivoDescuentoController;
use App\Http\Controllers\NivelController;
use App\Http\Controllers\ConceptoBecaController;
use App\Http\Controllers\EstadoCuentaController;
use App\Http\Controllers\ReportesController;
use App\Http\Controllers\CajasController;
use App\Http\Controllers\KardexFinancieroController;
use App\Http\Controllers\CicloEscolarController;
use App\Http\Controllers\ColegiaturasController;
use App\Http\Controllers\CargoController;
use App\Http\Controllers\CatalogosCursosController;
use App\Http\Controllers\ReciboController;
use App\Http\Controllers\CorteCajaController;
use App\Http\Controllers\SalidaController;
use App\Http\Controllers\ComprobantePagoController;
use App\Http\Controllers\ComentarioAlumnoController;
use App\Http\Controllers\TipoPagoController;
use App\Http\Controllers\BancoController;
use App\Http\Controllers\CampusController;
use App\Http\Controllers\ProfesorController;

Route::prefix('v1')->group(function () {


    Route::get('user', function (Request $request) {
        return $request->user();
    })->middleware('auth:sanctum');

    Route::post('login', [AuthController::class, 'login']);
    Route::post('logout', [AuthController::class, 'logout']);

    Route::get('dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])->middleware(['auth:sanctum','campus']);
    Route::get('dashboard/pendientes', [\App\Http\Controllers\DashboardController::class, 'pendientes'])->middleware(['auth:sanctum','campus']);

    // Classroom (cursos)
    Route::middleware(['auth:sanctum','campus'])->group(function () {
        Route::get('alumnos/{id}/kardex-financiero/pdf', [KardexFinancieroController::class, 'generarPDF'])->where('id', '[0-9]+');
        Route::get('/mi-estado-cuenta', [EstadoCuentaController::class, 'miEstadoCuenta']);
        Route::get('niveles/{id}', [NivelController::class, 'show'])->where('id', '[0-9]+');
        Route::post('niveles', [NivelController::class, 'store']);
        Route::put('niveles/{id}', [NivelController::class, 'update'])->where('id', '[0-9]+');
        Route::delete('niveles/{id}', [NivelController::class, 'destroy'])->where('id', '[0-9]+');
        Route::get('/ciclos-escolares/{id}', [CicloEscolarController::class, 'show'])
        ->where('id', '[0-9]+');
        Route::get('/registrations/students-count', [RegistrationController::class, 'getStudentsCount']);

        Route::get('cursos', [\App\Http\Controllers\CursoController::class, 'index']);
        Route::post('cursos', [\App\Http\Controllers\CursoController::class, 'store']);
        Route::get('cursos/{curso}', [\App\Http\Controllers\CursoController::class, 'show'])->where('curso','[1-9][0-9]*');
        Route::get('cursos/{curso}/alumnos', [\App\Http\Controllers\CursoController::class, 'alumnos'])->where('curso','[1-9][0-9]*');
        Route::put('cursos/{curso}', [\App\Http\Controllers\CursoController::class, 'update'])->where('curso','[1-9][0-9]*');
        Route::delete('cursos/{curso}', [\App\Http\Controllers\CursoController::class, 'destroy'])->where('curso','[1-9][0-9]*');
        Route::put('cursos/{curso}/archivar', [\App\Http\Controllers\CursoController::class, 'archivar'])->where('curso','[1-9][0-9]*');
        Route::put('cursos/{curso}/restaurar', [\App\Http\Controllers\CursoController::class, 'restaurar'])->where('curso','[1-9][0-9]*');
        Route::post('cursos/unirse', [\App\Http\Controllers\CursoController::class, 'unirsePorCodigo']);

        Route::get('/registrations/student-details', [RegistrationController::class, 'getStudentDetails']);
        Route::get('cursos/{curso}/anuncios', [\App\Http\Controllers\AnuncioController::class, 'index'])->where('curso','[1-9][0-9]*');
        Route::post('cursos/{curso}/anuncios', [\App\Http\Controllers\AnuncioController::class, 'store'])->where('curso','[1-9][0-9]*');
        Route::delete('cursos/{curso}/anuncios/{anuncio}', [\App\Http\Controllers\AnuncioController::class, 'destroy'])->where('curso','[1-9][0-9]*');

        Route::get('cursos/{curso}/tareas', [\App\Http\Controllers\TareaController::class, 'index'])->where('curso','[1-9][0-9]*');
        Route::post('cursos/{curso}/tareas', [\App\Http\Controllers\TareaController::class, 'store'])->where('curso','[1-9][0-9]*');
        Route::get('cursos/{curso}/tareas/{tarea}', [\App\Http\Controllers\TareaController::class, 'show'])->where(['curso' => '[1-9][0-9]*','tarea' => '[1-9][0-9]*']);
        Route::put('cursos/{curso}/tareas/{tarea}', [\App\Http\Controllers\TareaController::class, 'update'])->where(['curso' => '[1-9][0-9]*','tarea' => '[1-9][0-9]*']);
        Route::delete('cursos/{curso}/tareas/{tarea}', [\App\Http\Controllers\TareaController::class, 'destroy'])->where(['curso' => '[1-9][0-9]*','tarea' => '[1-9][0-9]*']);

        Route::post('cursos/{curso}/tareas/{tarea}/entregas', [\App\Http\Controllers\EntregaController::class, 'store'])->where(['curso' => '[1-9][0-9]*','tarea' => '[1-9][0-9]*']);
        Route::put('cursos/{curso}/tareas/{tarea}/entregas/{entrega}/calificar', [\App\Http\Controllers\EntregaController::class, 'calificar'])->where(['curso' => '[1-9][0-9]*','tarea' => '[1-9][0-9]*','entrega' => '[1-9][0-9]*']);
        Route::delete('cursos/{curso}/tareas/{tarea}/entregas/deshacer', [\App\Http\Controllers\EntregaController::class, 'deshacerEntrega'])->where(['curso' => '[1-9][0-9]*','tarea' => '[1-9][0-9]*']);
        Route::get('cursos/{curso}/tareas/{tarea}/entregas/{entrega}', [\App\Http\Controllers\EntregaController::class, 'show'])->where(['curso' => '[1-9][0-9]*','tarea' => '[1-9][0-9]*','entrega' => '[1-9][0-9]*']);

        // Asistencias (prefectura o miembros del curso)
        Route::get('asistencias', [\App\Http\Controllers\AsistenciaController::class, 'index']);
        Route::post('cursos/{curso}/asistencias', [\App\Http\Controllers\AsistenciaController::class, 'upsert'])->where('curso','[1-9][0-9]*');

        // Comentarios de tareas
        Route::get('cursos/{curso}/tareas/{tarea}/comentarios', [\App\Http\Controllers\ComentarioController::class, 'index'])->where(['curso' => '[1-9][0-9]*','tarea' => '[1-9][0-9]*']);
        Route::post('cursos/{curso}/tareas/{tarea}/comentarios', [\App\Http\Controllers\ComentarioController::class, 'store'])->where(['curso' => '[1-9][0-9]*','tarea' => '[1-9][0-9]*']);
        Route::delete('cursos/{curso}/tareas/{tarea}/comentarios/{comentario}', [\App\Http\Controllers\ComentarioController::class, 'destroy'])->where(['curso' => '[1-9][0-9]*','tarea' => '[1-9][0-9]*','comentario' => '[1-9][0-9]*']);

        Route::get('cursos/{curso}/materiales', [\App\Http\Controllers\MaterialController::class, 'index'])->where('curso','[1-9][0-9]*');
        Route::post('cursos/{curso}/materiales', [\App\Http\Controllers\MaterialController::class, 'store'])->where('curso','[1-9][0-9]*');
        Route::delete('cursos/{curso}/materiales/{material}', [\App\Http\Controllers\MaterialController::class, 'destroy'])->where(['curso' => '[1-9][0-9]*','material' => '[1-9][0-9]*']);

        Route::get('usuarios', [\App\Http\Controllers\UserController::class, 'index']);
        Route::get('ciclos-escolares', [MateriaController::class, 'indexCicloEscolar']);

        // Catálogo público para cualquier usuario autenticado
        Route::get('niveles', [NivelController::class, 'index']);
        Route::get('campus', [CampusController::class, 'index']);
        Route::get('campus/{id}', [CampusController::class, 'show'])->where('id', '[0-9]+');

        // ================= Usuarios (solo admin) =================
        Route::middleware('admin')->group(function () {
            Route::get('usuarios/roles', [\App\Http\Controllers\UserController::class, 'indexRoles']);
            Route::get('usuarios/filtrar', [\App\Http\Controllers\UserController::class, 'filtrar']);
            Route::post('usuarios', [\App\Http\Controllers\UserController::class, 'store']);
            Route::get('usuarios/{id}', [\App\Http\Controllers\UserController::class, 'show'])->where('id','[1-9][0-9]*');
            Route::put('usuarios/{id}', [\App\Http\Controllers\UserController::class, 'update'])->where('id','[1-9][0-9]*');
            Route::delete('usuarios/{id}', [\App\Http\Controllers\UserController::class, 'destroy'])->where('id','[1-9][0-9]*');
            Route::put('usuarios/{id}/password', [\App\Http\Controllers\UserController::class, 'setPassword'])->where('id','[1-9][0-9]*');
            Route::get('/planificaciones', [PlaneacionController::class, 'index']);
            Route::get('/planificaciones/{id}', [PlaneacionController::class, 'show']);
            Route::post('/planificaciones', [PlaneacionController::class, 'store']);
            Route::put('/planificaciones/{id}', [PlaneacionController::class, 'update']);
            Route::delete('/planificaciones/{id}', [PlaneacionController::class, 'destroy']);


        Route::get('unidades', [UnidadController::class, 'index']);
        Route::get('unidades/{id}', [UnidadController::class, 'show'])->where('id', '[0-9]+');
        Route::post('unidades/crear', [UnidadController::class, 'store']);
        Route::put('unidades/{id}', [UnidadController::class, 'update'])->where('id', '[0-9]+');
        Route::delete('unidades/{id}', [UnidadController::class, 'destroy'])->where('id', '[0-9]+');
        Route::get('subtemas', [SubtemaController::class, 'index']);
        Route::get('subtemas/{id}', [SubtemaController::class, 'show'])->where('id', '[0-9]+');
        Route::post('subtemas/crear', [SubtemaController::class, 'store']);
        Route::put('subtemas/{id}', [SubtemaController::class, 'update'])->where('id', '[0-9]+');
        Route::delete('subtemas/{id}', [SubtemaController::class, 'destroy'])->where('id', '[0-9]+');


        // Materias
        Route::get('materias', [MateriaController::class, 'index']);
        Route::post('materias', [MateriaController::class, 'store']);
        Route::put('materias/{id}', [MateriaController::class, 'update'])->where('id', '[0-9]+');
        Route::delete('materias/{id}', [MateriaController::class, 'delete'])->where('id', '[0-9]+');

        // Ciclos escolares

        //KARDEX
        Route::get('alumnos/{alumno_id}/kardex', [CalificacionesController::class, 'kardex'])->where('alumno_id', '[1-9][0-9]*');
        Route::get('alumnos', [AlumnosController::class, 'index']);
        Route::get('alumnos/{alumno_id}/kardex/{ciclo_id}', [CalificacionesController::class, 'kardexPorCiclo'])->where(['alumno_id' => '[1-9][0-9]*','ciclo_id' => '[1-9][0-9]*']);
        Route::get('alumnos/{alumno_id}/ciclos', [CalificacionesController::class, 'ciclosCursados'])->where('alumno_id', '[1-9][0-9]*');
       // Route::get('alumnos/{alumno_id}/kardex/pdf', [CalificacionesController::class, 'generarKardexPDF']);

        // Kardex Completo PDF
        Route::get('/alumnos/{alumno_id}/kardex/pdf', [CalificacionesController::class, 'generarKardexCompletoPDF']);
        Route::get('/alumnos/{alumno_id}/kardex/{ciclo_id}/pdf', [CalificacionesController::class, 'generarKardexCicloPDF'])
        ->where(['alumno_id' => '[1-9][0-9]*', 'ciclo_id' => '[1-9][0-9]*']);



            // ================= Catálogos de cursos =================
        Route::get('catalogos/cursos', [CatalogosCursosController::class, 'index']);
        Route::post('catalogos/store', [CatalogosCursosController::class, 'store']);
        Route::get('catalogos/{id}', [CatalogosCursosController::class, 'show'])->where('id', '[0-9]+');
        Route::put('catalogos/{id}', [CatalogosCursosController::class, 'update'])->where('id', '[0-9]+');
        Route::delete('catalogos/{id}', [CatalogosCursosController::class, 'destroy'])->where('id', '[0-9]+');

        //traer profesores
        Route::get('profesores', [ProfesorController::class, 'index']);

        });

        // ================= Profesor =================

        Route::middleware('profesor')->group(function () {
            Route::get('/planificacion/{id}', [PlaneacionController::class, 'getPlanificacionesForClass'])->where('id', '[0-9]+');
        });


    });

    // verificar token
    Route::middleware('auth:sanctum')->get('/user', [AuthController::class, 'user']);

    Route::middleware(['auth:sanctum','campus','contador'])->group(function () {
        Route::put('pagos/{id}/confirmar', [PagoController::class, 'confirmar'])->where('id', '[0-9]+');
        Route::get('cajas/{id}/pagos-pendientes', [PagoController::class, 'pendientesPorCaja'])->where('id', '[0-9]+');
        //Cajas

        Route::get('/debug/students', [RegistrationController::class, 'debugStudents']);
        Route::get('/registrations/{id}/students', [RegistrationController::class, 'getRegistrationStudents']);

        Route::get('cajas', [CajasController::class, 'index']);
        Route::get('cajas/{id}', [CajasController::class, 'show'])->where('id', '[0-9]+');
        Route::post('cajas', [CajasController::class, 'store']);
        Route::put('cajas/{id}', [CajasController::class, 'update'])->where('id', '[0-9]+');
        Route::delete('cajas/{id}', [CajasController::class, 'destroy'])->where('id', '[0-9]+');
        Route::put('cajas/{id}/toggle-activa', [CajasController::class, 'toggleActiva'])->where('id', '[0-9]+');
        // Cobros
        Route::get('cobros', [CobroController::class, 'index']);
        Route::get('cobros/{id}', [CobroController::class, 'show'])->where('id', '[0-9]+');
        Route::post('cobros', [CobroController::class, 'store']);
        Route::put('cobros/{id}', [CobroController::class, 'update'])->where('id', '[0-9]+');
        Route::delete('cobros/{id}', [CobroController::class, 'destroy'])->where('id', '[0-9]+');

        Route::get('/colegiaturas/students', [ColegiaturasController::class, 'getStudentsByNivelYCiclo']);
        Route::get('colegiaturas/table', [ColegiaturasController::class, 'indexTable']);
        Route::get('colegiaturas', [ColegiaturasController::class, 'index']);
        Route::get('colegiaturas/{id}', [ColegiaturasController::class, 'show']);
        Route::post('colegiaturas', [ColegiaturasController::class, 'store']);
        Route::put('colegiaturas/{id}', [ColegiaturasController::class, 'update']);
        Route::delete('colegiaturas/{id}', [ColegiaturasController::class, 'destroy']);
        Route::post('colegiaturas/{id}/cargos', [ColegiaturasController::class, 'crearCargos']);
        Route::post('colegiaturas/batch', [ColegiaturasController::class, 'createBatch']);
        Route::put('colegiaturas/toggle/{id}', [ColegiaturasController::class, 'toggle']);

        Route::get('cargos', [CargoController::class, 'index']);
        Route::get('cargos/{id}', [CargoController::class, 'show'])->where('id', '[0-9]+');
        Route::post('cargos', [CargoController::class, 'store']);
        Route::put('cargos/{id}', [CargoController::class, 'update'])->where('id', '[0-9]+');
        Route::delete('cargos/{id}', [CargoController::class, 'destroy'])->where('id', '[0-9]+');


        Route::post('registrations/{id}/cargos', [RegistrationController::class, 'crearCargos']);
        Route::get('inscripciones', [RegistrationController::class, 'index']);
        Route::get('inscripciones/{id}', [RegistrationController::class, 'show'])->where('id', '[0-9]+');
        Route::post('inscripciones', [RegistrationController::class, 'store']);
        Route::put('inscripciones/{id}', [RegistrationController::class, 'update'])->where('id', '[0-9]+');
        Route::delete('inscripciones/{id}', [RegistrationController::class, 'destroy'])->where('id', '[0-9]+');
        Route::get('descuentos', [DescuentoController::class, 'index']);
        Route::get('descuentos/{id}', [DescuentoController::class, 'show'])->where('id', '[0-9]+');
        Route::post('descuentos', [DescuentoController::class, 'store']);
        Route::put('descuentos/{id}', [DescuentoController::class, 'update'])->where('id', '[0-9]+');
        Route::delete('descuentos/{id}', [DescuentoController::class, 'destroy'])->where('id', '[0-9]+');
        Route::get('motivos-descuento', [MotivoDescuentoController::class, 'index']);
        Route::get('motivos-descuento/{id}', [MotivoDescuentoController::class, 'show'])->where('id', '[0-9]+');
        Route::post('motivos-descuento', [MotivoDescuentoController::class, 'store']);
        Route::put('motivos-descuento/{id}', [MotivoDescuentoController::class, 'update'])->where('id', '[0-9]+');
        Route::delete('motivos-descuento/{id}', [MotivoDescuentoController::class, 'destroy'])->where('id', '[0-9]+');
        Route::get('conceptos-beca', [ConceptoBecaController::class, 'index']);
        Route::get('conceptos-beca/{id}', [ConceptoBecaController::class, 'show'])->where('id', '[0-9]+');
        Route::post('conceptos-beca', [ConceptoBecaController::class, 'store']);
        Route::put('conceptos-beca/{id}', [ConceptoBecaController::class, 'update'])->where('id', '[0-9]+');
        Route::put('conceptos-beca/{id}/toggle-activa', [ConceptoBecaController::class, 'toggleActiva'])->where('id', '[0-9]+');
        Route::delete('conceptos-beca/{id}', [ConceptoBecaController::class, 'destroy'])->where('id', '[0-9]+');

        // CRUD de niveles (solo contador)


        // Becas
        Route::get('becas', [BecaController::class, 'index']);
        Route::get('becas/{id}', [BecaController::class, 'show'])->where('id', '[0-9]+');
        Route::post('becas', [BecaController::class, 'store']);
        Route::put('becas/{id}', [BecaController::class, 'update'])->where('id', '[0-9]+');
        Route::put('becas/{id}/toggle-activa', [BecaController::class, 'toggleActiva'])->where('id', '[0-9]+');
        Route::delete('becas/{id}', [BecaController::class, 'destroy'])->where('id', '[0-9]+');

        // Pagos

        Route::get('pagos', [PagoController::class, 'index']);
        Route::get('pagos/{id}', [PagoController::class, 'show'])->where('id', '[0-9]+');
        Route::post('pagos', [PagoController::class, 'store']);
        Route::put('pagos/{id}', [PagoController::class, 'update'])->where('id', '[0-9]+');
        Route::delete('pagos/{id}', [PagoController::class, 'destroy'])->where('id', '[0-9]+');

       Route::prefix('finanzas')->group(function () {
        Route::get('resumen', [FinanzasController::class, 'resumenGeneral']);
        Route::get('ingresos-mes', [FinanzasController::class, 'ingresosPorMes']);
        Route::get('descuentos', [FinanzasController::class, 'descuentosPorBeca']);
        Route::get('alumno/{id}', [FinanzasController::class, 'detalleAlumno']);
        Route::get('reporte', [FinanzasController::class, 'reporteFinanciero']);
        Route::get('reporte/pdf', [FinanzasController::class, 'exportarPDF']);
        Route::get('reporte/excel', [FinanzasController::class, 'exportarExcel']);
    });



        Route::get('/cobros', [CobroController::class, 'index']);
        Route::get('/cobros/{id}', [CobroController::class, 'show'])->where('id', '[0-9]+');
        Route::post('/cobros', [CobroController::class, 'store']);
        Route::put('/cobros/{id}', [CobroController::class, 'update'])->where('id', '[0-9]+');
        Route::delete('/cobros/{id}', [CobroController::class, 'destroy'])->where('id', '[0-9]+');

        Route::get('/pagos', [PagoController::class, 'index']);
        Route::get('/pagos/{id}', [PagoController::class, 'show'])->where('id', '[0-9]+');
        Route::post('/pagos', [PagoController::class, 'store']);
        Route::put('/pagos/{id}', [PagoController::class, 'update'])->where('id', '[0-9]+');
        Route::delete('/pagos/{id}', [PagoController::class, 'destroy'])->where('id', '[0-9]+');

        Route::get('otros-cobros', [OtroCobroController::class, 'index']);
        Route::get('otros-cobros/{id}', [OtroCobroController::class, 'show'])->where('id', '[0-9]+');
        Route::post('otros-cobros', [OtroCobroController::class, 'store']);
        Route::post('otros-cobros/{id}/asignar', [OtroCobroController::class, 'asignar'])->where('id', '[0-9]+');
        Route::put('otros-cobros/{id}', [OtroCobroController::class, 'update'])->where('id', '[0-9]+');
        Route::delete('otros-cobros/{id}', [OtroCobroController::class, 'destroy'])->where('id', '[0-9]+');

        Route::get('/estado-cuenta', [EstadoCuentaController::class, 'index']);
        Route::get('/estado-cuenta/{id}', [EstadoCuentaController::class, 'show'])->where('id', '[0-9]+');

        // ================= Punto de Cobro =================
        // Recibos
        Route::get('/recibos/info-caja/{cajaId}', [ReciboController::class, 'infoCaja']);
        Route::get('recibos', [ReciboController::class, 'index']);
        Route::get('recibos/mis-recibos', [ReciboController::class, 'misRecibos']);
        Route::get('recibos/{id}', [ReciboController::class, 'show'])->where('id', '[0-9]+');
        Route::post('recibos', [ReciboController::class, 'store']);
        Route::put('recibos/{id}', [ReciboController::class, 'update'])->where('id', '[0-9]+');
        Route::put('recibos/{id}/cancelar', [ReciboController::class, 'cancelar'])->where('id', '[0-9]+');
        Route::post('recibos/cancelar-por-numero', [ReciboController::class, 'cancelarPorNumero']);
        Route::get('recibos/alumno/{alumno_id}/datos', [ReciboController::class, 'datosAlumno'])->where('alumno_id', '[0-9]+');

        // Cortes de Caja
        Route::get('cortes-caja', [CorteCajaController::class, 'index']);
        Route::get('cortes-caja/{id}', [CorteCajaController::class, 'show'])->where('id', '[0-9]+');
        Route::post('cortes-caja', [CorteCajaController::class, 'store']);
        Route::put('cortes-caja/{id}/cerrar', [CorteCajaController::class, 'cerrar'])->where('id', '[0-9]+');
        Route::get('cajas/{caja_id}/corte-abierto', [CorteCajaController::class, 'corteAbierto'])->where('caja_id', '[0-9]+');

        // Salidas
        Route::get('salidas', [SalidaController::class, 'index']);
        Route::get('salidas/{id}', [SalidaController::class, 'show'])->where('id', '[0-9]+');
        Route::post('salidas', [SalidaController::class, 'store']);
        Route::put('salidas/{id}', [SalidaController::class, 'update'])->where('id', '[0-9]+');
        Route::delete('salidas/{id}', [SalidaController::class, 'destroy'])->where('id', '[0-9]+');

        // Comprobantes de Pago
        Route::get('comprobantes-pago', [ComprobantePagoController::class, 'index']);
        Route::get('comprobantes-pago/{id}', [ComprobantePagoController::class, 'show'])->where('id', '[0-9]+');
        Route::post('comprobantes-pago', [ComprobantePagoController::class, 'store']);
        Route::put('comprobantes-pago/{id}/aprobar', [ComprobantePagoController::class, 'aprobar'])->where('id', '[0-9]+');
        Route::put('comprobantes-pago/{id}/rechazar', [ComprobantePagoController::class, 'rechazar'])->where('id', '[0-9]+');
        Route::delete('comprobantes-pago/{id}', [ComprobantePagoController::class, 'destroy'])->where('id', '[0-9]+');

        // Comentarios de Alumnos
        Route::get('comentarios-alumnos', [ComentarioAlumnoController::class, 'index']);
        Route::get('comentarios-alumnos/{id}', [ComentarioAlumnoController::class, 'show'])->where('id', '[0-9]+');
        Route::post('comentarios-alumnos', [ComentarioAlumnoController::class, 'store']);
        Route::put('comentarios-alumnos/{id}', [ComentarioAlumnoController::class, 'update'])->where('id', '[0-9]+');
        Route::delete('comentarios-alumnos/{id}', [ComentarioAlumnoController::class, 'destroy'])->where('id', '[0-9]+');

        // Tipos de Pago
        Route::get('tipos-pago', [TipoPagoController::class, 'index']);
        Route::get('tipos-pago/{id}', [TipoPagoController::class, 'show'])->where('id', '[0-9]+');
        Route::post('tipos-pago', [TipoPagoController::class, 'store']);
        Route::put('tipos-pago/{id}', [TipoPagoController::class, 'update'])->where('id', '[0-9]+');
        Route::delete('tipos-pago/{id}', [TipoPagoController::class, 'destroy'])->where('id', '[0-9]+');

        // Bancos
        Route::get('bancos', [BancoController::class, 'index']);
        Route::get('bancos/{id}', [BancoController::class, 'show'])->where('id', '[0-9]+');
        Route::post('bancos', [BancoController::class, 'store']);
        Route::put('bancos/{id}', [BancoController::class, 'update'])->where('id', '[0-9]+');
        Route::delete('bancos/{id}', [BancoController::class, 'destroy'])->where('id', '[0-9]+');

    });

    // Prefectura - Reportes y Asistencias de Profesores
    Route::middleware(['auth:sanctum','campus','prefectura'])->group(function () {
        Route::get('reportes', [ReportesController::class, 'index']);
        Route::post('reportes', [ReportesController::class, 'store']);
        Route::get('reportes/{reporte}', [ReportesController::class, 'show'])->where('reporte', '[0-9]+');
        Route::put('reportes/{reporte}', [ReportesController::class, 'update'])->where('reporte', '[0-9]+');
        Route::delete('reportes/{reporte}', [ReportesController::class, 'destroy'])->where('reporte', '[0-9]+');

        // Asistencias de profesores
        Route::get('cursos/{curso}/profesores', [\App\Http\Controllers\AsistenciaController::class, 'profesoresCurso'])->where('curso', '[1-9][0-9]*');
        Route::post('cursos/{curso}/asistencias-profesores', [\App\Http\Controllers\AsistenciaController::class, 'upsertProfesores'])->where('curso', '[1-9][0-9]*');
    });
});


