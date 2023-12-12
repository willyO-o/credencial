<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\Admin\Gestion;
use App\Models\Admin\Persona;
use App\Models\Admin\Valoracion;
use App\Models\Admin\TipoPersona;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class ValoracionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tipoPersona = TipoPersona::where('estado_tipo', 'ACTIVO')->get();

        $estadoPersona = Persona::select('estado_persona')->distinct()->get();
        $meses= DB::table('weps_mes')->orderBy('id_mes')->get();
        $gestiones=  Gestion::orderBy('id_gestion','DESC')->get();
        return view('admin.valoracion.indexValoracion')
            ->with('estadoPersona', $estadoPersona)
            ->with('meses', $meses)
            ->with('gestiones', $gestiones)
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
        // return response()->json($request->all());

        $caracteristicas = $request->input('caracteristicas');
        $observaciones = $request->input('observaciones');
        $valoraciones = $request->input('valoracion');

        foreach ($caracteristicas as $item) {

            $observacion = $observaciones[$item];

            $valoracionesAtributos=$valoraciones[$item];

            foreach ($valoracionesAtributos as $key => $valoracionAtributo) {


            }


            return response()->json($valoracionesAtributos);

        }

        return response()->json($caracteristicas);
    }

    /**
     * Display the specified resource.
     */
    public function show(Valoracion $valoracion)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Valoracion $valoracion)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Valoracion $valoracion)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Valoracion $valoracion)
    {
        //
    }


    public function getAll(Request $request)
    {
        $limit = $request->input('size', 10);
        $offset = $request->input('page', 1);

        $list = Valoracion::listAll($request->all())->paginate($limit, ['*'], 'page', $offset);

        $data = [
            'datos' => $list->items(),
            'total' => $list->total(),
            'page' => $list->currentPage(),
        ];

        return response()->json($data);
    }

    public function getCaracteristicasAtributo()
    {
        $caracteristicas=Valoracion::getCaracteristicasAtributo()->get();

        return response()->json($caracteristicas);
    }


}
