<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UnidadMedida extends Model
{
    protected $table      = 'glb_unidadmedida';
    protected $primaryKey = 'UMD_ID';
    public    $timestamps = false;

    protected $fillable = ['UMD_NOMBRE', 'UMD_ESTADO'];

    // Una unidad de medida tiene muchos productos
    public function productos()
    {
        return $this->hasMany(Producto::class, 'UMD_ID', 'UMD_ID');
    }
}
