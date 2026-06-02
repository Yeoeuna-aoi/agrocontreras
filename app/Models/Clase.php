<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Clase extends Model
{
    protected $table      = 'glb_clase';
    protected $primaryKey = 'CLS_ID';
    public    $timestamps = false;

    protected $fillable = ['GRP_ID', 'CLS_NOMBRE', 'CLS_ESTADO'];

    // Una clase pertenece a un grupo (herencia: Clase → Grupo)
    public function grupo()
    {
        return $this->belongsTo(Grupo::class, 'GRP_ID', 'GRP_ID');
    }

    // Una clase tiene muchas familias
    public function familias()
    {
        return $this->hasMany(Familia::class, 'CLS_ID', 'CLS_ID');
    }

    // Una clase tiene muchos productos
    public function productos()
    {
        return $this->hasMany(Producto::class, 'CLS_ID', 'CLS_ID');
    }
}
