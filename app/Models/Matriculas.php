<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Matriculas extends Model
{
    protected $table = 'matriculas';
    protected $primaryKey = 'ID_MAT';
    public $incrementing = true;
    protected $keyType = 'string';

    protected $fillable = [
        'ID_MAT', 'CED_CLI', 'ID_CUR', 'FECHA_MAT'
    ];
    public $timestamps = false;
}
