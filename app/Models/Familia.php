<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Familia extends Model
{
    protected $table      = 'glb_familia';
    protected $primaryKey = 'FMA_ID';
    public    $timestamps = false;

    protected $fillable = ['CLS_ID', 'FMA_NOMBRE', 'FMA_ESTADO'];

    // Una familia pertenece a una clase (herencia: Familia → Clase → Grupo)
    public function clase()
    {
        return $this->belongsTo(Clase::class, 'CLS_ID', 'CLS_ID');
    }

    // Una familia tiene muchos productos
    public function productos()
    {
        return $this->hasMany(Producto::class, 'FMA_ID', 'FMA_ID');
    }
}
