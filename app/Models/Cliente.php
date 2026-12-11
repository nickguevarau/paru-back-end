<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $table = 'cliente';
    protected $primaryKey = 'idcliente';
    public $timestamps = false;

    protected $fillable = [
        'idcliente',
        'dni',
        'nombres',
        'telefono',
        'correo',
        'fechasistema',
        'estadocliente'
    ];
}