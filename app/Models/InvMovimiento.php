<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvMovimiento extends Model
{
    protected $table = 'inv_movimientos';
    protected $primaryKey = 'MOV_ID';
    public $timestamps = false;

    protected $fillable = [
        'PRD_ID',
        'MOV_TIPO',
        'MOV_ORIGEN',
        'MOV_REF_ID',
        'MOV_CANTIDAD',
        'MOV_PRECIO_UNIT',
        'MOV_SALDO_CANT',
        'MOV_SALDO_VALOR',
        'MOV_GLOSA',
        'LOG_ID',
    ];

    public function producto()
    {
        return $this->belongsTo(Producto::class, 'PRD_ID', 'PRD_ID');
    }
}
