<?php

namespace App\Models\Admin;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Valoracion extends Model
{
    use HasFactory;

    protected $table = 'weps_valoracion';
    protected $primaryKey = 'id_valoracion';















    public static function getValoracion($idValoracion)
    {

        "SELECT
        id_valoracion_caracteristica,
        id_caracteristica_fk,
        id_valoracion_fk,
        observacion_valoracion,
        id_caracteristica,
        caracteristica,
        (
            SELECT
            JSON_ARRAYAGG(
                JSON_OBJECT(
                    'id_atributo_fk', id_atributo_fk,
                    'id_valoracion_atributo', id_valoracion_atributo,
                    'valor', valor
                ) order by id_atributo_fk asc
            )
            FROM weps_valoracion_atributo va
            WHERE va.id_caracteristica_fk = c.id_caracteristica AND va.id_valoracion_fk = vc.id_valoracion_fk
        ) as atributos
        FROM weps_valoracion_caracteristica vc
        RIGHT JOIN weps_caracteristica c ON vc.id_caracteristica_fk = c.id_caracteristica
        and vc.id_valoracion_fk = 2";



        $query = DB::table('weps_valoracion_caracteristica as vc')
            ->selectRaw(
                'vc.id_valoracion_caracteristica,
                vc.id_caracteristica_fk,
                vc.id_valoracion_fk,
                vc.observacion_valoracion,
                c.id_caracteristica,
                c.caracteristica'
            )
            ->selectRaw("(SELECT JSON_ARRAYAGG( JSON_OBJECT(
                    'id_atributo_fk', id_atributo_fk,
                    'id_valoracion_atributo', id_valoracion_atributo,
                    'valor', valor
                            ) order by id_atributo_fk asc
                        )
                        FROM weps_valoracion_atributo va
                        WHERE va.id_caracteristica_fk = c.id_caracteristica AND va.id_valoracion_fk = vc.id_valoracion_fk
                    ) as atributos")
            ->rightJoin('weps_caracteristica as c', 'vc.id_caracteristica_fk', '=', 'c.id_caracteristica')
            ->where('vc.id_valoracion_fk', $idValoracion)
            ->orderBy('vc.id_caracteristica_fk', 'asc');

        return $query;
    }


    public static function getCaracteristicasAtributo()
    {

            "SELECT
            id_caracteristica,
            caracteristica,
            (
                SELECT
                JSON_ARRAYAGG(
                    JSON_OBJECT(
                        'id_atributo', id_atributo,
                        'nombre_atributo', nombre_atributo
                    ) order by id_atributo asc
                )
                FROM weps_atributo a
                WHERE a.id_caracteristica_fk = c.id_caracteristica
            ) as atributos
            FROM weps_caracteristica c";

            $query = DB::table('weps_caracteristica as c')
                ->selectRaw(
                    'c.id_caracteristica,
                    c.caracteristica'
                )
                ->selectRaw("(SELECT JSON_ARRAYAGG( JSON_OBJECT(
                        'id_atributo', id_atributo,
                        'nombre_atributo', nombre_atributo
                                ) order by id_atributo asc
                            )
                            FROM weps_atributo a
                            WHERE a.id_caracteristica_fk = c.id_caracteristica
                        ) as atributos")
                ->orderBy('c.id_caracteristica', 'asc');

            return $query;

    }
}
