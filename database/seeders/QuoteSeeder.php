<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Quote;
use App\Models\Client;
use Carbon\Carbon;

class QuoteSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buscamos a los clientes que ya creaste para obtener sus IDs reales
        // Usamos 'like' por si hay pequeñas variaciones en el nombre exacto
        $clienteReformas = Client::where('name', 'like', '%Reformas Martínez%')->first();
        $clienteBar = Client::where('name', 'like', '%Bar El Tropezón%')->first();
        $clienteLaura = Client::where('name', 'like', '%Laura Gómez%')->first();

        // Comprobamos que existan para evitar errores
        if (!$clienteReformas || !$clienteBar || !$clienteLaura) {
            $this->command->error('¡Error! No se encontraron los 3 clientes de ejemplo. Asegúrate de haber ejecutado ClientSeeder primero.');
            return;
        }

        // 2. Creamos los presupuestos
        $quotes = [
            // Presupuesto 1: Reformas Martínez (Grande y Pendiente)
            [
                'client_id' => $clienteReformas->id,
                'number'    => '0001',
                'date'      => Carbon::now()->subDays(2), // Hace 2 días
                'status'    => 'sent', // Enviado (Pendiente)
                'total'     => 4500.00, // Ponemos un total para que el dashboard se vea bonito
                'notes'     => 'Reforma integral de local comercial en C/ Serrano. Incluye nueva instalación eléctrica y cuadro general.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Presupuesto 2: Bar El Tropezón (Mantenimiento y Aceptado)
            [
                'client_id' => $clienteBar->id,
                'number'    => '0002',
                'date'      => Carbon::now()->subDays(5), // Hace 5 días
                'status'    => 'accepted', // Aceptado (Saldrá en verde)
                'total'     => 350.50,
                'notes'     => 'Revisión trimestral del cuadro eléctrico antiguo y sustitución de 5 luminarias fundidas en barra.',
                'created_at' => now()->subDays(5),
                'updated_at' => now()->subDays(5),
            ],
            // Presupuesto 3: Laura Gómez (Placas Solares y Borrador)
            [
                'client_id' => $clienteLaura->id,
                'number'    => '0003',
                'date'      => Carbon::now()->subWeek(), // Hace 1 semana
                'status'    => 'draft', // Borrador
                'total'     => 2100.00,
                'notes'     => 'Instalación de 4 paneles solares inversor. Pendiente de recibir su última factura de luz para ajustar dimensionamiento.',
                'created_at' => now()->subWeek(),
                'updated_at' => now()->subWeek(),
            ],
             // Presupuesto 4: Otro para Reformas Martínez (Rechazado)
             [
                'client_id' => $clienteReformas->id,
                'number'    => '0004',
                'date'      => Carbon::now()->subMonth(),
                'status'    => 'rejected', // Rechazado
                'total'     => 1200.00,
                'notes'     => 'Pequeña reforma en baño. Cliente indica que se le va de precio por ahora.',
                'created_at' => now()->subMonth(),
                'updated_at' => now()->subMonth(),
            ],
        ];

        // Insertamos los datos
        Quote::insert($quotes);
    }
}