<?php

namespace App\Http\Controllers\Admin;

use App\Models\Admin\Asistencia;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Admin\Inscripcion;

class AsistenciaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.asistencia.indexAsistenciaEstudiante');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Asistencia $asistencia)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Asistencia $asistencia)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Asistencia $asistencia)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Asistencia $asistencia)
    {
        //
    }

    public function indexMarcado(Request $request)

    {
        return view('admin.asistencia.indexMarcadoAsistencia');
    }

    public function asistenciaEstudiante(Request $request)
    {

        $codigo = $request->input('codigo');

        $inscripcion = Inscripcion::getInscripcionCodigo($codigo)->first();

        if (empty($inscripcion->id_inscripcion)) {

            return response()->json([
                'error' => 'No se encontro la inscripcion del estudiante con el codigo ingresado.'
            ], 404);
        }

        $asistencia = Asistencia::getAsistenciaActualInscripcion($inscripcion->id_inscripcion)->first();

        return response()->json([
            'success' => true,
            'data' => [
                'inscripcion' => $inscripcion,
                'asistencia' => $asistencia
            ]
        ]);
    }

    public function asistenciaEstudianteRegistrar(Request $request)
    {

        $idInscripcion = $request->input('idInscripcion');

        $inscripcion = Inscripcion::findOrfail($idInscripcion);

        $idAsistencia = $request->input('idAsistencia');

        if (empty($idAsistencia) == false) {
            $asistencia = Asistencia::findOrfail($idAsistencia);

            if ($asistencia->salida != null) {
                return response()->json([
                    'message' => 'El estudiante ya marco su salida.',
                    'errors' => 'El estudiante ya marco su salida.'
                ], 404);
            }

            $asistencia->salida = now()->toDateTimeString();

            $asistencia->save();

            return response()->json([
                'success' => true,
                'data' => $asistencia,
                'message' => 'Se registro la salida del estudiante.'
            ]);
        }

        $datosAsistencia = [
            'id_inscripcion_fk' => $inscripcion->id_inscripcion,
            'fecha_asistencia' => date('Y-m-d'),
            'ingreso' => now()->toDateTimeString(),
            'estado_asistencia' => 'REGISTRADO'
        ];

        $asistencia = Asistencia::create($datosAsistencia);

        return response()->json([
            'success' => true,
            'data' => $asistencia,
            'message' => 'Se registro la asistencia del estudiante.'
        ]);
    }

    public function getListaAsistencias(Request $request)
    {
        $filtros = $request->input('filtros');
        $limit = $request->input('size');
        $page = $request->input('page');

        $data = Asistencia::getListaAsistencias($filtros)
            ->paginate($limit, ['*'], 'page', $page);

        $listado = $data->items();

        return  response()->json([
            'datos' => $listado,
            'total' => $data->total(),
            'page' => $data->currentPage(),
        ]);
    }
}
