<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AgroContreras_Seeder extends Seeder
{
    public function run(): void
    {
        // ── 1. USUARIO ADMIN ──────────────────────────────────────────────
        DB::table('users')->insertOrIgnore([
            ['name' => 'Administrador', 'email' => 'admin@agrocontreras.com',
             'password' => Hash::make('admin123'), 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Arturo Cabanillas', 'email' => 'arturo@agrocontreras.com',
             'password' => Hash::make('agro2026'), 'created_at' => now(), 'updated_at' => now()],
        ]);

        // ── 2. TIPO COMPROBANTE ──────────────────────────────────────────
        DB::table('tipo_comprobantes')->insertOrIgnore([
            ['nombre' => 'Factura',          'estado' => 1],
            ['nombre' => 'Boleta de Venta',  'estado' => 1],
            ['nombre' => 'Guía de Remisión', 'estado' => 1],
            ['nombre' => 'Nota de Crédito',  'estado' => 1],
        ]);

        // ── 3. UNIDADES DE MEDIDA ─────────────────────────────────────────
        DB::table('glb_unidadmedida')->insertOrIgnore([
            ['UMD_NOMBRE' => 'KG',    'UMD_ESTADO' => 1],
            ['UMD_NOMBRE' => 'LT',    'UMD_ESTADO' => 1],
            ['UMD_NOMBRE' => 'ML',    'UMD_ESTADO' => 1],
            ['UMD_NOMBRE' => 'GR',    'UMD_ESTADO' => 1],
            ['UMD_NOMBRE' => 'UND',   'UMD_ESTADO' => 1],
            ['UMD_NOMBRE' => 'SACO',  'UMD_ESTADO' => 1],
            ['UMD_NOMBRE' => 'CAJA',  'UMD_ESTADO' => 1],
            ['UMD_NOMBRE' => '100 GR','UMD_ESTADO' => 1],
            ['UMD_NOMBRE' => '500 ML','UMD_ESTADO' => 1],
        ]);

        // ── 4. GRUPOS ────────────────────────────────────────────────────
        DB::table('glb_grupo')->insertOrIgnore([
            ['GRP_NOMBRE' => 'PROTECCION DE CULTIVO', 'GRP_ESTADO' => 1],
            ['GRP_NOMBRE' => 'FERTILIZANTES',         'GRP_ESTADO' => 1],
            ['GRP_NOMBRE' => 'SEMILLAS',              'GRP_ESTADO' => 1],
            ['GRP_NOMBRE' => 'EQUIPOS AGRICOLAS',     'GRP_ESTADO' => 1],
        ]);

        $grpProteccion   = DB::table('glb_grupo')->where('GRP_NOMBRE','PROTECCION DE CULTIVO')->value('GRP_ID');
        $grpFertilizante = DB::table('glb_grupo')->where('GRP_NOMBRE','FERTILIZANTES')->value('GRP_ID');
        $grpSemillas     = DB::table('glb_grupo')->where('GRP_NOMBRE','SEMILLAS')->value('GRP_ID');
        $grpEquipos      = DB::table('glb_grupo')->where('GRP_NOMBRE','EQUIPOS AGRICOLAS')->value('GRP_ID');

        // ── 5. CLASES ────────────────────────────────────────────────────
        DB::table('glb_clase')->insertOrIgnore([
            ['GRP_ID' => $grpProteccion,   'CLS_NOMBRE' => 'QUIMICOS',   'CLS_ESTADO' => 1],
            ['GRP_ID' => $grpProteccion,   'CLS_NOMBRE' => 'BIOLOGICOS', 'CLS_ESTADO' => 1],
            ['GRP_ID' => $grpFertilizante, 'CLS_NOMBRE' => 'FOLIARES',   'CLS_ESTADO' => 1],
            ['GRP_ID' => $grpFertilizante, 'CLS_NOMBRE' => 'EDAFICOS',   'CLS_ESTADO' => 1],
            ['GRP_ID' => $grpSemillas,     'CLS_NOMBRE' => 'HORTALIZAS', 'CLS_ESTADO' => 1],
            ['GRP_ID' => $grpSemillas,     'CLS_NOMBRE' => 'CEREALES',   'CLS_ESTADO' => 1],
            ['GRP_ID' => $grpEquipos,      'CLS_NOMBRE' => 'MANUALES',   'CLS_ESTADO' => 1],
        ]);

        $clsQuimico   = DB::table('glb_clase')->where('CLS_NOMBRE','QUIMICOS')->value('CLS_ID');
        $clsBiologico = DB::table('glb_clase')->where('CLS_NOMBRE','BIOLOGICOS')->value('CLS_ID');
        $clsFoliar    = DB::table('glb_clase')->where('CLS_NOMBRE','FOLIARES')->value('CLS_ID');
        $clsEdafico   = DB::table('glb_clase')->where('CLS_NOMBRE','EDAFICOS')->value('CLS_ID');
        $clsHortali   = DB::table('glb_clase')->where('CLS_NOMBRE','HORTALIZAS')->value('CLS_ID');
        $clsCereal    = DB::table('glb_clase')->where('CLS_NOMBRE','CEREALES')->value('CLS_ID');

        // ── 6. FAMILIAS ───────────────────────────────────────────────────
        DB::table('glb_familia')->insertOrIgnore([
            ['CLS_ID' => $clsQuimico,   'FMA_NOMBRE' => 'INSECTICIDA',    'FMA_ESTADO' => 1],
            ['CLS_ID' => $clsQuimico,   'FMA_NOMBRE' => 'FUNGICIDA',      'FMA_ESTADO' => 1],
            ['CLS_ID' => $clsQuimico,   'FMA_NOMBRE' => 'HERBICIDA',      'FMA_ESTADO' => 1],
            ['CLS_ID' => $clsQuimico,   'FMA_NOMBRE' => 'ACARICIDA',      'FMA_ESTADO' => 1],
            ['CLS_ID' => $clsBiologico, 'FMA_NOMBRE' => 'BIOINSECTICIDA', 'FMA_ESTADO' => 1],
            ['CLS_ID' => $clsBiologico, 'FMA_NOMBRE' => 'BIOFUNGICIDA',   'FMA_ESTADO' => 1],
            ['CLS_ID' => $clsFoliar,    'FMA_NOMBRE' => 'AMINO ACIDOS',   'FMA_ESTADO' => 1],
            ['CLS_ID' => $clsFoliar,    'FMA_NOMBRE' => 'MICROELEMENTOS', 'FMA_ESTADO' => 1],
            ['CLS_ID' => $clsEdafico,   'FMA_NOMBRE' => 'NPK',            'FMA_ESTADO' => 1],
            ['CLS_ID' => $clsHortali,   'FMA_NOMBRE' => 'SOLANACEAS',     'FMA_ESTADO' => 1],
            ['CLS_ID' => $clsCereal,    'FMA_NOMBRE' => 'GRAMINEES',      'FMA_ESTADO' => 1],
        ]);

        $fmaInsect = DB::table('glb_familia')->where('FMA_NOMBRE','INSECTICIDA')->value('FMA_ID');
        $fmaFungic = DB::table('glb_familia')->where('FMA_NOMBRE','FUNGICIDA')->value('FMA_ID');
        $fmaHerbic = DB::table('glb_familia')->where('FMA_NOMBRE','HERBICIDA')->value('FMA_ID');
        $fmaAcari  = DB::table('glb_familia')->where('FMA_NOMBRE','ACARICIDA')->value('FMA_ID');
        $fmaBioI   = DB::table('glb_familia')->where('FMA_NOMBRE','BIOINSECTICIDA')->value('FMA_ID');
        $fmaFolNPK = DB::table('glb_familia')->where('FMA_NOMBRE','NPK')->value('FMA_ID');
        $fmaAmino  = DB::table('glb_familia')->where('FMA_NOMBRE','AMINO ACIDOS')->value('FMA_ID');

        $umdKg  = DB::table('glb_unidadmedida')->where('UMD_NOMBRE','KG')->value('UMD_ID');
        $umdLt  = DB::table('glb_unidadmedida')->where('UMD_NOMBRE','LT')->value('UMD_ID');
        $umdGr  = DB::table('glb_unidadmedida')->where('UMD_NOMBRE','GR')->value('UMD_ID');
        $umd100 = DB::table('glb_unidadmedida')->where('UMD_NOMBRE','100 GR')->value('UMD_ID');
        $umdMl  = DB::table('glb_unidadmedida')->where('UMD_NOMBRE','ML')->value('UMD_ID');

        // ── 7. PRODUCTOS ─────────────────────────────────────────────────
        $productos = [
            ['GRP_ID'=>$grpProteccion,'CLS_ID'=>$clsQuimico,'FMA_ID'=>$fmaInsect,'UMD_ID'=>$umdLt,
             'PRD_CODIGO'=>'0100201200001','PRD_DENOMINACION'=>'METHOMYL 90 PS',
             'PRD_DESCRIPCION'=>'<p>Insecticida organofosforado de amplio espectro. Controla plagas masticadoras y chupadores en cultivos de papa, maíz y frutales.</p>','PRD_ESTADO'=>1],

            ['GRP_ID'=>$grpProteccion,'CLS_ID'=>$clsQuimico,'FMA_ID'=>$fmaInsect,'UMD_ID'=>$umd100,
             'PRD_CODIGO'=>'0100201200002','PRD_DENOMINACION'=>'DECISIVO 10 WP',
             'PRD_DESCRIPCION'=>'<p>Insecticida piretroide sistémico. Excelente para el control de mosca blanca, trips y pulgones en hortalizas.</p>','PRD_ESTADO'=>1],

            ['GRP_ID'=>$grpProteccion,'CLS_ID'=>$clsQuimico,'FMA_ID'=>$fmaInsect,'UMD_ID'=>$umdLt,
             'PRD_CODIGO'=>'0100201200003','PRD_DENOMINACION'=>'TORMENTA 500 EC',
             'PRD_DESCRIPCION'=>'<p>Mezcla de cipermetrina + clorpirifos. Alta eficacia contra gusanos de tierra y cogollero del maíz.</p>','PRD_ESTADO'=>1],

            ['GRP_ID'=>$grpProteccion,'CLS_ID'=>$clsQuimico,'FMA_ID'=>$fmaInsect,'UMD_ID'=>$umd100,
             'PRD_CODIGO'=>'0100201200004','PRD_DENOMINACION'=>'APACHE 5 GR',
             'PRD_DESCRIPCION'=>'<p>Insecticida granulado para aplicación al suelo. Controla nematodos y larvas del suelo.</p>','PRD_ESTADO'=>1],

            ['GRP_ID'=>$grpProteccion,'CLS_ID'=>$clsQuimico,'FMA_ID'=>$fmaFungic,'UMD_ID'=>$umdKg,
             'PRD_CODIGO'=>'0100201100005','PRD_DENOMINACION'=>'SULFA 800 PLUS WG',
             'PRD_DESCRIPCION'=>'<p>Fungicida e insecticida a base de azufre elemental 80%. Controla oídio, ácaros y trips en vid, cítricos y hortalizas.</p>','PRD_ESTADO'=>1],

            ['GRP_ID'=>$grpProteccion,'CLS_ID'=>$clsQuimico,'FMA_ID'=>$fmaFungic,'UMD_ID'=>$umdKg,
             'PRD_CODIGO'=>'0100201100006','PRD_DENOMINACION'=>'RIDOMIL GOLD MZ 68 WG',
             'PRD_DESCRIPCION'=>'<p>Fungicida sistémico con metalaxil-m + mancozeb. Alta protección contra mildiu y rancha en papa y tomate.</p>','PRD_ESTADO'=>1],

            ['GRP_ID'=>$grpProteccion,'CLS_ID'=>$clsQuimico,'FMA_ID'=>$fmaFungic,'UMD_ID'=>$umdLt,
             'PRD_CODIGO'=>'0100201100007','PRD_DENOMINACION'=>'SCORE 250 EC',
             'PRD_DESCRIPCION'=>'<p>Fungicida triazol sistémico (difenoconazol). Controla roya, alternaria y sigatoka en frutales y bananeras.</p>','PRD_ESTADO'=>1],

            ['GRP_ID'=>$grpProteccion,'CLS_ID'=>$clsQuimico,'FMA_ID'=>$fmaHerbic,'UMD_ID'=>$umdLt,
             'PRD_CODIGO'=>'0100203100001','PRD_DENOMINACION'=>'NICOTRAZINA 480 SL',
             'PRD_DESCRIPCION'=>'<p>Herbicida no selectivo sistémico a base de glifosato 48%. Control total de malezas perennes y anuales.</p>','PRD_ESTADO'=>1],

            ['GRP_ID'=>$grpProteccion,'CLS_ID'=>$clsQuimico,'FMA_ID'=>$fmaHerbic,'UMD_ID'=>$umdLt,
             'PRD_CODIGO'=>'0100203100002','PRD_DENOMINACION'=>'GESAPRIM 90 WG',
             'PRD_DESCRIPCION'=>'<p>Herbicida residual a base de atrazina. Selectivo para maíz, control de malezas gramíneas y hoja ancha.</p>','PRD_ESTADO'=>1],

            ['GRP_ID'=>$grpProteccion,'CLS_ID'=>$clsQuimico,'FMA_ID'=>$fmaAcari,'UMD_ID'=>$umdLt,
             'PRD_CODIGO'=>'0100204100001','PRD_DENOMINACION'=>'VERTIMEC 018 EC',
             'PRD_DESCRIPCION'=>'<p>Acaricida e insecticida a base de abamectina 1.8%. Excelente control de ácaros en palto, cítricos y vid.</p>','PRD_ESTADO'=>1],

            ['GRP_ID'=>$grpProteccion,'CLS_ID'=>$clsBiologico,'FMA_ID'=>$fmaBioI,'UMD_ID'=>$umdKg,
             'PRD_CODIGO'=>'0100105100001','PRD_DENOMINACION'=>'DIPEL DF',
             'PRD_DESCRIPCION'=>'<p>Bioinsecticida a base de Bacillus thuringiensis var. kurstaki. Controla larvas de lepidópteros en hortalizas orgánicas.</p>','PRD_ESTADO'=>1],

            ['GRP_ID'=>$grpFertilizante,'CLS_ID'=>$clsFoliar,'FMA_ID'=>$fmaAmino,'UMD_ID'=>$umdLt,
             'PRD_CODIGO'=>'0200301100001','PRD_DENOMINACION'=>'AMINOFORT 60 SL',
             'PRD_DESCRIPCION'=>'<p>Fertilizante foliar a base de aminoácidos libres 60%. Estimula crecimiento, floración y cuajado de frutos.</p>','PRD_ESTADO'=>1],

            ['GRP_ID'=>$grpFertilizante,'CLS_ID'=>$clsFoliar,'FMA_ID'=>$fmaAmino,'UMD_ID'=>$umdLt,
             'PRD_CODIGO'=>'0200301100002','PRD_DENOMINACION'=>'WUXAL CALCIO BORO',
             'PRD_DESCRIPCION'=>'<p>Fertilizante foliar líquido con calcio y boro. Previene el tip burn en lechuga y bitter pit en manzana.</p>','PRD_ESTADO'=>1],

            ['GRP_ID'=>$grpFertilizante,'CLS_ID'=>$clsEdafico,'FMA_ID'=>$fmaFolNPK,'UMD_ID'=>$umdKg,
             'PRD_CODIGO'=>'0200402100001','PRD_DENOMINACION'=>'NITRATO DE AMONIO 33.5%',
             'PRD_DESCRIPCION'=>'<p>Fertilizante nitrogenado de alta concentración. Aplicación directa al suelo en cultivos de alta demanda de nitrógeno.</p>','PRD_ESTADO'=>1],

            ['GRP_ID'=>$grpFertilizante,'CLS_ID'=>$clsEdafico,'FMA_ID'=>$fmaFolNPK,'UMD_ID'=>$umdKg,
             'PRD_CODIGO'=>'0200402100002','PRD_DENOMINACION'=>'SULFATO DE POTASIO 50% K2O',
             'PRD_DESCRIPCION'=>'<p>Fertilizante potásico libre de cloro. Mejora calidad de frutos, resistencia a sequía y firmeza en cosecha.</p>','PRD_ESTADO'=>1],
        ];

        foreach ($productos as $prod) {
            DB::table('glb_producto')->insertOrIgnore($prod);
        }

        // ── 8. PROVEEDORES ────────────────────────────────────────────────
        DB::table('glb_proveedor')->insertOrIgnore([
            ['PRV_RUC'=>'20100070970','PRV_RAZON_SOCIAL'=>'BAYER S.A.C.',
             'PRV_DIRECCION'=>'Av. La Floresta 497, San Borja','PRV_TELEFONO'=>'014372000',
             'PRV_EMAIL'=>'ventas@bayer.com.pe','PRV_ESTADO'=>1],
            ['PRV_RUC'=>'20419026809','PRV_RAZON_SOCIAL'=>'SYNGENTA PERU S.A.',
             'PRV_DIRECCION'=>'Calle Los Tulipanes 147, Lima','PRV_TELEFONO'=>'014225500',
             'PRV_EMAIL'=>'ventas@syngenta.com.pe','PRV_ESTADO'=>1],
            ['PRV_RUC'=>'20501523837','PRV_RAZON_SOCIAL'=>'FARMAGRO S.A.',
             'PRV_DIRECCION'=>'Carretera Central Km 18, Ate','PRV_TELEFONO'=>'013493000',
             'PRV_EMAIL'=>'comercial@farmagro.com.pe','PRV_ESTADO'=>1],
            ['PRV_RUC'=>'20100082776','PRV_RAZON_SOCIAL'=>'YARA PERU S.R.L.',
             'PRV_DIRECCION'=>'Av. Javier Prado Este 2875, San Borja','PRV_TELEFONO'=>'016114800',
             'PRV_EMAIL'=>'peru@yara.com','PRV_ESTADO'=>1],
        ]);

        // ── 9. CLIENTES ───────────────────────────────────────────────────
        DB::table('glb_clientes')->insertOrIgnore([
            ['CLI_TIPODOC'=>1,'CLI_NRODOC'=>'10456789012',
             'CLI_NOMBRES'=>'Juan Carlos','CLI_APELLIDOS'=>'Perez Rojas','CLI_RAZONSOCIAL'=>null,
             'CLI_DIRECCION'=>'Av. Los Agricultores 120, Trujillo','CLI_TELEFONO'=>'044567890',
             'CLI_EMAIL'=>'jcperez@gmail.com','CLI_ESTADO'=>1],
            ['CLI_TIPODOC'=>1,'CLI_NRODOC'=>'10312456789',
             'CLI_NOMBRES'=>'María Elena','CLI_APELLIDOS'=>'Quispe Huaman','CLI_RAZONSOCIAL'=>null,
             'CLI_DIRECCION'=>'Jr. Bolognesi 45, Cajamarca','CLI_TELEFONO'=>'076345678',
             'CLI_EMAIL'=>'mequispe@hotmail.com','CLI_ESTADO'=>1],
            ['CLI_TIPODOC'=>6,'CLI_NRODOC'=>'20601234567',
             'CLI_NOMBRES'=>null,'CLI_APELLIDOS'=>null,'CLI_RAZONSOCIAL'=>'AGRO NORTE S.R.L.',
             'CLI_DIRECCION'=>'Carretera Panamericana Norte Km 556, Piura','CLI_TELEFONO'=>'073412345',
             'CLI_EMAIL'=>'ventas@agronorte.com','CLI_ESTADO'=>1],
            ['CLI_TIPODOC'=>1,'CLI_NRODOC'=>'10198765432',
             'CLI_NOMBRES'=>'Roberto','CLI_APELLIDOS'=>'Díaz Valderrama','CLI_RAZONSOCIAL'=>null,
             'CLI_DIRECCION'=>'Urb. El Porvenir Mz B Lt 5, Chiclayo','CLI_TELEFONO'=>'074567123',
             'CLI_EMAIL'=>'rdiaz@outlook.com','CLI_ESTADO'=>1],
            ['CLI_TIPODOC'=>6,'CLI_NRODOC'=>'20512345670',
             'CLI_NOMBRES'=>null,'CLI_APELLIDOS'=>null,'CLI_RAZONSOCIAL'=>'INVERSIONES CAMPO VERDE E.I.R.L.',
             'CLI_DIRECCION'=>'Calle Real 890, Huancayo','CLI_TELEFONO'=>'064432100',
             'CLI_EMAIL'=>'info@campoverde.pe','CLI_ESTADO'=>1],
        ]);

        $this->command->info('✅ AgroContreras seeder ejecutado correctamente.');
        $this->command->info('   → Usuarios: 2 | Productos: 15 | Clientes: 5 | Proveedores: 4');
    }
}
