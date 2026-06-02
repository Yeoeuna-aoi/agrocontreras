<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Proveedor extends Model
{
    protected $table      = 'glb_proveedor';
    protected $primaryKey = 'PRV_ID';
    public    $timestamps = false;

    protected $fillable = [
        'PRV_RUC','PRV_RAZON_SOCIAL','PRV_NOMBRE_COMERCIAL',
        'PRV_DIRECCION','PRV_TELEFONO','PRV_EMAIL','PRV_CONTACTO',
        'PRV_ESTADO','USR_CREA','FEC_CREA','USR_MODI','FEC_MODI','USR_BAJA','FEC_BAJA',
    ];
}
