<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GroupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $groups = [
            ['family_code' => '01', 'line_code' => '001', 'code' => '0001', 'name' => 'CERVEZA'],
            ['family_code' => '01', 'line_code' => '001', 'code' => '0002', 'name' => 'LICOR'],
            ['family_code' => '01', 'line_code' => '002', 'code' => '0003', 'name' => 'GASEOSA'],
            ['family_code' => '01', 'line_code' => '002', 'code' => '0004', 'name' => 'AGUA'],
            ['family_code' => '01', 'line_code' => '002', 'code' => '0005', 'name' => 'FRUGOS'],
            ['family_code' => '01', 'line_code' => '002', 'code' => '0006', 'name' => 'REHIDRATANTES'],
            ['family_code' => '01', 'line_code' => '002', 'code' => '0007', 'name' => 'CONCENTRADO'],
            ['family_code' => '01', 'line_code' => '002', 'code' => '0008', 'name' => 'JARABE'],
            ['family_code' => '02', 'line_code' => '003', 'code' => '0009', 'name' => 'PIEZAS DE POLLO'],
            ['family_code' => '02', 'line_code' => '003', 'code' => '0010', 'name' => 'PAVITA'],
            ['family_code' => '02', 'line_code' => '003', 'code' => '0011', 'name' => 'POLLO GRANEL'],
            ['family_code' => '02', 'line_code' => '003', 'code' => '0012', 'name' => 'PATO'],
            ['family_code' => '02', 'line_code' => '004', 'code' => '0013', 'name' => 'LOMO DE RES'],
            ['family_code' => '02', 'line_code' => '004', 'code' => '0014', 'name' => 'MONDONGO'],
            ['family_code' => '02', 'line_code' => '004', 'code' => '0015', 'name' => 'MENUDENCIA DE RES'],
            ['family_code' => '02', 'line_code' => '004', 'code' => '0016', 'name' => 'CARNE GRANEL'],
            ['family_code' => '02', 'line_code' => '004', 'code' => '0017', 'name' => 'CABRITO'],
            ['family_code' => '02', 'line_code' => '004', 'code' => '0018', 'name' => 'CERDO'],
            ['family_code' => '02', 'line_code' => '005', 'code' => '0019', 'name' => 'CHORIZO'],
            ['family_code' => '02', 'line_code' => '005', 'code' => '0020', 'name' => 'HOT DOG / SALCHICHA'],
            ['family_code' => '02', 'line_code' => '005', 'code' => '0021', 'name' => 'JAMON'],
            ['family_code' => '02', 'line_code' => '005', 'code' => '0022', 'name' => 'QUESO'],
            ['family_code' => '02', 'line_code' => '006', 'code' => '0023', 'name' => 'FRUTAS NATURALES'],
            ['family_code' => '02', 'line_code' => '006', 'code' => '0024', 'name' => 'FRUTOS SECOS'],
            ['family_code' => '02', 'line_code' => '007', 'code' => '0025', 'name' => 'CARAMELOS'],
            ['family_code' => '02', 'line_code' => '007', 'code' => '0026', 'name' => 'GALLETAS'],
            ['family_code' => '02', 'line_code' => '007', 'code' => '0027', 'name' => 'CHOCOLATE'],
            ['family_code' => '02', 'line_code' => '007', 'code' => '0028', 'name' => 'GOMAS'],
            ['family_code' => '02', 'line_code' => '009', 'code' => '0029', 'name' => 'PANETON'],
            ['family_code' => '02', 'line_code' => '008', 'code' => '0030', 'name' => 'ACEITES'],
            ['family_code' => '02', 'line_code' => '008', 'code' => '0031', 'name' => 'CONDIMENTOS'],
            ['family_code' => '02', 'line_code' => '008', 'code' => '0032', 'name' => 'CAFES'],
            ['family_code' => '02', 'line_code' => '008', 'code' => '0033', 'name' => 'INSUMOS'],
            ['family_code' => '02', 'line_code' => '008', 'code' => '0034', 'name' => 'PASTAS'],
            ['family_code' => '02', 'line_code' => '008', 'code' => '0035', 'name' => 'ENDULCORANTE'],
            ['family_code' => '02', 'line_code' => '008', 'code' => '0036', 'name' => 'MENESTRA'],
            ['family_code' => '02', 'line_code' => '008', 'code' => '0037', 'name' => 'INFUSIONES'],
            ['family_code' => '02', 'line_code' => '008', 'code' => '0038', 'name' => 'CONSERVAS'],
            ['family_code' => '02', 'line_code' => '008', 'code' => '0039', 'name' => 'CEREALES'],
            ['family_code' => '02', 'line_code' => '008', 'code' => '0040', 'name' => 'SALSAS'],
            ['family_code' => '02', 'line_code' => '008', 'code' => '0041', 'name' => 'CREMAS'],
            ['family_code' => '02', 'line_code' => '008', 'code' => '0042', 'name' => 'LACTEOS'],
            ['family_code' => '02', 'line_code' => '009', 'code' => '0043', 'name' => 'TORTAS'],
            ['family_code' => '02', 'line_code' => '009', 'code' => '0044', 'name' => 'PANES'],
            ['family_code' => '02', 'line_code' => '009', 'code' => '0045', 'name' => 'POSTRES'],
            ['family_code' => '02', 'line_code' => '010', 'code' => '0046', 'name' => 'PRECOCIDA'],
            ['family_code' => '02', 'line_code' => '010', 'code' => '0047', 'name' => 'PROCESADA'],
            ['family_code' => '02', 'line_code' => '009', 'code' => '0048', 'name' => 'HELADOS'],
            ['family_code' => '02', 'line_code' => '012', 'code' => '0049', 'name' => 'VERDURAS'],
            ['family_code' => '03', 'line_code' => '001', 'code' => '0050', 'name' => 'MENAJE'],
            ['family_code' => '03', 'line_code' => '001', 'code' => '0051', 'name' => 'UTENSILIOS'],
            ['family_code' => '03', 'line_code' => '001', 'code' => '0052', 'name' => 'ELECTRODOMESTICOS'],
            ['family_code' => '03', 'line_code' => '001', 'code' => '0053', 'name' => 'INTANGIBLE'],
            ['family_code' => '03', 'line_code' => '002', 'code' => '0054', 'name' => 'TALONARIOS'],
            ['family_code' => '03', 'line_code' => '002', 'code' => '0055', 'name' => 'UTILES DE OFICINA'],
            ['family_code' => '04', 'line_code' => '001', 'code' => '0056', 'name' => 'BOTIQUIN'],
            ['family_code' => '04', 'line_code' => '001', 'code' => '0057', 'name' => 'HIGIENE'],
            ['family_code' => '04', 'line_code' => '002', 'code' => '0058', 'name' => 'AMBIENTADOR'],
            ['family_code' => '04', 'line_code' => '002', 'code' => '0059', 'name' => 'RECIPIENTE'],
            ['family_code' => '04', 'line_code' => '002', 'code' => '0060', 'name' => 'ESCOBA'],
            ['family_code' => '04', 'line_code' => '002', 'code' => '0061', 'name' => 'RECOGEDOR'],
            ['family_code' => '04', 'line_code' => '002', 'code' => '0062', 'name' => 'ESPONJA'],
            ['family_code' => '04', 'line_code' => '002', 'code' => '0063', 'name' => 'FRANELA'],
            ['family_code' => '04', 'line_code' => '002', 'code' => '0064', 'name' => 'JABON / DESINFECTANTE'],
            ['family_code' => '04', 'line_code' => '002', 'code' => '0065', 'name' => 'SILICONA'],
            ['family_code' => '04', 'line_code' => '002', 'code' => '0066', 'name' => 'DETERGENTE'],
            ['family_code' => '04', 'line_code' => '002', 'code' => '0067', 'name' => 'ACCESORIOS DE LIMPIEZA'],
            ['family_code' => '05', 'line_code' => '001', 'code' => '0068', 'name' => 'ADORNO'],
            ['family_code' => '05', 'line_code' => '001', 'code' => '0069', 'name' => 'ACCESORIO DE PISCINA'],
            ['family_code' => '05', 'line_code' => '002', 'code' => '0070', 'name' => 'BOLSA'],
            ['family_code' => '05', 'line_code' => '002', 'code' => '0071', 'name' => 'CINTILLO'],
            ['family_code' => '05', 'line_code' => '002', 'code' => '0072', 'name' => 'CONTENEDOR'],
            ['family_code' => '05', 'line_code' => '002', 'code' => '0073', 'name' => 'VASOS / PLATO / TAPA'],
            ['family_code' => '05', 'line_code' => '002', 'code' => '0074', 'name' => 'MENAJE'],
            ['family_code' => '05', 'line_code' => '002', 'code' => '0075', 'name' => 'OTROS'],
            ['family_code' => '06', 'line_code' => '001', 'code' => '0076', 'name' => 'ROPA DE BAÑO'],
            ['family_code' => '06', 'line_code' => '001', 'code' => '0077', 'name' => 'GRANJA VILLA'],
            ['family_code' => '06', 'line_code' => '001', 'code' => '0078', 'name' => 'ACCESORIOS DE PISCINA'],
            ['family_code' => '06', 'line_code' => '001', 'code' => '0079', 'name' => 'SANDALIA DE PISCINA'],
            ['family_code' => '06', 'line_code' => '002', 'code' => '0081', 'name' => 'SAMITASK'],
            ['family_code' => '06', 'line_code' => '002', 'code' => '0082', 'name' => 'BOWLING'],
            ['family_code' => '06', 'line_code' => '002', 'code' => '0083', 'name' => 'MOY PARK'],
            ['family_code' => '06', 'line_code' => '002', 'code' => '0084', 'name' => 'MADERA VERDE'],
            ['family_code' => '07', 'line_code' => '021', 'code' => '0085', 'name' => 'PELLUCHERA'],
            ['family_code' => '07', 'line_code' => '022', 'code' => '0086', 'name' => 'JUGUETES'],
            ['family_code' => '07', 'line_code' => '030', 'code' => '0087', 'name' => 'BANER'],
            ['family_code' => '07', 'line_code' => '023', 'code' => '0088', 'name' => 'STICKER'],
            ['family_code' => '07', 'line_code' => '030', 'code' => '0089', 'name' => 'OTROS'],

            ['family_code' => '09', 'line_code' => '002', 'code' => '0200', 'name' => 'CANASTILLAS'],
            ['family_code' => '09', 'line_code' => '002', 'code' => '0201', 'name' => 'CONSUMIBLES CAJAS'],
            ['family_code' => '09', 'line_code' => '002', 'code' => '0202', 'name' => 'CUCHILLOS'],
            ['family_code' => '09', 'line_code' => '002', 'code' => '0203', 'name' => 'ENVASES / ENCENDEDORES'],
            ['family_code' => '09', 'line_code' => '002', 'code' => '0204', 'name' => 'EQUEQO'],
            ['family_code' => '09', 'line_code' => '002', 'code' => '0205', 'name' => 'MAQUINARIA SIMPLE'],
            ['family_code' => '09', 'line_code' => '002', 'code' => '0206', 'name' => 'MAQUINARIA SIMPLE II'],
            ['family_code' => '09', 'line_code' => '002', 'code' => '0207', 'name' => 'TICKETS'],
            ['family_code' => '09', 'line_code' => '002', 'code' => '0206', 'name' => 'VARIOS'],
            
            ['family_code' => '09', 'line_code' => '001', 'code' => '0193', 'name' => 'LIMPIEZA'],
            ['family_code' => '09', 'line_code' => '001', 'code' => '0194', 'name' => 'IMPRENTA'],
            ['family_code' => '09', 'line_code' => '001', 'code' => '0195', 'name' => 'TIENDITA'],
            ['family_code' => '09', 'line_code' => '001', 'code' => '0196', 'name' => 'PALAPA'],
            ['family_code' => '09', 'line_code' => '001', 'code' => '0197', 'name' => 'ARTICULOS DE PUBLICIDAD'],
            ['family_code' => '09', 'line_code' => '001', 'code' => '0198', 'name' => 'CUMPLEAÑOS-TORTA'],
            ['family_code' => '09', 'line_code' => '002', 'code' => '0199', 'name' => 'BOWLING'],

        ];

        DB::table('groups')->insert($groups);
    }
}
