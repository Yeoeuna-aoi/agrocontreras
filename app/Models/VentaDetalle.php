<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VentaDetalle extends Model
{
    protected $table = 'ven_ventas_det';
    protected $primaryKey = 'DET_ID';
    public $timestamps = false;

    protected $fillable = [
        'VEN_ID',
        'PRD_ID',
        'DET_CANTIDAD',
        'DET_PRECIO_UNIT',
        'DET_IGV',
        'DET_SUBTOTAL',
        'DET_TOTAL',
    ];

    public function venta()
    {
        return $this->belongsTo(Venta::class, 'VEN_ID', 'VEN_ID');
    }

    public function producto()
    {
        return $this->belongsTo(Producto::class, 'PRD_ID', 'PRD_ID');
    }
}
