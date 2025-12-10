<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [

            // ------------------------
            // PRODUCTOS DE MANO DE OBRA
            // ------------------------
            [
                'name' => 'Mano de obra electricista',
                'sku' => 'MO-EL',
                'price' => 25.00,
                'stock' => 999,
                'unit' => 'h',
                'description' => 'Servicio profesional de mano de obra en instalaciones eléctricas.',
            ],

            // ------------------------
            // CABLEADO
            // ------------------------
            [
                'name' => 'Cable eléctrico 1.5mm²',
                'sku' => 'CBL-15',
                'price' => 0.75,
                'stock' => 500,
                'unit' => 'm',
                'description' => 'Cable rígido 1.5mm² libre de halógenos para iluminación.',
            ],
            [
                'name' => 'Cable eléctrico 2.5mm²',
                'sku' => 'CBL-25',
                'price' => 1.05,
                'stock' => 500,
                'unit' => 'm',
                'description' => 'Cable flexible 2.5mm² para circuitos de enchufes.',
            ],
            [
                'name' => 'Cable eléctrico 6mm²',
                'sku' => 'CBL-6',
                'price' => 2.20,
                'stock' => 200,
                'unit' => 'm',
                'description' => 'Cable rígido 6mm² para circuito de cocina y horno.',
            ],
            [
                'name' => 'Cable eléctrico 10mm²',
                'sku' => 'CBL-10',
                'price' => 3.50,
                'stock' => 200,
                'unit' => 'm',
                'description' => 'Cable eléctrico rígido 10mm² para acometidas o derivaciones.',
            ],

            // ------------------------
            // CUADROS Y AUTOMÁTICOS
            // ------------------------
            [
                'name' => 'Cuadro pequeño automático (CP) 4 módulos',
                'sku' => 'CP-4M',
                'price' => 45.00,
                'stock' => 20,
                'unit' => 'ud',
                'description' => 'Cuadro eléctrico pequeño de superficie para protecciones.',
            ],
            [
                'name' => 'Interruptor magnetotérmico C16',
                'sku' => 'IT-C16',
                'price' => 12.50,
                'stock' => 40,
                'unit' => 'ud',
                'description' => 'Magnetotérmico curva C de 16A para enchufes o aire acondicionado.',
            ],
            [
                'name' => 'Interruptor magnetotérmico C20',
                'sku' => 'IT-C20',
                'price' => 13.50,
                'stock' => 40,
                'unit' => 'ud',
                'description' => 'Magnetotérmico curva C de 20A para cargas elevadas.',
            ],
            [
                'name' => 'Diferencial 40A 30mA',
                'sku' => 'DIF-40',
                'price' => 24.90,
                'stock' => 30,
                'unit' => 'ud',
                'description' => 'Interruptor diferencial 40A / 30mA de alta sensibilidad.',
            ],

            // ------------------------
            // MATERIAL DE INSTALACIÓN
            // ------------------------
            [
                'name' => 'Toma de corriente reforzada 16A',
                'sku' => 'TC-16A',
                'price' => 6.90,
                'stock' => 50,
                'unit' => 'ud',
                'description' => 'Base de enchufe reforzada para uso intensivo.',
            ],
            [
                'name' => 'Interruptor simple Simon 270 blanco',
                'sku' => 'SIM270',
                'price' => 3.20,
                'stock' => 100,
                'unit' => 'ud',
                'description' => 'Mecanismo de interruptor Simon serie 270 en color blanco.',
            ],
            [
                'name' => 'Caja universal empotrable',
                'sku' => 'CU-UN',
                'price' => 1.00,
                'stock' => 150,
                'unit' => 'ud',
                'description' => 'Caja universal de empotrar para mecanismos eléctricos.',
            ],
            [
                'name' => 'Clemas rápidas tipo Wago (pack 10)',
                'sku' => 'WAGO-10',
                'price' => 4.50,
                'stock' => 60,
                'unit' => 'ud',
                'description' => 'Conectores rápidos tipo Wago. Pack de 10 unidades.',
            ],

            // ------------------------
            // ILUMINACIÓN
            // ------------------------
            [
                'name' => 'Foco LED 30W interior',
                'sku' => 'LED30',
                'price' => 12.90,
                'stock' => 25,
                'unit' => 'ud',
                'description' => 'Foco LED de 30W para interior, alta eficiencia.',
            ],
            [
                'name' => 'Foco LED 50W exterior IP65',
                'sku' => 'LED50-IP65',
                'price' => 18.90,
                'stock' => 15,
                'unit' => 'ud',
                'description' => 'Foco LED de exterior 50W con protección IP65.',
            ],
            [
                'name' => 'Tira LED 5m 12V',
                'sku' => 'TLED-5M',
                'price' => 14.00,
                'stock' => 40,
                'unit' => 'ud',
                'description' => 'Tira LED flexible 5 metros a 12V.',
            ],

            // ------------------------
            // OTROS
            // ------------------------
            [
                'name' => 'Detector de movimiento PIR',
                'sku' => 'PIR-SENS',
                'price' => 14.50,
                'stock' => 25,
                'unit' => 'ud',
                'description' => 'Sensor PIR para detección automática de presencia.',
            ],
            [
                'name' => 'Canaleta PVC 40x20',
                'sku' => 'CAN-4020',
                'price' => 2.80,
                'stock' => 150,
                'unit' => 'm',
                'description' => 'Canaleta de PVC para distribución de cableado.',
            ],
            [
                'name' => 'Regleta eléctrica 5 tomas',
                'sku' => 'REG-5',
                'price' => 9.90,
                'stock' => 20,
                'unit' => 'ud',
                'description' => 'Regleta eléctrica con 5 tomas Schuko y protección.',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}