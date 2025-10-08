<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Estudiante extends Model
{
    protected $table = 'estudiantes';
    protected $primaryKey = 'CED_CLI';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'CED_CLI', 'NOM_CLI', 'APE_CLI', 'COR_CLI', 'DIR_CLI', 'NUM_CLI', 'FECHA_REGISTRO'
    ];
    public $timestamps = false;
}   