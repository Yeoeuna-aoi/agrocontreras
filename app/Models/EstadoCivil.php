<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EstadoCivil extends Model
{
    use HasFactory;

    protected $table = 'GLB_ESTADOCIVIL';
    protected $primaryKey = 'ETC_ID';
    public $timestamps = false;

    protected $fillable = [
        'ETC_DESCRIPCION',
        'ETC_ESTADO',
    ];

    public static function rules(?int $id = null): array
    {
        $unique = 'unique:GLB_ESTADOCIVIL,ETC_DESCRIPCION';
        if ($id) {
            $unique .= ',' . $id . ',ETC_ID';
        }

        return [
            'ETC_DESCRIPCION' => 'required|string|max:50|' . $unique,
            'ETC_ESTADO'      => 'required|in:1,2',
        ];
    }
}
