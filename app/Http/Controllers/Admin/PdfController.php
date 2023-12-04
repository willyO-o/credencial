<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Lib\reportesrt\Reportes;
use App\Models\Admin\Inscripcion;
use App\Http\Controllers\Controller;

class PdfController extends Controller
{
    protected $reportes;

    public function __construct()
    {
        // parent::__construct();

        $this->reportes = new Reportes();
        //set header type pdf
    }


    public function tarjetaControl($id)
    {


        $inscripcion= Inscripcion::listAll([],$id)->first();

        if(empty($inscripcion->id_inscripcion)){
            abort(404);
        }

        //set header type pdf

        $datos['inscripcion'] = $inscripcion;
        $inscripcion= Inscripcion::find($id);
        $datos['entrenador'] = $inscripcion->grupoEntrenamiento->entrenador;
        $datos["pagos"] = $inscripcion->getPagosInscripcion($inscripcion->codigo);

        // dd($datos);

        $this->reportes->tarjetaControl($datos);

        exit;
    }

    public function credencialInscripcion($id)
    {

        $inscripcion= Inscripcion::listAll([],$id)->first();

        if(empty($inscripcion->id_inscripcion)){
            abort(404);
        }

        //set header type pdf

        $datos['inscripcion'] = $inscripcion;
        $inscripcion= Inscripcion::find($id);

        // dd($datos);

        $this->reportes->credencialInscripcion($datos);

        exit;

    }




}
