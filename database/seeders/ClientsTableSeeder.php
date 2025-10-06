<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Client;

class ClientsTableSeeder extends Seeder
{
    /**
     * Ejecutar los seeders de la base de datos para clientes.
     */
    public function run(): void
    {
        $clients = [
            [
                'name' => 'Ana García',
                'email' => 'ana.garcia@example.test',
                'phone' => '555-0101',
                'address' => 'Calle 1 #100',
            ],
            [
                'name' => 'Luis Martínez',
                'email' => 'luis.martinez@example.test',
                'phone' => '555-0202',
                'address' => 'Avenida 2 #200',
            ],
            [
                'name' => 'María López',
                'email' => 'maria.lopez@example.test',
                'phone' => '555-0303',
                'address' => 'Boulevard 3 #300',
            ],
        ];

        foreach ($clients as $c) {
            Client::updateOrCreate([
                'email' => $c['email'],
            ], $c);
        }
    }
}
