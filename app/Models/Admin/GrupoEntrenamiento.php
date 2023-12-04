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

}
