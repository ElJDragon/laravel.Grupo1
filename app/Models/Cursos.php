<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cursos extends Model
{
    protected $table = 'cursos';
    protected $primaryKey = 'ID_CUR';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'ID_CUR', 'NOM_CUR'
    ];
    public $timestamps = false;
}
