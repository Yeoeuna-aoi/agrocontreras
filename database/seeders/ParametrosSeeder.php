<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ParametrosSeeder extends Seeder
{
    public function run(): void
    {
        // ── Grupos ────────────────────────────────────────────────
        $grupos = [
            ['GRP_CODIGO' => '01', 'GRP_NOMBRE' => 'PROTECCION DE CULTIVO'],
            ['GRP_CODIGO' => '02', 'GRP_NOMBRE' => 'NUTRICION DE CULTIVO'],
            ['GRP_CODIGO' => '03', 'GRP_NOMBRE' => 'SEMILLAS'],
            ['GRP_CODIGO' => '04', 'GRP_NOMBRE' => 'HERRAMIENTAS'],
        ];
        DB::table('GLB_GRUPO')->insert($grupos);

        // ── Clases por grupo ─────────────────────────────────────
        $grp1 = DB::table('GLB_GRUPO')->where('GRP_CODIGO', '01')->value('GRP_ID');
        $grp2 = DB::table('GLB_GRUPO')->where('GRP_CODIGO', '02')->value('GRP_ID');
        $grp3 = DB::table('GLB_GRUPO')->where('GRP_CODIGO', '03')->value('GRP_ID');
        $grp4 = DB::table('GLB_GRUPO')->where('GRP_CODIGO', '04')->value('GRP_ID');

        $clases = [
            ['GRP_ID' => $grp1, 'CLS_NOMBRE' => 'BIOLOGICOS'],
            ['GRP_ID' => $grp1, 'CLS_NOMBRE' => 'QUIMICOS'],
            ['GRP_ID' => $grp1, 'CLS_NOMBRE' => 'ORGANICOS'],
            ['GRP_ID' => $grp2, 'CLS_NOMBRE' => 'FOLIARES'],
            ['GRP_ID' => $grp2, 'CLS_NOMBRE' => 'EDAFICOS'],
            ['GRP_ID' => $grp3, 'CLS_NOMBRE' => 'HORTALIZAS'],
            ['GRP_ID' => $grp3, 'CLS_NOMBRE' => 'FRUTAS'],
            ['GRP_ID' => $grp4, 'CLS_NOMBRE' => 'MANUALES'],
            ['GRP_ID' => $grp4, 'CLS_NOMBRE' => 'MECANICAS'],
        ];
        DB::table('GLB_CLASE')->insert($clases);

        // ── Familias por clase ────────────────────────────────────
        $cBio  = DB::table('GLB_CLASE')->where('CLS_NOMBRE', 'BIOLOGICOS')->value('CLS_ID');
        $cQui  = DB::table('GLB_CLASE')->where('CLS_NOMBRE', 'QUIMICOS')->value('CLS_ID');
        $cOrg  = DB::table('GLB_CLASE')->where('CLS_NOMBRE', 'ORGANICOS')->value('CLS_ID');
        $cFol  = DB::table('GLB_CLASE')->where('CLS_NOMBRE', 'FOLIARES')->value('CLS_ID');
        $cEda  = DB::table('GLB_CLASE')->where('CLS_NOMBRE', 'EDAFICOS')->value('CLS_ID');
        $cHor  = DB::table('GLB_CLASE')->where('CLS_NOMBRE', 'HORTALIZAS')->value('CLS_ID');
        $cFru  = DB::table('GLB_CLASE')->where('CLS_NOMBRE', 'FRUTAS')->value('CLS_ID');
        $cMan  = DB::table('GLB_CLASE')->where('CLS_NOMBRE', 'MANUALES')->value('CLS_ID');
        $cMec  = DB::table('GLB_CLASE')->where('CLS_NOMBRE', 'MECANICAS')->value('CLS_ID');

        $familias = [
            ['CLS_ID' => $cBio, 'FMA_NOMBRE' => 'HERBICIDA'],
            ['CLS_ID' => $cBio, 'FMA_NOMBRE' => 'FUNGICIDA'],
            ['CLS_ID' => $cBio, 'FMA_NOMBRE' => 'INSECTICIDA'],
            ['CLS_ID' => $cQui, 'FMA_NOMBRE' => 'HERBICIDA'],
            ['CLS_ID' => $cQui, 'FMA_NOMBRE' => 'FUNGICIDA'],
            ['CLS_ID' => $cQui, 'FMA_NOMBRE' => 'INSECTICIDA'],
            ['CLS_ID' => $cQui, 'FMA_NOMBRE' => 'ACARICIDA'],
            ['CLS_ID' => $cOrg, 'FMA_NOMBRE' => 'BIOESTIMULANTE'],
            ['CLS_ID' => $cOrg, 'FMA_NOMBRE' => 'COADYUVANTE'],
            ['CLS_ID' => $cFol, 'FMA_NOMBRE' => 'MACRONUTRIENTE'],
            ['CLS_ID' => $cFol, 'FMA_NOMBRE' => 'MICRONUTRIENTE'],
            ['CLS_ID' => $cEda, 'FMA_NOMBRE' => 'FERTILIZANTE'],
            ['CLS_ID' => $cEda, 'FMA_NOMBRE' => 'ENMIENDA'],
            ['CLS_ID' => $cHor, 'FMA_NOMBRE' => 'TOMATE'],
            ['CLS_ID' => $cHor, 'FMA_NOMBRE' => 'CEBOLLA'],
            ['CLS_ID' => $cFru, 'FMA_NOMBRE' => 'PALTO'],
            ['CLS_ID' => $cFru, 'FMA_NOMBRE' => 'UVA'],
            ['CLS_ID' => $cMan, 'FMA_NOMBRE' => 'ASPERSION'],
            ['CLS_ID' => $cMec, 'FMA_NOMBRE' => 'PULVERIZACION'],
        ];
        DB::table('GLB_FAMILIA')->insert($familias);

        // ── Unidades de medida ────────────────────────────────────
        $unidades = [
            '1 GR', '5 GR', '10 GR', '40 GR', '100 GR', '150 GR',
            '200 GR', '500 GR', '1 KG', '10 KG', '12.5 KG',
            '25 ML', '100 ML', '200 ML', '250 ML', '500 ML',
            '1 LT', '20 LTS', 'GALON X 4 LTS', 'GALON X 5 LTS',
            'BIDON X 20 LTS', 'PASTILLA', 'SOBRE', 'UNIDAD',
        ];
        foreach ($unidades as $u) {
            DB::table('GLB_UNIDADMEDIDA')->insert(['UMD_NOMBRE' => $u]);
        }
    }
}
