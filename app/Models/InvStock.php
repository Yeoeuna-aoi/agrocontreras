<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvStock extends Model
{
    protected $table = 'inv_stock';
    protected $primaryKey = 'STK_ID';
    public $timestamps = false;

    protected $fillable = [
        'PRD_ID',
        'STK_CANTIDAD',
        'STK_PRECIO_PROM',
        'STK_VALOR_TOTAL',
    ];

    public function producto()
    {
        return $this->belongsTo(Producto::class, 'PRD_ID', 'PRD_ID');
    }
}
