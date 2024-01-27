<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ValoracionCaracteristica extends Model
{
    use HasFactory;

    protected $table = 'weps_valoracion_caracteristica';

    protected $primaryKey = 'id_valoracion_caracteristica';

    public $timestamps = false;

    protected $fillable = [
        'id_caracteristica_fk',
        'id_valoracion_fk',
        'observacion_valoracion',
    ];





}
