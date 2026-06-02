<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $table      = 'glb_producto';
    protected $primaryKey = 'PRD_ID';
    public    $timestamps = false;

    protected $fillable = [
        'GRP_ID', 'CLS_ID', 'FMA_ID', 'UMD_ID',
        'PRD_CODIGO', 'PRD_DENOMINACION', 'PRD_DESCRIPCION', 'PRD_ESTADO',
    ];

    // Relaciones (herencias en cadena: Producto → Familia → Clase → Grupo)
    public function grupo()
    {
        return $this->belongsTo(Grupo::class, 'GRP_ID', 'GRP_ID');
    }

    public function clase()
    {
        return $this->belongsTo(Clase::class, 'CLS_ID', 'CLS_ID');
    }

    public function familia()
    {
        return $this->belongsTo(Familia::class, 'FMA_ID', 'FMA_ID');
    }

    public function unidadMedida()
    {
        return $this->belongsTo(UnidadMedida::class, 'UMD_ID', 'UMD_ID');
    }
}
