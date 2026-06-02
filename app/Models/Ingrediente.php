<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Ingrediente extends Model
{
    protected $table      = 'glb_ingrediente';
    protected $primaryKey = 'ING_ID';
    public    $timestamps = false;

    protected $fillable = [
        'ING_NOMBRE','ING_DESCRIPCION','ING_ESTADO',
        'USR_CREA','FEC_CREA','USR_MODI','FEC_MODI','USR_BAJA','FEC_BAJA',
    ];
}
