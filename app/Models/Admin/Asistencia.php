<?php

namespace App\Models\Admin;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Asistencia extends Model
{
    use HasFactory;

    protected $table = 'weps_asistencia';
    protected $primaryKey = 'id_asistencia';


    protected $fillable = [
        'id_inscripcion_fk',
        'observacion',
        'ingreso',
        'salida',
        'fecha_asistencia',
        'estado_asistencia'
    ];




    public static function getAsistenciaActualInscripcion($idInscripcion)
    {

        $query = DB::table('weps_asistencia')
            ->where('id_inscripcion_fk', $idInscripcion)
            ->where('fecha_asistencia', date('Y-m-d'));


        return $query;
    }


    public static function getListaAsistencias($filtros)
    {
        $query = DB::table('weps_asistencia as a')
            ->selectRaw('a.*,p.nombre,p.paterno,p.materno,i.numero, g.nombre_grupo, s.nombre_sucursal')
            ->join('weps_inscripcion as i', 'a.id_inscripcion_fk', '=', 'i.id_inscripcion')
            ->join('weps_persona as p', 'i.id_persona', '=', 'p.id_persona')
            ->join('weps_grupo_entrenamiento as g', 'i.id_grupo_entrenamiento', '=', 'g.id_grupo_entrenamiento')
            ->join('weps_sucursal as s', 'g.id_sucursal_fk', '=', 's.id_sucursal')
            ->orderBy('a.id_asistencia', 'desc')
            ->orderBy('a.fecha_asistencia', 'desc');

        return $query;
    }
}
