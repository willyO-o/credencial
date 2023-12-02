<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\Admin\Persona;

use App\Models\Admin\Inscripcion;
use App\Models\Admin\TipoPersona;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Admin\GrupoEntrenamiento;

class InscripcionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tipoPersona = TipoPersona::where('estado_tipo', 'ACTIVO')->get();

        $estadoPersona = Persona::select('estado_persona')->distinct()->get();

        return view('admin.inscripcion.indexInscripcion')
            ->with('estadoPersona', $estadoPersona)
            ->with('tipoPersona', $tipoPersona);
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
        // return $request->all();
        $request->validate(Inscripcion::$rules, [], Inscripcion::$customAttributes);

        DB::beginTransaction();
        try {

            $correlativo = Inscripcion::getCorrelativo();
            $datosAd = [
                "fecha_registro" => date("Y-m-d"),
                "correlativo_gestion" => $correlativo,
                "codigo" => uniqid(),
                "numero" => Inscripcion::generarNumero($correlativo),

            ];

            $request->merge($datosAd);

            $inscripcion = Inscripcion::create($request->all());

            if (empty($inscripcion->id_inscripcion)) {
                throw new \Exception("Error al guardar la inscripcion", 1);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Inscripcion registrada correctamente',
                'data' => Inscripcion::listAll([], $inscripcion->id_inscripcion)->first(),
            ]);


        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'errors' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($idInscripcion)
    {
        $inscripcion = Inscripcion::listAll([], $idInscripcion)->first();

        if (empty($inscripcion->id_inscripcion)) {
            return response()->json([
                'success' => false,
                'errors' => 'Inscripcion no encontrada',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $inscripcion,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Inscripcion $inscripcion)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Inscripcion $inscripcion)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Inscripcion $inscripcion)
    {
        //
    }

    public function getAll(Request $request)
    {
        $limit = $request->input('size', 10);
        $offset = $request->input('page', 1);

        $list = Inscripcion::listAll($request->all())->paginate($limit, ['*'], 'page', $offset);

        $data = [
            'datos' => $list->items(),
            'total' => $list->total(),
            'page' => $list->currentPage(),
        ];

        return response()->json($data);
    }

    public function getParametrico(Request $request)
    {

        $tipo = $request->input('tipo');
        $data = [];

        if ($tipo == 'sucursal' || $tipo == 'all') {

            $data["sucursal"] = DB::table("weps_sucursal")->select('id_sucursal', 'nombre_sucursal')->where('estado_sucursal', 'ACTIVO')->get();
        }

        if ($tipo == 'grupo' || $tipo == 'all') {

            $data["grupo"] = GrupoEntrenamiento::getParam()->get();
        }

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }
}
