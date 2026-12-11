<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Horario extends Model
{
    protected $table = 'horarios';
    protected $primaryKey = 'idhorario';
    public $timestamps = false;

    protected $fillable = [
        'idhorario',
        'slug',
        'sede',
        'apertura',
        'cierre',
        'abierto'
    ];
}
