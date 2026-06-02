<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Compra extends Model
{
    protected $table = 'com_compras';
    protected $primaryKey = 'CMP_ID';
    public $timestamps = false;

    protected $fillable = [
        'CMP_SERIE',
        'CMP_NUMERO',
        'CMP_TIPODOC',
        'CMP_FECHA',
        'PRV_ID',
        'CMP_MONEDA',
        'CMP_SUBTOTAL',
        'CMP_IGV',
        'CMP_TOTAL',
        'CMP_ESTADO',
        'CMP_OBSERVACION',
        'LOG_ID',
    ];

    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class, 'PRV_ID', 'PRV_ID');
    }

    public function detalle()
    {
        return $this->hasMany(CompraDetalle::class, 'CMP_ID', 'CMP_ID');
    }
}
