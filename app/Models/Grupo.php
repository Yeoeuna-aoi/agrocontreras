<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grupo extends Model
{
    protected $table      = 'glb_grupo';
    protected $primaryKey = 'GRP_ID';
    public    $timestamps = false;

    protected $fillable = ['GRP_CODIGO', 'GRP_NOMBRE', 'GRP_ESTADO'];

    public function clases()
    {
        return $this->hasMany(Clase::class, 'GRP_ID', 'GRP_ID');
    }

    public function productos()
    {
        return $this->hasMany(Producto::class, 'GRP_ID', 'GRP_ID');
    }
}
