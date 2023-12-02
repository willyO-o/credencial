<?php

namespace App\Models\Admin;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Inscripcion extends Model
{
    use HasFactory;

    protected $table = 'weps_inscripcion';
    protected $primaryKey = 'id_inscripcion';


    protected $fillable = [
        'id_persona',
        'id_grupo_entrenamiento',
        'tipo_inscripcion',
        'fecha_inicio',
        'fecha_fin',
        'fecha_registro',
        'descripcion',
        'observacion',
        'estado_inscripcion',
        'monto_inscripcion',
        'codigo',
        'numero',
        'correlativo_gestion',
        'id_sucursal_fk'
    ];

    public static $rules = [
        'id_persona' => 'required|integer|exists:weps_persona,id_persona',
        'id_grupo_entrenamiento' => 'required|integer|exists:weps_grupo_entrenamiento,id_grupo_entrenamiento',
        'tipo_inscripcion' => 'required',
        'fecha_inicio' => 'required|date',
        'fecha_fin' => 'nullable|date',
        // 'fecha_registro' => 'required',
        'descripcion' => 'nullable|string|max:250',
        'observacion' => 'nullable|string|max:250',
        'estado_inscripcion' => 'required',
        'monto_inscripcion' => 'required|numeric|min:0|max:2000',
        // 'codigo' => 'required',
        // 'numero' => 'required',
        // 'correlativo_gestion' => 'required',
        'id_sucursal_fk' => 'required|integer|exists:weps_sucursal,id_sucursal'
    ];

    static $customAttributes = [
        'id_persona' => 'persona',
        'id_grupo_entrenamiento' => 'grupo de entrenamiento',
        'tipo_inscripcion' => 'tipo de inscripción',
        'fecha_inicio' => 'fecha de inicio',
        'fecha_fin' => 'fecha de fin',
        'fecha_registro' => 'fecha de registro',
        'descripcion' => 'descripción',
        'observacion' => 'observación',
        'estado_inscripcion' => 'estado de inscripción',
        'monto_inscripcion' => 'monto de inscripción',
        'codigo' => 'código',
        'numero' => 'número',
        'correlativo_gestion' => 'correlativo de gestión',
        'id_sucursal_fk' => 'sucursal'
    ];





    public static function getCorrelativo()
    {
        $correlativo = Inscripcion::whereYear('fecha_registro', date('Y'))->max('correlativo_gestion');
        return  empty($correlativo) ? 1 : ((int) $correlativo + 1);

    }

        public static function generarNumero($correlativo)
    {
        $numero = completarCeros($correlativo, 4) . '-' . date('Y');
        return $numero;
    }



    public static function listAll($filtros, $idInscripcion = null)
    {
        $search = $filtros['search'] ?? '';

        $search = convMayuscula(str_replace(' ', '%', $search));

        $tipoPersona = $filtros['tipo_persona'] ?? '';
        $estadoPersona = $filtros['estado_persona'] ?? '';

        $fieldsAdd = ", correo, direccion, lugar_nacimiento, estado_persona, apoderado,  i.created_at, i.updated_at,id_tipo_persona_fk,tipo_persona";


        $query = DB::table('weps_inscripcion as i')
            ->selectRaw("id_inscripcion,  i.id_grupo_entrenamiento, tipo_inscripcion, fecha_inicio, i.fecha_fin, fecha_registro, i.descripcion,
                i.observacion, estado_inscripcion, monto_inscripcion, codigo, numero, correlativo_gestion, i.id_sucursal_fk, turno,dia,
                p.id_persona,numero_documento, nombre, paterno,materno, genero,fecha_nacimiento,foto,celular,
                nombre_grupo, nombre_categoria, nombre_sucursal,gestion" . (!empty($idInscripcion) ? $fieldsAdd : ''))
            ->join('weps_persona as p', 'p.id_persona', '=', 'i.id_persona')
            ->join('weps_grupo_entrenamiento as ge', 'ge.id_grupo_entrenamiento', '=', 'i.id_grupo_entrenamiento')
            ->join('weps_sucursal as s', 's.id_sucursal', '=', 'i.id_sucursal_fk')
            ->join('weps_categoria as c', 'c.id_categoria', '=', 'ge.id_categoria')
            ->join('weps_gestion as g', 'g.id_gestion', '=', 'ge.id_gestion')
            ->join('weps_tipo_persona as tp', 'tp.id_tipo_persona', '=', 'p.id_tipo_persona_fk')
            ->orderBy('i.id_inscripcion', 'desc')
            ->orderBy('ge.id_grupo_entrenamiento', 'desc');



        if (!empty($idInscripcion)) {

            $query->where('id_inscripcion', $idInscripcion);

        } else {
            if (!empty($search)) {
                $query->where(function ($query) use ($search) {
                    $query->whereRaw("concat(nombre,' ',COALESCE(paterno,''),' ',COALESCE(materno,''),' ',numero_documento) LIKE ?", ["%$search%"])
                        ->orWhereRaw("concat(COALESCE(paterno,''),' ',COALESCE(materno,''),' ',nombre,' ',numero_documento) LIKE ?", ["%$search%"])
                        ->orWhereRaw("concat(nombre,' ',COALESCE(materno,''),' ',COALESCE(paterno,''),' ',numero_documento) LIKE ?", ["%$search%"])
                        ->orWhereRaw("concat(numero_documento,' ',COALESCE(paterno,''),' ',nombre,' ',COALESCE(materno,'')) LIKE ?", ["%$search%"]);
                });
            }


            empty($tipoPersona) ?: $query->where('id_tipo_persona_fk', $tipoPersona);

            if ($estadoPersona != '') {

                $estadoPersona == 0 ?  $query->whereNull('estado_persona') : $query->where('estado_persona', $estadoPersona);
            }
        }

        return $query;
    }
}
