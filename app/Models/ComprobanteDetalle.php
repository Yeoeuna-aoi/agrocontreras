<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class ComprobanteDetalle extends Model
{
    protected $table      = 'ven_comprobante_det';
    protected $primaryKey = 'DET_ID';
    public    $timestamps = false;

    protected $fillable = [
        'CPB_ID','PRO_ID','DET_DESCRIPCION','DET_CANTIDAD',
        'DET_UNIDADMEDIDA','DET_PRECIOCONIGV','DET_PRECIOSINIGV',
        'DET_SUBTOTAL','DET_IGV','DET_TOTAL','DET_TIPOIMPUESTO',
    ];

    public function comprobante()
    {
        return $this->belongsTo(Comprobante::class, 'CPB_ID', 'CPB_ID');
    }

    public function producto()
    {
        return $this->belongsTo(Producto::class, 'PRO_ID', 'PRO_ID');
    }

    public static function crud(string $opcion, array $datos): object
    {
        $result = DB::select('CALL sp_comprobante_det_crud(?,?,?,?,?,?,?,?,?)', [
            $opcion,
            $datos['DET_ID']           ?? 0,
            $datos['CPB_ID']           ?? 0,
            $datos['PRO_ID']           ?? 0,
            $datos['DET_DESCRIPCION']  ?? '',
            $datos['DET_CANTIDAD']     ?? 1,
            $datos['DET_UNIDADMEDIDA'] ?? 'NIU',
            $datos['DET_PRECIOCONIGV'] ?? 0,
            $datos['DET_TIPOIMPUESTO'] ?? '10',
        ]);
        return $result[0] ?? (object)['mensaje' => 'Sin respuesta'];
    }

    public static function listarPorComprobante(int $cpbId): array
    {
        return DB::select('CALL sp_comprobante_det_crud(?,?,?,?,?,?,?,?,?)',
            ['L', 0, $cpbId, 0, '', 1, 'NIU', 0, '10']);
    }
}
