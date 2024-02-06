<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin\Inscripcion;
use Illuminate\Support\Facades\DB;

class PaginaWebController extends Controller
{
    public function index()
    {

        $sucursales= DB::table('weps_sucursal')->get();

        $entrenadores= DB::table('weps_persona')->where('id_tipo_persona_fk', 2)->where('estado_persona', "ACTIVO")->get();


        return view('public.index')->with('sucursales', $sucursales)->with('entrenadores', $entrenadores);
    }

    public function velzon(string $file = 'index')
    {
        return view('velzon.' . $file);
    }

    public function horarios()
    {
        return view('public.horarios');
    }

    public function quienesSomos()
    {
        return view('public.quienes-somos');
    }

    public function contacto()
    {
        return view('public.contacto');
    }

    public function reglamento()
    {
        return view('public.reglamento');
    }

    public function inscripciones()
    {
        return view('public.inscripciones');
    }


    public function detalleInscripcion($codigo)
    {

        $inscripcion = Inscripcion::getInscripcionCodigo($codigo)->first();

        if (empty($inscripcion->id_inscripcion)) {
            abort(404);
        }

        $condicion["i.id_inscripcion"] = $inscripcion->id_inscripcion;
        $pagos = Inscripcion::getPagosInscripcion($condicion)->get();

        // dd($pagos);

        return view('public.detalle-inscripcion')
            ->with('pagos', $pagos)
            ->with('inscripcion', $inscripcion);
    }
}
