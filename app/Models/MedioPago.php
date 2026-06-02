<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MedioPago extends Model
{
    use HasFactory;

    protected $table = 'GLB_MEDIOPAGO';
    protected $primaryKey = 'MPO_ID';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'MPO_ID',
        'MPO_SUNAT',
        'MPO_DESCRIPCION',
        'MPO_ESTADO',
    ];

    public static function rules(?string $id = null): array
    {
        $unique = 'unique:GLB_MEDIOPAGO,MPO_SUNAT';
        if ($id) {
            $unique .= ',' . $id . ',MPO_ID';
        }

        return [
            'MPO_ID'          => 'required|string|max:3',
            'MPO_SUNAT'       => 'required|string|max:3|' . $unique,
            'MPO_DESCRIPCION' => 'required|string|max:100',
            'MPO_ESTADO'      => 'required|in:1,2',
        ];
    }
}
