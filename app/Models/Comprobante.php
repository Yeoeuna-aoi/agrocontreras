<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Comprobante extends Model
{
    protected $table      = 'ven_comprobante';
    protected $primaryKey = 'CPB_ID';
    public    $timestamps = false;

    protected $fillable = [
        'VEN_ID','CLI_ID','TCO_ID','MPO_ID',
        'CPB_SERIE','CPB_NUMERO','CPB_SERIENUMERO','CPB_FECHA',
        'CPB_MONEDA','CPB_TIPOOPERACION','CPB_FORMAPAGO',
        'CPB_SUBTOTAL','CPB_IGV','CPB_TOTAL',
        'CPB_OBSERVACION','CPB_JSON','CPB_ESTADO','LOG_ID',
    ];

    /* Relaciones */
    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'CLI_ID', 'CLI_ID');
    }

    public function tipoComprobante()
    {
        return $this->belongsTo(TipoComprobante::class, 'TCO_ID', 'TCO_ID');
    }

    public function medioPago()
    {
        return $this->belongsTo(MedioPago::class, 'MPO_ID', 'MPO_ID');
    }

    public function detalles()
    {
        return $this->hasMany(ComprobanteDetalle::class, 'CPB_ID', 'CPB_ID');
    }

    /* Accesores */
    public function getEstadoDescAttribute(): string
    {
        return match((int)$this->CPB_ESTADO) {
            1 => 'Borrador',
            2 => 'Emitido',
            3 => 'Anulado',
            default => 'Desconocido',
        };
    }

    /* Listar via SP */
    public static function listar(): array
    {
        return DB::select('CALL sp_comprobante_listar()');
    }

    /* CRUD via SP */
    public static function crud(string $opcion, array $datos): object
    {
        $result = DB::select('CALL sp_comprobante_crud(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)', [
            $opcion,
            $datos['CPB_ID']          ?? 0,
            $datos['VEN_ID']          ?? 0,
            $datos['CLI_ID']          ?? 0,
            $datos['TCO_ID']          ?? 0,
            $datos['MPO_ID']          ?? '001',
            $datos['CPB_SERIE']       ?? 'B001',
            $datos['CPB_FECHA']       ?? now()->toDateString(),
            $datos['CPB_MONEDA']      ?? 'PEN',
            $datos['CPB_FORMAPAGO']   ?? 'Contado',
            $datos['CPB_SUBTOTAL']    ?? 0,
            $datos['CPB_IGV']         ?? 0,
            $datos['CPB_TOTAL']       ?? 0,
            $datos['CPB_OBSERVACION'] ?? '',
            $datos['CPB_JSON']        ?? null,
            $datos['CPB_ESTADO']      ?? 1,
            $datos['LOG_ID']          ?? 0,
        ]);

        return $result[0] ?? (object)['mensaje' => 'Sin respuesta'];
    }

    /**
     * Genera el JSON en formato SUNAT a partir de la cabecera + detalles.
     */
    public static function generarJsonSunat(array $cabecera, array $items): array
    {
        $subtotal = 0;
        $totalIgv = 0;
        $itemsJson = [];

        foreach ($items as $i => $item) {
            $precioConIgv = (float)($item['DET_PRECIOCONIGV'] ?? 0);
            $precioSinIgv = round($precioConIgv / 1.18, 10);
            $cantidad     = (float)($item['DET_CANTIDAD'] ?? 1);
            $subTotalItem = round($cantidad * $precioSinIgv, 2);
            $igvItem      = round($cantidad * $precioConIgv - $subTotalItem, 2);
            $totalItem    = round($cantidad * $precioConIgv, 2);

            $subtotal += $subTotalItem;
            $totalIgv += $igvItem;

            $itemsJson[] = [
                'Id'              => (string)($i + 1),
                'TipoProducto'    => 'P',
                'Cantidad'        => $cantidad,
                'UnidadMedida'    => $item['DET_UNIDADMEDIDA'] ?? 'NIU',
                'CodigoItem'      => str_pad((string)($item['PRO_ID'] ?? ($i + 1)), 7, '0', STR_PAD_LEFT),
                'Descripcion'     => strtoupper($item['DET_DESCRIPCION']),
                'PrecioConIGV'    => number_format($precioConIgv, 10, '.', ''),
                'PrecioSinIGV'    => number_format($precioSinIgv, 10, '.', ''),
                'TipoPrecio'      => '01',
                'TipoImpuesto'    => $item['DET_TIPOIMPUESTO'] ?? '10',
                'DescuentoV21'    => ['Codigo' => '00', 'Porcentaje' => '0', 'Monto' => 0.00, 'MontoBase' => 0.00],
                'SubTotal'        => $subTotalItem,
                'IGV'             => $igvItem,
                'Total'           => $totalItem,
                'Tiene_ICBPER'    => 'NO',
                'ICBPER_Precio'   => 0.00,
                'CodigoTributo'   => '1000',
                'CodigoInternacional' => 'VAT',
                'NombreTributo'   => 'IGV',
                'ImporteDescuento'=> 0.00,
                'TotalDescuento'  => 0.00,
            ];
        }

        $totalVenta = round($subtotal + $totalIgv, 2);
        $serie      = $cabecera['CPB_SERIE']       ?? 'B001';
        $numero     = str_pad((string)($cabecera['CPB_NUMERO'] ?? 1), 8, '0', STR_PAD_LEFT);
        $tipoSunat  = $cabecera['TCO_SUNAT']       ?? '03';
        $clienteDoc = $cabecera['CLI_DNI']          ?? '';
        $tipoDocCli = (strlen($clienteDoc) === 11) ? '6' : '1';

        return [
            'SerieNumero'       => "{$serie}-{$numero}",
            'TipoDocumento'     => $tipoSunat,
            'FechaEmision'      => $cabecera['CPB_FECHA']  ?? now()->toDateString(),
            'Moneda'            => $cabecera['CPB_MONEDA'] ?? 'PEN',
            'TipoOperacion'     => '0101',
            'EsAnticipo'        => 'NO',
            'TieneAnticipo'     => 'NO',
            'TipoImpuestoVenta' => 'NG',
            'OrdenCompra'       => '',
            'Calculoigv'        => '18',
            'TotalGravados'     => $subtotal,
            'TotalGratuitas'    => 0.00,
            'TotalInafectas'    => 0.00,
            'TotalExoneradas'   => 0.00,
            'TotalExportacion'  => 0.00,
            'TotalAnticipo'     => 0.00,
            'TotalDescuentos'   => 0.00,
            'TipoDescuento'     => 'P',
            'TotalDetraccion'   => 0.00,
            'CodigoBBSSDetraccion'  => '',
            'CuentaDetraccion'      => '',
            'MedioPagoDetraccion'   => '',
            'PorcentajeDetraccion'  => '0',
            'TotalVenta'        => $totalVenta,
            'TotalIgv'          => round($totalIgv, 2),
            'MontoEnLetras'     => self::numeroALetras($totalVenta),
            'Observacion'       => $cabecera['CPB_OBSERVACION'] ?? '',
            'TipoCambio'        => 1.000000,
            'TotalOtrosCargos'  => 0.00,
            'Total_ICBPER'      => 0.00,
            'Guiaremision'      => '',
            'Emisor' => [
                'NroDocumento'  => $cabecera['EMISOR_RUC']       ?? '00000000000',
                'TipoDocumento' => '6',
                'NombreLegal'   => strtoupper($cabecera['EMISOR_NOMBRE'] ?? 'AGROCONTRERAS S.A.C.'),
                'CodigoAnexo'   => '0000',
                'Ubigeo'        => $cabecera['EMISOR_UBIGEO']    ?? '140101',
                'Direccion'     => strtoupper($cabecera['EMISOR_DIRECCION'] ?? ''),
                'Departamento'  => strtoupper($cabecera['EMISOR_DPTO']     ?? ''),
                'Provincia'     => strtoupper($cabecera['EMISOR_PROV']     ?? ''),
                'Distrito'      => strtoupper($cabecera['EMISOR_DIST']     ?? ''),
                'TelefonoEmisor'=> $cabecera['EMISOR_TELEFONO']  ?? '',
            ],
            'Receptor' => [
                'NroDocumento'  => $clienteDoc,
                'TipoDocumento' => $tipoDocCli,
                'NombreLegal'   => strtoupper(
                    ($cabecera['CLI_NOMBRES'] ?? '') . ' ' .
                    ($cabecera['CLI_APELLIDOS'] ?? '')
                ),
                'DireccionFiscal' => strtoupper($cabecera['CLI_DIRECCION'] ?? ''),
            ],
            'Items'        => $itemsJson,
            'ItemsAnticipo'=> [],
            'OtrosTributosGlobal' => [
                ['Indicador' => 'True', 'Codigo' => '00', 'MontoBase' => 0.00, 'Monto' => 0.00, 'Porcentaje' => 0],
            ],
            'FormaPago' => [
                'Modalidad' => $cabecera['CPB_FORMAPAGO'] ?? 'Contado',
                'Cuotas'    => [],
            ],
            'TotalMonetario' => [
                'SubTotalLinea'          => $subtotal,
                'SubTotalLineaImpuesto'  => $totalVenta,
            ],
        ];
    }

    private static function numeroALetras(float $numero): string
    {
        $entero   = (int)floor($numero);
        $centavos = (int)round(($numero - $entero) * 100);
        $centStr  = str_pad((string)$centavos, 2, '0', STR_PAD_LEFT);
        return strtoupper(self::convertir($entero)) . " Y {$centStr}/100 SOLES";
    }

    private static function convertir(int $n): string
    {
        if ($n === 0) return 'CERO';
        $u = ['','UNO','DOS','TRES','CUATRO','CINCO','SEIS','SIETE','OCHO','NUEVE',
              'DIEZ','ONCE','DOCE','TRECE','CATORCE','QUINCE','DIECISEIS','DIECISIETE',
              'DIECIOCHO','DIECINUEVE'];
        $d = ['','','VEINTE','TREINTA','CUARENTA','CINCUENTA','SESENTA','SETENTA','OCHENTA','NOVENTA'];
        $c = ['','CIENTO','DOSCIENTOS','TRESCIENTOS','CUATROCIENTOS','QUINIENTOS',
              'SEISCIENTOS','SETECIENTOS','OCHOCIENTOS','NOVECIENTOS'];
        if ($n < 20)  return $u[$n];
        if ($n < 100) return $d[intdiv($n,10)] . ($n%10 ? ' Y '.$u[$n%10] : '');
        if ($n === 100) return 'CIEN';
        if ($n < 1000) return $c[intdiv($n,100)] . ($n%100 ? ' '.self::convertir($n%100) : '');
        if ($n < 2000) return 'MIL' . ($n%1000 ? ' '.self::convertir($n%1000) : '');
        if ($n < 1000000) {
            $miles = intdiv($n,1000);
            return self::convertir($miles).' MIL' . ($n%1000 ? ' '.self::convertir($n%1000) : '');
        }
        return (string)$n;
    }
}
