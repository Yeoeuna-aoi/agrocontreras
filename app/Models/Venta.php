<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    protected $table = 'ven_ventas';
    protected $primaryKey = 'VEN_ID';
    public $timestamps = false;

    protected $fillable = [
        'VEN_SERIE',
        'VEN_NUMERO',
        'VEN_TIPODOC',
        'VEN_FECHA',
        'CLI_ID',
        'VEN_MONEDA',
        'VEN_SUBTOTAL',
        'VEN_IGV',
        'VEN_TOTAL',
        'VEN_FORMAPAGO',
        'VEN_ESTADO',
        'VEN_OBSERVACION',
        'LOG_ID',
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'CLI_ID', 'CLI_ID');
    }

    public function detalle()
    {
        return $this->hasMany(VentaDetalle::class, 'VEN_ID', 'VEN_ID');
    }
}
