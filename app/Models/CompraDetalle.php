<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompraDetalle extends Model
{
    protected $table = 'com_compras_det';
    protected $primaryKey = 'DET_ID';
    public $timestamps = false;

    protected $fillable = [
        'CMP_ID',
        'PRD_ID',
        'DET_CANTIDAD',
        'DET_PRECIO_UNIT',
        'DET_IGV',
        'DET_SUBTOTAL',
        'DET_TOTAL',
    ];

    public function compra()
    {
        return $this->belongsTo(Compra::class, 'CMP_ID', 'CMP_ID');
    }

    public function producto()
    {
        return $this->belongsTo(Producto::class, 'PRD_ID', 'PRD_ID');
    }
}
