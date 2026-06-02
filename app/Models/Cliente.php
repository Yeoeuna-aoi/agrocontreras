<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $table = 'glb_clientes';
    protected $primaryKey = 'CLI_ID';
    public $timestamps = false;

    protected $fillable = [
        'CLI_TIPODOC',
        'CLI_NRODOC',
        'CLI_NOMBRES',
        'CLI_APELLIDOS',
        'CLI_RAZONSOCIAL',
        'CLI_TELEFONO',
        'CLI_EMAIL',
        'CLI_DIRECCION',
        'CLI_UBIGEO',
        'ETC_ID',
        'CLI_ESTADO',
        'LOG_ID',
    ];

    public function ventas()
    {
        return $this->hasMany(Venta::class, 'CLI_ID', 'CLI_ID');
    }

    public function estadoCivil()
    {
        return $this->belongsTo(EstadoCivil::class, 'ETC_ID', 'ETC_ID');
    }
}
