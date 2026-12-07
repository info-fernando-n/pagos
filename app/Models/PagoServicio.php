<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PagoServicio extends Model
{
    use HasFactory;

    protected $fillable = [
        'servicio',
        'numero_cliente',
        'numero_boleta',
        'fecha_vencimiento',
        'fecha_actual',
        'mes_pago',
        'anio_pago',
        'monto_pagado',
        'estado',
        'user_id',
    ];

    protected $casts = [
        'fecha_vencimiento' => 'date',
        'fecha_actual' => 'date',
        'monto_pagado' => 'integer',
    ];

    public const SERVICIOS = [
        'Agua',
        'Enel',
        'Metrogas',
        'VTR',
        'Claro',
    ];

    public const MESES = [
        'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
        'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
