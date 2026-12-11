<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    protected $table = 'reserva';
    protected $primaryKey = 'idreserva';
    public $timestamps = false;

    protected $fillable = [
        'idreserva',
        'idcliente',
        'idhorario',
        'idmesa',
        'fechareserva',
        'horainicio',
        'cantidadpersonas',
        'motivo',
        'tipopago',
        'fechasistema',
        'estadoreserva'
    ];
}
