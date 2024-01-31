<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\Admin\Categoria;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Admin\GrupoEntrenamiento;

class GrupoEntrenamientoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $dias=DB::table('weps_dia')->get();
        $gestiones=DB::table('weps_gestion')->orderBy('gestion', 'desc')->get();

        return view('admin.academia.indexGrupoEntrenamiento')->with('dias', $dias)->with('gestiones', $gestiones);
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

        $request->validate(GrupoEntrenamiento::$rules);
        return var_dump($request->all());

        try {

            DB::beginTransaction();

            $dias = $request->input('dias');

            $diasData= DB::table('weps_dia')->getArray('id_dia', 'nombre_dia');

            $diasProcesado= $this->extraerDiasTexto($dias, $diasData);



        } catch (\Throwable $th) {


        }

    }


    private function extraerDiasTexto($dias, $diasData)
    {
        $diasTexto = "";
        // extraer los nombres de los dias en base a su id de la lista diaData y concatenarlo en un string


    }



    /**
     * Display the specified resource.
     */
    public function show( $idGrupoEntrenamiento)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(GrupoEntrenamiento $grupoEntrenamiento)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,  $idGrupoEntrenamiento)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy( $idGrupoEntrenamiento)
    {
        //
    }

    public function getAll(Request $request)
    {

        $limit = $request->input('size', 10);
        $page = $request->input('page', 1);

        $data = GrupoEntrenamiento::getAllGrupos($request->all())->paginate($limit, ['*'], 'page', $page);

        $listado = $data->items();

        return  response()->json([
            'datos' => $listado,
            'total' => $data->total(),
            'page' => $data->currentPage(),
        ]);


    }

    public function getParametrico(Request $request)
    {

        $data["categorias"]= Categoria::where('estado', 'ACTIVO')->get();
        $data["entrenadores"]= DB::table('weps_persona')->where('estado_persona', 'ACTIVO')->where('id_tipo_persona_fk', 2)->get();
        $data["sucursales"]= DB::table('weps_sucursal')->where('estado_sucursal', 'ACTIVO')->get();


        return  response()->json([
            'success' => true,
            'datos' => $data,
        ]);

    }

}
