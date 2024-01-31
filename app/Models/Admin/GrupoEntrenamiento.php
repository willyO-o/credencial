<?php

namespace App\Models\Admin;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class GrupoEntrenamiento extends Model
{
    use HasFactory;

    protected $table = 'weps_grupo_entrenamiento';
    protected $primaryKey = 'id_grupo_entrenamiento';


// id_categoria
// id_gestion
// id_entrenador
// nombre_grupo
// descripcion_grupo
// fecha_creacion
// fecha_fin
// dia
// hora_inicio
// hora_fin
// dia_extra
// hora_inicio_dia_extra
// estado_grupo
// turno
// id_sucursal_fk


    protected $fillable = [
        'id_categoria',
        'id_gestion',
        'id_entrenador',
        'nombre_grupo',
        'descripcion_grupo',
        'fecha_creacion',
        'fecha_fin',
        'dia',
        'hora_inicio',
        'hora_fin',
        'dia_extra',
        'hora_inicio_dia_extra',
        'estado_grupo',
        'turno',
        'id_sucursal_fk',
    ];

    static $rules = [
        'id_categoria' => 'required|exists:weps_categoria,id_categoria',
        'id_gestion' => 'required|exists:weps_gestion,id_gestion',
        'id_entrenador' => 'required|exists:weps_persona,id_persona',
        'nombre_grupo' => 'required|min:3|max:240',
        'descripcion_grupo' => 'nullable|max:1000',
        'fecha_creacion' => 'required|date',
        'fecha_fin' => 'nullable|date',
        'dias' => 'required',
        'hora_inicio' => 'required|date_format:H:i',
        'hora_fin' => 'required|date_format:H:i',
        'dia_extra' => 'nullable',
        'hora_inicio_dia_extra' => 'nullable|date_format:H:i',
        'estado_grupo' => 'nullable|in:ACTIVO,INACTIVO',
        'turno' => 'required|in:MAÑANA,TARDE',
        'id_sucursal_fk' => 'required|exists:weps_sucursal,id_sucursal',
    ];





    public function entrenador()
    {
        return $this->belongsTo(Persona::class, 'id_entrenador', 'id_persona');
    }


    public static function getParam()
    {
        return DB::table('weps_grupo_entrenamiento as ge')
            ->selectRaw('ge.id_grupo_entrenamiento, ge.nombre_grupo,nombre_categoria,gestion,turno, dia,precio, nombre_sucursal,id_sucursal_fk')
            ->join('weps_sucursal as s', 's.id_sucursal', '=', 'ge.id_sucursal_fk')
            ->join('weps_categoria as c', 'c.id_categoria', '=', 'ge.id_categoria')
            ->join('weps_gestion as g', 'g.id_gestion', '=', 'ge.id_gestion')
            ->where('ge.estado_grupo', 'ACTIVO');
    }


    public static function getAllGrupos($filtros, $idGrupoEntrenamiento = null)
    {

        $query = DB::table('weps_grupo_entrenamiento as ge')
            ->selectRaw('ge.*,c.nombre_categoria, gestion, nombre,paterno,materno, nombre_sucursal')
            ->join('weps_sucursal as s', 's.id_sucursal', '=', 'ge.id_sucursal_fk')
            ->join('weps_categoria as c', 'c.id_categoria', '=', 'ge.id_categoria')
            ->join('weps_gestion as g', 'g.id_gestion', '=', 'ge.id_gestion')
            ->join('weps_persona as p', 'p.id_persona', '=', 'ge.id_entrenador')
            ->orderBy('ge.id_grupo_entrenamiento', 'desc');

        return $query;
    }
}
